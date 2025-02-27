<?php
require_once './src/path/database.php';

class UserAuth {
    private $conn;

    public function __construct($connection) {
        $this->conn = $connection;
    }   

    public function login($username, $password) {
        // Check if the email exists in the accounts table
        $stmt = $this->conn->prepare("SELECT * FROM cec_account WHERE account_email = ?");
        $stmt->execute([$username]);
        $user = $stmt->fetch();

        // Check if the user exists and verify the password
        if ($user) {
            // Verify the password (use password_verify if hashed)
            if ($user['account_password'] === $password) { // Assuming plain text (not recommended)
                
                // Set session variables
                $_SESSION['account_email'] = $user['account_email'];
                $_SESSION['role'] = $user['role'];
                $_SESSION['account_name'] = $user['account_name']; // Store the account name

                // Redirect based on the role
                switch ($user['role']) {
                    case 'orgs':
                    case 'dept':
                        $stmtOrg = $this->conn->prepare("SELECT organization_name FROM orgs_user WHERE id = ?");
                        $stmtOrg->execute([$user['org_id']]);
                        $organization = $stmtOrg->fetch();

                        if ($organization) {
                            $_SESSION['organization_name'] = $organization['organization_name'];
                            $_SESSION['organization_id'] = $user['org_id'];
                            header("Location: router.php?page=organization");
                        } else {
                            return "Organization not found.";
                        }
                        break;

                        case 'admin':
                            // Check if the admin has an associated organization
                            $stmtOrg = $this->conn->prepare("SELECT organization_name FROM orgs_user WHERE id = ?");
                            $stmtOrg->execute([$user['org_id']]);
                            $organization = $stmtOrg->fetch();
                        
                            // Set organization name, default to "Sas" if not found
                            $_SESSION['organization_name'] = $organization['organization_name'] ?? "Sas";
                            $_SESSION['organization_id'] = $user['org_id'] ?? null;
                        
                            header("Location: router.php?page=admin");
                        break;

                    case 'super':
                        $_SESSION['super'] = true; // Extra session flag for super users
                        header("Location: router.php?page=admin");
                    
                        break;

                    default:
                        return "Invalid role.";
                }
                exit();
            } else {
                return "Invalid password. Please try again.";
            }
        } else {
            return "Invalid login. Please try again.";
        }
    }
}
?>
