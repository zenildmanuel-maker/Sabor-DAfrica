<?php
include('conexao.php');
session_start();

if (!isset($_GET['id']) || !isset($_GET['adicionar'])) {
    echo "erro_parametros";
    exit();
}

$id = intval($_GET['id']);
$valor_adicionar = floatval($_GET['adicionar']);

if ($id <= 0) {
    echo "erro_id_invalido";
    exit();
}

if ($valor_adicionar <= 0) {
    echo "erro_valor_invalido";
    exit();
}

$sql = "UPDATE ingredientes SET quantidade_estoque = quantidade_estoque + $valor_adicionar WHERE id = $id";

if ($conn->query($sql)) {
    if ($conn->affected_rows > 0) {
        echo "sucesso";
    } else {
        error_log("Nenhum ingrediente atualizado para id=$id");
        echo "erro_nao_encontrado";
    }
} else {
    error_log("Erro ao atualizar estoque rapido (id=$id): " . $conn->error);
    echo "erro";
}
?>
