<?php
include './src/path/database.php';
require_once './src/controllers/OrgsData.php';
require_once './src/controllers/Process.php';

session_start();

// Check if the user is logged in and has the correct role
if (!isset($_SESSION['account_email']) || ($_SESSION['role'] !== 'admin' && $_SESSION['role'] !== 'super')) {
    header("Location: router.php?page=login");
    exit();
  }


$organization_name =  'sas' ;
$userRole = $_SESSION['role'];

// Handle dynamic room selection
if (isset($_POST['building_code'])) {
    $building_code = $_POST['building_code'];
    
    $query = "
        SELECT r.room_number, r.building_code, b.building_name
        FROM Rooms r
        JOIN Buildings b ON r.building_code = b.building_code
        WHERE r.building_code = :building_code
    ";
    
    $stmt = $conn->prepare($query);
    $stmt->bindParam(':building_code', $building_code);
    $stmt->execute();
    
    echo json_encode($stmt->fetchAll(PDO::FETCH_ASSOC));
    exit();
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $event_name = $_POST['event_name'];
    $start_date = $_POST['start_date'];
    $end_date = $_POST['end_date'];
    $start_time = $_POST['start_time'];
    $end_time = $_POST['end_time'];
    $building_code = $_POST['building'];
    $room_number = $_POST['room'];
    $specific_location = $_POST['specific_location'];
    $event_description = $_POST['event_description'];
    $expected_participants = $_POST['expected_participants'];
    $rationale = $_POST['rationale'];
    $objectives = $_POST['objectives'];
    $role = $userRole;
    
    $safety_check = isset($_POST['safety_check']) ? implode(", ", $_POST['safety_check']) : null;
    $agenda_file = null;
    if (!empty($_FILES['agenda_file']['name'])) {
        $target_dir = "public/asset/fileUploads/";
        $agenda_filename = basename($_FILES["agenda_file"]["name"]);
        $agenda_file = $agenda_filename; // Store only filename in DB
        move_uploaded_file($_FILES["agenda_file"]["tmp_name"], $target_dir . $agenda_filename);
    }
    
    $event_picture = null;
    if (!empty($_FILES['event_picture']['name'])) {
        $target_dir = "public/asset/fileUploads/";
        $event_picture_filename = basename($_FILES["event_picture"]["name"]);
        $event_picture = $event_picture_filename; // Store only filename in DB
        move_uploaded_file($_FILES["event_picture"]["tmp_name"], $target_dir . $event_picture_filename);
    }
    
    $additional_files = [];
    $target_dir = "public/asset/fileUploads/";
    
    // Ensure additional_files exists and is an array
    if (isset($_FILES['additional_files']['name']) && is_array($_FILES['additional_files']['name'])) {
        foreach ($_FILES['additional_files']['name'] as $key => $filename) {
            if (!empty($filename)) { // Ensure the filename is not empty
                $file_name_only = basename($filename);
                $file_path = $target_dir . $file_name_only;
    
                // Move the file and check if successful
                if (move_uploaded_file($_FILES['additional_files']['tmp_name'][$key], $file_path)) {
                    $additional_files[] = $file_name_only;
                }
            }
        }
    }
    
    // Convert array to string for database storage
    $additional_files_str = !empty($additional_files) ? implode(",", $additional_files) : null;
    
      
    $check_query = "
        SELECT COUNT(*) FROM event_request 
        WHERE event_name = :event_name 
        AND ((start_date BETWEEN :start_date AND :end_date) 
        OR (end_date BETWEEN :start_date AND :end_date))
    ";
    $stmt_check = $conn->prepare($check_query);
    $stmt_check->bindParam(':event_name', $event_name);
    $stmt_check->bindParam(':start_date', $start_date);
    $stmt_check->bindParam(':end_date', $end_date);
    $stmt_check->execute();
    $existing_event_count = $stmt_check->fetchColumn();

    if ($existing_event_count > 0) {
        $error_message = "An event with the same name and date range already exists!";
        exit();
    }

    $query = "INSERT INTO event_request (event_name, start_date, end_date, start_time, end_time, event_description, expected_participants, rationale, objectives, status, created_at) 
              VALUES (:event_name, :start_date, :end_date, :start_time, :end_time, :event_description, :expected_participants, :rationale, :objectives, 'Pending', NOW())";
    $stmt = $conn->prepare($query);
    $stmt->bindParam(':event_name', $event_name);
    $stmt->bindParam(':start_date', $start_date);
    $stmt->bindParam(':end_date', $end_date);
    $stmt->bindParam(':start_time', $start_time);
    $stmt->bindParam(':end_time', $end_time);
    $stmt->bindParam(':event_description', $event_description);
    $stmt->bindParam(':expected_participants', $expected_participants);
    $stmt->bindParam(':rationale', $rationale);
    $stmt->bindParam(':objectives', $objectives);
    $stmt->execute();

    $event_id = $conn->lastInsertId();

    $query_location = "INSERT INTO event_location (event_id, building_name, room_number, specific_location) 
                       VALUES (:event_id, (SELECT building_name FROM Buildings WHERE building_code = :building_code), :room_number, :specific_location)";
    $stmt_location = $conn->prepare($query_location);
    $stmt_location->bindParam(':event_id', $event_id);
    $stmt_location->bindParam(':building_code', $building_code);
    $stmt_location->bindParam(':room_number', $room_number);
    $stmt_location->bindParam(':specific_location', $specific_location);
    $stmt_location->execute();

    $query_files = "INSERT INTO event_files (event_id, agenda_file, safety_check, additional_files, event_picture) 
                     VALUES (:event_id, :agenda_file, :safety_check, :additional_files, :event_picture)";
    $stmt_files = $conn->prepare($query_files);
    $stmt_files->bindParam(':event_id', $event_id);
    $stmt_files->bindParam(':agenda_file', $agenda_file);
    $stmt_files->bindParam(':safety_check', $safety_check);
    $stmt_files->bindParam(':additional_files', $additional_files_str);
    $stmt_files->bindParam(':event_picture', $event_picture);
    $stmt_files->execute();

    $query_organization = "INSERT INTO event_organization (event_id, role, organization_name) 
                           VALUES (:event_id, :role, :organization_name)";
    $stmt_organization = $conn->prepare($query_organization);
    $stmt_organization->bindParam(':event_id', $event_id);
    $stmt_organization->bindParam(':role', $role);
    $stmt_organization->bindParam(':organization_name', $organization_name);
    $stmt_organization->execute();

    $success_message = "Event added successfully!";
}

