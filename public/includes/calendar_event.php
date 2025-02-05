<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Retrieve form data
    $event_date = $_POST['calendar_date_event_date']; // Corrected field name
    $event_name = $_POST['calendar_event_name']; // Corrected field name
    $organization_name = $_POST['organization_name'];

    // Validate the inputs (optional but recommended)
    if (!empty($event_date) && !empty($event_name) && !empty($organization_name)) {
        try {
            // Prepare the SQL query for insertion
            $sql = "INSERT INTO calendar_events (event_date, event_name, organization_name) 
                    VALUES (:event_date, :event_name, :organization_name)";

            // Prepare statement
            $stmt = $conn->prepare($sql);

            // Bind the form data to the SQL query parameters
            $stmt->bindParam(':event_date', $event_date);
            $stmt->bindParam(':event_name', $event_name);
            $stmt->bindParam(':organization_name', $organization_name);

            // Execute the query
            if ($stmt->execute()) {
                // Event added successfully, now redirect to the events page
                header("Location: router.php?page=addRequest");
                exit; // Ensure no further code is executed
            } else {
                echo "Error inserting event: " . $stmt->errorInfo()[2];
            }
        } catch (PDOException $e) {
            // Handle errors
            echo "Error: " . $e->getMessage();
        }
    } else {
        echo "Please fill in all fields.";
    }
}

?>


<div id="calendar_event_modal">
    <div class="modal-content-calendar">
        <h2>Add Event</h2>
        <form action="" id="eventForm" method="POST">
            <label for="calendar_date_event_date">Select Date:</label>
            <input type="date" id="calendar_date_event_date" name="calendar_date_event_date" required>

            <label for="calendar_event_name">Event Name:</label>
            <input type="text" id="calendar_event_name" name="calendar_event_name" placeholder="Enter event name" required>

            <input type="hidden" id="organization_name" name="organization_name" value="<?php echo $_SESSION['organization_name']; ?>">

            <div class="modal-btns_calendar">
                <button type="submit" id="saveCalendarModal">Save</button> <!-- Button type changed to submit -->
                <button type="button" class="closeModalBtn_calendar">Close</button>
            </div>
        </form>
    </div>
</div>

<script>
    


    document.getElementById("saveCalendarModal").addEventListener("click", function(event) {
    event.preventDefault(); // Prevent form submission
    
    // Get the form data
    var event_date = document.getElementById("calendar_date_event_date").value;
    var event_name = document.getElementById("calendar_event_name").value;
    var organization_name = document.getElementById("organization_name").value;

    // Check if all fields are filled
    if (event_date && event_name && organization_name) {
        var formData = new FormData();
        formData.append("event_date", event_date);
        formData.append("event_name", event_name);
        formData.append("organization_name", organization_name);

        // AJAX request to submit the data to the server
        var xhr = new XMLHttpRequest();
        xhr.open("POST", "your-php-file.php", true);
        xhr.onreadystatechange = function() {
            if (xhr.readyState == 4 && xhr.status == 200) {
                // If submission is successful, close the modal and possibly update the page
                alert("Event added successfully!");
                document.getElementById("calendar_event_modal").style.display = "none"; // Close modal
                // Optionally, reload or update the events list dynamically here
            } else if (xhr.readyState == 4 && xhr.status != 200) {
                // If there is an error, show the error
                alert("Error submitting event.");
            }
        };
        xhr.send(formData);
    } else {
        alert("Please fill in all fields.");
    }
});

</script>