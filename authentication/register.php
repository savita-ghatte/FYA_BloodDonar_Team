<?php
/**
 * ============================================
 * AUTHENTICATION REGISTER - REDIRECT
 * ============================================
 * 
 * This file just redirects to the main registration page.
 * If someone visits this file directly, they go to register.php
 * 
 * File: register.php
 * Location: C:\xampp\htdocs\FYA_BloodDonar_Team\authentication\
 * 
 * Why this file exists:
 * - Prevents confusion if someone types the wrong URL
 * - Keeps URL structure consistent
 * - Acts as a safety measure
 */

// Redirect to the main registration page
header('Location: ../register.php');
exit();

// ============================================
// END OF FILE
// ============================================
?>