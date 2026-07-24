<?php
/**
 * Logout Handler
 * Location: C:\xampp\htdocs\FYA_BloodDonar_Team\authentication\logout.php
 */

require_once __DIR__ . '/../includes/session.php';

setFlashMessage('info', 'You have been logged out successfully.');
destroySession();
header('Location: ../login.php');
exit();
?>