<?php
include './src/path/database.php';
require_once './src/controllers/OrgsData.php';
require_once './src/controllers/Process.php';

session_start();


if (!isset($_SESSION['account_email']) || ($_SESSION['role'] !== 'orgs' && $_SESSION['role'] !== 'dept')) {
    header("Location: router.php?page=login");
    exit();
}


$organization_name = $_SESSION['organization_name'];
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
    $role = $userRole;
    
    $safety_check = isset($_POST['safety_check']) ? implode(", ", $_POST['safety_check']) : null;
    $additional_files = isset($_POST['additional_files']) ? $_POST['additional_files'] : null;

    $agenda_file = null;
    if (!empty($_FILES['agenda_file']['name'])) {
        $target_dir = "public/asset/fileUploads/";
        $agenda_file = $target_dir . basename($_FILES["agenda_file"]["name"]);
        move_uploaded_file($_FILES["agenda_file"]["tmp_name"], $agenda_file);
    }

    $check_query = "
        SELECT COUNT(*) 
        FROM event_request 
        WHERE event_name = :event_name 
        AND (
            (start_date BETWEEN :start_date AND :end_date) 
            OR (end_date BETWEEN :start_date AND :end_date)
        )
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

    // Get the building name
    $query = "SELECT building_name FROM Buildings WHERE building_code = :building_code";
    $stmt = $conn->prepare($query);
    $stmt->bindParam(':building_code', $building_code);
    $stmt->execute();
    $building_name = $stmt->fetchColumn();

    $query = "
    INSERT INTO event_request 
    (event_name, start_date, end_date, start_time, end_time, event_description, expected_participants, status, created_at) 
    VALUES 
    (:event_name, :start_date, :end_date, :start_time, :end_time, :event_description, :expected_participants, 'Pending', NOW())
";
    $stmt = $conn->prepare($query);
    $stmt->bindParam(':event_name', $event_name);
    $stmt->bindParam(':start_date', $start_date);
    $stmt->bindParam(':end_date', $end_date);
    $stmt->bindParam(':start_time', $start_time);
    $stmt->bindParam(':end_time', $end_time);
    $stmt->bindParam(':event_description', $event_description);
    $stmt->bindParam(':expected_participants', $expected_participants);
    $stmt->execute();

    $event_id = $conn->lastInsertId();

    // Insert into `event_location`
    $query_location = "
        INSERT INTO event_location (event_id, building_name, room_number, specific_location) 
        VALUES (:event_id, :building_name, :room_number, :specific_location)
    ";
    $stmt_location = $conn->prepare($query_location);
    $stmt_location->bindParam(':event_id', $event_id);
    $stmt_location->bindParam(':building_name', $building_name);
    $stmt_location->bindParam(':room_number', $room_number);
    $stmt_location->bindParam(':specific_location', $specific_location);
    $stmt_location->execute();

    // Insert into `event_organization`
    $query_organization = "
        INSERT INTO event_organization (event_id, role, organization_name) 
        VALUES (:event_id, :role, :organization_name)
    ";
    $stmt_organization = $conn->prepare($query_organization);
    $stmt_organization->bindParam(':event_id', $event_id);
    $stmt_organization->bindParam(':role', $role);
    $stmt_organization->bindParam(':organization_name', $organization_name);
    $stmt_organization->execute();

    // Insert into `event_files`
    $query_files = "
        INSERT INTO event_files (event_id, agenda_file, safety_check, additional_files)
        VALUES (:event_id, :agenda_file, :safety_check, :additional_files)
    ";
    $stmt_files = $conn->prepare($query_files);
    $stmt_files->bindParam(':event_id', $event_id);
    $stmt_files->bindParam(':agenda_file', $agenda_file);
    $stmt_files->bindParam(':safety_check', $safety_check);
    $stmt_files->bindParam(':additional_files', $additional_files);
    $stmt_files->execute();

    $success_message =  "Event added successfully!";
}

// Fetch all buildings
$query = "SELECT building_name, building_code FROM Buildings";
$stmt = $conn->prepare($query);
$stmt->execute();
$buildings = $stmt->fetchAll(PDO::FETCH_ASSOC);

$orgsData = new orgsData($conn, $organization_name);
$events = $orgsData->fetchEventRequests($conn, $organization_name);


$calendarEvents = $orgsData->getCalendarEvents($conn);



?>
<style>
    .error {
    color: #fff;
    background-color: #d9534f; /* Red */
    padding: 10px;
    border-radius: 5px;
    margin: 10px 0;
    text-align: center;
    font-weight: bold;
    position: absolute;
    top: 15px;
    left: 34%;
}

.success {
    color: #fff;
    background-color: #5cb85c; /* Green */
    padding: 10px;
    border-radius: 5px;
    margin: 10px 0;
    text-align: center;
    font-weight: bold;
    position: absolute;
    top: 15px;
    left: 34%;
}
</style>
<?php if (!empty($error_message)): ?>
    <div class="error" id="error-message"><?php echo $error_message; ?></div>
<?php endif; ?>

<?php if (!empty($success_message)): ?>
    <div class="success" id="success-message">
        <p><?php echo $success_message; ?></p>
    </div>
<?php endif; ?>



