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


<?php include './public/component/header.php'; ?>
<div class="admin_container">
   <?php include './public/includes/sideBar-Admin.php'; ?>
    <div class="admin_main">
            <div class="admin-form-view">
                

                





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