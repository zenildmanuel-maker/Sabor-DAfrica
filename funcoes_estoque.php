<?php
include('conexao.php');

function cadastrarProduto($nome, $qtd, $minimo, $preco, $conn) {
    $stmt = $conn->prepare("INSERT INTO produtos (nome, quantidade_atual, estoque_minimo, preco_custo) VALUES (?, ?, ?, ?)");
    $stmt->bind_param("sidd", $nome, $qtd, $minimo, $preco);
    $result = $stmt->execute();
    $stmt->close();
    return $result;
}

function darBaixa($id, $qtd, $conn) {
    $id = (int)$id;
    $qtd = (int)$qtd;
    $stmt = $conn->prepare("UPDATE produtos SET quantidade_atual = quantidade_atual - ? WHERE id = ?");
    $stmt->bind_param("ii", $qtd, $id);
    $result = $stmt->execute();
    $stmt->close();
    return $result;
}

function listarProdutos($conn) {
    $sql = "SELECT * FROM produtos";
    return $conn->query($sql);
}
?>
