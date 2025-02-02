<?php
require_once './src/path/database.php'; 
require_once './src/controllers/Process.php'; 
require_once './src/controllers/OrgsData.php'; 

session_start();

// Check for session validity
if (!isset($_SESSION['account_email']) || $_SESSION['role'] !== 'orgs') {
    header("Location: router.php?page=login");
    exit();
}

$organization_name = $_SESSION['organization_name'];
$process = new Process($conn);
$orgsData = new orgsData($conn, $organization_name);

// Handle form submission for adding a new position
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['position_name'])) {
    if (isset($_POST['position_id'])) {
        $positionId = $_POST['position_id'];
        $positionName = $_POST['position_name'];

        if (!empty($positionId) && !empty($positionName)) {
            try {
                $query = "UPDATE orgs_position SET position_name = :position_name WHERE position_id = :position_id";
                $stmt = $conn->prepare($query);
                $stmt->bindParam(':position_name', $positionName, PDO::PARAM_STR);
                $stmt->bindParam(':position_id', $positionId, PDO::PARAM_INT);

                if ($stmt->execute()) {
                    header("Location:router.php?page=addPosition");
                    exit();
                } else {
                    $errorMessage = "Error updating position.";
                }
            } catch (PDOException $e) {
                $errorMessage = "Error: " . $e->getMessage();
            }
        }
    } else {
        // If position_id is not set, add a new position
        $position_name = $_POST['position_name'];

        if ($process->addPosition($position_name, $organization_name)) {
            header("Location: router.php?page=addPosition");
            exit();
        } else {
            $errorMessage = "Failed to add position. Please try again.";
        }
    }
}

if (isset($_POST['position_id']) && !empty($_POST['position_id'])) {
    $position_id = intval($_POST['position_id']); 

    $query = "DELETE FROM orgs_position WHERE position_id = :position_id";
    $stmt = $conn->prepare($query);
    
    $stmt->bindValue(':position_id', $position_id, PDO::PARAM_INT);

    if ($stmt->execute()) {
        $deleteMessage = "Position deleted successfully.";
    } else {
        $deleteMessage = "Error deleting position.";
    }
}

$positions = $orgsData->getPositions($organization_name);

// Include header
include './public/component/header.php';
?>

<div class="admin_container">
    <?php include './public/includes/sideBar-orgs.php'; ?>

    <div class="orgs_main">
        <div class="orgs_account_extension">
            <?php include './public/includes/account-header.php' ?>
            
            <div class="orgs-position">
                <div class="position-list">
                    <div class="list-position">
                    <h3>Positions:</h3>

                    <div class="list">
                            <?php if (isset($deleteMessage)) echo "<p>$deleteMessage</p>"; ?>
                            <?php if (isset($errorMessage)) echo "<p>$errorMessage</p>"; ?>
                            
                        
                            <?php if (isset($positions) && is_array($positions) && !empty($positions)): ?>
                                <?php foreach ($positions as $position): ?>
                                    <div class="position-item">
                                        <p><?php echo htmlspecialchars($position['position_name']); ?></p>
                                        <div class="hidden-buttons" style="display: none;">
                                            <!-- Edit Button with the current position_id -->
                                            <button class="edit-hidden" data-id="<?php echo $position['position_id']; ?>" data-name="<?php echo $position['position_name']; ?>"> 
                                                <i class="fa-solid fa-pen"></i> 
                                            </button>
                                            <!-- Delete Button -->
                                            <button class="delete-hidden" data-id="<?php echo $position['position_id']; ?>"> 
                                                <i class="fa-solid fa-trash"></i> 
                                            </button>
                                        </div>
                                    </div>
                                <?php endforeach; ?>
                            <?php else: ?>
                                <p>No positions available.</p>
                            <?php endif; ?>
                        </div>

                       
                        <div class="add-position">
                            <button class="addPositionBtn" onclick="togglePositionForm()">Add Position</button>
                            <button class="editBtn"><i class="fa-solid fa-ellipsis-vertical"></i></button>
                        </div>

                        <div id="position-form" style="display: none;">
                            <form action="" method="POST">
                                <input type="text" name="position_name" placeholder="Enter position" required>
                                <button type="submit">Save Position</button>
                            </form>
                        </div>
                    </div>
                    <?php include './public/includes/modal/addpositionModal.php' ?>
                    <div class="table-position">
                    <table>
                            <thead>
                                <tr>   
                                    <th>ID</th>
                                    <th>Name</th>
                                    <th>Position</th>
                                    <th>Email</th>
                                    <th>Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if (count($members) > 0): ?>
                                    <?php $counter = 1; // Initialize counter ?>
                                    <?php foreach ($members as $member): ?>
                                        <tr>
                                            <td><?php echo $counter++; ?></td> <!-- Incremental ID number -->
                                            <td><?php echo htmlspecialchars($member['name']); ?></td>
                                            <td><?php echo htmlspecialchars($member['position']); ?></td>
                                            <td><?php echo htmlspecialchars($member['email']); ?></td>
                                            <td>
                                            <button><i class="fas fa-edit"></i> </button> 
                                            <button><i class="fas fa-trash-alt"></i> </button> 
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
                                <?php else: ?>
                                    <tr>
                                        <td colspan="5">No members found.</td>
                                    </tr>
                                <?php endif; ?>
                            </tbody>
                        </table>

                    </div>

                </div>
            </div>
        </div>
    </div>
</div>

<div class="overlay" id="overlay" onclick="togglePositionForm()"></div>
<script src="./public/asset/js/function.js"></script>
<script>
 
 document.addEventListener('DOMContentLoaded', function() {
    const editButtons = document.querySelectorAll('.edit-hidden');

    editButtons.forEach(button => {
        button.addEventListener('click', function() {
            const positionId = this.getAttribute('data-id');
            const positionName = this.getAttribute('data-name');

            // Set values in the modal
            document.getElementById('position_id').value = positionId;
            document.getElementById('position_name').value = positionName;

            // Display the modal
            document.getElementById('editModal').style.display = 'block';
        });
    });
});
document.addEventListener('DOMContentLoaded', function() {
    const editButtons = document.querySelectorAll('.edit-hidden');

    editButtons.forEach(button => {
        button.addEventListener('click', function() {
            const positionId = this.getAttribute('data-id');
            const positionName = this.getAttribute('data-name');

            // Set values in the modal
            document.getElementById('position_id').value = positionId;
            document.getElementById('position_name').value = positionName;

            // Display the modal
            document.getElementById('editModal').style.display = 'block';
        });
    });
});
var modal = document.getElementById('editModal');

// Get the button that opens the modal (you can trigger it via button or link)
var btn = document.querySelector('.edit-hidden');  // Make sure this class matches your edit button

// Get the <span> element that closes the modal
var closeBtn = document.querySelector('.close-btn');

// When the user clicks the edit button, open the modal
btn.onclick = function() {
    // Get the current position details from the button's data attributes
    var positionId = this.getAttribute('data-id');
    var positionName = this.getAttribute('data-name');
    
    // Set the position id and name in the modal fields
    document.getElementById('position_id').value = positionId;
    document.getElementById('position_name').value = positionName;

    // Show the modal
    modal.style.display = 'block';
}

// When the user clicks on <span> (x), close the modal
closeBtn.onclick = function() {
    modal.style.display = 'none';
}

// When the user clicks anywhere outside of the modal, close it
window.onclick = function(event) {
    if (event.target == modal) {
        modal.style.display = 'none';
    }
}
</script>
</body>
</html>
