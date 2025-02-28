<?php
require_once './src/path/database.php';
require_once './src/controllers/OrgsData.php';

session_start();

if (!isset($_SESSION['account_email']) || ($_SESSION['role'] !== 'orgs' && $_SESSION['role'] !== 'dept')) {
    header("Location: router.php?page=login");
    exit();
}

$organization_name = $_SESSION['organization_name'];
$org_user_id = $_SESSION['organization_id']; 

$orgsData = new orgsData($conn, $organization_name);
$orgsDetails = new orgsDetails($conn);
$data = $orgsData->getOrganizationAndMembers();

$organization = $data['organization'];
$members = $data['members'];
$events = $orgsData->fetchEventRequests($conn, $organization_name);

// Handle AJAX request to mark notifications as read
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['mark_read'])) {
    $sql = "UPDATE notifications SET status = 'read' WHERE org_user_id = ?";
    $stmt = $conn->prepare($sql);
    if ($stmt->execute([$org_user_id])) {
        echo json_encode(["success" => true]);
    } else {
        echo json_encode(["success" => false]);
    }
    exit();
}

// Function to fetch notifications
function getNoti($conn, $orgUserId) {
    $sql = "SELECT id, event_id, user_id, message, status, created_at 
            FROM notifications 
            WHERE org_user_id = ? 
            ORDER BY created_at DESC 
            LIMIT 10";
    
    $stmt = $conn->prepare($sql);
    $stmt->execute([$orgUserId]);
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}

$notifications = getNoti($conn, $org_user_id); 
$unreadCount = count(array_filter($notifications, fn($noti) => $noti['status'] === 'unread'));

include './public/component/header.php'; 
?>
<style>
  .orgs-header {
    display: flex;
    align-items: center;
    justify-content: space-between;
    position: relative;
}

.orgs-header i {
    font-size: 22px;
    cursor: pointer;
    position: relative;
    transition: transform 0.3s ease, color 0.3s ease;
    color: #333;
    border: none;
}

.orgs-header i:hover {
    transform: scale(1.15);
    color: #007bff;
}

/* Notification Count */
.noti-count {
    position: absolute;
    top: -6px;
    right: -6px;
    background: red;
    color: white;
    font-size: 12px;
    font-weight: bold;
    width: 20px;
    height: 20px;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    box-shadow: 0 0 6px rgba(0, 0, 0, 0.3);
}

/* Notification Dropdown */
.noti-dropdown {
    display: none;
    position: absolute;
    right: 0;
    top: 45px;
    background: #fff;
    width: 300px;
    border-radius: 8px;
    box-shadow: 0 6px 12px rgba(0, 0, 0, 0.2);
    overflow: hidden;
    z-index: 100;
    animation: fadeIn 0.3s ease-in-out;
}

.noti-dropdown.show {
    display: block;
}

/* Dropdown List */
.noti-dropdown ul {
    list-style: none;
    padding: 0;
    margin: 0;
}

.noti-dropdown li {
    padding: 14px 18px;
    border-bottom: 1px solid #eee;
    transition: background 0.3s ease, color 0.3s ease;
    cursor: pointer;
    font-size: 14px;
    display: flex;
    border: 1px solid black;
    align-items: center;
    gap: 10px;
}

.noti-dropdown li:last-child {
    border-bottom: none;
}

/* Unread Notifications */
.noti-dropdown li.unread {
    background: #f8f9fa;
    font-weight: bold;
}

/* Hover Effect */
.noti-dropdown li:hover {
    background: #007bff;
    color: white;
}

/* Read/Unread Icon */
.noti-dropdown li::before {
    content: "•";
    font-size: 16px;
    color: red;
}

.noti-dropdown li.unread::before {
    color: red;
}

.noti-dropdown li:not(.unread)::before {
    color: transparent;
}

/* Header Text */
.orgs-header p {
    font-size: 18px;
    font-weight: bold;
    color: #333;
}

/* Fade-In Animation */
@keyframes fadeIn {
    from {
        opacity: 0;
        transform: translateY(-10px);
    }
    to {
        opacity: 1;
        transform: translateY(0);
    }
}

</style>

<div class="admin_container">
    <?php include './public/includes/sideBar-orgs.php'; ?>

    <div class="orgs_main">
        <div class="orgs-extend">
            <div class="orgs-title"><h2><?= htmlspecialchars($organization_name); ?></h2></div>
            <div class="orgs-list">
                <?php if (!empty($events)): ?>
                    <?php foreach ($events as $event): ?>
                        <div class="orgs-request">
                            <div class="request-img">
                                <img src="<?= !empty($event['event_picture']) ? './public/asset/fileUploads/' . $event['event_picture'] : './public/asset/img/default.png'; ?>" alt="Organization Image">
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
                <i class="fas fa-bell" id="bell-icon">
                    <?php if ($unreadCount > 0): ?>
                        <span class="noti-count"><?= $unreadCount; ?></span>
                    <?php endif; ?>
                </i>
                <div class="noti-dropdown" id="noti-dropdown">
                    <?php if (!empty($notifications)): ?>
                        <ul>
                            <?php foreach ($notifications as $noti): ?>
                                <li class="<?= $noti['status'] === 'unread' ? 'unread' : '' ?>">
                                    <a href="router.php?page=viewRequest&id=<?= $noti['event_id'] ?>">
                                        <?= htmlspecialchars($noti['message']); ?>
                                    </a>
                                </li>
                            <?php endforeach; ?>
                        </ul>
                    <?php else: ?>
                        <p>No notifications</p>
                    <?php endif; ?>
                </div>

            </div>

            <div class="orgs-calendar">
                <?php include './public/includes/calendar.php'; ?>
            </div>

            <div class="orgs-member">
                <div class="member-header">
                    <h2>Members</h2>
                    <a href="router.php?page=Account">See All</a>
                </div>
                <div class="member-list">
                    <?php if (!empty($members)): ?>
                        <?php foreach ($members as $member): ?>
                            <div class="list">
                                <p>
                                    <img src="public/asset/img/memberUploads/<?= basename(!empty($member['image']) ? $member['image'] : 'default.png'); ?>" alt="Member Image">
                                </p>
                                <p><?= htmlspecialchars($member['name']); ?></p>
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

<script>
document.getElementById("bell-icon").addEventListener("click", function() {
    let notiDropdown = document.getElementById("noti-dropdown");
    notiDropdown.classList.toggle("show");

    // Send AJAX request to mark notifications as read
    fetch("", { 
        method: "POST",
        headers: { "Content-Type": "application/x-www-form-urlencoded" },
        body: "mark_read=1"
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            // Hide notification count
            let notiCount = document.querySelector(".noti-count");
            if (notiCount) {
                notiCount.style.display = "none";
            }
        }
    });
});
</script>
