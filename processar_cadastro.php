<?php
include('conexao.php');

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $nome_prod = $conn->real_escape_string($_POST['nome']);
    $categoria = $_POST['categoria'];
    $preco = $_POST['preco'];
    
    // 1. Processar Imagem
    $foto = "default.png";
    if (isset($_FILES['imagem']) && $_FILES['imagem']['error'] == 0) {
        $ext = strtolower(pathinfo($_FILES['imagem']['name'], PATHINFO_EXTENSION));
        $foto = uniqid() . "." . $ext;
        move_uploaded_file($_FILES['imagem']['tmp_name'], "imagens/" . $foto);
    }

    // 2. Inserir Produto
    $sql_p = "INSERT INTO produtos (nome, categoria, preco_venda, imagem_url) VALUES ('$nome_prod', '$categoria', '$preco', '$foto')";
    
    if ($conn->query($sql_p)) {
        $id_produto = $conn->insert_id;

        // 3. Processar Insumos Digitados
        $nomes_insumos = $_POST['insumo_nome'];
        $unidades = $_POST['insumo_unidade'];
        $quantidades = $_POST['qtd_usada'];

        for ($i = 0; $i < count($nomes_insumos); $i++) {
            $n = $conn->real_escape_string($nomes_insumos[$i]);
            $u = $unidades[$i];
            $q = $quantidades[$i];

            if (empty($n)) continue;

            // VERIFICA SE O INSUMO JÁ EXISTE
            $check = $conn->query("SELECT id FROM ingredientes WHERE nome = '$n'");
            
            if ($check->num_rows > 0) {
                $id_insumo = $check->fetch_assoc()['id'];
            } else {
                // SE NÃO EXISTE, CRIA O INSUMO NOVO
                $conn->query("INSERT INTO ingredientes (nome, unidade_medida, quantidade_estoque) VALUES ('$n', '$u', 0)");
                $id_insumo = $conn->insert_id;
            }

            // ASSOCIA À RECEITA
            $conn->query("INSERT INTO receitas (produto_id, ingrediente_id, quantidade_usada) VALUES ('$id_produto', '$id_insumo', '$q')");
        }
        header("Location: index.php?status=sucesso");
    } else {
        echo "Erro: " . $conn->error;
    }
}
?>