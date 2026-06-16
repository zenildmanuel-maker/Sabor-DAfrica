<?php
$host = "localhost";
$user = "root";
$pass = "";
$db   = "hamburgueria_db";
$port = 3306;

$conn = new mysqli($host, $user, $pass, $db, $port);

if ($conn->connect_error) {
    error_log("Falha na conexão com a base de dados: " . $conn->connect_error);
    die("Erro interno do servidor. Não foi possível conectar à base de dados. Contacte o administrador.");
}
?>
