<?php
require_once './src/path/database.php'; 
require_once './src/controllers/OrgsData.php';
require_once './src/controllers/Process.php';

session_start();

// Ensure the user is logged in and is part of the organization
if (!isset($_SESSION['account_email']) || $_SESSION['role'] !== 'orgs') {
    header("Location: router.php?page=login");
    exit();
}

// Get the organization name from the session
$organization_name = $_SESSION['organization_name'];

// Initialize the OrgsData class with the current organization
$orgsData = new orgsData($conn, $organization_name);  

// Fetch organization data and members
$data = $orgsData->getOrganizationAndMembers();
if (isset($data['error'])) {
    echo "Error: " . $data['error'];
} else {
    $organization = $data['organization'];
    $members = $data['members'];
}

$positions = $orgsData->getpositionOrgs();

include './public/component/header.php';

// Handle form submission to add a new member
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Get the form data
    $name = $_POST['name'];
    $position = $_POST['position'];
    $courseYear = $_POST['course_year'];
    $email = $_POST['email'];
    $phoneNumber = $_POST['phone_number'];
    $address = $_POST['address'];
    $organizationName = isset($_SESSION['organization_name']) ? $_SESSION['organization_name'] : null;

    // Handle image upload if there's a file
    $imagePath = null;  // Default to null
    if (isset($_FILES['img']) && $_FILES['img']['error'] === UPLOAD_ERR_OK) {
        $targetDir = "uploads/"; // Directory to store images
        $imagePath = $targetDir . basename($_FILES['img']['name']);
        move_uploaded_file($_FILES['img']['tmp_name'], $imagePath);
    } else {
        $imagePath = 'uploads/default.png';  // Default image if no image is uploaded
    }

    // Process the member addition
    if ($organizationName) {
        // Initialize the Process class and add the member
        $memberProcess = new Process($conn);
        if ($memberProcess->addMember($name, $position, $courseYear, $email, $phoneNumber, $address, $organizationName, $imagePath)) {
            echo "Member added successfully!";
            header("Location: router.php?page=Account");
            exit();
        } else {
            echo "Error adding member. Please try again.";
        }
    } else {
        echo "Organization name not found in session.";
    }
}
?>


<div class="admin_container">
    <?php include './public/includes/sideBar-orgs.php'; ?>

    <div class="orgs_main">
        <div class="orgs_account_extension">
            <?php include './public/includes/account-header.php'?>


        <div class="addMember-Container">
            <div class="add-user-form-container" >
                <h3>Add New Member</h3>
                <form action="" method="POST">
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
                        <div class="form-row">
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
                    <div class="form-col">
                        <label for="img">Image:</label>
                        <input type="file" name="img" accept="image/*" ><br>
                    </div>
                    <div class="btn">
                        <button type="submit">Add Member</button>
                        <button type="button" onclick="location.href='router.php?page=Account'">Cancel</button>
                    </div>
                </form>
            </div>
        </div>
        
    </div>
</div>