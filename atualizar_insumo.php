<?php
include('verificar_sessao.php');
include('conexao.php');

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $id = (int)($_POST['id'] ?? 0);
    $quantidade_para_adicionar = floatval($_POST['quantidade_nova'] ?? 0);

    if ($id <= 0 || $quantidade_para_adicionar <= 0) {
        die("Dados invalidos.");
    }

    $stmt = $conn->prepare("UPDATE insumos SET quantidade_unidade = quantidade_unidade + ? WHERE id = ?");
    $stmt->bind_param("di", $quantidade_para_adicionar, $id);

    if ($stmt->execute()) {
        $stmt->close();
        header("Location: estoque_insumos.php?sucesso=1");
    } else {
        error_log("Erro ao atualizar insumo: " . $stmt->error);
        $stmt->close();
        die("Erro ao atualizar. Tente novamente.");
    }
} else {
    header("Location: estoque_insumos.php");
}
?>
