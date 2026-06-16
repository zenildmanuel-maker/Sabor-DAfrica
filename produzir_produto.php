<?php
include('conexao.php');

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $id = intval($_POST['id']);
    $qtd = intval($_POST['qtd_produzir']);

    if ($id <= 0 || $qtd <= 0) {
        echo "Erro: Dados inválidos. Verifique o ID e a quantidade.";
        exit();
    }

    $sql = "UPDATE produtos SET quantidade_atual = quantidade_atual + $qtd WHERE id = $id";

    if ($conn->query($sql)) {
        if ($conn->affected_rows > 0) {
            header("Location: estoque_insumos.php?sucesso=producao");
            exit();
        } else {
            echo "Erro: Produto não encontrado.";
        }
    } else {
        error_log("Erro ao produzir produto (id=$id): " . $conn->error);
        echo "Erro: " . $conn->error;
    }
}
?>
