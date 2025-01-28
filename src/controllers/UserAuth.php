<?php
require_once './path/database.php';

class UserAuth {
    private $conn;

    public function __construct($connection) {
        $this->conn = $connection;
    }

    public function login($username, $password) {
        // Start the session for managing user login

        // Check if the email exists in the accounts table
        $stmt = $this->conn->prepare("SELECT * FROM accounts WHERE account_email = ?");
        $stmt->execute([$username]);
        $user = $stmt->fetch();

        // Check if the user exists and verify the password
        if ($user) {
            // Check the password (use password_verify if the password is hashed)
            if ($user['account_password'] == $password) {  // Assuming the password is plain text
                // Set session variables
                $_SESSION['account_email'] = $user['account_email'];
                $_SESSION['role'] = $user['role'];

                // If the user is from 'orgs' role, fetch the organization details
                if ($user['role'] == 'orgs') {
                    // Fetch organization information based on org_id from the accounts table
                    $stmtOrg = $this->conn->prepare("SELECT u.organization_name 
                                                      FROM orgs_user u 
                                                      WHERE u.id = ?");
                    $stmtOrg->execute([$user['org_id']]);  // Use org_id here instead of organization_id
                    $organization = $stmtOrg->fetch();

                    if ($organization) {
                        $_SESSION['organization_name'] = $organization['organization_name'];
                        $_SESSION['organization_id'] = $user['org_id'];  // Store the organization ID
                    } else {
                        return "Organization not found.";
                    }

                    // Redirect to the organization page after successful login
                    header("Location: router.php?page=organization");
                    exit();
                } elseif ($user['role'] == 'admin') {
                    // Redirect to the admin page after successful login
                    header("Location: router.php?page=admin");
                    exit();
                } else {
                    return "Invalid role.";  // Handle invalid role error
                }
            } else {
                return "Invalid password. Please try again."; // Password mismatch error
            }
        } else {
            return "Invalid login. Please try again."; // User not found error
        }
    }
}
?>
