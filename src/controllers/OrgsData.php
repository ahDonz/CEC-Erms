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
    
   


    
}
?>
