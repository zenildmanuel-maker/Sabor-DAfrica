<?php
include('conexao.php');

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $id = $_POST['id'];
    $qtd = $_POST['qtd_produzir'];

    $sql = "UPDATE produtos SET quantidade_atual = quantidade_atual + $qtd WHERE id = $id";

    if ($conn->query($sql)) {
        header("Location: estoque_insumos.php?sucesso=producao");
    } else {
        echo "Erro: " . $conn->error;
    }
}
?>