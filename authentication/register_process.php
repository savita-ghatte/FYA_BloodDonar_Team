<?php
/**
 * User Registration Processor
 * Location: C:\xampp\htdocs\FYA_BloodDonar_Team\authentication\register_process.php
 */

require_once __DIR__ . '/../includes/session.php';
require_once __DIR__ . '/../includes/functions.php';
require_once __DIR__ . '/../config/db.php';

if (isLoggedIn()) {
    header('Location: ../dashboard.php');
    exit();
}

$errors = [];
$data = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    
    $data['first_name'] = sanitize($_POST['first_name'] ?? '');
    $data['last_name'] = sanitize($_POST['last_name'] ?? '');
    $data['email'] = sanitize($_POST['email'] ?? '');
    $data['phone'] = sanitize($_POST['phone'] ?? '');
    $password = $_POST['password'] ?? '';
    $confirm_password = $_POST['confirm_password'] ?? '';
    
    // Validate
    if (isEmpty($data['first_name'])) {
        $errors['first_name'] = 'First name is required';
    } elseif (strlen($data['first_name']) < 2) {
        $errors['first_name'] = 'First name must be at least 2 characters';
    }
    
    if (isEmpty($data['last_name'])) {
        $errors['last_name'] = 'Last name is required';
    } elseif (strlen($data['last_name']) < 2) {
        $errors['last_name'] = 'Last name must be at least 2 characters';
    }
    
    if (isEmpty($data['email'])) {
        $errors['email'] = 'Email is required';
    } elseif (!validateEmail($data['email'])) {
        $errors['email'] = 'Please enter a valid email address';
    }
    
    if (isEmpty($data['phone'])) {
        $errors['phone'] = 'Phone number is required';
    } elseif (!validatePhone($data['phone'])) {
        $errors['phone'] = 'Please enter a valid 10-digit phone number';
    }
    
    if (isEmpty($password)) {
        $errors['password'] = 'Password is required';
    } elseif (!validatePassword($password)) {
        $errors['password'] = 'Password must be at least 6 characters';
    }
    
    if ($password !== $confirm_password) {
        $errors['confirm_password'] = 'Passwords do not match';
    }
    
    // Check duplicates
    if (empty($errors)) {
        try {
            $stmt = $pdo->prepare("SELECT user_id FROM users WHERE email = ?");
            $stmt->execute([$data['email']]);
            if ($stmt->fetch()) {
                $errors['email'] = 'This email is already registered';
            }
            
            $stmt = $pdo->prepare("SELECT user_id FROM users WHERE phone = ?");
            $stmt->execute([$data['phone']]);
            if ($stmt->fetch()) {
                $errors['phone'] = 'This phone number is already registered';
            }
            
            $stmt = $pdo->prepare("SELECT donor_id FROM donors WHERE email = ?");
            $stmt->execute([$data['email']]);
            if ($stmt->fetch()) {
                $errors['email'] = 'This email is already registered as a donor';
            }
            
            $stmt = $pdo->prepare("SELECT donor_id FROM donors WHERE phone = ?");
            $stmt->execute([$data['phone']]);
            if ($stmt->fetch()) {
                $errors['phone'] = 'This phone number is already registered as a donor';
            }
        } catch (PDOException $e) {
            $errors['database'] = 'Database error occurred. Please try again.';
        }
    }
    
    // Insert user
    if (empty($errors)) {
        try {
            $hashed_password = hashPassword($password);
            
            $sql = "INSERT INTO users (first_name, last_name, email, password, phone) 
                    VALUES (?, ?, ?, ?, ?)";
            $stmt = $pdo->prepare($sql);
            $stmt->execute([
                $data['first_name'],
                $data['last_name'],
                $data['email'],
                $hashed_password,
                $data['phone']
            ]);
            
            setFlashMessage('success', 'Registration successful! Please login to continue.');
            header('Location: ../login.php');
            exit();
            
        } catch (PDOException $e) {
            $errors['database'] = 'Failed to create account. Please try again.';
        }
    }
}

if (!empty($errors)) {
    $_SESSION['registration_errors'] = $errors;
    $_SESSION['registration_data'] = $data;
    header('Location: ../register.php');
    exit();
}
?>