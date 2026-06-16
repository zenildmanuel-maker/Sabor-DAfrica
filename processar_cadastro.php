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
        if (!move_uploaded_file($_FILES['imagem']['tmp_name'], "imagens/" . $foto)) {
            error_log("Falha ao mover ficheiro de imagem: " . $_FILES['imagem']['name']);
            echo "Erro ao fazer upload da imagem. Verifique as permissões da pasta 'imagens/'.";
            exit();
        }
    } elseif (isset($_FILES['imagem']) && $_FILES['imagem']['error'] !== UPLOAD_ERR_NO_FILE) {
        error_log("Erro no upload de imagem, código: " . $_FILES['imagem']['error']);
        echo "Erro no upload da imagem (código: " . $_FILES['imagem']['error'] . ").";
        exit();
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

            // VERIFICA SE O INSUMO JA EXISTE
            $check = $conn->query("SELECT id FROM ingredientes WHERE nome = '$n'");
            
            if (!$check) {
                error_log("Erro ao verificar insumo '$n': " . $conn->error);
                continue;
            }

            if ($check->num_rows > 0) {
                $id_insumo = $check->fetch_assoc()['id'];
            } else {
                // SE NAO EXISTE, CRIA O INSUMO NOVO
                if (!$conn->query("INSERT INTO ingredientes (nome, unidade_medida, quantidade_estoque) VALUES ('$n', '$u', 0)")) {
                    error_log("Erro ao criar insumo '$n': " . $conn->error);
                    continue;
                }
                $id_insumo = $conn->insert_id;
            }

            // ASSOCIA A RECEITA
            if (!$conn->query("INSERT INTO receitas (produto_id, ingrediente_id, quantidade_usada) VALUES ('$id_produto', '$id_insumo', '$q')")) {
                error_log("Erro ao associar insumo $id_insumo ao produto $id_produto: " . $conn->error);
            }
        }
        header("Location: index.php?status=sucesso");
        exit();
    } else {
        error_log("Erro ao inserir produto: " . $conn->error);
        echo "Erro ao cadastrar produto: " . $conn->error;
    }
}
?>
