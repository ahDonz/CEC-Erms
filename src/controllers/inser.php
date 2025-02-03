<?php
include './src/path/database.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Retrieve form data
    $event_date = $_POST['event_date'];
    $event_name = $_POST['event_name'];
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
