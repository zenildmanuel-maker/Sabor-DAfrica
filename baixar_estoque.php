<?php
include('funcoes_estoque.php');

// Verifica se o ID foi enviado pela URL (via GET)
if (isset($_GET['id'])) {
    $id = $_GET['id'];
    
    // Chamamos a função darBaixa que já criamos antes
    // O segundo parâmetro '1' indica que vamos tirar 1 unidade
    if (darBaixa($id, 1, $conn)) {
        // Redireciona de volta para a página principal
        header("Location: index.php?baixa_sucesso=1");
    } else {
        echo "Erro ao atualizar estoque: " . $conn->error;
    }
}
?>