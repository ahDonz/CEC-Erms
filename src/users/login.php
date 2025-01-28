<?php
session_start(); 
include './src/path/database.php';
include './src/controllers/UserAuth.php';

$error = ''; 

// If the form is submitted (POST request)
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = $_POST['username'] ?? '';
    $password = $_POST['password'] ?? '';

    $auth = new UserAuth($conn);
    $error = $auth->login($username, $password);  
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login</title>
    <link rel="stylesheet" href="./public/asset/css/main.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
</head>
<body>
    <div class="login-container">
        <div class="login-design">
            <div class="login-box1"></div>
            <div class="login-box2"></div>
        </div>

        <div class="login-form">
            <h2 class="login-title">Login</h2>
            <?php if (!empty($error)): ?>
                <div class="error-message"><?php echo $error; ?></div>
            <?php endif; ?>
            <form action="" method="POST">
                <div class="input-group username-group">
                    <label for="username" class="input-label">Email</label>
                    <div class="icon-input">
                        <input type="text" id="username" name="username" class="input-field" required>
                        <i class="fas fa-envelope input-icon"></i>
                    </div>
                </div>
                <div class="input-group password-group">
                    <label for="password" class="input-label">Password</label>
                    <div class="icon-input">
                        <input type="password" id="password" name="password" class="input-field" required>
                        <i class="fas fa-lock input-icon"></i>
                        <i class="fas fa-eye toggle-password" id="togglePassword"></i>
                    </div>
                </div>
                <div class="forgot-password">
                    <a href="forgot-password.php">Forgot Password?</a>
                </div>
                <div class="input-group submit-group">
                    <button type="submit" class="submit-button">Login</button>
                </div>
            </form>
            <script src="./public/asset/js/function.js"></script>
            <script>
                 const passwordInput = document.getElementById('password');
        const togglePassword = document.getElementById('togglePassword');

        togglePassword.addEventListener('click', function () {
            const type = passwordInput.type === 'password' ? 'text' : 'password';
            passwordInput.type = type;
            
            //changing the icon
            this.classList.toggle('fa-eye');
            this.classList.toggle('fa-eye-slash');
        });
            </script>
        </div>
    </div>
</body>
</html>  
