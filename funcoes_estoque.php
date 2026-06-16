<?php
include('conexao.php');

function cadastrarProduto($nome, $qtd, $minimo, $preco, $conn) {
    $nome = $conn->real_escape_string($nome);
    $qtd = intval($qtd);
    $minimo = intval($minimo);
    $preco = floatval($preco);

    $sql = "INSERT INTO produtos (nome, quantidade_atual, estoque_minimo, preco_custo) 
            VALUES ('$nome', $qtd, $minimo, $preco)";
    $result = $conn->query($sql);
    if (!$result) {
        error_log("Erro ao cadastrar produto '$nome': " . $conn->error);
    }
    return $result;
}

function darBaixa($id, $qtd, $conn) {
    $id = intval($id);
    $qtd = intval($qtd);

    $sql = "UPDATE produtos SET quantidade_atual = quantidade_atual - $qtd WHERE id = $id";
    $result = $conn->query($sql);
    if (!$result) {
        error_log("Erro ao dar baixa no produto id=$id: " . $conn->error);
    }
    return $result;
}

function listarProdutos($conn) {
    $sql = "SELECT * FROM produtos";
    $result = $conn->query($sql);
    if (!$result) {
        error_log("Erro ao listar produtos: " . $conn->error);
    }
    return $result;
}
?>
