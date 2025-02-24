<?php
include './src/path/database.php';
include './src/controllers/OrgsData.php';

session_start();

if (!isset($_SESSION['account_email']) || ($_SESSION['role'] !== 'admin' && $_SESSION['role'] !== 'super')) {
    header("Location: router.php?page=login");
    exit();
}

$userRole = $_SESSION['role'];
$orgId = isset($_GET['id']) ? $_GET['id'] : null;

if ($orgId === null) {
    echo "Organization ID not provided.";
    exit();
}

$orgDetails = new orgsDetails($conn);
$org = $orgDetails->getAccountOrgDetailsById($conn, $orgId);

if (!$org) {
    echo "Organization details not found.";
    exit();
}

// Handle Profile Update
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $name = $_POST['organization_name'];
    $coordinator = $_POST['organization_coordinator'];
    $email = $_POST['organization_email'];
    $image = $_FILES['organization_image']['name'];

    // Handle Image Upload
    if (!empty($image)) {
        $targetDir = "./public/asset/uploads/";
        $targetFile = $targetDir . basename($_FILES["organization_image"]["name"]);
        move_uploaded_file($_FILES["organization_image"]["tmp_name"], $targetFile);
    } else {
        $image = $org['img_org']; // Keep existing image if no new upload
    }

    // Update orgs_user table
    $stmt1 = $conn->prepare("UPDATE orgs_user SET organization_name = ?, organization_coordinator = ?, organization_email = ?, img_org = ? WHERE id = ?");
    $stmt2 = $conn->prepare("UPDATE event_organization SET organization_name = ? WHERE organization_name = ?");

    $conn->beginTransaction();

    try {
        $stmt1->execute([$name, $coordinator, $email, $image, $orgId]);
        $stmt2->execute([$name, $org['organization_name']]); // Update event_organization with new name

        $conn->commit();
        header("Location: router.php?page=orgsDetails&id=$orgId");
        exit();
    } catch (Exception $e) {
        $conn->rollBack();
        echo "Error updating profile: " . $e->getMessage();
    }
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
                                <button class="editProfile">edit profile</button>
                            </div>

                        </div>
                    </div>
                    <div class="orgs_msg">
                    <div class="orgs_profileDisplay" style="display: none;" >
                      <div class="profile-img">
                    
                        </div>
                        <div class="edit-profiles">
                        <button class="orgsDetails">back</button>

                        <h2>Edit Organization Profile</h2>
                        <form action="" method="POST" enctype="multipart/form-data">
                            <input type="hidden" name="id" value="<?php echo $orgId; ?>">
                            <div class="form-col">
                                <label>Organization Name:</label>
                                <input type="text" name="organization_name" value="<?php echo htmlspecialchars($org['organization_name']); ?>" required>
                            </div>
                            <div class="form-col">
                                <label>Coordinator Name:</label>
                                <input type="text" name="organization_coordinator" value="<?php echo htmlspecialchars($org['organization_coordinator']); ?>" required>
                            </div>
                            <div class="form-col">
                                <label>Email:</label>
                                <input type="email" name="organization_email" value="<?php echo htmlspecialchars($org['organization_email']); ?>" required>
                            </div>
                            <div class="form-col">
                                <label>Image:</label>
                                <input type="file" name="organization_image">
                            </div>
                          <div class="form-button">
                          <button class="editButton" type="submit">Save Changes</button>
                          </div>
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
    <script src="./public/asset/js/function.js"></script>
