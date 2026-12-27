<?php
require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/../pages/data.php';

if (!is_logged_in()) redirect('../index.php?page=login');

$userId          = current_user_id();
$departure       = trim($_POST['departure'] ?? '');
$destination     = trim($_POST['destination'] ?? '');
$date            = $_POST['date'] ?? '';
$depart_time     = $_POST['depart_time'] ?? '';
$price           = (float)($_POST['price'] ?? 0);
$available_seats = (int)($_POST['available_seats'] ?? 0);

if ($departure && $destination && $date && $depart_time && $price > 0 && $available_seats > 0) {
    global $conn;
    $stmt = $conn->prepare("INSERT INTO trips (driver_id, departure, destination, date, depart_time, price, available_seats) VALUES (?, ?, ?, ?, ?, ?, ?)");
    $stmt->bind_param('issssdi', $userId, $departure, $destination, $date, $depart_time, $price, $available_seats);
    $stmt->execute();
    $stmt->close();
    $_SESSION['toast'] = 'Trip published.';
}

redirect('../index.php?page=driver-dashboard');