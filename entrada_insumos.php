<?php 
include('verificar_sessao.php');
include('conexao.php'); 
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Sabor D'África - Entrada de Insumos</title>
    <style>
        body { font-family: 'Segoe UI', sans-serif; background: #f8f9fa; padding: 30px; margin: 0; }
        .header-actions { 
            display: flex; justify-content: space-between; align-items: center; 
            margin-bottom: 30px; background: white; padding: 20px; border-radius: 12px; box-shadow: 0 2px 10px rgba(0,0,0,0.05);
        }
        .btn-voltar { text-decoration: none; color: #666; font-weight: bold; }
        
        .card-central { max-width: 500px; margin: 0 auto; background: white; padding: 40px; border-radius: 20px; box-shadow: 0 10px 25px rgba(0,0,0,0.05); }
        label { display: block; margin-bottom: 8px; font-weight: bold; color: #555; }
        input, select { width: 100%; padding: 15px; border: 2px solid #ddd; border-radius: 10px; margin-bottom: 20px; font-size: 16px; }
        .btn-confirmar { background: #2196F3; color: white; border: none; width: 100%; padding: 18px; border-radius: 10px; font-size: 1.1em; font-weight: bold; cursor: pointer; }
        .btn-confirmar:hover { background: #1976D2; }
    </style>
</head>
<body>

<div class="header-actions">
    <a href="estoque_insumos.php" class="btn-voltar">⬅ VOLTAR AO ESTOQUE</a>
    <h1 style="margin:0; font-size: 1.5em;">🚚 Entrada de Mercadoria</h1>
    <div style="width: 150px;"></div>
</div>

<div class="card-central">
    <form action="processar_entrada.php" method="POST">
        <label>Qual insumo chegou?</label>
        <input type="text" name="insumo_nome" list="lista-insumos" placeholder="Ex: Carne de Vaca" required>
        
        <div style="display: flex; gap: 15px;">
            <div style="flex: 2;">
                <label>Quantidade</label>
                <input type="number" name="quantidade" step="0.001" placeholder="0.000" required>
            </div>
            <div style="flex: 1;">
                <label>Unidade</label>
                <select name="unidade">
                    <option value="un">un</option>
                    <option value="g">g</option>
                    <option value="ml">ml</option>
                </select>
            </div>
        </div>

        <button type="submit" class="btn-confirmar">REGISTAR ENTRADA NO STOCK</button>
    </form>
</div>

<datalist id="lista-insumos">
    <?php 
    $res = $conn->query("SELECT nome FROM ingredientes");
    while($i = $res->fetch_assoc()) echo "<option value='" . htmlspecialchars($i['nome'], ENT_QUOTES, 'UTF-8') . "'>";
    ?>
</datalist>

</body>
</html>