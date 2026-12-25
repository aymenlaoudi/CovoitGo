<?php
require_once "src/db.php";
$conn = getConnection();
session_start();
session_destroy();
header("Location: login.php");
exit;
?>