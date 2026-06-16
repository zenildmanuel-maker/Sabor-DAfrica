<?php
include('conexao.php');

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $produto_id = (int)$_POST['id'];
    $quantidade_vendida = (int)$_POST['quantidade'];
    $data_hoje = date('Y-m-d H:i:s');

    // 1. Primeiro, precisamos de saber o PRECO do produto para calcular o total
    $res_preco = $conn->query("SELECT preco_venda FROM produtos WHERE id = $produto_id");

    if (!$res_preco || $res_preco->num_rows === 0) {
        error_log("Produto não encontrado: id=$produto_id");
        echo "Erro: Produto não encontrado.";
        exit();
    }

    $produto = $res_preco->fetch_assoc();
    $preco_unitario = $produto['preco_venda'];
    $total_venda = $preco_unitario * $quantidade_vendida;

    // 2. Verificar quais ingredientes este produto gasta
    $sql_receita = "SELECT ingrediente_id, quantidade_usada FROM receitas WHERE produto_id = $produto_id";
    $res_receita = $conn->query($sql_receita);

    if (!$res_receita) {
        error_log("Erro ao consultar receita do produto $produto_id: " . $conn->error);
        echo "Erro ao consultar a receita do produto.";
        exit();
    }

    if ($res_receita->num_rows > 0) {
        $conn->begin_transaction();

        try {
            // 3. Dar baixa em cada ingrediente no estoque
            while ($item = $res_receita->fetch_assoc()) {
                $ing_id = $item['ingrediente_id'];
                $gasto = $item['quantidade_usada'] * $quantidade_vendida;
                
                $res_update = $conn->query("UPDATE ingredientes SET quantidade_estoque = quantidade_estoque - $gasto WHERE id = $ing_id");
                if (!$res_update) {
                    throw new Exception("Falha ao atualizar estoque do ingrediente $ing_id: " . $conn->error);
                }
            }

            // 4. Registrar a venda com o VALOR TOTAL
            $sql_venda = "INSERT INTO vendas (produto_id, quantidade, total_venda, data_venda) 
                          VALUES ($produto_id, $quantidade_vendida, $total_venda, '$data_hoje')";
            
            if (!$conn->query($sql_venda)) {
                throw new Exception("Falha ao registar venda: " . $conn->error);
            }

            $conn->commit();
            header("Location: index.php?sucesso=1");
            exit();

        } catch (Exception $e) {
            $conn->rollback();
            error_log("Erro ao processar venda: " . $e->getMessage());
            echo "Erro ao processar venda: " . $e->getMessage();
        }
    } else {
        echo "Erro: Este produto não tem receita configurada.";
    }
}
?>
