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

// Function to check for scheduling conflicts including room number
function hasConflict($conn, $building_name, $room_number, $date_start, $time_start, $time_end) {
    try {
        $stmt = $conn->prepare("SELECT er.event_id, er.event_name, er.start_time, er.end_time
                                FROM event_request er
                                LEFT JOIN event_location el ON er.event_id = el.event_id
                                WHERE er.status = 'Approved' 
                                  AND el.building_name = ? 
                                  AND el.room_number = ? 
                                  AND er.start_date = ?");
        $stmt->bindValue(1, $building_name);
        $stmt->bindValue(2, $room_number);
        $stmt->bindValue(3, $date_start);
        $stmt->execute();
        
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

// Fetch the organization name
$organizationName = isset($eventDetails['organization_name']) ? $eventDetails['organization_name'] : '';

// Initialize message variables
$message = '';
$messageType = '';

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action'])) {
    $event_id = $_POST['event_id'];
    $building_name = isset($_POST['building_name']) ? $_POST['building_name'] : '';
    $room_number = isset($_POST['room_number']) ? $_POST['room_number'] : '';
    $date_start = isset($_POST['date_start']) ? $_POST['date_start'] : '';
    $time_start = isset($_POST['time_start']) ? $_POST['time_start'] : '';
    $time_end = isset($_POST['end_time']) ? $_POST['end_time'] : '';
    $status = $_POST['action'];
    $comment = isset($_POST['comment']) ? $_POST['comment'] : ''; // Capture the comment

    try {
        if ($status === 'approve') {
            $conflicting_events = hasConflict($conn, $building_name, $room_number, $date_start, $time_start, $time_end);
            if (empty($conflicting_events)) {
                $stmt = $conn->prepare("UPDATE event_request SET status = 'Approved' WHERE event_id = ?");
                $stmt->bindValue(1, $event_id);
                $stmt->execute();
                $message = 'Event has been successfully approved!';
                $messageType = 'success';

                // Send a notification if the organization name matches a condition
                if ($organizationName === 'Some Organization') {
                    // Example: Send a notification (e.g., email or message)
                    $notificationMessage = "Your event '{$eventDetails['event_name']}' has been approved.";
                    // You can call a function to send this notification here (e.g., sendEmailNotification())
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
                // Example: Send a notification (e.g., email or message)
                $notificationMessage = "Your event '{$eventDetails['event_name']}' has been revised: {$comment}.";

                // You can call a function to send this notification here (e.g., sendEmailNotification())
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

// Function to send notification (email or message)
function sendNotification($organizationName, $notificationMessage) {
    // Example: Email notification or other notification logic
    echo "Sending notification to {$organizationName}: {$notificationMessage}";
    // You can use a mail function or any other notification system you have in place
}
?>



<?php include './public/component/header.php'; ?>
<div class="admin_container">
   <?php include './public/includes/sideBar-Admin.php'; ?>
  <div class="admin_main">
      <div class="form-Eventmanagement">
      
        <section>
            <h2>I. Event Details:</h2>
            <div class="form-col">
                <label for="event_name">A. Event Name:</label>
                <input type="text" id="event_name" name="event_name" value="<?php echo htmlspecialchars($eventDetails['event_name']); ?>" required>
            </div>
            <div class="form-col">
                <label for="organization_name">B. Organization Name:</label>
                <input type="text" id="organization_name" name="organization_name" value="<?php echo htmlspecialchars($eventDetails['organization_name']); ?>" required>
            </div>

            <div class="form-col">
                <label for="proposed_date_time">C. Proposed Date and Time:</label>
                <div class="form-row">
                    <div class="form-col">
                        <label for="start_date">Start Date:</label>
                        <input type="date" id="start_date" name="start_date" value="<?php echo htmlspecialchars($eventDetails['start_date']); ?>" required>
                    </div>
                    <div class="form-col">
                        <label for="end_date">End Date:</label>
                        <input type="date" id="end_date" name="end_date" value="<?php echo htmlspecialchars($eventDetails['end_date']); ?>" required>
                    </div>
                </div>

                <div class="form-row">
                    <div class="form-col">
                        <label for="start_time">Start Time:</label>
                        <input type="time" id="start_time" name="start_time" value="<?php echo htmlspecialchars($eventDetails['start_time']); ?>" required>
                    </div>

                    <div class="form-col">
                        <label for="end_time">End Time:</label>
                        <input type="time" id="end_time" name="end_time" value="<?php echo htmlspecialchars($eventDetails['end_time']); ?>" required>
                    </div>
                </div>
            </div>

            <div class="form-row">
                <div class="form-col">
                    <label for="building">D. Select Building:</label>
                    <input type="text" id="building" name="building" value="<?php echo htmlspecialchars($eventDetails['building_name']); ?>" required>
                </div>

                <div class="form-col">
                    <label for="room">E. Select Room:</label>
                    <input type="text" id="room" name="room" value="<?php echo htmlspecialchars($eventDetails['room_number']); ?>" required>
                </div>
            </div>

            <div class="form-col">
                <label for="specific_location">F. Specific Location (optional):</label>
                <input type="text" id="specific_location" name="specific_location" value="<?php echo htmlspecialchars($eventDetails['specific_location']); ?>">
            </div>

            <div class="form-col">
                <label for="event_description">G. Event Description:</label>
                <textarea id="event_description" name="event_description" rows="4" required><?php echo htmlspecialchars($eventDetails['event_description']); ?></textarea>
            </div>

            <div class="form-col">
                <label for="expected_participants">H. Expected Participants:</label>
                <input type="text" id="expected_participants" name="expected_participants" value="<?php echo htmlspecialchars($eventDetails['expected_participants']); ?>" required>
            </div>
        </section>

        <!-- Event Program Section -->
        <section>
            <h2>II. Event Program and Activities:</h2>
            <div class="form-col">
                <label for="agenda_file">A. Agenda File (Optional):</label>
                <input type="file" id="agenda_file" name="agenda_file">
            </div>
        </section>

        <!-- Safety and Security Section -->
        <section>
            <h2>III. Safety and Security:</h2>
            <div class="form-col">
                <label>Check the applicable safety measures:</label>
                <div class="checkbox-group">
                    <input type="checkbox" id="cec_task_force" name="safety_check[]" value="CEC Task Force" <?php echo in_array('CEC Task Force', explode(',', $eventDetails['safety_check'])) ? 'checked' : ''; ?>>
                    <label for="cec_task_force">CEC Task Force</label>
                    
                    <input type="checkbox" id="ambulance" name="safety_check[]" value="AMBULANCE" <?php echo in_array('AMBULANCE', explode(',', $eventDetails['safety_check'])) ? 'checked' : ''; ?>>
                    <label for="ambulance">AMBULANCE</label>
                </div>
            </div>
        </section>

        <section>
            <h2>IV. Additional Comments or Attachments:</h2>
            <div class="form-col">
                <label for="additional-files">Attach additional files:</label>
                <input type="file" id="additional-files" name="additional-files">
            </div>
        </section>

        <form method="POST">
            <input type="hidden" name="event_id" value="<?php echo htmlspecialchars($eventId); ?>">
            <button type="submit" name="action" value="approve">Approve</button>
            <button type="button" onclick="openModal()">Revise</button>

            <div id="commentModal" class="modal">
                <div class="modal-content">
                    <span class="close" onclick="closeModal()">&times;</span>
                    <h2>Leave a Comment</h2>
                    <textarea id="commentText" placeholder="Enter your comment..."></textarea>
                    <button type="submit" name="action" value="revise">Revise</button>
                </div>
            </div>

            <input type="hidden" name="comment" id="commentInput">
        </form>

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
</script>