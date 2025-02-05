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

// Get the user's role
$userRole = $_SESSION['role'];

// Get the organization ID from the URL
$orgId = isset($_GET['id']) ? $_GET['id'] : null;

// Ensure the orgId is provided and valid
if ($orgId === null) {
    echo "Organization ID not provided.";
    exit();
}

$orgDetails = new orgsDetails($conn);

// Get the details of the organization by its ID
$org = $orgDetails->getAccountOrgDetailsById($conn, $orgId);

// If the organization data is empty, you can add a check to handle this
if (!$org) {
    echo "Organization details not found.";
    exit();
}
?>



<?php include  './public/component/header.php'?>
  <div class="admin_container">
     <?php  include './public/includes/sideBar-Admin.php' ?>
    <div class="admin_main">
            <div class="orgs_details_main">
                <div class="orgs_account">
                    <div class="orgs_profile">
                        <div class="profile-img">
                        <img src="<?php echo !empty($org['img_org']) ? './public/asset/uploads/' . $org['img_org'] : './public/asset/img/default.png'; ?>" alt="Organization Image">
                        </div>
                        <div class="profile-details">
                            <div class="profile_name">
                                <div class="details">
                                    <h2>Coordinator: <?php echo htmlspecialchars($org['organization_coordinator']); ?></h2>
                                    <p>Email: <?php echo htmlspecialchars($org['organization_email']); ?></p>
                                    <p>Status: 
                                        <?php 
                                            $role = htmlspecialchars($org['role']);  // Get the role value
                                            if ($role === 'orgs') {
                                                echo 'Organization';  // Display "Organization" if the role is "orgs"
                                            } elseif ($role === 'dept') {
                                                echo 'Department';  // Display "Department" if the role is "dept"
                                            } else {
                                                echo $role;  // Display the actual role if it's neither "orgs" nor "dept"
                                            }
                                        ?>
                                    </p>


                                </div>
                                <!-- <button class="editProfile">edit profile</button> -->
                            </div>

                        </div>
                    </div>
                    <div class="orgs_msg">
                    <div class="orgs_profileDisplay" style="display: none;" >
                      <div class="profile-img">
                        <img src="./public/asset//img//default.png" alt="">
                        </div>
                        <div class="edit-profiles" >
                            <form action="">
                            <div class="form-col">
                                <label for="">name of coodinator</label>
                                <input type="text">
                            </div>
                            <div class="form-col">
                                <label for="">name of coodinator</label>
                                <input type="text">
                            </div>
                            <div class="form-col">
                                <label for="">name of coodinator</label>
                                <input type="text">
                            </div>
                            <div class="form-col">
                                <label for="">name of coodinator</label>
                                <input type="text">
                            </div>
                            <input type="submit">
                            </form>
                        </div>
                    </div>
                        <div class="mvg" >
                            <h3>mission</h3>
                            <div class="mission">
                                <p> <?php echo htmlspecialchars($org['organization_mission']); ?></p>
                            </div>
                            <h3>vision</h3>
                            <div class="vision">
                            <p> <?php echo htmlspecialchars($org['organization_vision']); ?></p>
                            </div>
                            <h3>goal</h3>
                            <div class="goal">
                            <p> <?php echo htmlspecialchars($org['organization_goal']); ?></p>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="orgs_details">
                    <div class="orgs_header">
                    <img src="<?php echo !empty($org['img_org']) ? './public/asset/uploads/' . $org['img_org'] : './public/asset/img/default.png'; ?>" alt="Organization Image">
                        <h2><?php echo htmlspecialchars($org['organization_name']); ?></h2>
                    </div>
                    <div class="event-list">
                        <div class="event-title">
                            <h2>event list</h2>
                           
                        </div>
                        <div class="list">
                                    <?php 
                                    $organization_name = htmlspecialchars($org['organization_name']); 
                                    $orgsData = new orgsData($conn , $organization_name);

                                    $orgsEvent = $orgsData->fetchEventRequests($conn , $organization_name); 

                                    // Check if events are available for the organization
                                    if ($orgsEvent) :
                                        foreach ($orgsEvent as $event) :
                                    ?>
                                            <div class="list-event">
                                                <div class="date">
                                                    <h2><?php echo date('d', strtotime($event['start_date'])); ?></h2> <!-- Display day -->
                                                    <p><?php echo date('M', strtotime($event['start_date'])); ?></p> <!-- Display month -->
                                                </div>
                                                <div class="event"><?php echo htmlspecialchars($event['event_name']); ?></div>
                                            </div>
                                    <?php
                                        endforeach;
                                    else:
                                    ?>
                                        <p>No events found for this organization.</p>
                                    <?php endif; ?>
                                </div>

                    </div>
                </div>

            </div>
      </div>
      
  </div>
 <script>
     const editProfile = document.querySelector('.editProfile');
    const orgsDetails = document.querySelector('.mvg');
    const profileDisplay = document.querySelector('.orgs_profileDisplay');

    editProfile.addEventListener('click', () => {
        if (orgsDetails) {
            orgsDetails.remove(); // Removes the .orgs_msg container
            profileDisplay.style.display = 'flex'; // Shows the new container
        }
    });
</script>