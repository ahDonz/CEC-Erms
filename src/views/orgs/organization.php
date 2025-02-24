<?php
require_once './src/path/database.php';
require_once './src/controllers/OrgsData.php';

session_start();

if (!isset($_SESSION['account_email']) || ($_SESSION['role'] !== 'orgs' && $_SESSION['role'] !== 'dept')) {
    header("Location: router.php?page=login");
    exit();
}

$organization_name = $_SESSION['organization_name'];

$orgsData = new orgsData($conn, $organization_name);
$orgsDetails = new orgsDetails($conn);
$data = $orgsData->getOrganizationAndMembers();

$organization = $data['organization'];
$members = $data['members'];

include './public/component/header.php'; // Assuming header has the navigation bar and bell icon

$events = $orgsData->fetchEventRequests($conn, $organization_name);

$notificationMessage = '';
$notificationCount = 0;

foreach ($events as $event) {
    if ($event['status'] === 'Approved') {
        $notificationMessage = "The event '{$event['event_name']}' has been approved!";
        $notificationCount++; // Increase count for each event
    } elseif ($event['status'] === 'Revised') {
        $notificationMessage = "The event '{$event['event_name']}' has been revised. Comment: {$event['revision_comment']}";
        $notificationCount++; // Increase count for each revised event
    }
}

?>


<div class="admin_container">
    <?php include './public/includes/sideBar-orgs.php'; ?>
    <!-- <pre><?php print_r($event); ?></pre> -->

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
                        
                            <img src="<?php echo !empty($event['event_picture']) ? './public/asset/fileUploads/' . $event['event_picture'] : './public/asset/img/default.png'; ?>" alt="Organization Image">

                            </div>
                            <div class="request-details">
                                <div class="details-header">
                                    <h5><?= htmlspecialchars($event['event_name']) ?></h5>
                                    <p><?= htmlspecialchars($event['event_description']) ?></p>
                                </div>
                                <div class="details-seemore">
                                    <p><?= htmlspecialchars($event['status']) ?></p>
                                    <a href="router.php?page=viewRequest&id=<?= $event['event_id'] ?>">See More</a>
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
                <i class="fas fa-bell" id="bell-icon"></i>
                <span id="notification-count" class="notification-count" style="display: <?php echo $notificationCount > 0 ? 'inline' : 'none'; ?>">
                    <?php echo $notificationCount; ?>
                </span>
            </div>

            <!-- The notification box with a close button -->
            <div id="notification-box" class="notification-box" style="display: <?php echo $notificationMessage ? 'block' : 'none'; ?>">
                <p><?php echo htmlspecialchars($notificationMessage); ?></p>
                <button id="close-btn">Close</button>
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
                            <p >
                                <img src="<?php 
                                    $imageFile = !empty($member['image']) ? $member['image'] : 'default.png'; 
                                    echo 'public/asset/img/memberUploads/' . basename($imageFile); 
                                ?>" 
                                alt="Member Image" >
                            
                            </p>
                                <p><?php echo htmlspecialchars($member['name']); ?></p>
                                <!-- <p><?php echo htmlspecialchars($member['position']); ?></p> -->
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
<script>// Select elements const bellIcon = document.getElementById('bell-icon');
const bellIcon = document.getElementById('bell-icon');
    const notificationBox = document.getElementById('notification-box');
    const closeBtn = document.getElementById('close-btn');
    const notificationCount = document.getElementById('notification-count');

    // Function to toggle the notification box
    function toggleNotification() {
        if (notificationBox.style.display === 'block') {
            // If notification box is open, hide it
            notificationBox.style.opacity = 0;
            notificationBox.style.transform = 'translateY(-20px)';
            setTimeout(() => {
                notificationBox.style.display = 'none';
            }, 300); // Wait for the animation to finish

            // Reset notification count to zero after opening
            notificationCount.style.display = 'none';
            notificationCount.textContent = '0';
        } else {
            // If notification box is closed, show it
            notificationBox.style.display = 'block';
            setTimeout(() => {
                notificationBox.style.opacity = 1;
                notificationBox.style.transform = 'translateY(0)';
            }, 10); // Tiny delay to trigger animation
        }
    }

    // Open/Close the notification when the bell icon is clicked
    bellIcon.addEventListener('click', toggleNotification);

    // Close the notification when the close button is clicked
    closeBtn.addEventListener('click', function() {
        notificationBox.style.opacity = 0;
        notificationBox.style.transform = 'translateY(-20px)';
        setTimeout(() => {
            notificationBox.style.display = 'none';
        }, 300); // Wait for the animation to finish

        // Reset notification count to zero after opening
        notificationCount.style.display = 'none';
        notificationCount.textContent = '0';
    });


</script>