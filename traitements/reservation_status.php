<?php
require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/../pages/data.php';

if (!is_logged_in()) redirect('../index.php?page=login');

$userId = current_user_id();
$id     = (int)($_POST['id'] ?? 0);
$status = $_POST['status'] ?? 'pending';

if (in_array($status, ['pending','confirmed','cancelled'], true)) {
    global $conn;
    $stmt = $conn->prepare("UPDATE reservations r JOIN trips t ON t.id_trip = r.trip_id SET r.status = ? WHERE r.id_reservation = ? AND t.driver_id = ?");
    $stmt->bind_param('sii', $status, $id, $userId);
    $stmt->execute();
    $stmt->close();
}

redirect('../index.php?page=driver-dashboard');