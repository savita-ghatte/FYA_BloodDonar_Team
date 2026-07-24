<?php
/**
 * Donor Registration Processor
 * Location: C:\xampp\htdocs\FYA_BloodDonar_Team\authentication\donor_register.php
 */

require_once __DIR__ . '/../includes/session.php';
require_once __DIR__ . '/../includes/functions.php';
require_once __DIR__ . '/../config/db.php';

if (isLoggedIn()) {
    header('Location: ../dashboard.php');
    exit();
}

$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    
    $first_name = sanitize($_POST['first_name'] ?? '');
    $last_name = sanitize($_POST['last_name'] ?? '');
    $email = sanitize($_POST['email'] ?? '');
    $phone = sanitize($_POST['phone'] ?? '');
    $blood_group_id = sanitize($_POST['blood_group_id'] ?? '');
    $city_id = sanitize($_POST['city_id'] ?? '');
    $date_of_birth = sanitize($_POST['date_of_birth'] ?? null);
    $gender = sanitize($_POST['gender'] ?? null);
    $weight = sanitize($_POST['weight'] ?? null);
    $password = $_POST['password'] ?? '';
    $confirm_password = $_POST['confirm_password'] ?? '';
    
    // Validate
    if (isEmpty($first_name)) {
        $errors['first_name'] = 'First name is required';
    }
    if (isEmpty($last_name)) {
        $errors['last_name'] = 'Last name is required';
    }
    if (isEmpty($email)) {
        $errors['email'] = 'Email is required';
    } elseif (!validateEmail($email)) {
        $errors['email'] = 'Please enter a valid email address';
    }
    if (isEmpty($phone)) {
        $errors['phone'] = 'Phone number is required';
    } elseif (!validatePhone($phone)) {
        $errors['phone'] = 'Please enter a valid 10-digit phone number';
    }
    if (empty($blood_group_id)) {
        $errors['blood_group'] = 'Please select your blood group';
    }
    if (empty($city_id)) {
        $errors['city'] = 'Please select your city';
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
            $stmt = $pdo->prepare("SELECT donor_id FROM donors WHERE email = ?");
            $stmt->execute([$email]);
            if ($stmt->fetch()) {
                $errors['email'] = 'This email is already registered as a donor';
            }
            
            $stmt = $pdo->prepare("SELECT user_id FROM users WHERE email = ?");
            $stmt->execute([$email]);
            if ($stmt->fetch()) {
                $errors['email'] = 'This email is already registered as a user';
            }
            
            $stmt = $pdo->prepare("SELECT donor_id FROM donors WHERE phone = ?");
            $stmt->execute([$phone]);
            if ($stmt->fetch()) {
                $errors['phone'] = 'This phone number is already registered as a donor';
            }
            
            $stmt = $pdo->prepare("SELECT user_id FROM users WHERE phone = ?");
            $stmt->execute([$phone]);
            if ($stmt->fetch()) {
                $errors['phone'] = 'This phone number is already registered as a user';
            }
        } catch (PDOException $e) {
            $errors['database'] = 'Database error occurred. Please try again.';
        }
    }
    
    // Insert donor
    if (empty($errors)) {
        try {
            $pdo->beginTransaction();
            
            $hashed_password = hashPassword($password);
            
            // Insert donor
            $sql = "INSERT INTO donors (first_name, last_name, email, phone, password, blood_group_id, city_id, date_of_birth, gender, weight, availability, verified, status) 
                    VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, 'Available', 'No', 'Active')";
            $stmt = $pdo->prepare($sql);
            $stmt->execute([
                $first_name, $last_name, $email, $phone, $hashed_password,
                $blood_group_id, $city_id, $date_of_birth ?: null,
                $gender ?: null, $weight ?: null
            ]);
            
            // Also create user account
            $sql = "INSERT INTO users (first_name, last_name, email, password, phone, blood_group_id, city_id) 
                    VALUES (?, ?, ?, ?, ?, ?, ?)";
            $stmt = $pdo->prepare($sql);
            $stmt->execute([
                $first_name, $last_name, $email, $hashed_password,
                $phone, $blood_group_id, $city_id
            ]);
            
            $pdo->commit();
            
            setFlashMessage('success', 'Donor registration successful! Please login to continue.');
            header('Location: ../login.php');
            exit();
            
        } catch (PDOException $e) {
            $pdo->rollBack();
            $errors['database'] = 'Failed to register as donor. Please try again.';
        }
    }
}

if (!empty($errors)) {
    $_SESSION['registration_errors'] = $errors;
    $_SESSION['registration_data'] = $_POST;
    header('Location: ../register.php');
    exit();
}
?>