<?php include './public/component/header.php'; ?>
<div class="admin_container">
    <?php include './public/includes/sideBar-orgs.php'; ?>
    <div class="orgs_main">
        <div class="list-request">
            


            <!-- <div class="list-planned">
                <div class="planned-button">
                    <p>calendar event</p>       

                </div>
                <div class="planned-list">
                    <?php if (!empty($calendarEvents)): ?>
                        <?php foreach ($calendarEvents as $calendarEvent): ?>
                            <?php if ($_SESSION['organization_name'] === $calendarEvent['organization_name']): ?>
                                <div class="list">
                                    <div class="date">
                                        <h2><?= date('d', strtotime($calendarEvent['event_date'])) ?></h2>
                                        <p><?= strtolower(date('M', strtotime($calendarEvent['event_date']))) ?></p>
                                    </div>
                                    <p><?= htmlspecialchars($calendarEvent['event_name']) ?></p>
                                </div>
                            <?php endif; ?>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <p>No events found.</p>
                    <?php endif; ?>
                </div>


            </div> -->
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
              <section>
                  <h2>I. Event Details:</h2>

                  <div class="form-col">
                      <label for="event_name">A. Event Name:</label>
                      <input type="text" id="event_name" name="event_name" required>
                  </div>
                  <div class="form-col" style="display: none;">
                      <label for="organization_name"></label>
                      <input type="text" id="organization_name" name="organization_name" value="<?php echo $_SESSION['organization_name']; ?>" required>
                  </div>

                    <div class="form-col">
                      <label for="proposed_date_time">B. Proposed Date and Time:</label>
                      <div class="form-row">
                          <div class="form-col">
                              <label for="start_date">Start Date:</label>
                              <input type="date" id="start_date" name="start_date" min="1900-01-01" max="2099-12-31" required>
                          </div>

                          <div class="form-col">
                              <label for="end_date">End Date:</label>
                              <input type="date" id="end_date" name="end_date" min="1900-01-01" max="2099-12-31" required>
                          </div>
                      </div>

                      <div class="form-row">
                          <div class="form-col">
                              <label for="start_time">Start Time:</label>
                              <input type="time" id="start_time" name="start_time" required>
                          </div>

                          <div class="form-col">
                              <label for="end_time">End Time:</label>
                              <input type="time" id="end_time" name="end_time" required>
                          </div>
                      </div>
                  </div>


                  <div class="form-row">
                      <div class="form-col">
                          <label for="building">C. Select Building:</label>
                          <select id="building" name="building" required>
                              <option value="">Select a Building</option>
                              <?php
                              foreach ($buildings as $building) {
                                  echo "<option value='" . $building['building_code'] . "'>" . $building['building_name'] . "</option>";
                              }
                              ?>
                          </select>
                      </div>

                      <div class="form-col">
                          <label for="room">D. Select Room:</label>
                          <select id="room" name="room" required>
                              <option value="">Select a Room</option>
                          </select>
                      </div>
                  </div>

                  <div class="form-col">
                      <label for="specific_location">E. Specific Room or Area (optional):</label>
                      <input type="text" id="specific_location" name="specific_location">
                  </div>

                  <div class="form-col">
                      <label for="event_description">F. Purpose/Description of the Event:</label>
                      <textarea id="event_description" name="event_description" rows="4" required></textarea>
                  </div>

                  <div class="form-col">
                      <label for="expected_participants">G. Expected Number of Participants/Attendees:</label>
                      <input type="number" id="expected_participants" name="expected_participants" required>
                  </div>
              </section>

              <!-- Event Program Section -->
              <section>
                  <h2>II. Event Program and Activities:</h2>
                  <div class="form-col">
                      <label for="agenda_file">A. Agenda or Schedule (You can attach your event/activity's program):</label>
                      <input type="file" id="agenda_file" name="agenda_file">
                  </div>
              </section>

              <!-- Safety and Security Section -->
              <section>
                  <h2>III. Safety and Security:</h2>
                  <div class="form-col">
                      <label>Check the boxes below if applicable for the event:</label>
                      <div class="checkbox-group">
                          <div class="group">
                              <input type="checkbox" id="cec_task_force" name="safety_check[]" value="CEC Task Force">
                              <label for="cec_task_force">CEC Task Force</label>
                          </div>

                          <div class="group">
                              <input type="checkbox" id="ambulance" name="safety_check[]" value="AMBULANCE">
                              <label for="ambulance">AMBULANCE</label>
                          </div>

                          <div class="group">
                              <input type="checkbox" id="others" name="safety_check[]" value="Others">
                              <label for="others">Others:</label>
                              <input type="text" id="other_safety" name="safety_check[]">
                          </div>
                      </div>
                  </div>
              </section>

              <!-- Additional Comments Section -->
              <section>
                  <h2>IV. Additional Comments or Attachments:</h2>
                  <div class="form-col">
                      <label for="additional_comments">- You may attach any additional documents or information relevant to the event:</label>
                      <input type="file" id="additional-files" name="additional-files">
                  </div>
              </section>

              <!-- Submit Button -->
              <button type="submit">Submit Event Form</button>
          </div>
      </form>

        </div>
    </div>
</div>

<script>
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
