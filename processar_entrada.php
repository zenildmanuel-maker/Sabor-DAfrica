<?php
include('conexao.php');

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $nome = $conn->real_escape_string($_POST['insumo_nome']);
    $qtd_nova = $_POST['quantidade'];
    $unidade = $_POST['unidade'];

    // 1. Verificar se o insumo ja existe pelo nome
    $check = $conn->query("SELECT id FROM ingredientes WHERE nome = '$nome'");

    if (!$check) {
        error_log("Erro ao verificar insumo '$nome': " . $conn->error);
        echo "Erro ao verificar o insumo. Contacte o administrador.";
        exit();
    }

    if ($check->num_rows > 0) {
        // Ja existe: Apenas somamos a nova quantidade
        $sql = "UPDATE ingredientes SET quantidade_estoque = quantidade_estoque + $qtd_nova WHERE nome = '$nome'";
    } else {
        // E novo: Criamos o registro na tabela
        $sql = "INSERT INTO ingredientes (nome, unidade_medida, quantidade_estoque) 
                VALUES ('$nome', '$unidade', '$qtd_nova')";
    }

    if ($conn->query($sql)) {
        header("Location: estoque_insumos.php?status=abastecido");
        exit();
    } else {
        error_log("Erro ao processar entrada de insumo '$nome': " . $conn->error);
        echo "Erro ao processar entrada: " . $conn->error;
    }
}
?>
