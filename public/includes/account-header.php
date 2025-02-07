<?php
$orgsData = new orgsData($conn, $organization_name);  
$fetchDetails = $orgsData->fetchOrganizationDetails($conn , $organization_name);

$data = $orgsData->getOrganizationAndMembers(); 

$organization = $data['organization'];
$members = $data['members'];



?>
<div class="orgs-account">
                <div class="orgs">
                    <div class="orgs-img">
                    <img src="<?php echo !empty($fetchDetails['img_org']) ? './public/asset/uploads/' . $fetchDetails['img_org'] : './public/asset/img/default.png'; ?>" alt="Organization Image">
                    </div>
                    <div class="main-details">
                        <h2><?php echo htmlspecialchars($organization_name); ?></h2>
                        <p>Coordinator: <?php echo htmlspecialchars($fetchDetails['organization_coordinator']); ?></p>
                        <p><?php echo htmlspecialchars($fetchDetails['organization_details']); ?></p>
                    </div>
                </div>
                <div class="orgs-btn">
                    <button onclick="location.href='router.php?page=addMember'"><i class="fas fa-user-plus"></i> Add User</button>
                    <button onclick="location.href='router.php?page=UpdateAccount'"><i class="fas fa-user-edit"></i> Update Account</button>
                    <button onclick="location.href='router.php?page=addPosition'"><i class="fas fa-pencil-alt"></i> Edit Position </button>
                </div>
            </div>
