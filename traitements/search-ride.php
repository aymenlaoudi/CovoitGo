<?php
// Redirect to the search page with the chosen filters
$from  = $_GET['from']  ?? '';
$to    = $_GET['to']    ?? '';
$date  = $_GET['date']  ?? '';
$price = $_GET['price'] ?? '';
$seats = $_GET['seats'] ?? '';

$url = '../index.php?page=search'
     . '&from='  . urlencode($from)
     . '&to='    . urlencode($to)
     . '&date='  . urlencode($date)
     . '&price=' . urlencode($price)
     . '&seats=' . urlencode($seats);

header('Location: ' . $url);
exit;