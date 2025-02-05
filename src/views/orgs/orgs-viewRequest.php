<?php
session_start();

if (!isset($_SESSION['account_email']) || ($_SESSION['role'] !== 'orgs' && $_SESSION['role'] !== 'dept')) {
  header("Location: router.php?page=login");
  exit();
}

$organization_name = $_SESSION['organization_name'];

include './src/controllers/OrgsData.php';

$orgsData = new orgsData($conn, $organization_name);
$eventRequests = $orgsData->fetchEventRequests($conn, $organization_name);

// Get the event ID from the URL
$event_id = isset($_GET['id']) ? $_GET['id'] : null;
$selectedEvent = null;

// Find the event details by matching event_id
foreach ($eventRequests as $event) {
    if ($event['event_id'] == $event_id) {
        $selectedEvent = $event;
        break;
    }
}

if (!$selectedEvent) {
    echo "<p style='color: red;'>Invalid Event ID or Event Not Found.</p>";
    exit();
}

?>

<?php include './public/component/header.php'; ?>

<div class="admin_container">
    <?php include './public/includes/sideBar-orgs.php'; ?>
    <div class="orgs_main">
        <div class="event-details-container">
          <h2>event details</h2>
            <div class="form-details-views">
                <div class="form-col">
                  <div class="form-row">
                  <label>Event Name:</label>
                <input type="text" value="<?php echo htmlspecialchars($selectedEvent['event_name']); ?>" readonly>
                  </div>
                  <div class="form-row">
                  <label>Event Name:</label>
                <input type="text" value="<?php echo htmlspecialchars($selectedEvent['status']); ?>" readonly>
                  </div>
                </div>
                <div class="form-col">
                  <div class="form-row">
                  <label>Start Date:</label>
                  <input type="text" value="<?php echo date('F j, Y', strtotime($selectedEvent['start_date'])); ?>" readonly>
                  </div>
                  <div class="form-row">

                  <label>End Date:</label>
                  <input type="text" value="<?php echo date('F j, Y', strtotime($selectedEvent['end_date'])); ?>" readonly>
                    </div>
                  </div>
                  
                  <div class="form-col">
                  <div class="form-row">
                  <label>Start Time:</label>
                <input type="text" value="<?php echo date('h:i A', strtotime($selectedEvent['start_time'])); ?>" readonly>
                  </div>
                  <div class="form-row">

                  <label>End Time:</label>
                  <input type="text" value="<?php echo date('h:i A', strtotime($selectedEvent['end_time'])); ?>" readonly>
                    </div>
                  </div>

                  <div class="form-col">
                    <div class="form-row">
                        <label>Building Name:</label>
                        <input type="text" value="<?php echo htmlspecialchars($selectedEvent['building_name']); ?>" readonly>
                    </div>
                    <div class="form-row">
                        <label>Room Number:</label>
                        <input type="text" value="<?php echo htmlspecialchars($selectedEvent['room_number']); ?>" readonly>
                    </div>
                 
                </div>
                <div class="form-col">
                          <div class="form-row2">
                        <label>Event Description:</label>
                        <textarea readonly><?php echo htmlspecialchars($selectedEvent['event_description']); ?></textarea>
                          </div>
                      
         
                        </div>
                  </div>

                  <div class="form-col">
                    <div class="form-row">
                    <label>Agenda File:</label>
                <a href="<?php echo htmlspecialchars($selectedEvent['agenda_file']); ?>" target="_blank">View File</a>

                    </div>
                    <div class="form-row">
                    <label>Additional Files:</label>
                <a href="<?php echo htmlspecialchars($selectedEvent['additional_files']); ?>" target="_blank">View File</a>
         
                    </div>
                  </div>
                  <div class="form-row">
                        <label>Specific Location:</label>
                        <input type="text" value="<?php echo htmlspecialchars($selectedEvent['specific_location']); ?>" readonly>
                    </div>
            </div>
           

        </div>
    </div>
</div>
