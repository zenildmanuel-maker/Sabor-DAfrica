<?php
include('conexao.php');

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Recebe o ID do ingrediente e a quantidade a somar
    $id = $_POST['id'];
    $quantidade_para_adicionar = $_POST['quantidade_nova'];

    if (!empty($id) && !empty($quantidade_para_adicionar)) {
        
        // O comando SQL 'SET quantidade = quantidade + X' faz a soma automática
        $sql = "UPDATE insumos 
                SET quantidade_unidade = quantidade_unidade + $quantidade_para_adicionar 
                WHERE id = $id";

        if ($conn->query($sql)) {
            // Volta para a página de estoque com uma mensagem de sucesso
            header("Location: estoque_insumos.php?sucesso=1");
        } else {
            echo "Erro ao atualizar: " . $conn->error;
        }
    } else {
        echo "Dados inválidos.";
    }
} else {
    header("Location: estoque_insumos.php");
}
?>