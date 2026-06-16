<?php 
include('helpers.php'); 
session_start();
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Sabor D'África - Faturamento do Dia</title>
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
    <a href="index.php" class="btn-voltar">⬅ Voltar ao Menu</a>
    <h1>📊 Faturamento do Dia</h1>

    <table>
        <thead>
            <tr>
                <th>Produto</th>
                <th>Qtd</th>
                <th>Preço Unit.</th>
                <th>Subtotal</th>
                <th>Hora</th>
            </tr>
        </thead>
        <tbody>
            <?php
            $vendas_lista = get_detalhes_vendas_hoje($conn);
            $total_geral = 0;

            if (!empty($vendas_lista)):
                foreach ($vendas_lista as $v):
                    $subtotal = (float) $v['subtotal'];
                    $total_geral += $subtotal;
            ?>
                <tr>
                    <td><?php echo $v['nome']; ?></td>
                    <td><?php echo $v['quantidade']; ?></td>
                    <td><?php echo format_kz($v['preco_venda']); ?></td>
                    <td><strong><?php echo format_kz($subtotal); ?></strong></td>
                    <td><?php echo date('H:i', strtotime($v['data_venda'])); ?></td>
                </tr>
            <?php 
                endforeach;
            else:
                echo "<tr><td colspan='5' style='text-align:center;'>Nenhuma venda realizada hoje.</td></tr>";
            endif;
            ?>
        </tbody>
    </table>

    <div class="total-box">
        TOTAL ACUMULADO: <strong><?php echo format_kz($total_geral); ?></strong>
    </div>
</div>

</body>
</html>