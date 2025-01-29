<?php
include '../src/path/database.php';

class AccountHandler {
    private $conn;
    private $success_message = "";
    private $error_message = "";

    public function __construct($conn) {
        $this->conn = $conn;
    }

    public function createAccount($post_data, $file_data) {
        $account_username = trim($post_data['account_username']);
        $account_email = trim($post_data['account_email']);
        $account_password = $post_data['account_password'];
        $hashed_password = password_hash($account_password, PASSWORD_DEFAULT);

        // Check if the account username or email already exists in the database
        $sql_check = "SELECT * FROM cec_account WHERE account_username = :username OR account_email = :email";
        $stmt = $this->conn->prepare($sql_check);
        $stmt->bindParam(':username', $account_username);
        $stmt->bindParam(':email', $account_email);
        $stmt->execute();

        if ($stmt->rowCount() > 0) {
            $this->error_message = "Username or Email already exists. Please choose another.";
        } else {
            $profile_image = $this->handleProfileImageUpload($file_data);

            if ($profile_image === false) {
                return;
            }

            $this->createAccountInDatabase($account_username, $account_email, $hashed_password, $profile_image);
        }
    }

    private function handleProfileImageUpload($file_data) {
        $profile_image = null;

        if (!empty($file_data["profile_image"]["name"])) {
            $target_dir = "../public/asset/uploads/";
            $target_file = $target_dir . basename($file_data["profile_image"]["name"]);
            $image_file_type = strtolower(pathinfo($target_file, PATHINFO_EXTENSION));

            $check = getimagesize($file_data["profile_image"]["tmp_name"]);
            if ($check === false) {
                echo "File is not an image.";
                return false;
            }

            if ($file_data["profile_image"]["size"] > 2000000) {
                echo "Sorry, your file is too large.";
                return false;
            }

            if (!in_array($image_file_type, ["jpg", "jpeg", "png", "gif"])) {
                echo "Sorry, only JPG, JPEG, PNG & GIF files are allowed.";
                return false;
            }

            if (move_uploaded_file($file_data["profile_image"]["tmp_name"], $target_file)) {
                $profile_image = basename($file_data["profile_image"]["name"]);
            } else {
                echo "Sorry, there was an error uploading your file.";
                return false;
            }
        }

        return $profile_image;
    }

    private function createAccountInDatabase($account_username, $account_email, $hashed_password, $profile_image) {
        try {
            $this->conn->beginTransaction();

            $sql_account = "INSERT INTO cec_account (account_username, account_email, account_password, role, org_id)
                            VALUES (:username, :email, :password, 'orgs', NULL)";
            $stmt = $this->conn->prepare($sql_account);
            $stmt->bindParam(':username', $account_username);
            $stmt->bindParam(':email', $account_email);
            $stmt->bindParam(':password', $hashed_password);
            $stmt->execute();

            $account_id = $this->conn->lastInsertId();

            $sql_orgs_user = "INSERT INTO orgs_user (id, organization_name, organization_coordinator, organization_email, org_id, img_org)
                              VALUES (:account_id, :username, :coordinator, :email, :account_id, :profile_image)";
            $stmt = $this->conn->prepare($sql_orgs_user);
            $stmt->bindParam(':account_id', $account_id);
            $stmt->bindParam(':username', $account_username);
            $stmt->bindValue(':coordinator', $account_username . " Coordinator");
            $stmt->bindParam(':email', $account_email);
            $stmt->bindParam(':profile_image', $profile_image);
            $stmt->execute();

            $sql_update_org_id = "UPDATE cec_account SET org_id = :account_id WHERE id = :account_id";
            $stmt = $this->conn->prepare($sql_update_org_id);
            $stmt->bindParam(':account_id', $account_id);
            $stmt->execute();

            $this->conn->commit();

            $this->success_message = "Account and organization created successfully!";
            header("Location: router.php?page=orgsList");
            exit();
        } catch (Exception $e) {
            $this->conn->rollback();
            echo "Failed: " . $e->getMessage();
        }
    }

    public function getSuccessMessage() {
        return $this->success_message;
    }

    public function getErrorMessage() {
        return $this->error_message;
    }
}

?>
