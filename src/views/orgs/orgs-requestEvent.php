<?php 


session_start();

if (!isset($_SESSION['account_email']) || $_SESSION['role'] !== 'orgs') {
    header("Location: router.php?page=login");
    exit();
}

$organization_name = $_SESSION['organization_name'];


include './src/controllers/OrgsData.php';

$orgsData = new orgsData($conn , $organization_name);
$eventRequests = $orgsData->fetchEventRequests($conn , $organization_name);
?>


<?php include  './public/component/header.php'?>
  <div class="admin_container">
     <?php  include './public/includes/sideBar-orgs.php' ?>
    <div class="orgs_main">
            <div class="orgs-event-extension">
                <div class="event-management">
                    <h2> event manangement</h2>
                    <a href="router.php?page=addRequest">
                        <button><i class="fas fa-plus-circle"></i> request event</button>
                    </a>
                </div>
                <div class="request-table">
                    <div class="event-table">
                    <table border="1" cellpadding="10" cellspacing="0">
                            <thead>
                                <tr>
                                    <th>ID</th>
                                    <th>Event Name</th>
                                    <th>Date Start</th>
                                    <th>Time Start</th>
                                    <th>Venue</th>
                                    <th>Status</th>
                                    <th>Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php 
                                $counter = 1; // Initialize a counter variable
                                foreach ($eventRequests as $event): 
                                ?>
                                    <tr>
                                        <td><?php echo $counter++; ?></td> <!-- Display the counter and increment it -->
                                        <td><?php echo $event['event_name']; ?></td>
                                        <td><?php echo date('F j, Y', strtotime($event['start_date'])); ?></td>
                                        <td><?php echo date('h:i A', strtotime($event['start_time'])); ?></td>
                                        <td><?php echo $event['building_name'] . ' ' . $event['room_number'] . ' ' ; ?></td>
                                        <td><?php echo $event['status']; ?></td>
                                        <td><button>View</button></td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>

                    </div>
                </div>

            </div>
      </div>
      
  </div>    