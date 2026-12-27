<?php
require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/../pages/data.php';

if (!is_logged_in()) redirect('../index.php?page=login');

$userId = current_user_id();
$id     = (int)($_POST['id'] ?? 0);

global $conn;
$stmt = $conn->prepare("DELETE FROM trips WHERE id_trip = ? AND driver_id = ?");
$stmt->bind_param('ii', $id, $userId);
$stmt->execute();
$stmt->close();

$_SESSION['toast'] = 'Trip deleted.';
redirect('../index.php?page=driver-dashboard');