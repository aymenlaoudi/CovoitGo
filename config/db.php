<?php

$host     = getenv('MYSQL_HOST');
$port     = (int) getenv('MYSQL_PORT');
$database = getenv('MYSQL_DATABASE');
$user     = getenv('MYSQL_USER');
$password = getenv('MYSQL_PASSWORD');

mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);

try {
    $conn = new mysqli($host, $user, $password, $database, $port);
    $conn->set_charset('utf8mb4');
} catch (mysqli_sql_exception $e) {
    // Learning mode: show the real error (in production you would hide it)
    die('Database connection failed: ' . $e->getMessage());
}