<!-- <?php
session_start();

// Check if the user is an admin
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header("Location: login");
    exit();
}

include '../path/config.php'; 
include '../controllers/ManagementEvent.php'; 

// Create an instance of the ManagementEvent class
$managementEvent = new ManagementEvent($conn);

// Function to check for scheduling conflicts
function hasConflict($conn, $event_location, $date_start, $time_start, $time_end) {
    $stmt = $conn->prepare("
        SELECT id, time_start, time_end, event_name FROM request_event_org 
        WHERE status = 'Approved' 
        AND event_location = ? 
        AND date_start = ?
    ");
    $stmt->bindValue(1, $event_location);
    $stmt->bindValue(2, $date_start);
    $stmt->execute();
    return $stmt->fetchAll(PDO::FETCH_ASSOC); // Return all conflicting events
}

// Initialize conflict message variable
$conflictMessage = '';

// Handle form submission for updating event status
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action'])) {
    $event_id = $_POST['id'];
    $event_location = $_POST['event_location'] ?? '';
    $date_start = $_POST['date_start'] ?? '';
    $time_start = $_POST['time_start'] ?? '';
    $time_end = $_POST['time_end'] ?? '';
    $status = $_POST['action']; // This will be either 'approve', 'revise', or 'cancel'

    if ($status === 'approve') {
        $conflicting_events = hasConflict($conn, $event_location, $date_start, $time_start, $time_end);
        if (empty($conflicting_events)) {
            $managementEvent->updateStatus($event_id, 'Approved'); 
            header("Location: " . $_SERVER['PHP_SELF']);
            exit();
        } else {
            // Set the conflict message with details of conflicting events
            $conflictMessage = 'Scheduling conflict detected with the following events: ';
            foreach ($conflicting_events as $conflict) {
                $conflictMessage .= 'Event ID: ' . htmlspecialchars($conflict['id']) . ' (Event Name: ' . htmlspecialchars($conflict['event_name']) . '), ';
            }
            $conflictMessage = rtrim($conflictMessage, ', '); // Remove trailing comma
        }
    } elseif ($status === 'revise') {
        $managementEvent->updateStatus($event_id, 'Revised');
        header("Location: " . $_SERVER['PHP_SELF']);
        exit();
    } elseif ($status === 'cancel') {
        $managementEvent->updateStatus($event_id, 'Pending');
        header("Location: " . $_SERVER['PHP_SELF']);
        exit();
    }
}
// 



// Function to check for scheduling conflicts
function hasConflict($conn, $event_location, $date_start, $time_start, $time_end) {
    $stmt = $conn->prepare("
        SELECT id, time_start, time_end, event_name FROM request_event_org 
        WHERE status = 'Approved' 
        AND event_location = ? 
        AND date_start = ?
    ");
    $stmt->bindValue(1, $event_location);
    $stmt->bindValue(2, $date_start);
    $stmt->execute();
    return $stmt->fetchAll(PDO::FETCH_ASSOC); // Return all conflicting events
} -->