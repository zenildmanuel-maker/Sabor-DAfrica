<?php
include('verificar_sessao.php');
include('conexao.php');

$allowed_extensions = ['jpg', 'jpeg', 'png', 'gif', 'webp'];
$allowed_mime_types = ['image/jpeg', 'image/png', 'image/gif', 'image/webp'];
$max_file_size = 5 * 1024 * 1024; // 5 MB

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $nome_prod = trim($_POST['nome'] ?? '');
    $categoria = trim($_POST['categoria'] ?? '');
    $preco = floatval($_POST['preco'] ?? 0);

    $categorias_validas = ['Fast-Food', 'Bebida'];
    if (!in_array($categoria, $categorias_validas)) {
        die("Categoria invalida.");
    }

    if ($nome_prod === '' || $preco <= 0) {
        die("Dados do produto invalidos.");
    }

    // 1. Processar Imagem com validacao
    $foto = "default.png";
    if (isset($_FILES['imagem']) && $_FILES['imagem']['error'] == 0) {
        if ($_FILES['imagem']['size'] > $max_file_size) {
            die("Ficheiro demasiado grande. Maximo: 5 MB.");
        }

        $ext = strtolower(pathinfo($_FILES['imagem']['name'], PATHINFO_EXTENSION));
        if (!in_array($ext, $allowed_extensions)) {
            die("Tipo de ficheiro nao permitido. Use: " . implode(', ', $allowed_extensions));
        }

        $finfo = finfo_open(FILEINFO_MIME_TYPE);
        $mime = finfo_file($finfo, $_FILES['imagem']['tmp_name']);
        finfo_close($finfo);
        if (!in_array($mime, $allowed_mime_types)) {
            die("Tipo MIME do ficheiro nao permitido.");
        }

        $foto = uniqid('prod_', true) . "." . $ext;
        move_uploaded_file($_FILES['imagem']['tmp_name'], "imagens/" . $foto);
    }

    // 2. Inserir Produto com prepared statement
    $stmt = $conn->prepare("INSERT INTO produtos (nome, categoria, preco_venda, imagem_url) VALUES (?, ?, ?, ?)");
    $stmt->bind_param("ssds", $nome_prod, $categoria, $preco, $foto);

    if ($stmt->execute()) {
        $id_produto = $conn->insert_id;
        $stmt->close();

        // 3. Processar Insumos Digitados
        $nomes_insumos = $_POST['insumo_nome'] ?? [];
        $unidades = $_POST['insumo_unidade'] ?? [];
        $quantidades = $_POST['qtd_usada'] ?? [];

        $unidades_validas = ['un', 'g', 'ml'];

        for ($i = 0; $i < count($nomes_insumos); $i++) {
            $n = trim($nomes_insumos[$i]);
            $u = $unidades[$i] ?? 'un';
            $q = floatval($quantidades[$i] ?? 0);

            if ($n === '' || $q <= 0) continue;
            if (!in_array($u, $unidades_validas)) $u = 'un';

            // VERIFICA SE O INSUMO JA EXISTE
            $stmt_check = $conn->prepare("SELECT id FROM ingredientes WHERE nome = ?");
            $stmt_check->bind_param("s", $n);
            $stmt_check->execute();
            $check = $stmt_check->get_result();

            if ($check->num_rows > 0) {
                $id_insumo = $check->fetch_assoc()['id'];
            } else {
                $zero = 0;
                $stmt_ins = $conn->prepare("INSERT INTO ingredientes (nome, unidade_medida, quantidade_estoque) VALUES (?, ?, ?)");
                $stmt_ins->bind_param("ssd", $n, $u, $zero);
                $stmt_ins->execute();
                $id_insumo = $conn->insert_id;
                $stmt_ins->close();
            }
            $stmt_check->close();

            // ASSOCIA A RECEITA
            $stmt_rec = $conn->prepare("INSERT INTO receitas (produto_id, ingrediente_id, quantidade_usada) VALUES (?, ?, ?)");
            $stmt_rec->bind_param("iid", $id_produto, $id_insumo, $q);
            $stmt_rec->execute();
            $stmt_rec->close();
        }
        header("Location: index.php?status=sucesso");
    } else {
        error_log("Erro ao cadastrar produto: " . $stmt->error);
        $stmt->close();
        die("Erro ao cadastrar produto. Tente novamente.");
    }
}
?>
