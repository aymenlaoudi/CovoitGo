<?php
require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/../pages/data.php';

if (!is_logged_in()) redirect('../index.php?page=login');

$tripId  = (int)($_POST['trip_id'] ?? 0);
$comment = trim($_POST['comment'] ?? '');
$userId  = current_user_id();

if ($comment === '') {
    $_SESSION['toast'] = 'Comment is required.';
    redirect('../index.php?page=trip-details&id=' . $tripId);
}

global $conn;
$stmt = $conn->prepare("SELECT r.id_reservation FROM reservations r JOIN trips t ON t.id_trip = r.trip_id WHERE r.user_id = ? AND r.trip_id = ? AND r.status = 'confirmed' AND t.date < CURDATE() LIMIT 1");
$stmt->bind_param('ii', $userId, $tripId);
$stmt->execute();
$row = $stmt->get_result()->fetch_assoc();
$stmt->close();

if (!$row) {
    $_SESSION['toast'] = 'You cannot review this trip.';
    redirect('../index.php?page=trip-details&id=' . $tripId);
}

$stmt = $conn->prepare("INSERT INTO reviews (reservation_id, comment) VALUES (?, ?)");
$stmt->bind_param('is', $row['id_reservation'], $comment);
$stmt->execute();
$stmt->close();

$_SESSION['toast'] = 'Review submitted.';
redirect('../index.php?page=trip-details&id=' . $tripId);