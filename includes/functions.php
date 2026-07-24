<?php
/**
 * Helper Functions
 * Location: C:\xampp\htdocs\FYA_BloodDonar_Team\includes\functions.php
 */

// ============================================
// SANITIZATION
// ============================================

function sanitize($input) {
    return htmlspecialchars(strip_tags(trim($input)), ENT_QUOTES, 'UTF-8');
}

function sanitizeArray($data) {
    if (is_array($data)) {
        return array_map('sanitize', $data);
    }
    return sanitize($data);
}

// ============================================
// VALIDATION
// ============================================

function validateEmail($email) {
    return filter_var($email, FILTER_VALIDATE_EMAIL) !== false;
}

function validatePhone($phone) {
    return preg_match('/^[0-9]{10}$/', $phone) === 1;
}

function validatePassword($password) {
    return strlen($password) >= 6;
}

function isEmpty($input) {
    return empty(trim($input));
}

function isRequired($input) {
    return !isEmpty($input);
}

function validateDate($date) {
    $d = DateTime::createFromFormat('Y-m-d', $date);
    return $d && $d->format('Y-m-d') === $date;
}

// ============================================
// PASSWORD FUNCTIONS
// ============================================

function hashPassword($password) {
    return password_hash($password, PASSWORD_DEFAULT);
}

function verifyPassword($password, $hash) {
    return password_verify($password, $hash);
}

// ============================================
// REDIRECT
// ============================================

function redirect($url, $status_code = 302) {
    header("Location: " . $url, true, $status_code);
    exit();
}
?>