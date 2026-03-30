<?php
include('conexao.php');
session_start();

if(isset($_GET['id']) && isset($_GET['adicionar'])) {
    $id = intval($_GET['id']);
    $valor_adicionar = floatval($_GET['adicionar']);

    // O SQL faz a conta de adição diretamente no banco de dados
    $sql = "UPDATE ingredientes SET quantidade_estoque = quantidade_estoque + $valor_adicionar WHERE id = $id";
    
    if($conn->query($sql)) {
        echo "sucesso";
    } else {
        echo "erro";
    }
}
?>