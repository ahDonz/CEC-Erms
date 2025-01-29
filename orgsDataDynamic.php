<?php
// Include database connection
include './src/path/database.php';

try {
    // Prepare SQL query to fetch organizations
    $query = "SELECT * FROM orgs_user";
    $stmt = $conn->prepare($query);
    $stmt->execute();

    // Fetch organizations into an array
    $organizations = $stmt->fetchAll(PDO::FETCH_ASSOC);

    // Check if organizations data is retrieved, otherwise initialize an empty array
    if (!$organizations) {
        $organizations = []; // Initialize as an empty array if no data is found
    }

} catch (PDOException $e) {
    echo "Error: " . $e->getMessage();
}
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['organization_name'])) {
    $organization_name = $_POST['organization_name'];

    try {
        // Fetch the org_id from the orgs_user table based on organization name
        $query = "SELECT id FROM orgs_user WHERE organization_name = ?";
        $stmt = $conn->prepare($query);
        $stmt->execute([$organization_name]);
        $org = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($org) {
            // Now, query the orgs_member table using the org_id
            $query = "SELECT * FROM orgs_member WHERE orgs_id = ?";
            $stmt = $conn->prepare($query);
            $stmt->execute([$org['id']]);  // Use the fetched org_id
            $members = $stmt->fetchAll(PDO::FETCH_ASSOC);

            // Check if members were found
            if ($members) {
                echo json_encode($members); // Return members as JSON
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

<?php include './public/component/header.php' ?>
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
                        <p id="org-details">Organization details will be displayed here.</p>
                    </div>
                </div>

                <div class="graph-management-section">
                    <div class="management-header"></div>

                    <div class="unique-tab-container">
                        <button class="unique-tab-btn active" data-tab="history-tab">History</button>
                        <button class="unique-tab-btn" data-tab="members-tab">Members</button>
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
                                </tbody>
                            </table>
                        </div>

                        <!-- Members Tab -->
                        <div id="members-tab" class="unique-tab-pane">
                            <table>
                                <thead>
                                    <tr>
                                        <th>#</th>
                                        <th>Organization</th>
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

                <?php if (count($organizations) > 0): ?>
                    <?php foreach ($organizations as $org): ?>
                        <div class="list" 
                            orgsName-data="<?php echo htmlspecialchars($org['organization_name']); ?>"
                            orgsCoodinator-data="<?php echo htmlspecialchars($org['organization_coordinator']); ?>"
                            orgsDetals-data="<?php echo htmlspecialchars($org['organization_details']); ?>"
                            orgsImg-data="<?php echo !empty($org['img_org']) ? './public/asset/uploads/' . $org['img_org'] : './public/asset/img/default.png'; ?>"
                        >
                            <img src="<?php echo !empty($org['img_org']) ? './public/asset/uploads/' . $org['img_org'] : './public/asset/img/default.png'; ?>" alt="">
                            <h3><?php echo htmlspecialchars($org['organization_name']); ?></h3>
                        </div>
                    <?php endforeach; ?>
                <?php else: ?>
                    <p>No organizations found.</p>
                <?php endif; ?>

            </div>
        </div>
    </div>
</div>

<script>
    // Tab switching functionality
    const tabs = document.querySelectorAll('.unique-tab-btn');
    tabs.forEach(tab => {
        tab.addEventListener('click', () => {
            const tabId = tab.getAttribute('data-tab');
            document.querySelectorAll('.unique-tab-btn').forEach(btn => btn.classList.remove('active'));
            document.querySelectorAll('.unique-tab-pane').forEach(pane => pane.classList.remove('active'));
            tab.classList.add('active');
            document.getElementById(tabId).classList.add('active');
        });
    });

    // JavaScript to handle organization click and update members table
    const orgsDisplay = document.querySelectorAll('.list');
    orgsDisplay.forEach(list => {
        list.addEventListener('click', function () {
            const orgsName = this.getAttribute('orgsName-data');
            const orgsCoordinator = this.getAttribute('orgsCoodinator-data');
            const orgsDetails = this.getAttribute('orgsDetals-data');
            const orgsImg = this.getAttribute('orgsImg-data');

            document.getElementById('org-img').setAttribute('src', orgsImg);
            document.getElementById('org-title').textContent = orgsName;
            document.getElementById('org-coordinator').textContent = 'Coordinator: ' + orgsCoordinator;
            document.getElementById('org-details').textContent = 'Details: ' + orgsDetails;

            // Fetch members for this organization using AJAX (fetch)
            fetch('router.php?page=orgsList', {
    method: 'POST',
    headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
    body: `organization_name=${encodeURIComponent(orgsName)}`
})
.then(response => response.json()) // Attempt to parse the response as JSON
.then(members => {
    if (members.error) {
        console.error('Error fetching members:', members.error);
    } else {
        const tbody = document.querySelector('#members-list');
        tbody.innerHTML = ''; // Clear existing rows

        members.forEach((member, index) => {
            const row = document.createElement('tr');
            row.innerHTML = `
                <td>${index + 1}</td>
                <td>${member.organization_name}</td>
                <td>${member.name}</td>
                <td>${member.position}</td>
                <td>${member.email}</td>
                <td>${member.phone_number}</td>
            `;
            tbody.appendChild(row);
        });
    }
})
.catch(error => console.error('Error fetching members:', error));

        });
    });
</script>
