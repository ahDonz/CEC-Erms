<?php include './public/component/header.php';
session_start();

// Check if the user is logged in and has the correct role
if (!isset($_SESSION['account_email']) || ($_SESSION['role'] !== 'orgs' && $_SESSION['role'] !== 'admin' && $_SESSION['role'] !== 'super')) {
    header("Location: router.php?page=login");
    exit();
}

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
                <h2>21</h2>
                <p>all requested event</p>
                </div>
              </div>
              <div class="header-counter">
              <i class="fa-solid fa-layer-group"></i>
                <div class="header-detail">
                <h2>21</h2>
                <p>Academic groups</p>
                </div>
              </div>

              <div class="header-counter">
              <i class="fa-solid fa-user-group"></i>
                <div class="header-detail">
                <h2>21</h2>
                <p>complete event</p>
                </div>
              </div>
              <div class="header-counter">
              <i class="fa-solid fa-sitemap"></i>
                <div class="header-detail">
                <h2>21</h2>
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

        <!-- Tab Content -->
        <div id="all" class="tab-content active">
          <h3>All event</h3>
          <table class="event-table">
            <thead>
              <tr>
                <th>Event Name</th>
                <th>Organization Name</th>
                <th>Time</th>
                <th>Location</th>
                <th>Status</th>
                <th>Roles</th> <!-- New Roles column -->
              </tr>
            </thead>
            <tbody>
              <tr>
                <td>Annual General Meeting</td>
                <td>Organization A</td>
                <td>10:00 AM</td>
                <td>Location A</td>
                <td>Upcoming</td>
                <td>Org</td> <!-- Org role -->
              </tr>
              <tr>
                <td>Team Building</td>
                <td>Organization B</td>
                <td>2:00 PM</td>
                <td>Location B</td>
                <td>Completed</td>
                <td>Org</td> <!-- Org role -->
              </tr>
              <tr>
                <td>Community Outreach</td>
                <td>Organization C</td>
                <td>9:00 AM</td>
                <td>Location C</td>
                <td>Upcoming</td>
                <td>Org</td> <!-- Org role -->
              </tr>
              <tr>
                <td>Workshop on Coding</td>
                <td>Organization D</td>
                <td>11:00 AM</td>
                <td>Location D</td>
                <td>Completed</td>
                <td>Org</td> <!-- Org role -->
              </tr>
              <tr>
                <td>Leadership Summit</td>
                <td>Organization E</td>
                <td>1:00 PM</td>
                <td>Location E</td>
                <td>Upcoming</td>
                <td>Org</td> <!-- Org role -->
              </tr>
            </tbody>
          </table>
        </div>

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
                <th>Roles</th> <!-- New Roles column -->
              </tr>
            </thead>
            <tbody>
              <tr>
                <td>Annual General Meeting</td>
                <td>Organization A</td>
                <td>10:00 AM</td>
                <td>Location A</td>
                <td>Upcoming</td>
                <td>Org</td> <!-- Org role -->
              </tr>
              <tr>
                <td>Community Outreach</td>
                <td>Organization C</td>
                <td>9:00 AM</td>
                <td>Location C</td>
                <td>Upcoming</td>
                <td>Org</td> <!-- Org role -->
              </tr>
              <tr>
                <td>Workshop on Coding</td>
                <td>Organization D</td>
                <td>11:00 AM</td>
                <td>Location D</td>
                <td>Completed</td>
                <td>Org</td> <!-- Org role -->
              </tr>
              <tr>
                <td>Leadership Summit</td>
                <td>Organization E</td>
                <td>1:00 PM</td>
                <td>Location E</td>
                <td>Upcoming</td>
                <td>Org</td> <!-- Org role -->
              </tr>
              <tr>
                <td>Team Building</td>
                <td>Organization B</td>
                <td>2:00 PM</td>
                <td>Location B</td>
                <td>Completed</td>
                <td>Org</td> <!-- Org role -->
              </tr>
            </tbody>
          </table>
        </div>

        <div id="department" class="tab-content">
          <h3>Department event</h3>
          <table class="event-table">
            <thead>
              <tr>
                <th>Event Name</th>
                <th>Department Name</th>
                <th>Time</th>
                <th>Location</th>
                <th>Status</th>
                <th>Roles</th> <!-- New Roles column -->
              </tr>
            </thead>
            <tbody>
              <tr>
                <td>Marketing Seminar</td>
                <td>Department A</td>
                <td>9:30 AM</td>
                <td>Room 101</td>
                <td>Upcoming</td>
                <td>Dept</td> <!-- Dept role -->
              </tr>
              <tr>
                <td>HR Conference</td>
                <td>Department B</td>
                <td>3:00 PM</td>
                <td>Room 102</td>
                <td>Completed</td>
                <td>Dept</td> <!-- Dept role -->
              </tr>
              <tr>
                <td>Finance Workshop</td>
                <td>Department C</td>
                <td>10:30 AM</td>
                <td>Room 103</td>
                <td>Upcoming</td>
                <td>Dept</td> <!-- Dept role -->
              </tr>
              <tr>
                <td>Data Science Bootcamp</td>
                <td>Department D</td>
                <td>12:00 PM</td>
                <td>Room 104</td>
                <td>Completed</td>
                <td>Dept</td> <!-- Dept role -->
              </tr>
              <tr>
                <td>Leadership Training</td>
                <td>Department E</td>
                <td>2:30 PM</td>
                <td>Room 105</td>
                <td>Upcoming</td>
                <td>Dept</td> <!-- Dept role -->
              </tr>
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
