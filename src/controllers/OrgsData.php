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
                    er.start_time, er.end_time, er.event_description, er.status,
                    er.expected_participants, er.revision_comment, er.rationale, er.objectives,
                    el.building_name, el.room_number, el.specific_location, 
                    ef.safety_check, ef.additional_files, ef.agenda_file, ef.event_picture,
                    eo.organization_name, eo.role,  
                    eq.equipment_name, eq.requested_quantity, eq.equipment_id
                FROM event_request er
                LEFT JOIN event_location el ON er.event_id = el.event_id
                LEFT JOIN event_files ef ON er.event_id = ef.event_id
                LEFT JOIN event_organization eo ON er.event_id = eo.event_id
                LEFT JOIN equipment_request eq ON er.event_id = eq.event_id
                WHERE eo.organization_name = :organization_name
                ORDER BY er.event_id DESC";  
    
        $stmt = $conn->prepare($sql);
        $stmt->bindParam(':organization_name', $organization_name, PDO::PARAM_STR);
        $stmt->execute();
    
        $events = []; // Store structured event data
    
        while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
            $event_id = $row['event_id'];
    
            // If event is not added yet, initialize it
            if (!isset($events[$event_id])) {
                $events[$event_id] = [
                    'event_id' => $row['event_id'],
                    'event_name' => $row['event_name'],
                    'start_date' => $row['start_date'],
                    'end_date' => $row['end_date'],
                    'start_time' => $row['start_time'],
                    'end_time' => $row['end_time'],
                    'event_description' => $row['event_description'],
                    'status' => $row['status'],
                    'expected_participants' => $row['expected_participants'],
                    'revision_comment' => $row['revision_comment'],
                    'rationale' => $row['rationale'],
                    'objectives' => $row['objectives'],
                    'building_name' => $row['building_name'],
                    'room_number' => $row['room_number'],
                    'specific_location' => $row['specific_location'],
                    'safety_check' => $row['safety_check'],
                    'additional_files' => $row['additional_files'],
                    'agenda_file' => $row['agenda_file'],
                    'event_picture' => $row['event_picture'],
                    'organization_name' => $row['organization_name'],
                    'role' => $row['role'],
                    'equipments' => [] // Initialize as an empty array
                ];
            }
    
            // Add equipment only if it exists
            if (!empty($row['equipment_id'])) {
                $events[$event_id]['equipments'][] = [
                    'equipment_name' => $row['equipment_name'],
                    'requested_quantity' => $row['requested_quantity'],
                    'equipment_id' => $row['equipment_id']
                ];
            }
        }
    
        return array_values($events); // Reset keys for JSON encoding
    }
    

    
    function fetchOrganizationDetails($conn, $organization_name) {
        $sql = "SELECT 
                    id, organization_name, organization_coordinator, 
                    organization_email, img_org, organization_details, 
                    organization_mission, organization_vision, organization_goal  
                FROM orgs_user 
                WHERE organization_name = :organization_name";  
    
        $stmt = $conn->prepare($sql);
        $stmt->bindParam(':organization_name', $organization_name, PDO::PARAM_STR);
        $stmt->execute();
        
        return $stmt->fetch(PDO::FETCH_ASSOC); 
    }
    
    


    function getCalendarEvents($conn) {
    try {
        // Prepare the SQL query to fetch the necessary fields
        $sql = "SELECT id, event_name, event_date, created_at, organization_name FROM calendar_events";
        $stmt = $conn->prepare($sql);
        $stmt->execute();

        // Fetch all results as an associative array
        $events = $stmt->fetchAll(PDO::FETCH_ASSOC);
        
        // Return the events array
        return $events;
    } catch (PDOException $e) {
        // Handle any errors (e.g., database connection issues)
        echo "Error: " . $e->getMessage();
        return false;
    }
    }


