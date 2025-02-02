<?php
require_once './src/path/database.php';
require_once './src/controllers/OrgsData.php';

session_start();

// Check if the user is logged in and is an organization
if (!isset($_SESSION['account_email']) || $_SESSION['role'] !== 'orgs') {
    header("Location: router.php?page=login");
    exit();
}

$organization_name = $_SESSION['organization_name'];

// Create an instance of the orgsData class to get organization and members data
$orgsData = new orgsData($conn, $organization_name);
$data = $orgsData->getOrganizationAndMembers($conn);

$organization = $data['organization'];
$members = $data['members'];

include './public/component/header.php';

// Function to fetch event requests from the database



$events = $orgsData->fetchEventRequests($conn, $organization_name);
?>


<div class="admin_container">
    <?php include './public/includes/sideBar-orgs.php'; ?>

    <div class="orgs_main">
        <div class="orgs-extend">
            <div class="orgs-title">
                <h2><?php echo htmlspecialchars($_SESSION['organization_name']); ?></h2>
            </div>

            <div class="orgs-list">
                <?php if (!empty($events)): ?>
                    <?php foreach ($events as $event): ?>
                        <div class="orgs-request">
                            <div class="request-img">
                                <img src="./public/asset/img/orgsImg/<?= htmlspecialchars($event['organization_name']) ?>.jpg" alt="Event Image">
                            </div>
                            <div class="request-details">
                                <div class="details-header">
                                    <h5><?= htmlspecialchars($event['event_name']) ?></h5>
                                    <p><?= htmlspecialchars($event['event_description']) ?></p>
                                </div>
                                <div class="details-seemore">
                                    <p>status</p>
                                    <a href="event_details.php?event_id=<?= $event['event_id'] ?>">See More</a>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                <?php else: ?>
                    <p>No event requests found.</p>
                <?php endif; ?>
            </div>
        </div>

        <div class="orgs-content">
            <div class="orgs-header">
                <p>Calendar</p>
                <i class="fas fa-bell"></i>
            </div>
            <div class="orgs-calendar">
                <?php include './public/includes/calendar.php'; ?>
            </div>

            <!-- Members List -->
            <div class="orgs-member">
                <div class="member-header">
                    <h2>Members</h2>
                    <a href="router.php?page=Account">See All</a>
                </div>
                <div class="member-list">
                    <?php if (!empty($members)): ?>
                        <?php foreach ($members as $member): ?>
                            <div class="list">
                                <img src="./public/asset/img/default.png" alt="Member Image">
                                <p><?php echo htmlspecialchars($member['name']); ?></p>
                            </div>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <p>No members found.</p>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</div>

<?php
// Close the database connection
$conn = null;
?>
