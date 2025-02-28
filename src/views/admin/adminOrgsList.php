<?php
include './src/path/database.php';
include './src/controllers/AccountHandler.php';
include './src/controllers/OrgsData.php';
session_start();

// Check if the user is logged in and has the correct role
if (!isset($_SESSION['account_email']) || ($_SESSION['role'] !== 'admin' && $_SESSION['role'] !== 'super')) {
    header("Location: router.php?page=login");
    exit();
}

// Get the user's role
$userRole = $_SESSION['role'];
$orgDetails = new orgsDetails($conn);
$getOrgs = $orgDetails->getAccountOrgDetails($conn);
$totalEvents = $orgDetails->getTotalByStatus($conn);


if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['organization_name'])) {
    $organization_name = $_POST['organization_name'];

    try {
        $query = "SELECT id FROM orgs_user WHERE organization_name = ?";
        $stmt = $conn->prepare($query);
        $stmt->execute([$organization_name]);
        $org = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($org) {
            $query = "SELECT * FROM orgs_member WHERE orgs_id = ?";
            $stmt = $conn->prepare($query);
            $stmt->execute([$org['id']]);  
            $members = $stmt->fetchAll(PDO::FETCH_ASSOC);

            if ($members) {
                echo json_encode($members); 
            } else {
                echo json_encode([]); // Return empty array if no members
            }
        } else {
            echo json_encode(['error' => 'Organization not found']);
        }
    } catch (PDOException $e) {
        // In case of an error, send an error response as JSON
        echo json_encode(['error' => 'Database query failed: ' . $e->getMessage()]);
    }
    exit;
}


?>

<?php include './public/component/header.php'?>
        <div class="admin_container">
            <?php include './public/includes/sideBar-Admin.php' ?>
            <div class="admin_main">
                <div class="admin-info">
                    <div class="info-graph">
                    <div class="graph-orgs">
                        <div class="graph-img">
                            <img id="org-img" src="./public/asset/img/defaultInc.png" alt="">

                            <?php include'./public/includes/modal/createOrgs.php' ?>
                            


                         

                        </div>
                        <div class="graph-details">
                            <h2 id="org-title">Organization Title</h2>
                            <p id="org-coordinator">Coordinator of Organization</p>
                            <p id="org-details">
                                Organization details will be displayed here.
                            </p>
                        </div>
                    </div>

                    <div class="graph-management-section">
                        <div class="management-header">
                            <!-- Optional: Add a title for your graph management section -->
                        </div>

                        <div class="unique-tab-container">
                            <button class="unique-tab-btn active" data-tab="members-tab">Members</button> <!-- New Tab -->
                            <!-- <?php if ($userRole !== 'orgs' && $userRole !== 'admin'): ?>
                                <button class="unique-tab-btn " data-tab="history-tab" id="history-tab-btn">History</button>
                            <?php endif; ?> -->
                        </div>

                        <div class="unique-tab-content">

                            <!-- Members Tab -->
                            <div id="members-tab" class="unique-tab-pane active ">
                                <table>
                                    <thead>
                                        <tr>
                                            <th>#</th>
                                            <th>Member Name</th>
                                            <th>Role</th>
                                            <th>Email</th>
                                            <th>Contact</th>
                                        </tr>
                                    </thead>
                                    <tbody id="members-list">
                                        <!-- Rows will be dynamically populated -->
                                    </tbody>
                                </table>
                            </div>
                            <?php if ($userRole !== 'orgs' && $userRole !== 'admin'): ?>
                                <!-- History Tab -->
                                <div id="history-tab" class="unique-tab-pane ">
                                    <table border="1">
                                        <thead>
                                            <tr>
                                                <th>#</th>
                                                <th>Event Name</th>
                                                <th>Building Name</th>
                                                <th>Location</th>
                                                <th>Status</th>
                                                <th>Action</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <tr>
                                                <td>1</td>
                                                <td>Annual General Assembly</td>
                                                <td>High School Building</td>
                                                <td>Room 101</td>
                                                <td>Upcoming</td>
                                                <td><button><i class="fas fa-eye"></i> View</button></td>
                                            </tr>
                                            <!-- Repeat other rows -->
                                        </tbody>
                                    </table>
                                </div>
                            <?php endif; ?>
                        </div>
                    </div>  
                 
                  
                    
                    </div>
                    <div class="info-orgs">
                        <div class="orgs-status">
                            <?php
                            if ($_SESSION['role'] !== 'super') {
                            ?>
                                <div class="status-orgs">
                                    <!-- Button to open the modal -->
                                    <button id="openModalBtncreateAccount">Add Department</button>
                                </div>
                            <?php
                            }
                            ?>
                            <div class="status-request">    
                            <h2><?php echo $totalEvents['all']; ?></h2>
                            <p> Organization </p>
                            </div>
                            <div class="status-request">    
                            <h2><?php echo $totalEvents['all']; ?></h2>
                            <p> Departments</p>
                            </div>

                        </div>
                        <div class="orgs-list">
                        <?php if (!empty($getOrgs)) : ?>
                            <?php foreach ($getOrgs as $org) : ?>
                                <?php 
                                if ($userRole === 'admin' && $org['role'] !== 'orgs') {
                                    continue;
                                }
                                ?>
                                <div class="list"
                                    orgsName-data="<?php echo htmlspecialchars($org['organization_name']); ?>"
                                    orgsCoodinator-data="<?php echo htmlspecialchars($org['organization_coordinator']); ?>"
                                    orgsDetals-data="<?php echo htmlspecialchars($org['organization_details']); ?>"
                                    orgsImg-data="<?php echo !empty($org['img_org']) ? './public/asset/uploads/' . $org['img_org'] : './public/asset/img/default.png'; ?>">
                                    <img src="<?php echo !empty($org['img_org']) ? './public/asset/uploads/' . $org['img_org'] : './public/asset/img/default.png'; ?>" alt="">
                                    <h3><?php echo htmlspecialchars($org['organization_name']); ?></h3>
                                    <button class="view-details" title="View Details" onclick="location.href = 'router.php?page=orgsDetails&id=<?php echo $org['org_record_id']; ?>';">
                                        <i class="fas fa-chevron-right"></i>
                                    </button>
                                </div>
                            <?php endforeach; ?>
                        <?php else : ?>
                            <p>No organizations found.</p>
                        <?php endif; ?>
                    </div>
                    </div>
                </div>
            </div>
        </div>  

        

        <script src="./public/asset/js/function.js"></script>