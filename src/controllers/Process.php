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

    public function addMember($name, $position, $courseYear, $email, $phoneNumber, $address, $organizationName, $imagePath) {
        $orgsId = $this->getOrgIdByName($organizationName);
        if ($orgsId === null) {
            return false;  
        }
        $query = "INSERT INTO orgs_member (name, position, course_year, email, phone_number, address, image, orgs_id) 
                VALUES (:name, :position, :course_year, :email, :phone_number, :address, :image, :orgs_id)";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':name', $name);
        $stmt->bindParam(':position', $position);
        $stmt->bindParam(':course_year', $courseYear);
        $stmt->bindParam(':email', $email);
        $stmt->bindParam(':phone_number', $phoneNumber);
        $stmt->bindParam(':address', $address);
        $stmt->bindParam(':image', $imagePath);
        $stmt->bindParam(':orgs_id', $orgsId);

        return $stmt->execute();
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
}
?>
