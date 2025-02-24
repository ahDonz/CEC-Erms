<?php
include './src/path/database.php';
include './src/controllers/OrgsData.php';
session_start();

// Check if the user is logged in and has the correct role
if (!isset($_SESSION['account_email']) || ($_SESSION['role'] !== 'admin' && $_SESSION['role'] !== 'super')) {
    header("Location: router.php?page=login");
    exit();
}

$orgDetails = new orgsDetails($conn);

function hasConflict($conn, $building_name, $room_number, $date_start, $time_start, $time_end) {
    try {
        $stmt = $conn->prepare("SELECT er.event_id, er.event_name, er.start_time, er.end_time
                                FROM event_request er
                                LEFT JOIN event_location el ON er.event_id = el.event_id
                                WHERE er.status = 'Approved' 
                                  AND el.building_name = ? 
                                  AND el.room_number = ? 
                                  AND er.start_date = ?
                                  AND (
                                      (er.start_time < ? AND er.end_time > ?)  -- New event starts before and ends after the existing event
                                      OR
                                      (er.start_time > ? AND er.start_time < ?)  -- New event starts during the existing event's time
                                      OR
                                      (er.end_time > ? AND er.end_time < ?)    -- New event ends during the existing event's time
                                  )");

        // Bind values
        $stmt->bindValue(1, $building_name);   // Building name
        $stmt->bindValue(2, $room_number);     // Room number
        $stmt->bindValue(3, $date_start);      // Start date
        $stmt->bindValue(4, $time_start);      // New event start time
        $stmt->bindValue(5, $time_end);        // New event end time
        $stmt->bindValue(6, $time_start);      // New event start time
        $stmt->bindValue(7, $time_end);        // New event end time
        $stmt->bindValue(8, $time_start);      // New event start time
        $stmt->bindValue(9, $time_end);        // New event end time

        $stmt->execute();

        // Return all conflicting events
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    } catch (Exception $e) {
        die('Error checking conflicts: ' . $e->getMessage());
    }
}



$eventDetails = [];
if (isset($_GET['event_id'])) {
    $eventId = $_GET['event_id'];
    $eventDetails = $orgDetails->fetchEventDetailsById($conn, $eventId);
}

$organizationName = isset($eventDetails['organization_name']) ? $eventDetails['organization_name'] : '';


$message = '';
$messageType = '';


if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action'])) {
    $event_id = $_POST['event_id'];
    $building_name = isset($_POST['building_name']) ? $_POST['building_name'] : '';
    $room_number = isset($_POST['room_number']) ? $_POST['room_number'] : '';
    $date_start = isset($_POST['date_start']) ? $_POST['date_start'] : '';
    $time_start = isset($_POST['time_start']) ? $_POST['time_start'] : '';
    $time_end = isset($_POST['end_time']) ? $_POST['end_time'] : '';
    $status = $_POST['action'];
    $comment = isset($_POST['comment']) ? $_POST['comment'] : ''; 

    try {
        if ($status === 'approve') {
            $conflicting_events = hasConflict($conn, $building_name, $room_number, $date_start, $time_start, $time_end);
            if (empty($conflicting_events)) {
                $stmt = $conn->prepare("UPDATE event_request SET status = 'Approved' WHERE event_id = ?");
                $stmt->bindValue(1, $event_id);
                $stmt->execute();
                $message = 'Event has been successfully approved!';
                $messageType = 'success';

                if ($organizationName === 'Some Organization') {
                    $notificationMessage = "Your event '{$eventDetails['event_name']}' has been approved.";
                    sendNotification($organizationName, $notificationMessage);
                }

                header("Location: router.php?page=adminManagement");
                exit();
            } else {
                $conflictMessage = 'Scheduling conflict detected with the following events: ';
                foreach ($conflicting_events as $conflict) {
                    $conflictMessage .= 'Event ID: ' . htmlspecialchars($conflict['event_id']) . ' (Event Name: ' . htmlspecialchars($conflict['event_name']) . '), ';
                }
                $conflictMessage = rtrim($conflictMessage, ', ');
                $message = $conflictMessage;
                $messageType = 'error';
            }
        } elseif ($status === 'revise') {
         
            $stmt = $conn->prepare("UPDATE event_request SET status = 'Revised', revision_comment = ? WHERE event_id = ?");
            $stmt->bindValue(1, $comment);
            $stmt->bindValue(2, $event_id);
            $stmt->execute();
            $message = 'Event status has been successfully revised with your comment.';
            if ($organizationName === 'Some Organization') {
                $notificationMessage = "Your event '{$eventDetails['event_name']}' has been revised: {$comment}.";

                sendNotification($organizationName, $notificationMessage);
            }

            $messageType = 'success';

            header("Location: router.php?page=adminManagement");
            exit();
        }
    } catch (Exception $e) {
        $message = 'Error updating event status: ' . $e->getMessage();
        $messageType = 'error';
    }
}

