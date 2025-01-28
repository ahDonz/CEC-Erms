<?php
require_once './src/path/database.php';
require_once './src/controllers/OrgsData.php';

session_start();

if (!isset($_SESSION['account_email']) || $_SESSION['role'] !== 'orgs') {
    header("Location: router.php?page=login");
    exit();
}

$organization_name = $_SESSION['organization_name'];

$orgsData = new orgsData($conn, $organization_name);  

$data = $orgsData->getOrganizationAndMembers($conn); 

$organization = $data['organization'];
$members = $data['members'];

include './public/component/header.php';
?>

<div class="admin_container">
    <?php include './public/includes/sideBar-orgs.php'; ?>

    <div class="orgs_main">
        <div class="orgs-extend">
            <div class="orgs-title">
                <h2><?php echo htmlspecialchars($_SESSION['organization_name']); ?></h2>
            </div>

            <div class="orgs-list">  
                <!-- Event Request Example (You may add dynamic content later) -->
                <div class="orgs-request">
                    <div class="request-img">
                        <img src="./public/asset/img/orgsImg/photo-booth.jpg" alt="Event Image">
                    </div>
                    <div class="request-details">
                        <div class="details-header">
                            <h5>Photo Booth</h5>
                            <p>photo booth is to provide an engaging and interactive experience, allowing guests to capture fun, memorable moments. It enhances event entertainment, promotes creativity, and creates keepsakes while fostering social interaction.</p>
                        </div>
                        <div class="details-seemore">
                            <a href="#">See More</a>
                        </div>
                    </div>
                </div>

                <!-- Another Example Event Request -->
                <div class="orgs-request">
                    <div class="request-img">
                        <img src="./public/asset/img/orgsImg/atalaya.jpg" alt="Event Image">
                    </div>
                    <div class="request-details">
                        <div class="details-header">
                            <h5>Event Title</h5>
                            <p>Event Description goes here.</p>
                        </div>
                        <div class="details-seemore">
                            <a href="#">See More</a>
                        </div>
                    </div>
                </div>
             
              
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
