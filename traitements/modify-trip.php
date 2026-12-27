<?php
require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/../pages/data.php';

if (!is_logged_in()) redirect('../index.php?page=login');

$userId          = current_user_id();
$id              = (int)($_POST['id'] ?? 0);
$departure       = trim($_POST['departure'] ?? '');
$destination     = trim($_POST['destination'] ?? '');
$date            = $_POST['date'] ?? '';
$depart_time     = $_POST['depart_time'] ?? '';
$price           = (float)($_POST['price'] ?? 0);
$available_seats = (int)($_POST['available_seats'] ?? 0);

if ($id > 0 && $departure && $destination && $date && $depart_time && $price > 0 && $available_seats > 0) {
    global $conn;
    $stmt = $conn->prepare("UPDATE trips SET departure=?, destination=?, date=?, depart_time=?, price=?, available_seats=? WHERE id_trip=? AND driver_id=?");
    $stmt->bind_param('ssssdiii', $departure, $destination, $date, $depart_time, $price, $available_seats, $id, $userId);
    $stmt->execute();
    $stmt->close();
    $_SESSION['toast'] = 'Trip updated.';
}

redirect('../index.php?page=driver-dashboard');