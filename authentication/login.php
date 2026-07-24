<?php
/**
 * Login Processor
 * Location: C:\xampp\htdocs\FYA_BloodDonar_Team\authentication\login.php
 */

require_once __DIR__ . '/../includes/session.php';
require_once __DIR__ . '/../includes/functions.php';
require_once __DIR__ . '/../config/db.php';

if (isLoggedIn()) {
    if (isAdmin()) {
        header('Location: ../admin/dashboard.php');
    } else {
        header('Location: ../dashboard.php');
    }
    exit();
}

$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    
    $email = sanitize($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';
    
    if (isEmpty($email)) {
        $errors['email'] = 'Email is required';
    } elseif (!validateEmail($email)) {
        $errors['email'] = 'Please enter a valid email address';
    }
    
    if (isEmpty($password)) {
        $errors['password'] = 'Password is required';
    }
    
    if (empty($errors)) {
        try {
            // Check users table
            $stmt = $pdo->prepare("SELECT user_id, first_name, last_name, email, password, status FROM users WHERE email = ?");
            $stmt->execute([$email]);
            $user = $stmt->fetch();
            
            if ($user) {
                if ($user['status'] === 'Inactive') {
                    $errors['login'] = 'Your account is inactive. Please contact support.';
                } elseif (verifyPassword($password, $user['password'])) {
                    $_SESSION['user_id'] = $user['user_id'];
                    $_SESSION['user_name'] = $user['first_name'] . ' ' . $user['last_name'];
                    $_SESSION['user_email'] = $user['email'];
                    $_SESSION['user_type'] = 'user';
                    
                    logLogin($pdo, $user['user_id'], 'User');
                    setFlashMessage('success', 'Welcome back, ' . $user['first_name'] . '!');
                    header('Location: ../dashboard.php');
                    exit();
                } else {
                    $errors['login'] = 'Invalid email or password';
                }
            } else {
                // Check admins table
                $stmt = $pdo->prepare("SELECT admin_id, username, full_name, email, password, status FROM admins WHERE email = ?");
                $stmt->execute([$email]);
                $admin = $stmt->fetch();
                
                if ($admin && verifyPassword($password, $admin['password']) && $admin['status'] === 'Active') {
                    $_SESSION['user_id'] = $admin['admin_id'];
                    $_SESSION['user_name'] = $admin['full_name'];
                    $_SESSION['user_email'] = $admin['email'];
                    $_SESSION['user_type'] = 'admin';
                    
                    logLogin($pdo, $admin['admin_id'], 'Admin');
                    setFlashMessage('success', 'Welcome back, ' . $admin['full_name'] . '!');
                    header('Location: ../admin/dashboard.php');
                    exit();
                } else {
                    $errors['login'] = 'Invalid email or password';
                }
            }
        } catch (PDOException $e) {
            $errors['database'] = 'Database error: ' . $e->getMessage();
        }
    }
}

function logLogin($pdo, $user_id, $user_type) {
    try {
        $ip = $_SERVER['REMOTE_ADDR'] ?? 'unknown';
        $user_agent = $_SERVER['HTTP_USER_AGENT'] ?? '';
        $stmt = $pdo->prepare("INSERT INTO login_logs (user_id, user_type, ip_address, user_agent) VALUES (?, ?, ?, ?)");
        $stmt->execute([$user_id, $user_type, $ip, $user_agent]);
    } catch (PDOException $e) {
        error_log('Login log error: ' . $e->getMessage());
    }
}

if (!empty($errors)) {
    $_SESSION['login_errors'] = $errors;
    $_SESSION['login_email'] = $email ?? '';
    header('Location: ../login.php');
    exit();
}
?>