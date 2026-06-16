<?php 
include('verificar_sessao.php');
include('conexao.php'); 
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Sabor D'África - Novo Produto</title>
    <style>
        body { font-family: 'Segoe UI', sans-serif; background: #f8f9fa; padding: 30px; margin: 0; }
        .header-actions { 
            display: flex; justify-content: space-between; align-items: center; 
            margin-bottom: 30px; background: white; padding: 20px; border-radius: 12px; box-shadow: 0 2px 10px rgba(0,0,0,0.05);
        }
        .btn-voltar { text-decoration: none; color: #666; font-weight: bold; display: flex; align-items: center; gap: 5px; }
        .btn-voltar:hover { color: #00843D; }
        
        .container-form { max-width: 800px; margin: 0 auto; background: white; padding: 40px; border-radius: 20px; box-shadow: 0 10px 25px rgba(0,0,0,0.05); }
        .form-section { margin-bottom: 30px; border-bottom: 1px solid #eee; padding-bottom: 20px; }
        label { display: block; margin-bottom: 10px; font-weight: bold; color: #444; }
        input, select { width: 100%; padding: 12px; border: 2px solid #ddd; border-radius: 10px; margin-bottom: 15px; }
        .ingrediente-row { display: grid; grid-template-columns: 2fr 1fr 1fr; gap: 15px; margin-bottom: 15px; background: #fdfdfd; padding: 15px; border-radius: 10px; border: 1px solid #eee; }
        .btn-add { background: #2196F3; color: white; border: none; padding: 10px 20px; border-radius: 8px; cursor: pointer; font-weight: bold; }
        .btn-salvar { background: #00843D; color: white; border: none; width: 100%; padding: 20px; border-radius: 12px; font-size: 1.2em; font-weight: bold; cursor: pointer; transition: 0.3s; }
        .btn-salvar:hover { background: #006b31; transform: translateY(-2px); }
    </style>
</head>
<body>

<div class="header-actions">
    <a href="index.php" class="btn-voltar">⬅ VOLTAR AO MENU</a>
    <h1 style="margin:0; font-size: 1.5em;">🍔 Cadastro de Novo Produto</h1>
    <div style="width: 150px;"></div> </div>

<div class="container-form">
    <form action="processar_cadastro.php" method="POST" enctype="multipart/form-data">
        <div class="form-section">
            <label>Dados Principais</label>
            <input type="text" name="nome" placeholder="Nome do Produto (ex: Cachorro Quente)" required>
            <div style="display: flex; gap: 20px;">
                <input type="number" name="preco" step="0.01" placeholder="Preço (Kz)" style="flex:1;" required>
                <select name="categoria" style="flex:1;">
                    <option value="Fast-Food">Fast-Food</option>
                    <option value="Bebida">Bebida</option>
                </select>
            </div>
            <label>Foto do Produto</label>
            <input type="file" name="imagem" accept="image/*" required>
        </div>

        <div class="form-section" style="border:none;">
            <label>📋 Composição (Insumos/Receita)</label>
            <div id="container-insumos">
                <div class="ingrediente-row">
                    <input type="text" name="insumo_nome[]" list="lista-insumos" placeholder="Nome do Insumo" required>
                    <select name="insumo_unidade[]">
                        <option value="un">un</option>
                        <option value="g">g</option>
                        <option value="ml">ml</option>
                    </select>
                    <input type="number" name="qtd_usada[]" step="0.001" placeholder="Qtd Gasta" required>
                </div>
            </div>
            <datalist id="lista-insumos">
                <?php 
                $res = $conn->query("SELECT nome FROM ingredientes");
                while($i = $res->fetch_assoc()) echo "<option value='" . htmlspecialchars($i['nome'], ENT_QUOTES, 'UTF-8') . "'>";
                ?>
            </datalist>
            <button type="button" class="btn-add" onclick="adicionarLinha()">+ ADICIONAR ITEM À RECEITA</button>
        </div>

        <button type="submit" class="btn-salvar">FINALIZAR E PUBLICAR NO MENU</button>
    </form>
</div>

<script>
function adicionarLinha() {
    const container = document.getElementById('container-insumos');
    const novaLinha = document.querySelector('.ingrediente-row').cloneNode(true);
    novaLinha.querySelectorAll('input').forEach(i => i.value = "");
    container.appendChild(novaLinha);
}
</script>

</body>
</html>