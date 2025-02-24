<?php
require_once './src/path/database.php'; 
require_once './src/controllers/OrgsData.php';
require_once './src/controllers/Process.php';

session_start();

// Redirect unauthorized users
if (!isset($_SESSION['account_email']) || ($_SESSION['role'] !== 'orgs' && $_SESSION['role'] !== 'dept')) {
    header("Location: router.php?page=login");
    exit();
}

$organization_name = $_SESSION['organization_name'];

$orgsData = new orgsData($conn, $organization_name);  
$data = $orgsData->getOrganizationAndMembers();

// Handle possible errors in fetching data
if (isset($data['error'])) {
    die("Error: " . $data['error']);
} 

$organization = $data['organization'];
$members = $data['members'];
$positions = $orgsData->getpositionOrgs();

include './public/component/header.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = htmlspecialchars($_POST['name']);
    $position = htmlspecialchars($_POST['position']);
    $program = htmlspecialchars($_POST['program']);
    $year = htmlspecialchars($_POST['year']);  
    $email = htmlspecialchars($_POST['email']);
    $phoneNumber = htmlspecialchars($_POST['phone_number']);
    $address = htmlspecialchars($_POST['address']);
    $organizationName = $_SESSION['organization_name'] ?? null;
    $error_message = '';
    $imageFileName = "default.png"; // Default image

    // Handle image upload
    if (isset($_FILES['img']) && $_FILES['img']['error'] === UPLOAD_ERR_OK) {
        $targetDir = "./public/asset/img/memberUploads/";
        $fileTmpPath = $_FILES['img']['tmp_name'];
        $fileName = basename($_FILES['img']['name']);
        $fileSize = $_FILES['img']['size'];
        $fileType = mime_content_type($fileTmpPath);
        $allowedTypes = ['image/jpeg', 'image/png', 'image/gif'];

        if (!in_array($fileType, $allowedTypes)) {
            $error_message = "Invalid image type. Only JPEG, PNG, and GIF are allowed.";
        } elseif ($fileSize > 5000000) { // Max 5MB
            $error_message = "Image size exceeds the 5MB limit.";
        } else {
            $fileExt = pathinfo($fileName, PATHINFO_EXTENSION);
            $uniqueFileName = uniqid('img_', true) . '.' . $fileExt;
            $imageFileName = $uniqueFileName;
            $imagePath = $targetDir . $uniqueFileName;

            if (!move_uploaded_file($fileTmpPath, $imagePath)) {
                $error_message = "Error uploading the file.";
            }
        }
    }

    if (!$error_message && $organizationName) {
        $memberProcess = new Process($conn);
        if ($memberProcess->addMember($name, $position, $program, $year, $email, $phoneNumber, $address, $organizationName, $imageFileName)) {
            $_SESSION['success_message'] = "Member added successfully!";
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


<div class="admin_container">
    <?php include './public/includes/sideBar-orgs.php'; ?>

    <div class="orgs_main">
        <div class="orgs_account_extension">
            <?php include './public/includes/account-header.php'?>


        <div class="addMember-Container">
            <div class="add-user-form-container" >
                <h3>Add New Member</h3>
                <form action="" method="POST" enctype="multipart/form-data">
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
                        <div class="form-row-course">
                                <label for="program">Program:</label>
                                <select name="program" id="program" required onchange="updateYearOptions()">
                                    <option value="" disabled selected>Select Major/Program</option>
                                    <optgroup label="College Courses">
                                        <option value="BSIT">BSIT (Information Technology)</option>
                                        <option value="BEED">BEED (Elementary Education)</option>
                                        <option value="BSED">BSED (Secondary Education)</option>
                                        <option value="BSHM">BSHM (Hospitality Management)</option>
                                        <option value="BSTM">BSTM (Tourism Management)</option>
                                        <option value="BSCRIM">BSCRIM (Criminology)</option>
                                    </optgroup>
                                    <optgroup label="Senior High School Strands">
                                        <option value="HUMSS">HUMSS (Humanities & Social Sciences)</option>
                                        <option value="STEM">STEM (Science, Technology, Engineering, Mathematics)</option>
                                        <option value="ABM">ABM (Accountancy, Business, and Management)</option>
                                        <option value="GAS">GAS (General Academic Strand)</option>
                                        
                                    </optgroup>
                                </select>
                            </div>        

                            <div class="form-row-year">
                                <label for="year">Year Level:</label>
                                <select name="year" id="year" required>
                                    <option value="">Select Year Level</option>
                                </select>
                            </div>
                            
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
                        <input type="file" name="img" accept="image/*"><br>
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

<script>
    function updateYearOptions() {
    const program = document.getElementById("program").value;
    const yearSelect = document.getElementById("year");
    
    yearSelect.innerHTML = "";

    if (program === "HUMSS" || program === "STEM" || program === "ABM" || program === 'GAS') {
        yearSelect.innerHTML += '<option value="11">Grade 11</option>';
        yearSelect.innerHTML += '<option value="12">Grade 12</option>';
    } else {
        yearSelect.innerHTML += '<option value="1">1st Year</option>';
        yearSelect.innerHTML += '<option value="2">2nd Year</option>';
        yearSelect.innerHTML += '<option value="3">3rd Year</option>';
        yearSelect.innerHTML += '<option value="4">4th Year</option>';
    }
}
</script>