if (!empty($_POST['equipments'])) {
    $get_equipment_id_query = "SELECT id FROM event_equipments WHERE name = :equipment_name";
    $stmt_get_equipment_id = $conn->prepare($get_equipment_id_query);

    $insert_equipment_query = "INSERT INTO equipment_request (event_id, equipment_id, equipment_name, requested_quantity) 
                               VALUES (:event_id, :equipment_id, :equipment_name, 1)";
    $stmt_equipment = $conn->prepare($insert_equipment_query);

    foreach ($_POST['equipments'] as $equipment_name) {
        $stmt_get_equipment_id->bindParam(':equipment_name', $equipment_name);
        $stmt_get_equipment_id->execute();
        $equipment = $stmt_get_equipment_id->fetch(PDO::FETCH_ASSOC);

        if ($equipment) {
            $equipment_id = $equipment['id'];

            $stmt_equipment->bindParam(':event_id', $event_id);
            $stmt_equipment->bindParam(':equipment_id', $equipment_id);
            $stmt_equipment->bindParam(':equipment_name', $equipment_name);
            $stmt_equipment->execute();
        }
    }
}


$query = "SELECT building_name, building_code FROM Buildings";
$stmt = $conn->prepare($query);
$stmt->execute();
$buildings = $stmt->fetchAll(PDO::FETCH_ASSOC);
$equipmentSql = "SELECT name FROM event_equipments WHERE status = 'Available'";
$equipments = $conn->query($equipmentSql);

$orgsData = new orgsData($conn, $organization_name);
$events = $orgsData->fetchEventRequests($conn, $organization_name);
$calendarEvents = $orgsData->getCalendarEvents($conn);
?>
    

