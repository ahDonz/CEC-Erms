<?php

require_once './src/path/database.php';

class Process {
    private $conn;

    public function __construct($db) {
        $this->conn = $db;
    }

    public function getOrgIdByName($organizationName) {
        $query = "SELECT id FROM orgs_user WHERE organization_name = :organization_name";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':organization_name', $organizationName);
        $stmt->execute();

        if ($stmt->rowCount() > 0) {
            $row = $stmt->fetch(PDO::FETCH_ASSOC);
            return $row['id'];  
        }

        return null;  
    }
    public function addMember($name, $position, $course, $year, $email, $phoneNumber, $address, $organizationName, $imagePath) {
        try {
            // Validate required fields
            if (empty($name) || empty($position) || empty($course) || empty($year) || empty($email) || empty($phoneNumber) || empty($address) || empty($organizationName)) {
                return "Error: All fields are required.";
            }
    
            // Validate email format
            if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
                return "Error: Invalid email format.";
            }
    
            // Get organization ID
            $orgsId = $this->getOrgIdByName($organizationName);
            if ($orgsId === null) {
                return "Error: Organization does not exist.";
            }
    
            // Check if the email or name already exists
            $checkQuery = "SELECT COUNT(*) FROM orgs_member WHERE email = :email OR name = :name";
            $checkStmt = $this->conn->prepare($checkQuery);
            $checkStmt->bindParam(':email', $email);
            $checkStmt->bindParam(':name', $name);
            $checkStmt->execute();
            $count = $checkStmt->fetchColumn();
    
            if ($count > 0) {
                return "Error: Email or name already exists.";
            }
    
            // Proceed with adding the member
            $query = "INSERT INTO orgs_member (name, position, course, year, email, phone_number, address, image, orgs_id) 
                      VALUES (:name, :position, :course, :year, :email, :phone_number, :address, :image, :orgs_id)";
            $stmt = $this->conn->prepare($query);
            $stmt->bindParam(':name', $name);
            $stmt->bindParam(':position', $position);
            $stmt->bindParam(':course', $course);
            $stmt->bindParam(':year', $year);
            $stmt->bindParam(':email', $email);
            $stmt->bindParam(':phone_number', $phoneNumber);
            $stmt->bindParam(':address', $address);
            $stmt->bindParam(':image', $imagePath);
            $stmt->bindParam(':orgs_id', $orgsId);
    
            if ($stmt->execute()) {
                return true;  
            } else {
                return "Error: Failed to add member.";
            }
        } catch (PDOException $e) {
            return "Database Error: " . $e->getMessage();
        }
    }
        

    public function addPosition($positionName, $organizationName) {
        $orgsId = $this->getOrgIdByName($organizationName);
        if ($orgsId === null) {
            return false;  
        }

        $query = "INSERT INTO orgs_position (organization_id, position_name) VALUES (:organization_id, :position_name)";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':organization_id', $orgsId);
        $stmt->bindParam(':position_name', $positionName);

        return $stmt->execute();
    }


function updateOrganizationDetails($conn, $organization_name, $organization_mission, $organization_vision, $organization_goal) {
    try {
        $sql = "UPDATE orgs_user 
                SET organization_mission = :organization_mission, 
                    organization_vision = :organization_vision, 
                    organization_goal = :organization_goal
                WHERE organization_name = :organization_name";

        $stmt = $conn->prepare($sql);
        $stmt->bindParam(':organization_mission', $organization_mission, PDO::PARAM_STR);
        $stmt->bindParam(':organization_vision', $organization_vision, PDO::PARAM_STR);
        $stmt->bindParam(':organization_goal', $organization_goal, PDO::PARAM_STR);
        $stmt->bindParam(':organization_name', $organization_name, PDO::PARAM_STR);
        
        if ($stmt->execute()) {
            $success_message = "Organization details updated successfully!";
        } else {
            $error_message   = "Update failed. Please try again.";
        }
    } catch (PDOException $e) {
        $_SESSION['error_message'] = "Database error: " . $e->getMessage();
    }
}









    public function insertEvent($event_name, $event_date, $organization_name) {
        $date_parts = explode('-', $event_date);
        $event_month = $date_parts[1];
        $event_day = $date_parts[2];

        $query = "INSERT INTO calendar_event (event_name, event_month, event_day, created_at, organization_name) 
                  VALUES (:event_name, :event_month, :event_day, NOW(), :organization_name)";
        
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':event_name', $event_name);
        $stmt->bindParam(':event_month', $event_month);
        $stmt->bindParam(':event_day', $event_day);
        $stmt->bindParam(':organization_name', $organization_name);

        return $stmt->execute(); 
    }

    

}


?>
