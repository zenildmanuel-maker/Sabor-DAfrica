<?php
$host = getenv('DB_HOST') ?: 'localhost';
$user = getenv('DB_USER') ?: 'root';
$pass = getenv('DB_PASS') ?: '';
$db   = getenv('DB_NAME') ?: 'hamburgueria_db';
$port = (int)(getenv('DB_PORT') ?: 3306);

$conn = new mysqli($host, $user, $pass, $db, $port);

if ($conn->connect_error) {
    error_log("DB connection failed: " . $conn->connect_error);
    die("Erro interno do servidor. Tente novamente mais tarde.");
}

$conn->set_charset("utf8mb4");
?>