<?php include './public/component/header.php'; ?>
<div class="admin_container">
<?php  include './public/includes/sideBar-Admin.php' ?>

    <div class="orgs_main">
        <div class="list-request">
            
            <div class="list-request-data">
                <div class="request-button">
                <p>request event</p>
                </div>
                <div class="request-list">
                <?php if (!empty($events)): ?>
                    <?php foreach ($events as $event): ?>
                        <div class="list"> 
                            <div class="date">
                                <h2><?= date('d', strtotime($event['start_date'])) ?></h2>
                                <p><?= strtolower(date('M', strtotime($event['start_date']))) ?></p>
                            </div>
                            <p><?= htmlspecialchars($event['event_name']) ?></p>
                        </div>
                    <?php endforeach; ?>
                    <?php else: ?>
                        <p>No events found.</p>
                    <?php endif; ?>

                </div>
            </div>
        </div>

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
                            <textarea id="rationale" name="rationale" rows="3"></textarea>

                        </div>
                        <div class="form-col">
                            <label>Objectives:</label><br>
                            <textarea id="objectives" name="objectives" rows="3"></textarea>

                        </div>
                        <h2>I. Event Details:</h2>
                        <label for="event_name">A. Event Name:</label>
                        <div class="form-col">
                            <input type="text" id="event_name" name="event_name" required>
                        </div>
                        <input type="hidden" id="organization_name" name="organization_name" value="<?php  htmlspecialchars($organization_name); ?>">

                        <h3>B. Proposed Date and Time:</h3>
                        <div class="form-col2">
                            <div class="form-row">
                                <label for="start_date">Start Date:</label>
                                <input type="date" id="start_date" name="start_date" required>
                            </div>
                            <div class="form-row">
                                <label for="end_date">End Date:</label>
                                <input type="date" id="end_date" name="end_date" required>
                            </div>
                        </div>
                        <div class="form-col2">
                            <div class="form-row">
                                <label for="start_time">Start Time:</label>
                                <input type="time" id="start_time" name="start_time" required>
                            </div>
                            <div class="form-row">
                                <label for="end_time">End Time:</label>
                                <input type="time" id="end_time" name="end_time" required>
                            </div>
                        </div>
                        <h3>C. Location/Venue</h3>
                        <div class="form-col2">
                            <div class="form-row">
                                <label for="building"> Select Building:</label>
                                <select id="building" name="building" required>
                                    <option value="">Select a Building</option>
                                    <?php foreach ($buildings as $building) {
                                        echo "<option value='" . $building['building_code'] . "'>" . $building['building_name'] . "</option>";
                                    } ?>
                                </select>
                            </div>
                            <div class="form-row">
                                <label for="room"> Select Room:</label>
                                <select id="room" name="room" required>
                                    <option value="">Select a Room</option>
                                </select>
                            </div>
                        </div>
                        <div class="form-col">
                            <label for="event_description">D. Purpose/Description of the Event:</label>
                            <textarea id="event_description" name="event_description" rows="4" required></textarea>
                        </div>
                        <div class="form-col2">
                            <div class="form-row">
                            <label for="specific_location">F. Specific Room or Area (optional):</label>
                            <input type="text" id="specific_location" name="specific_location">
                            </div>
                            <div class="form-row">
                            <label for="expected_participants">E. Expected Number of Participants:</label>
                            <input type="number" id="expected_participants" name="expected_participants" required>
                            </div>        
                        </div>
                        <div class="form-col">
                            <label for="equipments">Select equipment</label>
                            <select name="equipments[]" id="equipments" multiple>
                                <?php
                                if (!empty($equipments)) {
                                    foreach ($equipments as $row) {
                                        echo "<option value='" . htmlspecialchars($row['name']) . "'>" . htmlspecialchars($row['name']) . "</option>";
                                    }
                                }
                                ?>
                            </select>
                        </div>

                    </section>
                    <section>
                        <h2>II. Event Program and Activities:</h2>
                        <div class="form-col">
                            <label for="agenda_file">A. Agenda or Schedule (Optional):</label>
                            <input type="file" id="agenda_file" name="agenda_file" accept=".pdf,.doc,.docx,.jpg,.png">
                        </div>
                        <div class="form-col">
                            <label for="Event_picture">B. Provide A Picture of Event (Required):</label>
                            <input type="file" id="Event_picture" name="event_picture" accept="image/*" required>
                        </div>
                    </section>
                    <section>
                        <h2>III. Safety and Security:</h2>
                        <div class="form-col">
                            <label>Check the boxes below if applicable:</label>
                            <div class="checkbox-group">
                                <input type="checkbox" id="cec_task_force" name="safety_check[]" value="CEC Task Force">
                                <label for="cec_task_force">CEC Task Force</label>
                                <input type="checkbox" id="ambulance" name="safety_check[]" value="AMBULANCE">
                                <label for="ambulance">AMBULANCE</label>
                                <input type="checkbox" id="others" name="safety_check[]" value="Others">
                                <label for="others">Others:</label>
                                <input type="text" id="other_safety" name="other_safety">
                            </div>
                        </div>
                    </section>
                    <section>
                        <h2>IV. Additional Comments or Attachments:</h2>
                        <div class="form-col">
                            <label for="additional_files">Attach additional documents:</label>
                            <input type="file" name="additional_files[]" multiple>

                        </div>
                    </section>
                    <button type="submit">Submit Event Form</button>
                </div>
            </form>
        </div>

    </div>
</div>


