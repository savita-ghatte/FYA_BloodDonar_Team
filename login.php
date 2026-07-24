<?php
/**
 * Login Page
 * Location: C:\xampp\htdocs\FYA_BloodDonar_Team\login.php
 */

require_once 'includes/session.php';
require_once 'includes/functions.php';

if (isLoggedIn()) {
    if (isAdmin()) {
        header('Location: admin/dashboard.php');
    } else {
        header('Location: dashboard.php');
    }
    exit();
}

$errors = $_SESSION['login_errors'] ?? [];
$email = $_SESSION['login_email'] ?? '';
$flash_message = getFlashMessage();
unset($_SESSION['login_errors']);
unset($_SESSION['login_email']);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Blood Donor Finder</title>
    <link rel="stylesheet" href="assets/css/style.css">
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            padding: 20px;
        }
        .login-container {
            background: white;
            padding: 40px;
            border-radius: 12px;
            box-shadow: 0 20px 60px rgba(0,0,0,0.3);
            width: 100%;
            max-width: 420px;
        }
        .logo { text-align: center; margin-bottom: 30px; }
        .logo .icon { font-size: 50px; display: block; margin-bottom: 10px; }
        .logo h1 { font-size: 28px; color: #e74c3c; }
        .logo p { color: #666; font-size: 14px; margin-top: 5px; }
        .form-group { margin-bottom: 20px; }
        .form-group label { display: block; margin-bottom: 6px; color: #333; font-weight: 600; font-size: 14px; }
        .form-group input {
            width: 100%;
            padding: 12px 15px;
            border: 2px solid #e0e0e0;
            border-radius: 8px;
            font-size: 16px;
            transition: border-color 0.3s;
        }
        .form-group input:focus { border-color: #667eea; outline: none; }
        .form-group .error-text { color: #e74c3c; font-size: 13px; margin-top: 5px; display: block; }
        .form-group .error-input { border-color: #e74c3c; }
        .btn-login {
            width: 100%;
            padding: 14px;
            background: #e74c3c;
            color: white;
            border: none;
            border-radius: 8px;
            font-size: 18px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s;
        }
        .btn-login:hover { background: #c0392b; transform: translateY(-2px); }
        .links { text-align: center; margin-top: 20px; }
        .links a { color: #667eea; text-decoration: none; font-size: 14px; }
        .links a:hover { text-decoration: underline; }
        .links p { margin-top: 10px; color: #666; font-size: 14px; }
        .alert {
            padding: 12px 15px;
            border-radius: 8px;
            margin-bottom: 20px;
            font-size: 14px;
        }
        .alert-success { background: #d4edda; color: #155724; border: 1px solid #c3e6cb; }
        .alert-danger { background: #f8d7da; color: #721c24; border: 1px solid #f5c6cb; }
        .alert-warning { background: #fff3cd; color: #856404; border: 1px solid #ffc107; }
        .alert-info { background: #d1ecf1; color: #0c5460; border: 1px solid #bee5eb; }
        .login-error {
            background: #f8d7da;
            color: #721c24;
            padding: 10px 15px;
            border-radius: 8px;
            margin-bottom: 20px;
            font-size: 14px;
            border: 1px solid #f5c6cb;
        }
        .back-home { text-align: center; margin-top: 15px; padding-top: 15px; border-top: 1px solid #eee; }
        .back-home a { color: #999; text-decoration: none; font-size: 13px; }
        .back-home a:hover { color: #333; }
    </style>
</head>
<body>
    <div class="login-container">
        <div class="logo">
            <span class="icon">🩸</span>
            <h1>Blood Donor Finder</h1>
            <p>Welcome back! Please login to continue</p>
        </div>
        
        <?php if ($flash_message): ?>
            <div class="alert alert-<?php echo $flash_message['type']; ?>">
                <?php echo $flash_message['message']; ?>
            </div>
        <?php endif; ?>
        
        <?php if (!empty($errors['login'])): ?>
            <div class="login-error"><?php echo $errors['login']; ?></div>
        <?php endif; ?>
        
        <form action="authentication/login.php" method="POST">
            <div class="form-group">
                <label for="email">Email Address</label>
                <input type="email" id="email" name="email" placeholder="Enter your email" 
                       value="<?php echo htmlspecialchars($email); ?>"
                       class="<?php echo isset($errors['email']) ? 'error-input' : ''; ?>" required>
                <?php if (isset($errors['email'])): ?>
                    <span class="error-text"><?php echo $errors['email']; ?></span>
                <?php endif; ?>
            </div>
            
            <div class="form-group">
                <label for="password">Password</label>
                <input type="password" id="password" name="password" placeholder="Enter your password"
                       class="<?php echo isset($errors['password']) ? 'error-input' : ''; ?>" required>
                <?php if (isset($errors['password'])): ?>
                    <span class="error-text"><?php echo $errors['password']; ?></span>
                <?php endif; ?>
            </div>
            
            <button type="submit" class="btn-login">Login</button>
        </form>
        
        <div class="links">
            <p>Don't have an account? <a href="register.php">Register here</a></p>
            <p><a href="forgot_password.php">Forgot Password?</a></p>
        </div>
        
        <div class="back-home">
            <a href="index.php">← Back to Home</a>
        </div>
    </div>
</body>
</html>