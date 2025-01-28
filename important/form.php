<?php 

include '../src/path/database.php';

if (isset($_POST['submit'])) {
    // Retrieve form data
    $account_username = $_POST['account_username'];
    $account_email = $_POST['account_email'];
    $account_password = $_POST['account_password'];
    $hashed_password = password_hash($account_password, PASSWORD_DEFAULT);

    // Image Upload Logic
    $target_dir = "../public/asset/uploads/";
    $target_file = $target_dir . basename($_FILES["profile_image"]["name"]);
    $upload_ok = 1;
    $profile_image = null;

    // Check if the file is a valid image
    $image_file_type = strtolower(pathinfo($target_file, PATHINFO_EXTENSION));
    $check = getimagesize($_FILES["profile_image"]["tmp_name"]);
    if ($check === false) {
        echo "File is not an image.";
        $upload_ok = 0;
    }

    // Check file size (limit to 2MB)
    if ($_FILES["profile_image"]["size"] > 2000000) {
        echo "Sorry, your file is too large.";
        $upload_ok = 0;
    }

    // Allow certain file formats
    if (!in_array($image_file_type, ["jpg", "png", "jpeg", "gif"])) {
        echo "Sorry, only JPG, JPEG, PNG & GIF files are allowed.";
        $upload_ok = 0;
    }

    // Attempt to upload the file
    if ($upload_ok && move_uploaded_file($_FILES["profile_image"]["tmp_name"], $target_file)) {
        $profile_image = basename($_FILES["profile_image"]["name"]); // Store only the filename
    } else {
        echo "Sorry, there was an error uploading your file.";
    }

    try {
        $conn->beginTransaction();

        // Insert into cec_account with prepared statement
        $sql_account = "INSERT INTO cec_account (account_username, account_email, account_password, role, org_id)
                        VALUES (:username, :email, :password, 'orgs', NULL)";
        $stmt = $conn->prepare($sql_account);
        $stmt->bindValue(':username', $account_username);
        $stmt->bindValue(':email', $account_email);
        $stmt->bindValue(':password', $hashed_password);
        $stmt->execute();

        $account_id = $conn->lastInsertId(); // Get last inserted ID

        // Insert into orgs_user with image
        $sql_orgs_user = "INSERT INTO orgs_user (id, organization_name, organization_coordinator, organization_email, org_id, img_org)
                          VALUES (:account_id, :username, :coordinator, :email, :account_id, :profile_image)";
        $stmt = $conn->prepare($sql_orgs_user);
        $stmt->bindValue(':account_id', $account_id);
        $stmt->bindValue(':username', $account_username);
        $stmt->bindValue(':coordinator', $account_username . " Coordinator");
        $stmt->bindValue(':email', $account_email);
        $stmt->bindValue(':profile_image', $profile_image);
        $stmt->execute();

        // Update org_id in cec_account
        $sql_update_org_id = "UPDATE cec_account SET org_id = :account_id WHERE id = :account_id";
        $stmt = $conn->prepare($sql_update_org_id);
        $stmt->bindValue(':account_id', $account_id);
        $stmt->execute();

        $conn->commit();
        echo "Account and organization created successfully!";
    } catch (Exception $e) {
        $conn->rollback();
        echo "Failed: " . $e->getMessage();
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Create Account</title>
</head>
<body>
    <h2>Create Account</h2>
    <form method="POST" action="form.php" enctype="multipart/form-data">
        <label for="account_username">Username:</label><br>
        <input type="text" id="account_username" name="account_username" required><br><br>

        <label for="account_email">Email:</label><br>
        <input type="email" id="account_email" name="account_email" required><br><br>

        <label for="account_password">Password:</label><br>
        <input type="password" id="account_password" name="account_password" required><br><br>

        <label for="profile_image">Profile Image:</label><br>
        <input type="file" id="profile_image" name="profile_image" accept="image/*"><br><br>

        <input type="submit" name="submit" value="Create Account">
    </form>
</body>
</html>
