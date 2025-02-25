<?php 
session_start();

if (!isset($_SESSION['account_email']) || ($_SESSION['role'] !== 'orgs' && $_SESSION['role'] !== 'dept')) {
    header("Location: router.php?page=login");
    exit();
}

$organization_name = $_SESSION['organization_name'];

include './src/controllers/OrgsData.php';

$orgsData = new orgsData($conn , $organization_name);
$eventRequests = $orgsData->fetchEventRequests($conn , $organization_name);
$totals = $orgsData->getTotalStatusOrganization($conn , $organization_name);
?>

<?php include  './public/component/header.php' ?>
<div class="admin_container">
    <?php include './public/includes/sideBar-orgs.php' ?>
    <div class="orgs_main">
        <div class="orgs-event-extension">
            <div class="counter-management">
            <h2>Event Management</h2>
                <div class="managements">
                    <div class="manage">
                    <i class="fa-solid fa-calendar-week"></i>
                        <div class="manages">
                            <h2>All Event Requested</h2>
                            <p><?php echo htmlspecialchars($totals['all']); ?> </p>
                        </div>
                    </div>
                    <div class="manage">
                    <i class="fa-solid fa-check-to-slot"></i>
                        <div class="manages">
                            <h2>Approved Events</h2>
                            <p><?php echo htmlspecialchars($totals['Approved']); ?> </p>
                        </div>
                    </div>
                    <div class="manage">
                    <i class="fa-solid fa-filter-circle-xmark"></i>
                        <div class="manages">
                            <h2>Revised Events</h2>
                            <p><?php echo htmlspecialchars($totals['Revised']); ?> </p>
                        </div>
                    </div>
                </div>
            </div>
            <div class="event-management">
                <a href="router.php?page=addRequest">
                    <button><i class="fas fa-plus-circle"></i> Request Event</button>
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
                            $counter = 1; 
                            foreach ($eventRequests as $event): 
                            ?>
                                <tr>
                                    <td><?php echo $counter++; ?></td>
                                    <td><?php echo htmlspecialchars($event['event_name']); ?></td>
                                    <td><?php echo date('F j, Y', strtotime($event['start_date'])); ?></td>
                                    <td><?php echo date('h:i A', strtotime($event['start_time'])); ?></td>
                                    <td><?php echo htmlspecialchars($event['building_name'] . ' ' . $event['room_number']); ?></td>
                                    <td><?php echo htmlspecialchars($event['status']); ?></td>
                                    <td>
                                  <button onclick="location.href='router.php?page=viewRequest&id=<?php echo $event['event_id']; ?>'">
                                            View
                                        </button>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
                <div class="calendar-events">
                </div>
            </div>
        </div>
    </div>
</div>
