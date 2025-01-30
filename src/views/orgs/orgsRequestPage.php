<?php
include './src/path/database.php';
session_start();

$organization_name = $_SESSION['organization_name'];
$userRole = $_SESSION['role'];

// Handle dynamic room selection based on building code
if (isset($_POST['building_code'])) {
    // Get building_code from POST request
    $building_code = $_POST['building_code'];

    // Prepare query to get rooms for the given building code by joining Rooms and Buildings tables
    $query = "
        SELECT r.room_number, r.building_code, b.building_name
        FROM Rooms r
        JOIN Buildings b ON r.building_code = b.building_code
        WHERE r.building_code = :building_code
    ";

    // Prepare the query
    $stmt = $conn->prepare($query);

    // Bind the building_code parameter to the query
    $stmt->bindParam(':building_code', $building_code);

    // Execute the query
    $stmt->execute();

    // Fetch all rooms and return them as a JSON response
    $rooms = $stmt->fetchAll(PDO::FETCH_ASSOC);
    echo json_encode($rooms);
    exit();
}

// Handle form submission to add event to the database
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Collect form data
    $event_name = $_POST['event_name'];
    $organization_name = $_POST['organization_name'];
    $role = $userRole;  // Added role
    $start_date = $_POST['start_date'];
    $end_date = $_POST['end_date'];
    $start_time = $_POST['start_time'];
    $end_time = $_POST['end_time'];
    $building_code = $_POST['building'];
    $room_number = $_POST['room'];  // Use room_number directly
    $specific_location = $_POST['specific_location'];
    $event_description = $_POST['event_description'];
    $expected_participants = $_POST['expected_participants'];
    $agenda_file = $_FILES['agenda_file']['name'];  // Handle file upload as needed
    $safety_check = implode(", ", $_POST['safety_check']);  // Convert safety checks to a comma-separated string
    $additional_files = isset($_POST['additional_files']) ? $_POST['additional_files'] : null;

    // Fetch the building name from the Buildings table
    $query = "
        SELECT building_name
        FROM Buildings
        WHERE building_code = :building_code
    ";
    
    $stmt = $conn->prepare($query);
    $stmt->bindParam(':building_code', $building_code);
    $stmt->execute();
    $building = $stmt->fetch(PDO::FETCH_ASSOC);
    
    $building_name = $building['building_name'];  // Get building name

    // SQL query to insert event
    $query = "
        INSERT INTO event_request 
        (event_name, start_date, end_date, start_time, end_time, building_name, room_number, specific_location, 
        event_description, expected_participants, agenda_file, safety_check, additional_files, organization_name, role) 
        VALUES 
        (:event_name, :start_date, :end_date, :start_time, :end_time, :building_name, :room_number, :specific_location, 
        :event_description, :expected_participants, :agenda_file, :safety_check, :additional_files, :organization_name, :role)
    ";

    // Prepare and bind parameters
    $stmt = $conn->prepare($query);
    $stmt->bindParam(':event_name', $event_name);
    $stmt->bindParam(':start_date', $start_date);
    $stmt->bindParam(':end_date', $end_date);
    $stmt->bindParam(':start_time', $start_time);
    $stmt->bindParam(':end_time', $end_time);
    $stmt->bindParam(':building_name', $building_name);
    $stmt->bindParam(':room_number', $room_number);  // Now binding the room_number directly
    $stmt->bindParam(':specific_location', $specific_location);
    $stmt->bindParam(':event_description', $event_description);
    $stmt->bindParam(':expected_participants', $expected_participants);
    $stmt->bindParam(':agenda_file', $agenda_file);
    $stmt->bindParam(':safety_check', $safety_check);
    $stmt->bindParam(':additional_files', $additional_files);
    $stmt->bindParam(':organization_name', $organization_name); // Binding organization name
    $stmt->bindParam(':role', $userRole); // Binding role

    // Execute the query
    $stmt->execute();

    // Redirect or show success message
    echo "Event added successfully!";
}

// If no building_code is provided, fetch all buildings
$query = "
    SELECT building_name, building_code
    FROM Buildings
";

$stmt = $conn->prepare($query);

// Execute the query
$stmt->execute();

// Fetch all buildings
$buildings = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>


<?php include './public/component/header.php'; ?>
<div class="admin_container">
    <?php include './public/includes/sideBar-orgs.php'; ?>
    <div class="orgs_main">
        <div class="list-request">
            <!-- Dynamically populated data can go here -->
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
                              <input type="date" id="date_start" name="date_start" min="1900-01-01" max="2099-12-31" required>
                          </div>

                          <div class="form-col">
                              <label for="end_date">End Date:</label>
                              <input type="date" id="date_end" name="date_end" min="1900-01-01" max="2099-12-31" required>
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
    // Get the values from the form
    var startDate = new Date(document.getElementById('date_start').value);
    var endDate = new Date(document.getElementById('date_end').value);
    var startTime = document.getElementById('start_time').value;
    var endTime = document.getElementById('end_time').value;
    var currentDate = new Date();
    var twoYearsAhead = new Date(currentDate.setFullYear(currentDate.getFullYear() + 2));
    var threeDaysAhead = new Date(currentDate.setDate(currentDate.getDate() + 3));

    // Condition 1: Check if the start date is at least 3 days ahead
    if (startDate < threeDaysAhead) {
      alert("The event must be at least 3 days ahead.");
      return false;
    }

    // Condition 2: Check if the event is within the next 2 years
    if (startDate > twoYearsAhead) {
      alert("The event cannot be more than 2 years ahead.");
      return false;
    }

    // Condition 3: Check if the start time is between 5 AM and 11 PM
    var startTimeHour = parseInt(startTime.split(":")[0]);
    var endTimeHour = parseInt(endTime.split(":")[0]);

    if (startTimeHour < 5 || startTimeHour > 23 || endTimeHour < 5 || endTimeHour > 23) {
      alert("The event time must be between 5 AM and 11 PM.");
      return false;
    }

    // If all conditions are met, allow form submission
    return true;
  }



</script>
