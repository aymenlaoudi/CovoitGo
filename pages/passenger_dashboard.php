<?php
require_login();
global $conn;
$userId = current_user_id();

// Check if the user is a Passenger
$user = get_user($userId);
if ($user['type'] !== 'Passager') {
    $_SESSION['toast'] = 'Access denied. Only passengers can view this page.';
    redirect('index.php?page=driver-dashboard');
}