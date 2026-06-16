<?php
include('helpers.php');
session_start();

if(isset($_GET['id']) && isset($_GET['adicionar'])) {
    $id = intval($_GET['id']);
    $valor_adicionar = floatval($_GET['adicionar']);

    if(adicionar_estoque_ingrediente($conn, $id, $valor_adicionar)) {
        echo "sucesso";
    } else {
        echo "erro";
    }
}
?>