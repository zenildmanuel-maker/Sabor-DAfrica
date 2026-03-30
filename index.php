<?php 
include('verificar_sessao.php'); 
include('conexao.php'); 

// Forçar fuso horário de Angola
date_default_timezone_set('Africa/Luanda');

// --- CÁLCULO SEGURO PARA O DASHBOARD ---

// 1. Contar itens críticos
$criticos_count = 0;
$res_criticos = $conn->query("SELECT COUNT(*) as total FROM ingredientes WHERE quantidade_estoque <= 5");
if ($res_criticos instanceof mysqli_result) {
    $dados_criticos = $res_criticos->fetch_assoc();
    $criticos_count = $dados_criticos['total'] ?? 0;
}

// 2. Total de vendas hoje
$vendas_hoje = 0;
$res_vendas = $conn->query("SELECT SUM(total_venda) as total FROM vendas WHERE DATE(data_venda) = CURDATE()");
if ($res_vendas instanceof mysqli_result) {
    $dados_vendas = $res_vendas->fetch_assoc();
    $vendas_hoje = $dados_vendas['total'] ?? 0;
}
?>

<!DOCTYPE html>
<html lang="pt-pt">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sabor D'África - Menu</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<header class="logo-container">
    <h1>SABOR D'<span>ÁFRICA</span></h1>
</header>

<main class="container">
    <?php
    $categorias = ['Fast-Food', 'Bebida'];
    foreach ($categorias as $cat):
        echo "<h2 class='titulo-sessao' style='text-align:center; margin-top:40px; text-transform:uppercase;'>$cat</h2>";
        
        // A classe produtos-grid no teu style.css vai garantir 4 por linha e saltar no 5º
        echo "<div class='produtos-grid'>";
        
        $sql = "SELECT * FROM produtos WHERE categoria = '$cat'";
        $result = $conn->query($sql);
        
        if ($result && $result->num_rows > 0):
            while($row = $result->fetch_assoc()):
                $id_p = $row['id'];
                
                // Cálculo de estoque real baseado nos ingredientes
                $sql_rec = "SELECT r.quantidade_usada, i.quantidade_estoque 
                            FROM receitas r 
                            JOIN ingredientes i ON r.ingrediente_id = i.id 
                            WHERE r.produto_id = $id_p";
                $res_rec = $conn->query($sql_rec);

                $possivel_produzir = [];
                if ($res_rec && $res_rec->num_rows > 0) {
                    while($rec = $res_rec->fetch_assoc()) {
                        if($rec['quantidade_usada'] > 0) {
                            $possivel_produzir[] = floor($rec['quantidade_estoque'] / $rec['quantidade_usada']);
                        }
                    }
                    $estoque_real = (count($possivel_produzir) > 0) ? min($possivel_produzir) : 0;
                } else { $estoque_real = 0; }
    ?>
                <div class="card-produto">
                    <div class="img-container">
                        <img src="imagens/<?php echo !empty($row['imagem_url']) ? $row['imagem_url'] : 'default.png'; ?>" alt="Produto">
                    </div>
                    <div class="card-body">
                        <h3><?php echo $row['nome']; ?></h3>
                        <p>Disponível: <strong><?php echo ($estoque_real > 0) ? $estoque_real : "0"; ?></strong> un.</p>
                        <p class="preco-kz">Kz <?php echo number_format($row['preco_venda'], 2, ',', '.'); ?></p>
    
                        <button type="button" 
                                onclick="abrirModal('<?php echo addslashes($row['nome']); ?>', <?php echo $row['id']; ?>, <?php echo $estoque_real; ?>)" 
                                class="btn-comprar" 
                                <?php echo ($estoque_real <= 0) ? 'disabled' : ''; ?>>
                             VENDER
                        </button>
                    </div>
                </div>
    <?php endwhile; endif; echo "</div>"; endforeach; ?>
</main>

<div class="dashboard-fundo">
    <div class="dash-card <?php echo ($criticos_count > 0) ? 'alerta' : ''; ?>">
        <h4>Estoque Crítico</h4>
        <span><?php echo $criticos_count; ?> Itens</span>
    </div>
    <div class="dash-card">
        <h4>Vendas Hoje</h4>
        <span>Kz <?php echo number_format($vendas_hoje, 2, ',', '.'); ?></span>
    </div>
</div>

<div class="admin-controls">
    <a href="cadastro.php" class="btn-floating btn-novo"><span>➕</span> Novo Produto</a>
    <a href="estoque_insumos.php" class="btn-floating btn-estoque"><span>🌾</span> Gestão de Estoque</a>
    <a href="relatorio_vendas.php" class="btn-floating btn-vendas"><span>📊</span> Vendas do Dia</a>
    <a href="processar_fecho.php" onclick="return confirm('Deseja realmente fechar o caixa?')" class="btn-floating btn-fechar"><span>🔒</span> Fechar Caixa</a>
</div>

<div id="modalCompra" class="modal" style="display: none;">
    <div class="modal-content">
        <h3 id="nomeProdutoModal">Finalizar Venda</h3>
        <form action="processar_venda.php" method="POST">
            <input type="hidden" name="id" id="produtoIdModal">
            <p>Quantidade (Máx: <span id="maxDisponivel"></span>):</p>
            <input type="number" name="quantidade" id="inputQtd" value="1" min="1" required style="width: 80%; padding: 10px; text-align: center;">
            <div style="display: flex; gap: 10px; margin-top: 20px;">
                <button type="submit" class="btn-confirmar" style="background: #28a745; color: white; border:none; padding: 12px; flex:1; border-radius:8px; cursor:pointer; font-weight:bold;">CONFIRMAR</button>
                <button type="button" onclick="fecharModal()" class="btn-cancelar" style="background: #666; color: white; border:none; padding: 12px; flex:1; border-radius:8px; cursor:pointer;">VOLTAR</button>
            </div>
        </form>
    </div>
</div>

<script>
function abrirModal(nome, id, max) {
    // 1. Preencher os dados no modal
    document.getElementById('produtoIdModal').value = id;
    document.getElementById('nomeProdutoModal').innerText = nome;
    document.getElementById('maxDisponivel').innerText = max;
    document.getElementById('inputQtd').max = max; 
    document.getElementById('inputQtd').value = 1;

    // 2. MOSTRAR O MODAL NO MEIO DA TELA
    var janeladeVenda = document.getElementById('modalCompra');
    janeladeVenda.style.display = 'flex'; 
}

function fecharModal() {
    document.getElementById('modalCompra').style.display = 'none';
}
</script>

</body>
</html>