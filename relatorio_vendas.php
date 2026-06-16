<?php 
include('verificar_sessao.php');
include('conexao.php'); 
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Sabor D'Africa - Faturamento do Dia</title>
    <style>
        body { font-family: 'Segoe UI', sans-serif; background: #f4f7f6; padding: 20px; }
        .container { max-width: 800px; margin: 0 auto; background: white; padding: 30px; border-radius: 15px; box-shadow: 0 5px 15px rgba(0,0,0,0.1); }
        table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        th, td { padding: 12px; text-align: left; border-bottom: 1px solid #ddd; }
        th { background-color: #00843D; color: white; }
        .total-box { margin-top: 20px; padding: 15px; background: #1a1a1a; color: white; border-radius: 8px; text-align: right; font-size: 1.2rem; }
        .btn-voltar { display: inline-block; margin-bottom: 20px; text-decoration: none; color: #00843D; font-weight: bold; }
    </style>
</head>
<body>

<div class="container">
    <a href="index.php" class="btn-voltar">Voltar ao Menu</a>
    <h1>Faturamento do Dia</h1>

    <table>
        <thead>
            <tr>
                <th>Produto</th>
                <th>Qtd</th>
                <th>Preco Unit.</th>
                <th>Subtotal</th>
                <th>Hora</th>
            </tr>
        </thead>
        <tbody>
            <?php
            $hoje = date('Y-m-d');
            $stmt = $conn->prepare("SELECT v.*, p.nome, p.preco_venda 
                    FROM vendas v 
                    JOIN produtos p ON v.produto_id = p.id 
                    WHERE DATE(v.data_venda) = ?
                    ORDER BY v.data_venda DESC");
            $stmt->bind_param("s", $hoje);
            $stmt->execute();
            $res = $stmt->get_result();
            $total_geral = 0;

            if ($res && $res->num_rows > 0):
                while($v = $res->fetch_assoc()):
                    $subtotal = $v['quantidade'] * $v['preco_venda'];
                    $total_geral += $subtotal;
            ?>
                <tr>
                    <td><?php echo htmlspecialchars($v['nome'], ENT_QUOTES, 'UTF-8'); ?></td>
                    <td><?php echo (int)$v['quantidade']; ?></td>
                    <td>Kz <?php echo number_format($v['preco_venda'], 2, ',', '.'); ?></td>
                    <td><strong>Kz <?php echo number_format($subtotal, 2, ',', '.'); ?></strong></td>
                    <td><?php echo htmlspecialchars(date('H:i', strtotime($v['data_venda'])), ENT_QUOTES, 'UTF-8'); ?></td>
                </tr>
            <?php 
                endwhile;
            else:
                echo "<tr><td colspan='5' style='text-align:center;'>Nenhuma venda realizada hoje.</td></tr>";
            endif;
            $stmt->close();
            ?>
        </tbody>
    </table>

    <div class="total-box">
        TOTAL ACUMULADO: <strong>Kz <?php echo number_format($total_geral, 2, ',', '.'); ?></strong>
    </div>
</div>

</body>
</html>
