<?php
include('conexao.php');
session_start();

if (!isset($_SESSION['hora_abertura'])) {
    http_response_code(403);
    echo "erro";
    exit();
}

if (isset($_GET['id']) && isset($_GET['adicionar'])) {
    $id = (int)$_GET['id'];
    $valor_adicionar = floatval($_GET['adicionar']);

    if ($id <= 0 || $valor_adicionar <= 0) {
        echo "erro";
        exit();
    }

    $stmt = $conn->prepare("UPDATE ingredientes SET quantidade_estoque = quantidade_estoque + ? WHERE id = ?");
    $stmt->bind_param("di", $valor_adicionar, $id);

    if ($stmt->execute()) {
        echo "sucesso";
    } else {
        echo "erro";
    }
    $stmt->close();
}
?>
