<?php
// Step 1: Check if the form is submitted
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

    // Attempt to upload file
    if ($upload_ok && move_uploaded_file($_FILES["profile_image"]["tmp_name"], $target_file)) {
        $profile_image = $target_file;
    } else {
        echo "Sorry, there was an error uploading your file.";
        $profile_image = null; // Default to NULL if upload fails
    }
    
    // Database Connection
    $conn = new mysqli("localhost", "root", "", "cec_ermsystem_db");
    if ($conn->connect_error) {
        die("Connection failed: " . $conn->connect_error);
    }
    
    $conn->begin_transaction();
    try {
        // Insert into cec_account
        $sql_account = "INSERT INTO cec_account (account_username, account_email, account_password, role, org_id)
                        VALUES ('$account_username', '$account_email', '$hashed_password', 'orgs', NULL)";
        $conn->query($sql_account);
    
        $account_id = $conn->insert_id;
    
        // Insert into orgs_user with image
        $sql_orgs_user = "INSERT INTO orgs_user (id, organization_name, organization_coordinator, organization_email, org_id, img_org)
                          VALUES ('$account_id', '$account_username', '$account_username Coordinator', '$account_email', '$account_id', '$profile_image')";
        $conn->query($sql_orgs_user);
    
        // Update org_id in cec_account
        $sql_update_org_id = "UPDATE cec_account SET org_id = '$account_id' WHERE id = '$account_id'";
        $conn->query($sql_update_org_id);
    
        $conn->commit();
        echo "Account and organization created successfully!";
    } catch (Exception $e) {
        $conn->rollback();
        echo "Failed: " . $e->getMessage();
    }
    
    $conn->close();
    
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
    <form method="POST" action="" enctype="multipart/form-data">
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
