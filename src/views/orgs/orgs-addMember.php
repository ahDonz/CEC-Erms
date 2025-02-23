<?php
require_once './src/path/database.php'; 
require_once './src/controllers/OrgsData.php';
require_once './src/controllers/Process.php';

session_start();

if (!isset($_SESSION['account_email']) || ($_SESSION['role'] !== 'orgs' && $_SESSION['role'] !== 'dept')) {
    header("Location: router.php?page=login");
    exit();
}

$organization_name = $_SESSION['organization_name'];

$orgsData = new orgsData($conn, $organization_name);  
$data = $orgsData->getOrganizationAndMembers();

if (isset($data['error'])) {
    echo "Error: " . $data['error'];
} else {
    $organization = $data['organization'];
    $members = $data['members'];
}

$positions = $orgsData->getpositionOrgs();

include './public/component/header.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = $_POST['name'];
    $position = $_POST['position'];
    $courseYear = $_POST['course_year'];
    $email = $_POST['email'];
    $phoneNumber = $_POST['phone_number'];
    $address = $_POST['address'];
    $organizationName = $_SESSION['organization_name'] ?? null;
    $error_message = '';

    // Image handling
    $imagePath = null;
    if (isset($_FILES['img']) && $_FILES['img']['error'] === UPLOAD_ERR_OK) {
        $targetDir = "./public/asset/img/";
        $imagePath = $targetDir . basename($_FILES['img']['name']);
        
        // Check image file type and size
        $allowedTypes = ['image/jpeg', 'image/png', 'image/gif'];
        $fileType = mime_content_type($_FILES['img']['tmp_name']);
        if (!in_array($fileType, $allowedTypes)) {
            $error_message = "Invalid image type. Only JPEG, PNG, and GIF are allowed.";
        } elseif ($_FILES['img']['size'] > 5000000) { // Max size 5MB
            $error_message = "Image size exceeds the limit of 5MB.";
        } else {
            move_uploaded_file($_FILES['img']['tmp_name'], $imagePath);
        }
    } else {
        $imagePath = 'uploads/default.png';
    }

    if (!$error_message && $organizationName) {
        $memberProcess = new Process($conn);
        if ($memberProcess->addMember($name, $position, $courseYear, $email, $phoneNumber, $address, $organizationName, $imagePath)) {
            $success_message = "Member added successfully!";
            header("Location: router.php?page=Account");
            exit();
        } else {
            $error_message = "Error adding member. Please try again.";
        }
    } elseif (!$organizationName) {
        $error_message = "Organization name not found in session.";
    }
}
?>
        <?php if (!empty($error_message)): ?>
            <div class="error" id="error-message"><?php echo $error_message; ?></div>
        <?php endif; ?>

        <?php if (!empty($success_message)): ?>
            <div class="success" id="success-message">
                <p><?php echo $success_message; ?></p>
            </div>
        <?php endif; ?>


<div class="admin_container">
    <?php include './public/includes/sideBar-orgs.php'; ?>

    <div class="orgs_main">
        <div class="orgs_account_extension">
            <?php include './public/includes/account-header.php'?>


        <div class="addMember-Container">
            <div class="add-user-form-container" >
                <h3>Add New Member</h3>
                <form action="" method="POST"    >
                    <div class="form-col">
                        <div class="form-row">
                            <label for="name">Name:</label>
                            <input type="text" name="name" required><br>
                        </div>
                    <div class="form-row">
                        <label for="position">Position:</label>
                        <select name="position" required>
                            <option value="" disabled selected>Select a position</option>
                            <?php if (!empty($positions)): ?>
                                <?php foreach ($positions as $position): ?>
                                    <!-- Option with position_name as the value and position_name for display -->
                                    <option value="<?php echo htmlspecialchars($position['position_name']); ?>">
                                        <?php echo htmlspecialchars($position['position_name']); ?>
                                    </option>
                                <?php endforeach; ?>
                            <?php else: ?>
                                <option value="" disabled>No positions available</option>
                            <?php endif; ?>
                        </select><br>
                    </div>

                    </div>
                    <div class="form-col">
                        <div class="form-row2">
                            <label for="course_year">Course/Year:</label>
                            <input type="text" name="course_year" required><br>
                        </div>
                        <div class="form-row">
                            <label for="email">Email:</label>
                            <input type="email" name="email" required><br>
                        </div>
                    </div>
                    <div class="form-col">
                        <div class="form-row">
                            <label for="phone_number">Phone Number:</label>
                            <input type="text" name="phone_number" required><br>
                        </div>
                        <div class="form-row">
                            <label for="address">Address:</label>
                            <input type="text" name="address" required><br>
                        </div>
                    </div>
                    <!-- <div class="form-col">
                        <label for="img">Image:</label>
                        <input type="file" name="img" accept="image/*"><br>
                    </div> -->
                    <div class="btn">
                        <button type="submit">Add Member</button>
                        <button type="button" onclick="location.href='router.php?page=Account'">Cancel</button>
                    </div>
                </form>
            </div>
        </div>
        
    </div>
</div>