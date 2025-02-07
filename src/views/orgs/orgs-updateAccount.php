<?php
// Include necessary files
require_once './src/path/database.php';
require_once './src/controllers/OrgsData.php';
require_once './src/controllers/Process.php';

session_start();


if (!isset($_SESSION['account_email']) || ($_SESSION['role'] !== 'orgs' && $_SESSION['role'] !== 'dept')) {
    header("Location: router.php?page=login");
    exit();
}

$organization_name = $_SESSION['organization_name']; // Get organization name from session

// Initialize the orgsData object
$orgsData = new orgsData($conn, $organization_name);

// Fetch the organization details
$orgDetails = $orgsData->fetchOrganizationDetails($conn, $organization_name);

// Update logic
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_SESSION['organization_name'])) {
    $organization_mission = trim($_POST['organization_mission']);
    $organization_vision = trim($_POST['organization_vision']);
    $organization_goal = trim($_POST['organization_goal']);

    // Initialize the Process object only after getting the POST data
    $Process = new Process($conn, $organization_name, $organization_mission, $organization_vision, $organization_goal);
    try {
        $Process->updateOrganizationDetails($conn, $organization_name, $organization_mission, $organization_vision, $organization_goal);
        $success_message = "Organization details updated successfully!";

    } catch (Exception $e) {
        $error_message = "Error updating organization details: " . $e->getMessage();
    }
}

include './public/component/header.php';

?>
<?php if (!empty($error_message)): ?>
    <div class="error" id="error-message"><?php echo $error_message; ?></div>
<?php endif; ?>

<?php if (!empty($success_message)): ?>
    <div class="success" id="success-message">
        <p><?php echo $success_message; ?></p>
    </div>
<?php endif; ?>
<style>
    
.error {
    color: #fff;
    background-color: #d9534f; /* Red */
    padding: 10px;
    border-radius: 5px;
    margin: 10px 0;
    text-align: center;
    font-weight: bold;
    position: absolute;
    top: 15px;
    left: 34%;
}

.success {
    color: #fff;
    background-color: #5cb85c; /* Green */
    padding: 10px;
    border-radius: 5px;
    margin: 10px 0;
    text-align: center;
    font-weight: bold;
    position: absolute;
    top: 15px;
    left: 34%;
}

</style>

<div class="admin_container">
    <?php include './public/includes/sideBar-orgs.php'; ?>

    <div class="orgs_main">
        <div class="orgs_account_extension">
        <?php include './public/includes/account-header.php'?>
        <div class="orgs-update">
            <form action="" method="POST">
                <div class="orgs-mission">
                    <h2>Mission</h2>
                    <div class="mission">
                        <textarea name="organization_mission"><?php echo htmlspecialchars($orgDetails['organization_mission'] ?? ''); ?></textarea>
                    </div>
                </div>
                <div class="orgs-vision">
                    <h2>Vision</h2>
                    <div class="vision">
                        <textarea name="organization_vision"><?php echo htmlspecialchars($orgDetails['organization_vision'] ?? ''); ?></textarea>
                    </div>
                </div>
                <div class="orgs-goal">
                    <h2>Goal</h2>
                    <div class="goal">
                        <textarea name="organization_goal"><?php echo htmlspecialchars($orgDetails['organization_goal'] ?? ''); ?></textarea>
                    </div>
                </div>
                <div class="btn">
                    <button type="submit" name="update">Update Organization</button>
                </div>
            </form>
        </div>







        
    </div>
</div>

<script>
    window.onload = function() {
        // Check if the success message exists
        var successMessage = document.getElementById('success-message');
        if (successMessage) {
            // Set a timer to hide the success message after 2 seconds
            setTimeout(function() {
                successMessage.style.display = 'none';
            }, 2000); // 2000 milliseconds = 2 seconds
        }
    }

</script>