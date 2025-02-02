<?php
// Include necessary files
require_once './src/path/database.php'; // Make sure this file includes the correct database connection
require_once './src/controllers/OrgsData.php';

session_start();

if (!isset($_SESSION['account_email']) || $_SESSION['role'] !== 'orgs') {
    header("Location: router.php?page=login");
    exit();
}

$organization_name = $_SESSION['organization_name'];

include './public/component/header.php';
// Fetch organization data
$query = "SELECT * FROM orgs_user";
$stmt = $conn->prepare($query);
$stmt->execute();
$organizations = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<div class="admin_container">
    <?php include './public/includes/sideBar-orgs.php'; ?>

    <div class="orgs_main">
        <div class="orgs_account_extension">
        <?php include './public/includes/account-header.php'?>

            <div class="orgs-details">
                <h3>Member Details</h3>
                <div class="detail-table">
                    <table>
                        <thead>
                            <tr>
                                <th>Name</th>
                                <th>Position</th>
                                <th>Course/Year</th>
                                <th>Email</th>
                                <th>Phone Number</th>
                                <th>Address</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (count($members) > 0): ?>
                                <?php foreach ($members as $member): ?>
                                    <tr>
                                        <td><?php echo htmlspecialchars($member['name']); ?></td>
                                        <td><?php echo htmlspecialchars($member['position']); ?></td>
                                        <td><?php echo htmlspecialchars($member['course_year']); ?></td>
                                        <td><?php echo htmlspecialchars($member['email']); ?></td>
                                        <td><?php echo htmlspecialchars($member['phone_number']); ?></td>
                                        <td><?php echo htmlspecialchars($member['address']); ?></td>
                                        <td>
                                        <button class="view-btn"> <i class="fas fa-eye"></i>  </button>

                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php else: ?>
                                <tr>
                                    <td colspan="7">No members found.</td>
                                </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
