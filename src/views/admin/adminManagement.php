<?php include './public/component/header.php';
include './src/controllers/OrgsData.php';

session_start();


// Check if the user is logged in and has the correct role
if (!isset($_SESSION['account_email']) || ($_SESSION['role'] !== 'orgs' && $_SESSION['role'] !== 'admin' && $_SESSION['role'] !== 'super')) {
    header("Location: router.php?page=login");
    exit();
}

$orgDetails = new orgsDetails($conn);
$totalEvents = $orgDetails->getTotalByStatus($conn);
$totalAccounts = $orgDetails->getTotalAccounts($conn);
$allEventManagementsTab = $orgDetails->fetchAllEvents($conn);
?>

<div class="admin_container">
  <?php include './public/includes/sideBar-Admin.php'; ?>
  <div class="admin_main">
    <div class="admin-extension-management">
      <div class="extension-header">
          <div class="header-title">
            <h2>management Event</h2>
          </div>
          <div class="header">
              <div class="header-counter">
              <i class="fa-brands fa-stack-overflow"></i>
                <div class="header-detail">
                <h2><strong> <?php echo $totalEvents['all']; ?></strong></h2>
                <p>all requested event</p>
                </div>
              </div>
              <div class="header-counter">
              <i class="fa-solid fa-layer-group"></i>
                <div class="header-detail">
                <h2><?php echo $totalAccounts; ?></h2>
                <p>Academic groups</p>
                </div>
              </div>

              <div class="header-counter">
              <i class="fa-solid fa-user-group"></i>
                <div class="header-detail">
                <h2><strong> <?php echo $totalEvents['complete']; ?></strong></h2>
                <p>complete event</p>
                </div>
              </div>
              <div class="header-counter">
              <i class="fa-solid fa-sitemap"></i>
                <div class="header-detail">
                <h2><strong><?php echo $totalEvents['pending']; ?></strong></>
                </h2>
                <p>pending event</p>
                </div>
              </div>
          </div>
        
          
      </div>
     
        <div class="extension-management">
            <div class="search-bar-container">
                <select class="status-filter">
                    <option value="all">All</option>
                    <option value="approved">Approved</option>
                    <option value="revised">Revised</option>
                    <option value="pending">Pending</option>
                </select>
                <input type="text" class="search-bar" placeholder="Search...">
                <button class="search-btn"><i class="fa-solid fa-magnifying-glass"></i></button>
            </div>

            <div class="tab-navigation">
                <button class="tab-button active" onclick="openTab(event, 'all')">All</button>
                <button class="tab-button" onclick="openTab(event, 'organization')">Organization</button>
                <button class="tab-button" onclick="openTab(event, 'department')">Department</button>
            </div>

            <!-- Tab Content for All -->
            <div id="all" class="tab-content active">
                <h3>All events</h3>
                <table class="event-table">
                    <thead>
                        <tr>
                            <th>Event Name</th>
                            <th>Organization Name</th>
                            <th>Time</th>
                            <th>Location</th>
                            <th>Status</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php

                        if ($allEventManagementsTab) {
                            foreach ($allEventManagementsTab as $event) {
                                ?>
                                <tr>
                                    <td><?php echo htmlspecialchars($event['event_name']); ?></td>
                                    <td><?php echo htmlspecialchars($event['organization_name']); ?></td>
                                    <td><?php echo htmlspecialchars($event['start_time']) . ' - ' . htmlspecialchars($event['end_time']); ?></td>
                                    <td><?php echo htmlspecialchars($event['specific_location']); ?></td>
                                    <td><?php echo htmlspecialchars($event['status']); ?></td>
                                    <td><button class="view-btn">View</button></td> <!-- View button -->
                                </tr>
                                <?php
                            }
                        } else {
                            echo "<tr><td colspan='6'>No events found.</td></tr>";
                        }
                        ?>
                    </tbody>
                </table>
            </div>

            <!-- Tab Content for Organization -->
            <div id="organization" class="tab-content">
                <h3>Organization event</h3>
                <table class="event-table">
                <thead>
                    <tr>
                        <th>Event Name</th>
                        <th>Organization Name</th>
                        <th>Time</th>
                        <th>Location</th>
                        <th>Status</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                        $roles = 'orgs';
                        $orgsEventTabs = $orgDetails->fetchAllEvents($conn , $roles);
                
                    if ($orgsEventTabs) {
                        foreach ($orgsEventTabs as $event) {
                            ?>
                            <tr>
                                <td><?php echo htmlspecialchars($event['event_name']); ?></td>
                                <td><?php echo htmlspecialchars($event['organization_name']); ?></td>
                                <td><?php echo htmlspecialchars($event['start_time']) . ' - ' . htmlspecialchars($event['end_time']); ?></td>
                                <td><?php echo htmlspecialchars($event['specific_location']); ?></td>
                                <td><?php echo htmlspecialchars($event['status']); ?></td>
                                <td><button class="view-btn">View</button></td> <!-- View button -->
                            </tr>
                            <?php
                        }
                    } else {
                        echo "<tr><td colspan='6'>No events found.</td></tr>";
                    }
                    ?>
                        </tbody>
                    </table>
            </div>

            <!-- Tab Content for Department -->
            <div id="department" class="tab-content">
                <h3>Department event</h3>
                <table class="event-table">
                <thead>
                    <tr>
                        <th>Event Name</th>
                        <th>Organization Name</th>
                        <th>Time</th>
                        <th>Location</th>
                        <th>Status</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                        $roles = 'dept';
                        $deptEventTabs = $orgDetails->fetchAllEvents($conn , $roles);
                
                    if ($deptEventTabs) {
                        foreach ($deptEventTabs as $event) {
                            ?>
                            <tr>
                                <td><?php echo htmlspecialchars($event['event_name']); ?></td>
                                <td><?php echo htmlspecialchars($event['organization_name']); ?></td>
                                <td><?php echo htmlspecialchars($event['start_time']) . ' - ' . htmlspecialchars($event['end_time']); ?></td>
                                <td><?php echo htmlspecialchars($event['specific_location']); ?></td>
                                <td><?php echo htmlspecialchars($event['status']); ?></td>
                                <td><button class="view-btn">View</button></td> <!-- View button -->
                            </tr>
                            <?php
                        }
                    } else {
                        echo "<tr><td colspan='6'>No events found.</td></tr>";
                    }
                    ?>
                        </tbody>
                    </table>
            </div>
    </div>

    </div>
  </div>
</div>

<script>
  function openTab(evt, tabName) {
    // Hide all tab contents
    const tabContents = document.querySelectorAll('.tab-content');
    tabContents.forEach(content => content.classList.remove('active'));

    // Remove the 'active' class from all tab buttons
    const tabButtons = document.querySelectorAll('.tab-button');
    tabButtons.forEach(button => button.classList.remove('active'));

    // Show the clicked tab content
    document.getElementById(tabName).classList.add('active');

    // Add 'active' class to the clicked tab button
    evt.currentTarget.classList.add('active');
  }
</script>
