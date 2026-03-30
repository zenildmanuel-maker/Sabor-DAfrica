<?php
include('conexao.php');

// Função para cadastrar um novo produto
function cadastrarProduto($nome, $qtd, $minimo, $preco, $conn) {
    $sql = "INSERT INTO produtos (nome, quantidade_atual, estoque_minimo, preco_custo) 
            VALUES ('$nome', $qtd, $minimo, $preco)";
    return $conn->query($sql);
}

// Função para dar baixa (venda)
function darBaixa($id, $qtd, $conn) {
    $sql = "UPDATE produtos SET quantidade_atual = quantidade_atual - $qtd WHERE id = $id";
    return $conn->query($sql);
}

// Função para listar todos os produtos
function listarProdutos($conn) {
    $sql = "SELECT * FROM produtos";
    return $conn->query($sql);
}
?>