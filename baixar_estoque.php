<?php
include('funcoes_estoque.php');

if (!isset($_GET['id'])) {
    echo "Erro: ID do produto não foi enviado.";
    exit();
}

$id = intval($_GET['id']);

if ($id <= 0) {
    echo "Erro: ID do produto inválido.";
    exit();
}

$resultado = darBaixa($id, 1, $conn);

if ($resultado && $conn->affected_rows > 0) {
    header("Location: index.php?baixa_sucesso=1");
    exit();
} elseif ($resultado) {
    echo "Erro: Produto não encontrado ou estoque já está em zero.";
} else {
    error_log("Erro ao dar baixa no estoque (id=$id): " . $conn->error);
    echo "Erro ao atualizar estoque: " . $conn->error;
}
?>
