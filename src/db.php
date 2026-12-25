<?php
    $host = getenv('MYSQL_HOST');
    $port = getenv('MYSQL_PORT');
    $db = getenv('MYSQL_DATABASE');
    $user = getenv('MYSQL_USER');
    $password = getenv('MYSQL_PASSWORD');

    mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);
    try {
        $conn = mysqli_connect($host, $user, $password, $db, (int) $port);
        mysqli_set_charset($conn, 'utf8mb4');
    } catch (mysqli_sql_exception $e) {
        http_response_code(503);
        exit('Connexion indisponible. Réessayez dans quelques instants.');
    }

?>
<?php
function getConnection() {
    $conn = new mysqli("localhost", "root", "", "mywebsite");
    if ($conn->connect_error) die("Connection failed: " . $conn->connect_error);
    $conn->set_charset("utf8mb4");
    return $conn;
}