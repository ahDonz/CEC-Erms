<?php
require_once './src/path/database.php'; 

class orgsData {
    private $db;
    private $organizationName;

    public function __construct($conn, $organizationName) {
        $this->db = $conn;
        $this->organizationName = $organizationName;
    }

    public function getOrganizationData() {
        $sqlOrg = "SELECT * FROM orgs_user WHERE organization_name = :organization_name";
        $stmtOrg = $this->db->prepare($sqlOrg);
        $stmtOrg->bindParam(':organization_name', $this->organizationName);
        $stmtOrg->execute();
        $organizationData = $stmtOrg->fetch(PDO::FETCH_ASSOC);

        if (!$organizationData) {
            return ['error' => 'Organization not found'];
        }

        return $organizationData;
    }

    public function getMembersData($orgs_id) {
        $sqlMembers = "SELECT * FROM orgs_member WHERE orgs_id = :orgs_id";
        $stmtMembers = $this->db->prepare($sqlMembers);
        $stmtMembers->bindParam(':orgs_id', $orgs_id);
        $stmtMembers->execute();
        $membersData = $stmtMembers->fetchAll(PDO::FETCH_ASSOC);

        return $membersData;
    }

    public function getPositions($organization_name) {
        $sqlPositions = "SELECT * FROM orgs_position  WHERE organization_id = :organization_id";
        $stmtPositions = $this->db->prepare($sqlPositions);
        
        $organizationData = $this->getOrganizationData(); 
        $stmtPositions->bindParam(':organization_id', $organizationData['id']); 
        $stmtPositions->execute();
        $positions = $stmtPositions->fetchAll(PDO::FETCH_ASSOC);
                    
        return $positions; 
    }
    public function getOrganizationAndMembers() {

        $organizationData = $this->getOrganizationData();
        if (isset($organizationData['error'])) {
            return $organizationData; 
        }
        $membersData = $this->getMembersData($organizationData['id']);
        $positions = $this->getPositions($organizationData['id']);
        return [
            'organization' => $organizationData,
            'members' => $membersData,
            'positions' => $positions
        ];
    }
    
    public function getpositionOrgs() {
        $sql = "SELECT p.position_id, p.position_name 
                FROM orgs_position p
                INNER JOIN orgs_user o ON p.organization_id = o.id
                WHERE o.organization_name = :organization_name";
        
        $stmt = $this->db->prepare($sql);
        
        $stmt->bindParam(':organization_name', $this->organizationName, PDO::PARAM_STR);
        
        $stmt->execute();
        
        $positions = $stmt->fetchAll(PDO::FETCH_ASSOC);
        
        return $positions;
    }
    
   
    function fetchEventRequests($conn, $organization_name) {
        $sql = "SELECT 
                    er.event_id, er.event_name, er.start_date, er.end_date, 
                    er.start_time, er.end_time, er.event_description, er.status ,
                    el.building_name, el.room_number, el.specific_location, 
                    ef.safety_check, ef.additional_files, ef.agenda_file, 
                    eo.organization_name, eo.role  
                FROM event_request er
                LEFT JOIN event_location el ON er.event_id = el.event_id
                LEFT JOIN event_files ef ON er.event_id = ef.event_id
                LEFT JOIN event_organization eo ON er.event_id = eo.event_id
                WHERE eo.organization_name = :organization_name
                ORDER BY er.start_date DESC";  
    
        $stmt = $conn->prepare($sql);
        
        $stmt->bindParam(':organization_name', $organization_name, PDO::PARAM_STR);
        
        $stmt->execute();
        
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
   
}






class orgsDetails  {
    private  $db;
        public function __construct($conn){
                $this->db = $conn;
        }
            

    function fetchEventRequests($conn) {
        $sql = "SELECT 
                    er.event_id, er.event_name, er.start_date, er.end_date, 
                    er.start_time, er.end_time, er.event_description, er.status,
                    el.building_name, el.room_number, el.specific_location, 
                    ef.safety_check, ef.additional_files, ef.agenda_file, 
                    eo.organization_name, eo.role,
                    o.img_org, o.organization_coordinator, o.organization_email, 
                    o.organization_details, o.organization_mission, o.organization_vision, o.organization_goal
                FROM event_request er
                LEFT JOIN event_location el ON er.event_id = el.event_id
                LEFT JOIN event_files ef ON er.event_id = ef.event_id
                LEFT JOIN event_organization eo ON er.event_id = eo.event_id
                LEFT JOIN orgs_user o ON eo.organization_name = o.organization_name";  
        
        $stmt = $conn->prepare($sql);
        $stmt->execute();
        
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
      }
}
?>
