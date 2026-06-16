<?php
include('verificar_sessao.php');
include('conexao.php');

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $id = (int)($_POST['id'] ?? 0);
    $qtd = (int)($_POST['qtd_produzir'] ?? 0);

    if ($id <= 0 || $qtd <= 0) {
        die("Dados invalidos.");
    }

    $stmt = $conn->prepare("UPDATE produtos SET quantidade_atual = quantidade_atual + ? WHERE id = ?");
    $stmt->bind_param("ii", $qtd, $id);

    if ($stmt->execute()) {
        $stmt->close();
        header("Location: estoque_insumos.php?sucesso=producao");
    } else {
        error_log("Erro ao produzir: " . $stmt->error);
        $stmt->close();
        die("Erro ao produzir. Tente novamente.");
    }
}
?>
