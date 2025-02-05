<?php
include './src/path/database.php';

class AccountHandler {
    private $conn;
    private $success_message = "";
    private $error_message = "";

    public function __construct($conn) {
        $this->conn = $conn;
    }

    public function createAccount($post_data, $file_data) {
        $account_username = trim($post_data['account_username']);
        $account_coordinator = trim($post_data['account_coordinator']);
        $account_email = trim($post_data['account_email']);
        $account_password = $post_data['account_password'];
        $role = trim($post_data['role']);

        // Validate role input
        if (!in_array($role, ['orgs', 'dept'])) {
            $this->error_message = "Invalid role selected.";
            return;
        }

        // Check if the username or email already exists
        $sql_check = "SELECT * FROM cec_account WHERE account_username = :username OR account_email = :email";
        $stmt = $this->conn->prepare($sql_check);
        $stmt->bindParam(':username', $account_username);
        $stmt->bindParam(':email', $account_email);
        $stmt->execute();

        if ($stmt->rowCount() > 0) {
            $this->error_message = "Username or Email already exists. Please choose another.";
            return;
        }

        // Handle profile image upload
        $profile_image = $this->handleProfileImageUpload($file_data);
        if ($profile_image === false) {
            return;
        }

        // Create account in database
        $this->createAccountInDatabase($account_username, $account_coordinator, $account_email,  $account_password, $profile_image, $role);
    }

    private function handleProfileImageUpload($file_data) {
        $profile_image = null;

        if (!empty($file_data["profile_image"]["name"])) {
            $target_dir = "./public/asset/uploads/";
            $target_file = $target_dir . basename($file_data["profile_image"]["name"]);
            $image_file_type = strtolower(pathinfo($target_file, PATHINFO_EXTENSION));

            // Check if file is an actual image
            $check = getimagesize($file_data["profile_image"]["tmp_name"]);
            if ($check === false) {
                $this->error_message = "File is not an image.";
                return false;
            }

            // Validate file size (Max: 2MB)
            if ($file_data["profile_image"]["size"] > 2000000) {
                $this->error_message = "File size too large (Max: 2MB).";
                return false;
            }

            // Allow only certain file formats
            if (!in_array($image_file_type, ["jpg", "jpeg", "png", "gif"])) {
                $this->error_message = "Only JPG, JPEG, PNG, and GIF files are allowed.";
                return false;
            }

            // Move uploaded file
            if (move_uploaded_file($file_data["profile_image"]["tmp_name"], $target_file)) {
                return basename($file_data["profile_image"]["name"]);
            } else {
                $this->error_message = "Error uploading file.";
                return false;
            }
        }

        return $profile_image;
    }

    private function createAccountInDatabase($account_username, $account_coordinator, $account_email, $hashed_password, $profile_image, $role) {
        try {
            $this->conn->beginTransaction();

            // Insert account
            $sql_account = "INSERT INTO cec_account (account_username, account_email, account_password, role, org_id)
                            VALUES (:username, :email, :password, :role, NULL)";
            $stmt = $this->conn->prepare($sql_account);
            $stmt->bindParam(':username', $account_username);
            $stmt->bindParam(':email', $account_email);
            $stmt->bindParam(':password', $hashed_password);
            $stmt->bindParam(':role', $role);
            $stmt->execute();

            $account_id = $this->conn->lastInsertId();

            // Insert into orgs_user
            $sql_orgs_user = "INSERT INTO orgs_user (id, organization_name, organization_coordinator, organization_email, org_id, img_org)
                              VALUES (:account_id, :username, :coordinator, :email, :account_id, :profile_image)";
            $stmt = $this->conn->prepare($sql_orgs_user);
            $stmt->bindParam(':account_id', $account_id);
            $stmt->bindParam(':username', $account_username);
            $stmt->bindParam(':coordinator', $account_coordinator);
            $stmt->bindParam(':email', $account_email);
            $stmt->bindParam(':profile_image', $profile_image);
            $stmt->execute();

            // Update cec_account with org_id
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
            $this->error_message = "Failed: " . $e->getMessage();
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
