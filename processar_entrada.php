<?php
include('verificar_sessao.php');
include('conexao.php');

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $nome = trim($_POST['insumo_nome'] ?? '');
    $qtd_nova = floatval($_POST['quantidade'] ?? 0);
    $unidade = $_POST['unidade'] ?? 'un';

    $unidades_validas = ['un', 'g', 'ml'];
    if (!in_array($unidade, $unidades_validas)) $unidade = 'un';

    if ($nome === '' || $qtd_nova <= 0) {
        die("Dados invalidos.");
    }

    // 1. Verificar se o insumo ja existe pelo nome
    $stmt_check = $conn->prepare("SELECT id FROM ingredientes WHERE nome = ?");
    $stmt_check->bind_param("s", $nome);
    $stmt_check->execute();
    $check = $stmt_check->get_result();

    if ($check->num_rows > 0) {
        $stmt_check->close();
        $stmt = $conn->prepare("UPDATE ingredientes SET quantidade_estoque = quantidade_estoque + ? WHERE nome = ?");
        $stmt->bind_param("ds", $qtd_nova, $nome);
    } else {
        $stmt_check->close();
        $stmt = $conn->prepare("INSERT INTO ingredientes (nome, unidade_medida, quantidade_estoque) VALUES (?, ?, ?)");
        $stmt->bind_param("ssd", $nome, $unidade, $qtd_nova);
    }

    if ($stmt->execute()) {
        $stmt->close();
        header("Location: estoque_insumos.php?status=abastecido");
    } else {
        error_log("Erro ao processar entrada: " . $stmt->error);
        $stmt->close();
        die("Erro ao processar entrada. Tente novamente.");
    }
}
?>
