<?php
include './src/path/database.php';
include './src/controllers/OrgsData.php';
session_start();

if (!isset($_SESSION['account_email']) || ($_SESSION['role'] !== 'admin' && $_SESSION['role'] !== 'super')) {
    header("Location: router.php?page=login");
    exit();
}

$orgDetails = new orgsDetails($conn);

function hasConflict($conn, $building_name, $room_number, $date_start, $time_start, $time_end) {
    try {
        $stmt = $conn->prepare("SELECT er.event_id FROM event_request er
                                LEFT JOIN event_location el ON er.event_id = el.event_id
                                WHERE er.status = 'Approved' 
                                  AND el.building_name = ? 
                                  AND el.room_number = ? 
                                  AND er.start_date = ?
                                  AND (
                                      (er.start_time < ? AND er.end_time > ?)  
                                      OR (er.start_time >= ? AND er.start_time < ?)  
                                      OR (er.end_time > ? AND er.end_time <= ?)    
                                  )");
        $stmt->execute([$building_name, $room_number, $date_start, $time_start, $time_end, $time_start, $time_end, $time_start, $time_end]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    } catch (Exception $e) {
        die('Error checking conflicts: ' . $e->getMessage());
    }
}

function checkEquipmentAvailability($conn, $equipments) {
    $unavailableEquipments = [];
    foreach ($equipments as $equipment) {
        $stmt = $conn->prepare("SELECT quantity, name FROM event_equipments WHERE id = ?");
        $stmt->execute([$equipment['equipment_id']]);
        $result = $stmt->fetch(PDO::FETCH_ASSOC);
        
        if ($result === false || $result['quantity'] < $equipment['requested_quantity']) {
            $unavailableEquipments[] = $result['name'] ?? 'Unknown Equipment';
        }
    }
    return $unavailableEquipments;
}

function deductEquipmentStock($conn, $equipments) {
    foreach ($equipments as $equipment) {
        $stmt = $conn->prepare("UPDATE event_equipments SET quantity = quantity - ? WHERE id = ?");
        $stmt->execute([$equipment['requested_quantity'], $equipment['equipment_id']]);

        $stmt = $conn->prepare("SELECT quantity FROM event_equipments WHERE id = ?");
        $stmt->execute([$equipment['equipment_id']]);
        $remaining_quantity = $stmt->fetchColumn();

        if ($remaining_quantity !== false && $remaining_quantity == 0) {
            $stmt = $conn->prepare("UPDATE event_equipments SET status = 'Unavailable' WHERE id = ?");
            $stmt->execute([$equipment['equipment_id']]);
        }
    }
}

$eventDetails = [];
if (isset($_GET['event_id'])) {
    $eventId = $_GET['event_id'];
    $eventDetails = $orgDetails->fetchEventDetailsById($conn, $eventId);
}

$organizationName = $eventDetails['organization_name'] ?? '';
$message = '';
$messageType = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action'])) {
    $event_id = $_POST['event_id'];
    $building_name = $_POST['building_name'] ?? '';
    $room_number = $_POST['room_number'] ?? '';
    $date_start = $_POST['date_start'] ?? '';
    $time_start = $_POST['time_start'] ?? '';
    $time_end = $_POST['time_end'] ?? '';
    $status = $_POST['action'];
    $comment = $_POST['comment'] ?? '';
    $equipments = $eventDetails['equipments'] ?? [];

    try {
        if ($status === 'approve') {
            $conflicting_events = hasConflict($conn, $building_name, $room_number, $date_start, $time_start, $time_end);
            $unavailableEquipments = checkEquipmentAvailability($conn, $equipments);

            if (empty($conflicting_events) && empty($unavailableEquipments)) {
                $stmt = $conn->prepare("UPDATE event_request SET status = 'Approved' WHERE event_id = ?");
                $stmt->execute([$event_id]);

                deductEquipmentStock($conn, $equipments);

                $message = 'Event has been successfully approved!';
                $messageType = 'success';

                if ($organizationName) {
                    sendNotification($conn, $event_id, $organizationName, "Your event '{$eventDetails['event_name']}' has been approved.");
                }

                header("Location: router.php?page=adminManagement");
                exit();
            } else {
                $message = 'Approval failed!';
                if (!empty($conflicting_events)) {
                    $message .= ' Scheduling conflict with another event.';
                }
                if (!empty($unavailableEquipments)) {
                    $message .= ' Not enough equipment available: ' . implode(", ", $unavailableEquipments) . '.';
                }
                $messageType = 'error';
            }
        } elseif ($status === 'revise') {
            $stmt = $conn->prepare("UPDATE event_request SET status = 'Revised', revision_comment = ? WHERE event_id = ?");
            $stmt->execute([$comment, $event_id]);
            $message = 'Event status has been successfully revised.';
            $messageType = 'success';

            if ($organizationName) {
                sendNotification($conn, $event_id, $organizationName, "Your event '{$eventDetails['event_name']}' has been revised: {$comment}.");
            }

            header("Location: router.php?page=adminManagement");
            exit();
        }
    } catch (Exception $e) {
        $message = 'Error updating event status: ' . $e->getMessage();
        $messageType = 'error';
    }
}


function sendNotification($conn, $event_id, $organizationName, $notificationMessage) {
    try {
        // Fetch the orgs_user.id instead of user_id
        $stmt = $conn->prepare("SELECT id FROM orgs_user WHERE organization_name = ?");
        $stmt->execute([$organizationName]);
        $user = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($user) {
            $org_user_id = $user['id']; // Correct field name
            $stmt = $conn->prepare("INSERT INTO notifications (org_user_id, event_id, message, status, created_at) 
                                    VALUES (?, ?, ?, 'unread', NOW())");
            $stmt->execute([$org_user_id, $event_id, $notificationMessage]);
        } else {
            error_log("❌ Organization not found: " . $organizationName);
        }
    } catch (Exception $e) {
        error_log("❌ Error sending notification: " . $e->getMessage());
    }
}


?>

<!-- Alert Message -->
<?php if ($message): ?>
    <div id="alertMessage" class="alert <?php echo htmlspecialchars($messageType); ?>">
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

                        <div class="form-col">
                            <label for="equipments">Select Equipment</label>
                            <div class="equipment-list">
                                <ul>
                                    <?php if (!empty($eventDetails['equipments'])): ?>
                                        <?php foreach ($eventDetails['equipments'] as $index => $equipment): ?>
                                            <li>
                                                <span class="equipment-name"><?= htmlspecialchars($equipment['equipment_name']) ?></span>
                                                <span class="equipment-quantity">Quantity: <?= htmlspecialchars($equipment['requested_quantity']) ?></span>

                                                <input type="hidden" name="equipments[<?= $index ?>][id]" value="<?= htmlspecialchars($equipment['equipment_id']) ?>">
                                                <input type="hidden" name="equipments[<?= $index ?>][quantity]" value="<?= htmlspecialchars($equipment['requested_quantity']) ?>">
                                            </li>
                                        <?php endforeach; ?>
                                    <?php else: ?>
                                        <li class="no-equipment">No equipment requested for this event.</li>
                                    <?php endif; ?>
                                </ul>
                            </div>
                        </div>


                    <section>
                        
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