<?php
include('verificar_sessao.php');
include('funcoes_estoque.php');

if (isset($_GET['id'])) {
    $id = (int)$_GET['id'];

    if ($id <= 0) {
        die("ID invalido.");
    }

    if (darBaixa($id, 1, $conn)) {
        header("Location: index.php?baixa_sucesso=1");
    } else {
        die("Erro ao atualizar estoque.");
    }
}
?>
