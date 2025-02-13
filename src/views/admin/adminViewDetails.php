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
<style>
.formView {
    padding: 20px;
    border-radius: 10px;
    background-color: #fff;
    box-shadow: 0 4px 10px rgba(0, 0, 0, 0.1);
    overflow-y: auto;
}

.form-col {
    display: flex;
    gap: 15px;
    align-items: center;
    margin-bottom: 20px;
}


.form-row {
    display: flex;
    flex-direction: column;
    width: calc(50% - 10px); /* Two items per row */
}

.form-row label {
    font-weight: bold;
    margin-bottom: 5px;
}

.form-row input,
.form-row textarea {
    width: 100%;
    padding: 8px;
    border: 1px solid #ccc;
    border-radius: 5px;
    font-size: 14px;
}

button {
    background-color: #007bff;
    color: white;
    padding: 10px 15px;
    border: none;
    border-radius: 5px;
    cursor: pointer;
}

button:hover {
    background-color: #0056b3;
}

/* Modal styling */
.modal {
    display: none;
    position: fixed;
    z-index: 1000;
    left: 0;
    top: 0;
    width: 100%;
    height: 100%;
    background-color: rgba(0, 0, 0, 0.5);
}

.modal-content {
    background-color: white;
    padding: 20px;
    width: 400px;
    margin: 15% auto;
    display: flex;
    flex-direction: column;
    border-radius: 10px;
}
.btn {
    display: flex;
    gap: 15px;
    margin-top: 10px;
}
.btn button{
    padding: 8px 10px;
    
}
.btn  :nth-child(1){
    background-color: green;  

}
.btn :nth-child(2){
    background-color: red;    

}





</style>


<?php include './public/component/header.php'; ?>
<div class="admin_container">
   <?php include './public/includes/sideBar-Admin.php'; ?>
        <div class="admin_main">
            

        <div class="formView">
            <h2>I. Event Details:</h2>
            <div class="form-col">
                <div class="form-row">
                    <label for="event_name"> Event Name:</label>
                    <input type="text" id="event_name" name="event_name" value="<?php echo htmlspecialchars($eventDetails['event_name']); ?>" required disabled>
                </div>
                <div class="form-row">
                    <label for="organization_name"> Organization Name:</label>
                    <input type="text" id="organization_name" name="organization_name" value="<?php echo htmlspecialchars($eventDetails['organization_name']); ?>" required disabled>
                </div>
            </div>

            <div class="form-col">
                
                <div class="form-row">
                    <label for="start_date">Start Date:</label>
                    <input type="date" id="start_date" name="start_date" value="<?php echo htmlspecialchars($eventDetails['start_date']); ?>" required disabled>
                </div>
                <div class="form-row">
                    <label for="end_date">End Date:</label>
                    <input type="date" id="end_date" name="end_date" value="<?php echo htmlspecialchars($eventDetails['end_date']); ?>" required disabled>
                </div>
            </div>

            <div class="form-col">
                <div class="form-row">
                    <label for="start_time">Start Time:</label>
                    <input type="time" id="start_time" name="start_time" value="<?php echo htmlspecialchars($eventDetails['start_time']); ?>" required disabled>
                </div>
                <div class="form-row">
                    <label for="end_time">End Time:</label>
                    <input type="time" id="end_time" name="end_time" value="<?php echo htmlspecialchars($eventDetails['end_time']); ?>" required disabled>
                </div>
            </div>

            <div class="form-col">
                <div class="form-row">
                    <label for="building">D. Select Building:</label>
                    <input type="text" id="building" name="building" value="<?php echo htmlspecialchars($eventDetails['building_name']); ?>" required disabled>
                </div>
                <div class="form-row">
                    <label for="room">E. Select Room:</label>
                    <input type="text" id="room" name="room" value="<?php echo htmlspecialchars($eventDetails['room_number']); ?>" required disabled>
                </div>
            </div>


            <div class="form-col">
                <div class="form-row">
                    <label for="expected_participants">H. Expected Participants:</label>
                    <input type="text" id="specific_location" name="expected_participants" value="<?php echo htmlspecialchars($eventDetails['expected_participants']); ?>" required disabled>
                </div>

                
            </div>

            <div class="form-col">

                <div class="form-row">
                <h2>II. Event Program and Activities:</h2>
                <label for="agenda_file">A. Agenda File (Optional):</label>
                <a href="<?php echo htmlspecialchars($eventDetails['agenda_file']); ?>" target="_blank" required disabled>View File</a>
                </div>
               
                <div class="form-row">
                <h2>IV. Additional Comments or Attachments:</h2>
                <label for="additional-files">Attach additional files:</label>
                <a href="<?php echo htmlspecialchars($eventDetails['additional_files']); ?>" target="_blank" required disabled>View File</a>
             </div>
            </div>
           
            <div class="form-col">
                <div class="form-row">
                <label for="event_description">G. Event Description:</label>
                <textarea id="event_description" name="event_description" rows="4" required disabled><?php echo htmlspecialchars($eventDetails['event_description']); ?></textarea>
                </div>
            </div>
          
            <?php   
                if ($eventDetails['status'] === 'pending' ) : ?>
                    <form method="POST">
                        <input type="hidden" name="event_id" value="<?php echo htmlspecialchars($eventId); ?>">
                       
                    <?php    if ( $_SESSION['role'] !== 'admin') : ?>

                        <button type="submit" name="action" value="approve">Approve</button>

                        <button type="button" onclick="openModal()">Revise</button>
                     <?php endif; ?>

                      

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