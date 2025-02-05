<?php
include './src/path/database.php';
include './src/controllers/OrgsData.php';

// Start session to manage user data
session_start();

// Check if the user is logged in and has the correct role
if (!isset($_SESSION['account_email']) || ($_SESSION['role'] !== 'admin' && $_SESSION['role'] !== 'super')) {
  header("Location: router.php?page=login");
  exit();
}

$userRole = $_SESSION['role'];
$query = "SELECT ou.*, ca.role
          FROM orgs_user ou
          JOIN cec_account ca ON ou.id = ca.id
          WHERE ca.role IN ('orgs', 'dept')"; // Filter to get only 'orgs' and 'dept' roles

$stmt = $conn->prepare($query);
$stmt->execute();
$organizations = $stmt->fetchAll(PDO::FETCH_ASSOC) ?: [];


$orgsDetails = new orgsDetails($conn);
$events = $orgsDetails->fetchEventRequests($conn);


?>


<?php include  './public/component/header.php'?>
  <div class="admin_container">
     <?php  include './public/includes/sideBar-Admin.php' ?>
    <div class="admin_main">
      <div class="admin_dashboard">
        <p>dashboard</p>
        <div class="notify">
          <i class="fas fa-bell"></i>
        </div>
      </div>
      
      <div class="admin_hero">
        <div class="admin_content">
          <div class="content">
            <h2>"welcome to the Hub of <br>
            innovation! "</h2>
            <p>your leadership  guides  us toward <br> success</p>
            
            <div class="box"></div>
            <div class="box2"></div>
            <div class="box3"></div>
          </div>
          <div class="upcoming-event">
              <div class="orgs-request">
                <div class="orgs-img">
                  <img src="./public/asset/uploads/atalaya.jpg" alt="">
                </div>
                <div class="orgs-details">
                        <div class="title-event">
                            <div class="event">
                            <h2>Photo Booth</h2>
                            <p>orgs.</p>
                            </div>
                            <div class="details">
                            <p > photo booth is to provide an engaging and interactive experience, allowing guests to capture fun, memorable moments. It enhances event entertainment, promotes creativity, and creates keepsakes while fostering social interaction.</p>
                            </div>
                        </div>
                        <div class="event-details">
                           <p>start :<span>feb 8</span></p>
                          <button>view more</button>
                        </div>
                </div>
              </div>
              <div class="orgs-request">
                <div class="orgs-img">
                  <img src="./public/asset/img/default.png" alt="">
                </div>  
                <div class="orgs-details">
                        <div class="title-event">
                            <div class="event">
                            <h2>Photo Booth</h2>
                            <p>orgs.</p>
                            </div>
                            <div class="details">
                            <p > photo booth is to provide an engaging and interactive experience, allowing guests to capture fun, memorable moments. It enhances event entertainment, promotes creativity, and creates keepsakes while fostering social interaction.</p>
                            </div>
                        </div>
                        <div class="event-details">
                           <p>start :<span>feb 8</span></p>
                          <button>view more</button>
                        </div>
                </div>
              </div>
              
              
            
          </div>
        </div>
        <div class="admin_mini">
        <?php if ($userRole !== 'admin'): ?>
                <div class="mini-request">
                      <div class="request-header">
                        <h2>request</h2>
                          <a href="router.php?page=adminManagement">see all</a>
                      </div>
                      <div class="mini-request-event">
                          <?php foreach ($events as $event) { ?>
                        <div class="request">
                            <!-- Check if the organization image exists, otherwise use the default image -->
                            <img src="<?php echo !empty($event['img_org']) ? './public/asset/uploads/' . htmlspecialchars($event['img_org']) : './public/asset/img/default.png'; ?>" alt="Organization Image">
                            <h2><?php echo htmlspecialchars($event['event_name']); ?></h2>
                        </div>
                          <?php } ?>

                         
                          
                      </div>
                </div>
            <?php endif; ?>
                    <div class="see-all">
                        <p>Academic Groups</p>
                        <a href="router.php?page=orgsList">See All</a>
                    </div>
                    <div class="mini-orgs">
                        <?php foreach ($organizations as $org): ?>
                            <div class="orgs">
                                <div class="orgs-header">
                                    <!-- Display the role of the organization (either orgs or dept) -->
                                    <span class="role"><?php echo htmlspecialchars($org['role']) . '.'; ?></span>
                                </div>
                                <div class="orgs-img">
                                    <!-- Display the organization image if available, otherwise use a default image -->
                                    <img src="<?php echo !empty($org['img_org']) ? './public/asset/uploads/' . htmlspecialchars($org['img_org']) : './public/asset/img/default.png'; ?>" alt="Organization Image">
                                </div>
                                <div class="orgs-title">
                                    <!-- Display the coordinator and organization name -->
                                    <h2><?php echo !empty($org['organization_coordinator']) ? htmlspecialchars($org['organization_coordinator']) : 'No Coordinator'; ?></h2>
                                    <p><?php echo !empty($org['organization_name']) ? htmlspecialchars($org['organization_name']) : 'No Organization Name'; ?></p>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>




          </div>

      </div>

     


        
      </div>
      
  </div>