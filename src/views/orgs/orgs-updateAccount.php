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

$organization_name = $_SESSION['organization_name']; 

$orgsData = new orgsData($conn, $organization_name);

$orgDetails = $orgsData->fetchOrganizationDetails($conn, $organization_name);

if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_SESSION['organization_name'])) {
    $organization_mission = trim($_POST['organization_mission']);
    $organization_vision = trim($_POST['organization_vision']);
    $organization_goal = trim($_POST['organization_goal']);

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