<?php
require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/../pages/data.php';

$email = trim($_POST['email'] ?? '');
$password = $_POST['password'] ?? '';

$stmt = $conn->prepare("SELECT id_user, name, password FROM users WHERE email = ?");
$stmt->bind_param('s', $email);
$stmt->execute();
$row = $stmt->get_result()->fetch_assoc();
$stmt->close();

if (!$row || $password !== $row['password']) {
    $_SESSION['toast'] = 'Invalid email or password.';
    redirect('../index.php?page=login');
}

$_SESSION['id_user'] = (int)$row['id_user'];
redirect('../index.php?page=home');