function sendNotification($organizationName, $notificationMessage) {
    echo "Sending notification to {$organizationName}: {$notificationMessage}";
}

?>
<?php if ($message): ?>
    <div id="alertMessage" class="alert <?php echo $messageType; ?>">
        <?php echo htmlspecialchars($message); ?>
    </div>
<?php endif; ?>


<?php include './public/component/header.php'; ?>
<div class="admin_container">
   <?php include './public/includes/sideBar-Admin.php'; ?>
    <div class="admin_main">
            <div class="admin-form-view">
            <div class="orgs-formRequest">
            <form action="" method="POST" enctype="multipart/form-data" onsubmit="return validateForm()">
                <div class="form-container">
                    <div class="logo-request">
                        <img src="./public/asset/img/logocec.JPG" alt="CEC Logo">
                    </div>
                    <h5>Event Form</h5>
                    <section>
                        <div class="form-col">
                            <label for="rationale">Rationale:</label>
                            <textarea name="rationale" readonly><?php echo htmlspecialchars($eventDetails['rationale']); ?></textarea>
                        </div>
                        <div class="form-col">
                            <label>Objectives:</label>
                            <textarea id="objectives" name="objectives" readonly><?php echo htmlspecialchars($eventDetails['objectives']); ?></textarea>
                        </div>
                        <h4>I. Event Details:</h4>
                        <label for="event_name">A. Event Name:</label>
                        <div class="form-col2">
                            <div class="form-row">
                            <input type="text" id="event_name" name="event_name" value="<?php echo htmlspecialchars($eventDetails['event_name']); ?>" readonly>
                            </div>
                            <div class="form-row">
                            <input type="text" id="organization_name" name="organization_name" value="<?php echo htmlspecialchars($eventDetails['organization_name']); ?>" readonly>
                            </div>
                        </div>

                        <h3>B. Proposed Date and Time:</h3>
                            <div class="form-col2">
                                <div class="form-row">
                                    <label for="start_date">Start Date:</label>
                                    <input type="date" id="start_date" name="date_start" value="<?php echo $eventDetails['start_date']; ?>" readonly>
                                </div>
                                <div class="form-row">
                                    <label for="end_date">End Date:</label>
                                    <input type="date" id="end_date" name="end_date" value="<?php echo $eventDetails['end_date']; ?>" readonly>
                                </div>
                            </div>
                            <div class="form-col2">
                                <div class="form-row">
                                    <label for="start_time">Start Time:</label>
                                    <input type="time" id="start_time" name="time_start" value="<?php echo $eventDetails['start_time']; ?>" readonly>
                                </div>
                                <div class="form-row">
                                    <label for="end_time">End Time:</label>
                                    <input type="time" id="end_time" name="end_time" value="<?php echo $eventDetails['end_time']; ?>" readonly>
                                </div>
                            </div>

                            <h3>C. Location/Venue</h3>
                            <div class="form-col2">
                                <div class="form-row">
                                    <label for="building">Building:</label>
                                    <input type="text" id="building" name="building_name" value="<?php echo htmlspecialchars($eventDetails['building_name']); ?>" readonly>
                                </div>
                                <div class="form-row">
                                    <label for="room">Room:</label>
                                    <input type="text" id="room" name="room_number" value="<?php echo htmlspecialchars($eventDetails['room_number']); ?>" readonly>
                                </div>
                            </div>

                        <div class="form-col">
                            <label for="event_description">D. Purpose/Description of the Event:</label>
                            <textarea id="event_description" name="event_description" rows="4" readonly><?php echo htmlspecialchars($eventDetails['event_description']); ?></textarea>
                        </div>
                        <div class="form-col">
                            <label for="expected_participants">E. Expected Number of Participants:</label>
                            <input type="number" id="expected_participants" name="expected_participants" value="<?php echo htmlspecialchars($eventDetails['expected_participants']); ?>" readonly>
                        </div>
                        <div class="form-col">
                            <label for="specific_location">F. Specific Room or Area (optional):</label>
                            <input type="text" id="specific_location" name="specific_location" value="<?php echo htmlspecialchars($eventDetails['specific_location']); ?>" readonly>
                        </div>
                    </section>

                    <section>
                    
                        
                        <!-- Display Agenda File -->
                        <div class="form-col">
                        <h4>II. Event Program and Activities:</h4>
                            <label for="agenda_file">A. Agenda or Schedule:</label>
                            <?php if (!empty($eventDetails['agenda_file'])): ?>
                                <p>Uploaded File: 
                                    <a href="public/asset/fileUploads/<?php echo htmlspecialchars($eventDetails['agenda_file']); ?>" target="_blank">
                                        View File
                                    </a>
                                </p>
                            <?php else: ?>
                                <p>No file uploaded</p>
                            <?php endif; ?>
                        </div>
                        
                        <!-- <div class="form-col">
                        <label for="event_picture">B. Picture of the Event:</label>
                            <?php if (!empty($eventDetails['event_picture'])): ?>
                                <p>Uploaded Image:</p>
                                <img src="public/asset/fileUploads/<?php echo htmlspecialchars($eventDetails['event_picture']); ?>" 
                                    alt="Event Picture" style="max-width: 200px; height: auto;">
                            <?php else: ?>
                                <p>No image uploaded</p>
                            <?php endif; ?>
                        </div> -->

                    </section>


                    <section>
                        <h4>III. Safety and Security:</h5>
                        <div class="form-col">
                            <div class="checkbox-group">
                                <div class="group">
                                    
                                    <div class="group-check">
                                        <input type="checkbox" id="cec_task_force" name="safety_check[]" value="CEC Task Force" 
                                        <?php echo strpos($eventDetails['safety_check'], 'CEC Task Force') !== false ? 'checked disabled' : 'disabled'; ?>>
                                    </div>
                                    <div class="group-name">
                                        <label for="cec_task_force">CEC Task Force</label>
                                    </div>
                                </div>
                                <div class="group">
                                    <div class="group-check">
                                        <input type="checkbox" id="ambulance" name="safety_check[]" value="AMBULANCE" 
                                        <?php echo strpos($eventDetails['safety_check'], 'AMBULANCE') !== false ? 'checked disabled' : 'disabled'; ?>>
                                    </div>
                                    <div class="group-name">
                                        <label for="ambulance">AMBULANCE</label>
                                    </div>
                                </div>
                                <div class="group">
                                    
                                    <div class="group-check">
                                        <input type="checkbox" id="others" name="safety_check[]" value="Others" disabled>
                                    </div>
                                    <div class="group-name">
                                        <label for="others">Others:</label>
                                    </div>
                                </div>


                            </div>
                        </div>
                    </section>

                    <section>
                        <h4>IV. Additional Comments or Attachments:</h4>
                        <div class="form-col">
                        <label for="additional_files">C. Additional Files:</label>
                        <?php if (!empty($eventDetails['additional_files'])): ?>
                            <ul>
                                <?php 
                                    $additional_files = json_decode($eventDetails['additional_files'], true); 
                                    if (is_array($additional_files)) {
                                        foreach ($additional_files as $file): ?>
                                            <li>
                                                <a href="public/asset/fileUploads/<?php echo htmlspecialchars($file); ?>" target="_blank">
                                                    <?php echo htmlspecialchars($file); ?>
                                                </a>
                                            </li>
                                        <?php endforeach; 
                                    } else {
                                        echo "<p>No additional files uploaded</p>";
                                    }
                                ?>
                            </ul>
                        <?php else: ?>
                            <p>No additional files uploaded</p>
                        <?php endif; ?>
                    </div>
                    </section>
                
            <?php
           if ($eventDetails['status'] === 'Pending' && $_SESSION['role'] === 'super') : ?>
                <form method="POST">
                    <input type="hidden" name="event_id" value="<?php echo htmlspecialchars($eventId); ?>">

                    <button type="submit" name="action" value="approve">Approve</button>
                    <button type="button" onclick="openModal()">Revise</button>
                    
                    <div id="commentModal" class="modal">
                        <div class="modal-content">
                            <h2>Leave a Comment</h2>
                            <textarea id="commentText" placeholder="Enter your comment..."></textarea>
                            <div class="btn">
                                <button type="submit" name="action" value="revise">Revise</button>
                                <button class="close" onclick="closeModal()">close</button>
                            </div>
                        </div>
                    </div>

                    <input type="hidden" name="comment" id="commentInput">
                </form>
                <?php endif; ?>
                </div>
                
            </form>
        </div>
        </div>
    </div>
  </div>
</div>





<script>
    function openModal() {
        document.getElementById('commentModal').style.display = "block";
    }

    function closeModal() {
        document.getElementById('commentModal').style.display = "none";
    }

    document.querySelector('form').onsubmit = function() {
        var commentText = document.getElementById('commentText').value;
        document.getElementById('commentInput').value = commentText;
    };
    window.onload = function() {
        var alertMessage = document.getElementById('alertMessage');
        if (alertMessage) {
            setTimeout(function() {
                alertMessage.style.display = 'none';  // Hide the alert after 3 seconds
            }, 3000);  // 3000 milliseconds = 3 seconds
        }
    }
</script>