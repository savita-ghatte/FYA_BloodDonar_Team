<?php
/**
 * Login Page - Modern Design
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
    <link rel="stylesheet" href="assets/css/main.css">
    <style>
        body {
            background: linear-gradient(135deg, #0f172a 0%, #1e1b4b 100%);
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 40px 20px;
        }
        .login-glass-card {
            background: rgba(255, 255, 255, 0.96);
            backdrop-filter: blur(16px);
            border-radius: var(--radius-lg);
            padding: 40px;
            width: 100%;
            max-width: 440px;
            box-shadow: 0 20px 50px rgba(0, 0, 0, 0.3);
            border: 1px solid rgba(255, 255, 255, 0.2);
        }
    </style>
</head>
<body>
    <div class="login-glass-card">
        <div style="text-align:center;margin-bottom:30px;">
            <div class="logo-icon" style="margin:0 auto 12px auto;width:54px;height:54px;font-size:26px;">
                <i class="fa-solid fa-droplet"></i>
            </div>
            <h1 style="font-size:26px;color:var(--text-primary);">Welcome Back</h1>
            <p style="color:var(--text-muted);font-size:14px;margin-top:4px;">Sign in to your Blood Donor Finder account</p>
        </div>

        <?php if ($flash_message): ?>
            <div style="padding:12px;border-radius:var(--radius-md);margin-bottom:20px;font-size:14px;<?php echo $flash_message['type'] === 'error' ? 'background:#fee2e2;color:#991b1b;' : 'background:#dcfce7;color:#15803d;'; ?>">
                <?php echo htmlspecialchars($flash_message['message']); ?>
            </div>
        <?php endif; ?>

        <?php if (!empty($errors['login'])): ?>
            <div style="background:#fee2e2;color:#991b1b;padding:12px;border-radius:var(--radius-md);margin-bottom:20px;font-size:14px;">
                <?php echo htmlspecialchars($errors['login']); ?>
            </div>
        <?php endif; ?>

        <form action="authentication/login.php" method="POST">
            <div class="form-group-custom">
                <label for="email" class="form-label-custom">Email Address</label>
                <input type="email" id="email" name="email" placeholder="Enter your email" 
                       value="<?php echo htmlspecialchars($email); ?>" class="form-control-custom" required>
            </div>

            <div class="form-group-custom">
                <label for="password" class="form-label-custom">Password</label>
                <input type="password" id="password" name="password" placeholder="Enter your password" class="form-control-custom" required>
            </div>

            <button type="submit" class="btn-primary-gradient" style="margin-top:10px;">
                <i class="fa-solid fa-right-to-bracket"></i> Sign In
            </button>
        </form>

        <div style="text-align:center;margin-top:24px;padding-top:20px;border-top:1px solid #f1f5f9;font-size:14px;">
            <p style="color:var(--text-secondary);">Don't have an account? <a href="register.php" style="color:var(--primary);font-weight:700;text-decoration:none;">Register here</a></p>
            <p style="margin-top:8px;"><a href="index.php" style="color:var(--text-muted);text-decoration:none;font-size:13px;">← Back to Home</a></p>
        </div>
    </div>
</body>
</html>