<?php
require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/../pages/data.php';

$name     = trim($_POST['name'] ?? '');
$email    = trim($_POST['email'] ?? '');
$phone    = trim($_POST['phone'] ?? '');
$password = $_POST['password'] ?? '';
$type     = $_POST['type'] ?? 'Passager';

if (!$name || !$email || !$phone || !$password) {
    $_SESSION['toast'] = 'All fields are required.';
    redirect('../index.php?page=register');
}

$stmt = $conn->prepare("SELECT id_user FROM users WHERE email = ?");
$stmt->bind_param('s', $email);
$stmt->execute();
if ($stmt->get_result()->fetch_assoc()) {
    $stmt->close();
    $_SESSION['toast'] = 'Email already in use.';
    redirect('../index.php?page=register');
}
$stmt->close();

$stmt = $conn->prepare("INSERT INTO users (name, email, phone, password, type) VALUES (?, ?, ?, ?, ?)");
$stmt->bind_param('sssss', $name, $email, $phone, $password, $type);
$stmt->execute();
$_SESSION['id_user'] = (int)$stmt->insert_id;
$stmt->close();

redirect('../index.php?page=home');