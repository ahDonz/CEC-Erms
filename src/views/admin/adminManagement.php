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
<?php

if (isset($_SESSION['message'])) {
    $message = $_SESSION['message'];
    $messageType = $_SESSION['message_type'];

    unset($_SESSION['message']);
    unset($_SESSION['message_type']);
}
?>

<?php if (isset($message)): ?>
    <div class="alert <?php echo $messageType; ?>">
        <?php echo $message; ?>
    </div>
<?php endif; ?>

 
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
            <!-- <div class="search-bar-container">
                <select class="status-filter">
                    <option value="all">All</option>
                    <option value="approved">Approved</option>
                    <option value="revised">Revised</option>
                    <option value="pending">Pending</option>
                </select>
                <input type="text" class="search-bar" placeholder="Search...">
                <button class="search-btn"><i class="fa-solid fa-magnifying-glass"></i></button>
            </div> -->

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
                        <th>ID</th>
                        <th>Event Name</th>
                        <th>Organization Name</th>
                        <th>Time</th>
                        <th>Date</th>
                        <th>Location</th>
                        <th>Role</th>
                        <th>Status</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    if ($allEventManagementsTab) {
                        $id = 1; // Start ID from 1
                        foreach ($allEventManagementsTab as $event) {
                            if (strtolower($event['status']) !== 'pending') {
                                continue; // Skip events that are not "Pending"
                            }
                            ?>
                            <tr>
                                <td><?php echo $id++; ?></td> <!-- Incrementing ID -->
                                <td><?php echo htmlspecialchars($event['event_name']); ?></td>
                                <td><?php echo htmlspecialchars($event['organization_name']); ?></td>
                                <td>
                                    <?php 
                                        echo date('g:ia', strtotime($event['start_time'])) . ' to ' . date('g:ia', strtotime($event['end_time'])); 
                                    ?>
                                </td>
                                <td>
                                    <?php 
                                        echo date('M j, Y', strtotime($event['start_date'])) . '<br>  ' . date('M j, Y', strtotime($event['end_date'])); 
                                    ?>
                                </td>
                                <td>
                                    <?php echo htmlspecialchars($event['building_name']) . ' - ' . htmlspecialchars($event['room_number']); ?>
                                </td>
                                <td><?php echo htmlspecialchars($event['role']); ?></td>
                                <td><?php echo htmlspecialchars($event['status']); ?></td>
                                <td>
                                    <button class="view-btn" onclick="location.href='router.php?page=EventManagement&event_id=<?php echo htmlspecialchars($event['event_id']); ?>'">
                                        View
                                    </button>
                                </td>
                            </tr>
                            <?php
                        }
                    } else {
                        echo "<tr><td colspan='8'>No events found.</td></tr>";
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
                        <th>ID</th>
                        <th>Event Name</th>
                        <th>Organization Name</th>
                        <th>Time</th>
                        <th>Date</th>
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
                        $id = 1; // Start ID from 1

                        foreach ($orgsEventTabs as $event) {
                            if (strtolower($event['status']) !== 'pending') {
                                continue; // Skip events that are not "Pending"
                            }
                            ?>
                          <tr>
                                <td><?php echo $id++; ?></td> <!-- Incrementing ID -->
                                <td><?php echo htmlspecialchars($event['event_name']); ?></td>
                                <td><?php echo htmlspecialchars($event['organization_name']); ?></td>
                                <td>
                                    <?php 
                                        echo date('g:ia', strtotime($event['start_time'])) . ' to ' . date('g:ia', strtotime($event['end_time'])); 
                                    ?>
                                </td>
                                <td>
                                    <?php 
                                        echo date('M j, Y', strtotime($event['start_date'])) . '<br>  ' . date('M j, Y', strtotime($event['end_date'])); 
                                    ?>
                                </td>
                                <td><?php echo htmlspecialchars($event['building_name']) . ' - ' . htmlspecialchars($event['room_number']); ?></td>
                                <td><?php echo htmlspecialchars($event['status']); ?></td>
                                <td>
                                <button class="view-btn" onclick="location.href='router.php?page=EventManagement&event_id=<?php echo htmlspecialchars($event['event_id']); ?>'">
                                    View
                                </button>

                                </td>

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
                        <th>ID</th>
                        <th>Event Name</th>
                        <th>Organization Name</th>
                        <th>Time</th>
                        <th>Date</th>
                        <th>Location</th>
                        <th>Status</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                        $roles = 'dept';
                        $orgsEventTabs = $orgDetails->fetchAllEvents($conn , $roles);
                
                    if ($orgsEventTabs) {
                        $id = 1; // Start ID from 1

                        foreach ($orgsEventTabs as $event) {
                            ?>
                          <tr>
                                <td><?php echo $id++; ?></td> <!-- Incrementing ID -->
                                <td><?php echo htmlspecialchars($event['event_name']); ?></td>
                                <td><?php echo htmlspecialchars($event['organization_name']); ?></td>
                                <td>
                                    <?php 
                                        echo date('g:ia', strtotime($event['start_time'])) . ' to ' . date('g:ia', strtotime($event['end_time'])); 
                                    ?>
                                </td>
                                <td>
                                    <?php 
                                        echo date('M j, Y', strtotime($event['start_date'])) . '<br>  ' . date('M j, Y', strtotime($event['end_date'])); 
                                    ?>
                                </td>
                                <td><?php echo htmlspecialchars($event['building_name']) . ' - ' . htmlspecialchars($event['room_number']); ?></td>
                                <td><?php echo htmlspecialchars($event['status']); ?></td>
                                <td>
                                <button class="view-btn" onclick="location.href='router.php?page=EventManagement&event_id=<?php echo htmlspecialchars($event['event_id']); ?>'">
                                    View
                                </button>

                                </td>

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
