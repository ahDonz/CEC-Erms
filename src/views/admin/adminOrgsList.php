<?php
    include './path/database.php';
    $query = "SELECT * FROM orgs_user";
    $stmt = $conn->prepare($query);
    $stmt->execute();
    
    $organizations = $stmt->fetchAll(PDO::FETCH_ASSOC);
    ?>
<style>
    .unique-tab-container {
        margin-top: 20px;
    }

    .unique-tab-btn {
        padding: 10px 20px;
        cursor: pointer;
        font-weight: bold;
        background-color: #f1f1f1;
        border: 1px solid #ccc;
        margin-right: 5px;
    }

    .unique-tab-btn.active {
        background-color: #007bff;
        color: white;
    }

    .unique-tab-content {
        padding: 20px;
        margin-top: 20px;
        border: 1px solid #ccc;
        border-top: none;
    }

    .unique-tab-pane {
        display: none;
    }

    .unique-tab-pane.active {
        display: block;
    }

    table {
        width: 100%;
        border-collapse: collapse;
    }

    th, td {
        padding: 10px;
        text-align: left;
    }

    th {
        background-color:#007bff;
        color: white;
        
    }

    button {
        padding: 5px 10px;
        cursor: pointer;
    }
</style>

    
    <?php include './public/component/header.php'?>
        <div class="admin_container">
            <?php include './public/includes/sideBar-Admin.php' ?>
            <div class="admin_main">
                <div class="admin-info">
                    <div class="info-graph">
                    <div class="graph-orgs">
                        <div class="graph-img">
                            <img id="org-img" src="./public/asset/img/default.png" alt="">


                            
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
                            <button class="unique-tab-btn active" data-tab="history-tab">History</button>
                            <button class="unique-tab-btn" data-tab="members-tab">Members</button> <!-- New Tab -->
                        </div>

                        <div class="unique-tab-content">
                            <!-- History Tab -->
                            <div id="history-tab" class="unique-tab-pane active">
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

                            <!-- Details Tab -->
                           
                            <!-- Members Tab -->
                            <div id="members-tab" class="unique-tab-pane">
                                <table border="1">
                                    <thead>
                                        <tr>
                                            <th>#</th>
                                            <th>Member Name</th>
                                            <th>Role</th>
                                            <th>Email</th>
                                            <th>Contact</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <tr>
                                            <td>1</td>
                                            <td>John Doe</td>
                                            <td>President</td>
                                            <td>john.doe@example.com</td>
                                            <td>123-456-7890</td>
                                        </tr>
                                        <tr>
                                            <td>2</td>
                                            <td>Jane Smith</td>
                                            <td>Secretary</td>
                                            <td>jane.smith@example.com</td>
                                            <td>987-654-3210</td>
                                        </tr>
                                        <!-- Add more rows as needed -->
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>  


                    </div>
                    <div class="info-orgs">
                        <div class="orgs-status">
                            <div class="status-orgs">
                                <h2>15</h2>
                                <p>incoming event</p>   
                        
                            </div>
                            <div class="status-request">    
                            <h2>15</h2>
                            <p>total request event</p>
                            </div>

                        </div>
                        <div class="orgs-list">
                        <?php foreach ($organizations as $org): ?>
                            <div class="list" 
                                orgsName-data="<?php echo htmlspecialchars($org['organization_name']); ?>"
                                orgsCoodinator-data="<?php echo htmlspecialchars($org['organization_coordinator']); ?>"
                                orgsDetals-data="<?php echo htmlspecialchars($org['organization_details']); ?>"
                                orgsMission-data="<?php echo htmlspecialchars($org['organization_mission']); ?>"
                                orgsVision-data="<?php echo htmlspecialchars($org['organization_vision']); ?>"
                                orgsGoal-data="<?php echo htmlspecialchars($org['organization_goal']); ?>"
                                orgsImg-data="<?php echo !empty($org['img_org']) ? './public/asset/img/orgsImg/' . $org['img_org'] : './public/asset/img/default.png'; ?>">
                                <img src="<?php echo !empty($org['img_org']) ? './public/asset/img/orgsImg/' . $org['img_org'] : './public/asset/img/default.png'; ?>" alt="">
                                <h3><?php echo htmlspecialchars($org['organization_name']); ?></h3>
                                <button class="view-details" title="View Details" onclick="location.href = 'router.php?page=orgsDetails';">
                                            <i class="fas fa-chevron-right"></i>
                                        </button>

                            </div>
                        <?php endforeach; ?>
                    </div>


                    </div>
                </div>
            </div>
        </div>  

    

 <script src="./public/asset/js/function.js"></script>
        
<script>
     const tabs = document.querySelectorAll('.unique-tab-btn');
    tabs.forEach(tab => {
        tab.addEventListener('click', () => {
            const tabId = tab.getAttribute('data-tab');
            
            // Remove active class from all tabs and panes
            document.querySelectorAll('.unique-tab-btn').forEach(btn => btn.classList.remove('active'));
            document.querySelectorAll('.unique-tab-pane').forEach(pane => pane.classList.remove('active'));
            
            // Add active class to the clicked tab and its content
            tab.classList.add('active');
            document.getElementById(tabId).classList.add('active');
        });
    });
</script>