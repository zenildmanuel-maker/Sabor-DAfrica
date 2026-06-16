<?php 
include('verificar_sessao.php'); 
include('conexao.php'); 
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Sabor D'África - Reposição de Estoque</title>
    <style>
        body { font-family: 'Segoe UI', sans-serif; background: #f4f7f6; padding: 20px; }
        .card { background: white; padding: 25px; border-radius: 15px; box-shadow: 0 4px 15px rgba(0,0,0,0.05); }
        .header-flex { display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px; border-bottom: 2px solid #FFCD00; padding-bottom: 10px; }
        
        table { width: 100%; border-collapse: collapse; }
        th { text-align: left; padding: 12px; background: #f9f9f9; color: #888; font-size: 0.8em; }
        td { padding: 12px; border-bottom: 1px solid #eee; }
        
        .qtd-atual { font-weight: bold; color: #1a1a1a; background: #e9ecef; padding: 5px 10px; border-radius: 5px; }
        
        /* Campo de Adição */
        .input-adicionar { 
            width: 80px; padding: 8px; border: 2px solid #00843D; border-radius: 6px; 
            text-align: center; font-weight: bold; outline: none;
        }
        
        .btn-adicionar { 
            background: #00843D; color: white; border: none; padding: 8px 15px; 
            border-radius: 6px; cursor: pointer; font-weight: bold; transition: 0.3s;
        }
        .btn-adicionar:hover { background: #00632d; transform: scale(1.05); }
        
        .status-badge { padding: 4px 8px; border-radius: 12px; font-size: 0.75em; font-weight: bold; }
        .critico { background: #ffebee; color: #c62828; }
        
        .msg-sucesso { position: fixed; top: 20px; right: 20px; background: #00843D; color: white; padding: 15px 25px; border-radius: 8px; display: none; z-index: 1000; box-shadow: 0 4px 10px rgba(0,0,0,0.2); }
    </style>
</head>
<body>

<div id="aviso" class="msg-sucesso">✅ Estoque atualizado com sucesso!</div>

<div class="card">
    <div class="header-flex">
        <h2>📦 Entrada de Insumos & Embalagens</h2>
        <a href="index.php" style="text-decoration:none; color:#666; font-weight:bold;">⬅ Sair</a>
    </div>

    <table id="tabelaEstoque">
        <thead>
            <tr>
                <th>Item</th>
                <th>Estoque Atual</th>
                <th>Adicionar (+ )</th>
                <th>Unidade</th>
                <th>Ação</th>
            </tr>
        </thead>
        <tbody>
            <?php
            $insumos = $conn->query("SELECT * FROM ingredientes ORDER BY nome ASC");
            if (!$insumos) {
                error_log("Erro ao consultar ingredientes: " . $conn->error);
                echo "<tr><td colspan='5' style='text-align:center; color:red;'>Erro ao carregar os insumos.</td></tr>";
            } else {
            while($i = $insumos->fetch_assoc()): 
                $id = $i['id'];
                $qtd_atual = (float)$i['quantidade_estoque'];
            ?>
            <tr>
                <td>
                    <strong><?php echo $i['nome']; ?></strong>
                    <?php if($qtd_atual <= ($i['estoque_minimo'] ?? 10)): ?>
                        <br><span class="status-badge critico">BAIXO</span>
                    <?php endif; ?>
                </td>
                <td><span class="qtd-atual" id="atual-<?php echo $id; ?>"><?php echo $qtd_atual; ?></span></td>
                <td>
                    <input type="number" step="0.01" id="add-<?php echo $id; ?>" 
                           class="input-adicionar" placeholder="0">
                </td>
                <td><small><?php echo $i['unidade_medida']; ?></small></td>
                <td>
                    <button type="button" class="btn-adicionar" onclick="confirmarSoma(<?php echo $id; ?>, '<?php echo $i['nome']; ?>', <?php echo $qtd_atual; ?>)">
                        ➕ ADICIONAR
                    </button>
                </td>
            </tr>
            <?php endwhile; } ?>
        </tbody>
    </table>
</div>

<script>
    function confirmarSoma(id, nome, atual) {
        let valorAdicional = document.getElementById('add-' + id).value;
        
        if (valorAdicional === "" || valorAdicional <= 0) {
            alert("Por favor, insira uma quantidade válida para adicionar.");
            return;
        }

        let novoTotal = parseFloat(atual) + parseFloat(valorAdicional);
        
        let msg = "Confirmar Entrada no Sabor D'África?\n\n";
        msg += "Item: " + nome + "\n";
        msg += "Estoque Atual: " + atual + "\n";
        msg += "Quantidade a Somar: +" + valorAdicional + "\n";
        msg += "---------------------------\n";
        msg += "NOVO ESTOQUE TOTAL: " + novoTotal;

        if (confirm(msg)) {
            executarSoma(id, valorAdicional);
        }
    }

    function executarSoma(id, valor) {
        const xhttp = new XMLHttpRequest();
        xhttp.onload = function() {
            var resposta = this.responseText.trim();
            if (resposta == "sucesso") {
                const aviso = document.getElementById('aviso');
                aviso.style.display = 'block';
                setTimeout(() => { location.reload(); }, 1000);
            } else if (resposta == "erro_nao_encontrado") {
                alert("Erro: Insumo não encontrado no sistema.");
            } else if (resposta == "erro_valor_invalido") {
                alert("Erro: O valor a adicionar deve ser maior que zero.");
            } else {
                alert("Erro ao processar entrada. Tente novamente.");
            }
        }
        xhttp.onerror = function() {
            alert("Erro de rede. Verifique a sua conexão e tente novamente.");
        }
        xhttp.open("GET", "atualizar_estoque_rapido.php?id=" + id + "&adicionar=" + valor, true);
        xhttp.send();
    }
</script>

</body>
</html>