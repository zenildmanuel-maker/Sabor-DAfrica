<?php
$host = "localhost";
$user = "root";
$pass = "";
$db   = "hamburgueria_db";
$port = 3306; // Tenta a porta padrão primeiro. Se não der, troca para 8080.

// Criar conexão
$conn = new mysqli($host, $user, $pass, $db, $port);

// Verificar conexão
if ($conn->connect_error) {
    die("Falha na conexão: " . $conn->connect_error);
}
?>