<script src="https://cdn.jsdelivr.net/gh/habibmhamadi/multi-select-tag@3.1.0/dist/js/multi-select-tag.js"></script>
<script>
        new MultiSelectTag('equipments')
   document.getElementById("building").addEventListener("change", function() {
    let buildingCode = this.value;
    let buildingName = this.options[this.selectedIndex].text;  // Get the building name from the selected option
    let firstLetter = buildingName.charAt(0).toUpperCase();  // Get the first letter of the building name and make it uppercase
    
    if (buildingCode) {
        let xhr = new XMLHttpRequest();
        xhr.open("POST", "", true);
        xhr.setRequestHeader("Content-Type", "application/x-www-form-urlencoded");
        xhr.onreadystatechange = function() {
            if (xhr.readyState === 4 && xhr.status === 200) {
                let rooms = JSON.parse(xhr.responseText);
                let roomSelect = document.getElementById("room");
                roomSelect.innerHTML = "<option value=''>Select a Room</option>"; 
                rooms.forEach(function(room) {
                    let option = document.createElement("option");
                    option.value = room.room_number;
                    option.textContent = firstLetter + " - " + room.room_number;  // Add the first letter of the building + room number
                    roomSelect.appendChild(option);
                });
            }
        };
        xhr.send("building_code=" + buildingCode);
    }
});

// Check if room is selected before submitting the form
document.querySelector("form").addEventListener("submit", function(event) {
    let roomSelect = document.getElementById("room");
    if (!roomSelect.value) {
        event.preventDefault();  // Prevent form submission
        alert("Please select a room before submitting the event.");
    }
});
        function validateForm() {
            const startDate = document.getElementById('start_date').value;
            const endDate = document.getElementById('end_date').value;
            const startTime = document.getElementById('start_time').value;
            const endTime = document.getElementById('end_time').value;

            // Get current date and time
            const currentDate = new Date();
            const currentDateString = currentDate.toISOString().split('T')[0]; // Current date in YYYY-MM-DD format
            const currentTime = currentDate.getHours() * 100 + currentDate.getMinutes(); // Current time in HHMM format

            // Convert selected dates to Date objects
            const startDateObj = new Date(startDate);
            const endDateObj = new Date(endDate);

            // Calculate the minimum start date which is 2 days ahead of current date
            const twoDaysAhead = new Date(currentDate);
            twoDaysAhead.setDate(currentDate.getDate() + 2); // Add 2 days to the current date
            const twoDaysAheadString = twoDaysAhead.toISOString().split('T')[0]; // Convert to YYYY-MM-DD format

            // Check if the start date is less than 2 days ahead
            if (startDateObj < twoDaysAhead) {
                alert("Start date must be at least 2 days ahead of the current date.");
                return false;
            }

            // Check if the end date is after the start date
            if (endDateObj < startDateObj) {
                alert("End date must be after the start date.");
                return false;
            }

            // Check if the time is between 11 PM and 4:49 AM
            const startTimeObj = parseInt(startTime.replace(":", ""));
            const endTimeObj = parseInt(endTime.replace(":", ""));

            if ((startTimeObj >= 2300 || startTimeObj <= 449) || (endTimeObj >= 2300 || endTimeObj <= 449)) {
                alert("Time cannot be between 11:00 PM and 4:49 AM.");
                return false;
            }

            return true;
        }

            document.querySelector("form").addEventListener("submit", function(event) {
                if (!validateForm()) {
                    event.preventDefault();
                }
            });




document.addEventListener("DOMContentLoaded", function () {
    const openModalBtn = document.getElementById("openModal_calendar");
    const modal = document.getElementById("calendar_event_modal");
    const closeModalBtn = document.querySelector(".closeModalBtn_calendar");

    // Open Modal
    if (openModalBtn) {
        openModalBtn.addEventListener("click", function () {
            modal.style.display = "flex";
        });
    }

    // Close Modal
    if (closeModalBtn) {
        closeModalBtn.addEventListener("click", function () {
            modal.style.display = "none";
        });
    }

    // Close when clicking outside the modal
    window.addEventListener("click", function (event) {
        if (event.target === modal) {
            modal.style.display = "none";
        }
    });
});



// Function to vanish the message after 2 seconds
window.addEventListener("DOMContentLoaded", function() {
    setTimeout(function() {
        // Select the error and success message elements
        const errorMessage = document.getElementById('error-message');
        const successMessage = document.getElementById('success-message');

        // Add the 'vanish' class to fade them out
        if (errorMessage) {
            errorMessage.classList.add('vanish');
        }
        if (successMessage) {
            successMessage.classList.add('vanish');
        }
    }, 2000); // Wait for 2 seconds before vanishing
});



</script>
