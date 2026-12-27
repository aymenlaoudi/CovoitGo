<?php
require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/../pages/data.php';

if (!is_logged_in()) {
    redirect('../index.php?page=login');
}

$tripId = (int)($_POST['trip_id'] ?? 0);
$seats  = (int)($_POST['seats'] ?? 1);
$userId = current_user_id();
$trip   = get_trip($tripId);

if (!$trip) redirect('../index.php?page=search');

if ((int)$trip['driver_id'] === $userId) {
    $_SESSION['toast'] = 'You cannot book your own trip.';
    redirect('../index.php?page=trip-details&id=' . $tripId);
}

if ($seats < 1 || $seats > (int)$trip['available_seats']) {
    $_SESSION['toast'] = 'Not enough seats available.';
    redirect('../index.php?page=trip-details&id=' . $tripId);
}

global $conn;
$stmt = $conn->prepare("SELECT id_reservation FROM reservations WHERE user_id = ? AND trip_id = ? AND status <> 'cancelled' LIMIT 1");
$stmt->bind_param('ii', $userId, $tripId);
$stmt->execute();
if ($stmt->get_result()->fetch_assoc()) {
    $stmt->close();
    $_SESSION['toast'] = 'You already booked this trip.';
    redirect('../index.php?page=trip-details&id=' . $tripId);
}
$stmt->close();

$newSeats = (int)$trip['available_seats'] - $seats;
$stmt = $conn->prepare("UPDATE trips SET available_seats = ? WHERE id_trip = ?");
$stmt->bind_param('ii', $newSeats, $tripId);
$stmt->execute();
$stmt->close();

$today = date('Y-m-d');
$stmt = $conn->prepare("INSERT INTO reservations (user_id, trip_id, status, date) VALUES (?, ?, 'pending', ?)");
$stmt->bind_param('iis', $userId, $tripId, $today);
$stmt->execute();
$stmt->close();

$_SESSION['toast'] = 'Booking created.';
redirect('../index.php?page=passenger-dashboard');