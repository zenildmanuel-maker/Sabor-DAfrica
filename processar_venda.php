<?php
include('verificar_sessao.php');
include('conexao.php');

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $produto_id = (int)($_POST['id'] ?? 0);
    $quantidade_vendida = (int)($_POST['quantidade'] ?? 0);
    $data_hoje = date('Y-m-d H:i:s');

    if ($produto_id <= 0 || $quantidade_vendida <= 0) {
        die("Dados invalidos.");
    }

    // 1. Buscar preco do produto
    $stmt_preco = $conn->prepare("SELECT preco_venda FROM produtos WHERE id = ?");
    $stmt_preco->bind_param("i", $produto_id);
    $stmt_preco->execute();
    $res_preco = $stmt_preco->get_result();
    $produto = $res_preco->fetch_assoc();
    $stmt_preco->close();

    if (!$produto) {
        die("Produto nao encontrado.");
    }

    $preco_unitario = (float)$produto['preco_venda'];
    $total_venda = $preco_unitario * $quantidade_vendida;

    // 2. Verificar ingredientes da receita
    $stmt_receita = $conn->prepare("SELECT ingrediente_id, quantidade_usada FROM receitas WHERE produto_id = ?");
    $stmt_receita->bind_param("i", $produto_id);
    $stmt_receita->execute();
    $res_receita = $stmt_receita->get_result();

    $ingredientes = [];
    while ($item = $res_receita->fetch_assoc()) {
        $ingredientes[] = $item;
    }
    $stmt_receita->close();

    if (count($ingredientes) > 0) {
        $conn->begin_transaction();

        try {
            // 3. Dar baixa em cada ingrediente no estoque
            $stmt_update = $conn->prepare("UPDATE ingredientes SET quantidade_estoque = quantidade_estoque - ? WHERE id = ?");
            foreach ($ingredientes as $item) {
                $gasto = (float)$item['quantidade_usada'] * $quantidade_vendida;
                $ing_id = (int)$item['ingrediente_id'];
                $stmt_update->bind_param("di", $gasto, $ing_id);
                $stmt_update->execute();
            }
            $stmt_update->close();

            // 4. Registar a venda
            $stmt_venda = $conn->prepare("INSERT INTO vendas (produto_id, quantidade, total_venda, data_venda) VALUES (?, ?, ?, ?)");
            $stmt_venda->bind_param("iids", $produto_id, $quantidade_vendida, $total_venda, $data_hoje);
            
            if (!$stmt_venda->execute()) {
                throw new Exception("Falha ao registar venda.");
            }
            $stmt_venda->close();

            $conn->commit();
            header("Location: index.php?sucesso=1");

        } catch (Exception $e) {
            $conn->rollback();
            error_log("Erro ao processar venda: " . $e->getMessage());
            die("Erro ao processar venda. Tente novamente.");
        }
    } else {
        die("Este produto nao tem receita configurada.");
    }
}
?>
