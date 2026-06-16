<?php
include('helpers.php');

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $nome = $_POST['insumo_nome'];
    $qtd_nova = (float) $_POST['quantidade'];
    $unidade = $_POST['unidade'];

    // Garante que o ingrediente existe (cria com estoque 0 se for novo)
    $id_insumo = find_or_create_ingrediente($conn, $nome, $unidade);

    // Soma a quantidade recebida ao estoque actual
    adicionar_estoque_ingrediente($conn, $id_insumo, $qtd_nova);

    header("Location: estoque_insumos.php?status=abastecido");
    exit();
}
?>