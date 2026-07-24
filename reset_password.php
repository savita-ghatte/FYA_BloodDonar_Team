<?php
/**
 * Reset Password Processor
 * Location: C:\xampp\htdocs\FYA_BloodDonar_Team\reset_password.php
 */

require_once 'includes/session.php';
require_once 'includes/functions.php';
require_once 'config/db.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = sanitize($_POST['email'] ?? '');
    
    if (isEmpty($email) || !validateEmail($email)) {
        setFlashMessage('error', 'Please enter a valid email address.');
        header('Location: forgot_password.php');
        exit();
    }
    
    try {
        // Check if user exists
        $stmt = $pdo->prepare("SELECT user_id, first_name FROM users WHERE email = ?");
        $stmt->execute([$email]);
        $user = $stmt->fetch();
        
        if ($user) {
            // Generate a reset token (simplified)
            $token = bin2hex(random_bytes(32));
            
            // Store token in session for simplicity
            $_SESSION['reset_token'] = $token;
            $_SESSION['reset_email'] = $email;
            
            setFlashMessage('success', 'Password reset link has been sent to your email. (Demo: Use the link below)');
            
            // For demo purposes, show the reset link
            echo "<div style='max-width:600px;margin:50px auto;background:white;padding:30px;border-radius:10px;box-shadow:0 5px 20px rgba(0,0,0,0.1);text-align:center;'>";
            echo "<h2>📧 Demo Reset Link</h2>";
            echo "<p style='margin:20px 0;'>Click the link below to reset your password:</p>";
            echo "<a href='reset_password.php?token=" . $token . "' style='display:inline-block;padding:12px 30px;background:#3498db;color:white;text-decoration:none;border-radius:5px;'>Reset Password</a>";
            echo "<p style='margin-top:20px;color:#999;font-size:14px;'><a href='login.php'>← Back to Login</a></p>";
            echo "</div>";
            exit();
        } else {
            // Check if donor exists
            $stmt = $pdo->prepare("SELECT donor_id, first_name FROM donors WHERE email = ?");
            $stmt->execute([$email]);
            $donor = $stmt->fetch();
            
            if ($donor) {
                setFlashMessage('success', 'Password reset link has been sent to your email.');
            } else {
                setFlashMessage('error', 'No account found with this email address.');
            }
        }
    } catch (PDOException $e) {
        setFlashMessage('error', 'Database error occurred. Please try again.');
    }
}

header('Location: forgot_password.php');
exit();
?>