function getMembersWithPosition( $conn , $organization_name) {
    // SQL query to join orgs_member and orgs_position based on position_id and orgs_id
    $query = "
        SELECT 
            m.id AS member_id, 
            m.name AS member_name, 
            m.position AS member_position, 
            m.course, 
            m.year, 
            m.email, 
            m.phone_number, 
            m.address, 
            m.image, 
            m.orgs_id, 
            p.position_name
        FROM 
            orgs_member m
        JOIN 
            orgs_position p ON m.position = p.position_id
        WHERE 
            m.orgs_id IN (SELECT id FROM orgs_user WHERE organization_name = :organization_name)
    ";
    
    // Prepare the statement
    $stmt = $conn->prepare($query);
    $stmt->bindParam(':organization_name', $organization_name, PDO::PARAM_STR);
    $stmt->execute();
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}
function getTotalStatusOrganization($conn, $organization_name) {
    $statuses = ['Approved', 'Revised'];
    $totals = ['Approved' => 0, 'Revised' => 0, 'all' => 0, 'events' => []];

    $stmt = $conn->prepare("SELECT event_id FROM event_organization WHERE organization_name = ?");
    $stmt->execute([$organization_name]);
    $event_ids = $stmt->fetchAll(PDO::FETCH_COLUMN);

    if (empty($event_ids)) {
        return $totals; // Return default values instead of an error
    }

    $event_id_placeholders = implode(',', array_fill(0, count($event_ids), '?'));

    foreach ($statuses as $status) {
        $stmt = $conn->prepare("
            SELECT COUNT(*) AS total 
            FROM event_request 
            WHERE status = ? AND event_id IN ($event_id_placeholders)
        ");
        $stmt->execute(array_merge([$status], $event_ids));
        $result = $stmt->fetch();
        $totals[$status] = $result['total'] ?? 0;
    }

    $stmt = $conn->prepare("
        SELECT COUNT(*) AS total 
        FROM event_request 
        WHERE event_id IN ($event_id_placeholders)
    ");
    $stmt->execute($event_ids);
    $result = $stmt->fetch();
    $totals['all'] = $result['total'] ?? 0;

    $stmt = $conn->prepare("
        SELECT * FROM event_request 
        WHERE event_id IN ($event_id_placeholders)
    ");
    $stmt->execute($event_ids);
    $totals['events'] = $stmt->fetchAll(PDO::FETCH_ASSOC); 

    return $totals;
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
      function getTotalByStatus($conn) {
        $statuses = ['approved', 'revise', 'pending', 'upcoming', 'complete'];
        $totals = [];
    
        foreach ($statuses as $status) {
            $stmt = $conn->prepare("SELECT COUNT(*) AS total FROM event_request WHERE status = ?");
            $stmt->execute([$status]);
            $result = $stmt->fetch();
            $totals[$status] = $result['total'] ?? 0;
        }
    
        $stmt = $conn->prepare("SELECT COUNT(*) AS total FROM event_request");
        $stmt->execute();
        $result = $stmt->fetch();
        $totals['all'] = $result['total'] ?? 0;
    
        return $totals;
    }
    
    function getTotalAccounts($conn, $role = null) {
        if ($role) {
            $stmt = $conn->prepare("SELECT COUNT(*) AS total_accounts FROM orgs_user WHERE role = ?");
            $stmt->execute([$role]);
        } else {
            $stmt = $conn->prepare("SELECT COUNT(*) AS total_accounts FROM orgs_user");
            $stmt->execute();
        }
    
        $result = $stmt->fetch();
        return $result['total_accounts'] ?? 0;
    }
    function fetchAllEvents($conn, $role = null) {
        // SQL to fetch all events, including orgs_user details
        $sql = "SELECT 
                    er.event_id, er.event_name, er.start_date, er.end_date, 
                    er.start_time, er.end_time, er.event_description, er.status,
                    el.building_name, el.room_number, el.specific_location, 
                    ef.safety_check, ef.additional_files, ef.agenda_file, 
                    eo.organization_name, eo.role,
                    ou.organization_coordinator, ou.organization_email, 
                    ou.img_org, ou.organization_details, ou.organization_mission, 
                    ou.organization_vision, ou.organization_goal
                FROM event_request er
                LEFT JOIN event_location el ON er.event_id = el.event_id
                LEFT JOIN event_files ef ON er.event_id = ef.event_id
                LEFT JOIN event_organization eo ON er.event_id = eo.event_id
                LEFT JOIN orgs_user ou ON eo.organization_name = ou.organization_name"; 
    
        if ($role) {
            $sql .= " WHERE eo.role = :role";
        }
    
        $sql .= " ORDER BY er.event_id ";  
    
        // Prepare and execute the query
        $stmt = $conn->prepare($sql);
    
        // Bind the role parameter if provided
        if ($role) {
            $stmt->bindParam(':role', $role, PDO::PARAM_STR);
        }
    
        $stmt->execute();
        
        return $stmt->fetchAll(PDO::FETCH_ASSOC);  // Fetch all events and return them
    }
    
    
    function getAccountOrgDetails( $conn) {
        $sql = "
            SELECT 
                cec.id AS cec_id, 
                cec.account_username, 
                cec.account_email, 
                cec.account_password, 
                cec.role, 
                cec.org_id,
                org.id AS org_record_id,
                org.organization_name, 
                org.organization_coordinator, 
                org.organization_email, 
                org.img_org, 
                org.organization_details, 
                org.organization_mission, 
                org.organization_vision, 
                org.organization_goal
            FROM 
                cec_account cec
            JOIN 
                orgs_user org ON cec.org_id = org.org_id
        ";
    
        $stmt = $conn->prepare($sql);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getAccountOrgDetailsById($conn, $orgId) {
        $sql = "
            SELECT 
                cec.id AS cec_id, 
                cec.account_username, 
                cec.account_email, 
                cec.account_password, 
                cec.role, 
                cec.org_id,
                org.id AS org_record_id,
                org.organization_name, 
                org.organization_coordinator, 
                org.organization_email, 
                org.img_org, 
                org.organization_details, 
                org.organization_mission, 
                org.organization_vision, 
                org.organization_goal
            FROM 
                cec_account cec
            JOIN 
                orgs_user org ON cec.org_id = org.org_id
            WHERE 
                org.id = :orgId
        ";  // Make sure this part is correct, particularly the WHERE clause.
    
        $stmt = $conn->prepare($sql);
        $stmt->bindParam(':orgId', $orgId, PDO::PARAM_INT);
        $stmt->execute();
    
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }
    function fetchEventDetailsById($conn, $eventId) {
        $sqlEvent = "SELECT 
                        er.event_id, er.event_name, er.start_date, er.end_date, er.rationale, er.objectives,
                        er.start_time, er.end_time, er.event_description, er.status, er.expected_participants, er.revision_comment,
                        el.building_name, el.room_number, el.specific_location, 
                        ef.safety_check, ef.additional_files, ef.agenda_file, 
                        eo.organization_name, eo.role
                    FROM event_request er
                    LEFT JOIN event_location el ON er.event_id = el.event_id
                    LEFT JOIN event_files ef ON er.event_id = ef.event_id
                    LEFT JOIN event_organization eo ON er.event_id = eo.event_id
                    WHERE er.event_id = :event_id";  
    
        $stmtEvent = $conn->prepare($sqlEvent);
        $stmtEvent->bindParam(':event_id', $eventId, PDO::PARAM_INT);
        $stmtEvent->execute();
        $eventDetails = $stmtEvent->fetch(PDO::FETCH_ASSOC); 
    
        $sqlEquipment = "SELECT equipment_name, requested_quantity , equipment_id
                         FROM equipment_request 
                         WHERE event_id = :event_id";
        
        $stmtEquipment = $conn->prepare($sqlEquipment);
        $stmtEquipment->bindParam(':event_id', $eventId, PDO::PARAM_INT);
        $stmtEquipment->execute();
        $equipments = $stmtEquipment->fetchAll(PDO::FETCH_ASSOC); 
    
        $eventDetails['equipments'] = $equipments;
    
        return $eventDetails;
    }
    
    
    
}
?>