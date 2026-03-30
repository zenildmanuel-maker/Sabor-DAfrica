<?php
session_start();
$total = $_GET['total'] ?? 0;
$hora_abertura = $_GET['abertura'] ?? '00:00';
$data_pdf = $_GET['data'] ?? date('d-m-Y');
$hora_fecho = date('H:i:s');
$produtos = $_SESSION['relatorio_vendas'] ?? [];
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Relatorio_Fecho_<?php echo $data_pdf; ?></title>
    
    <style>
        body { font-family: sans-serif; display: flex; justify-content: center; align-items: center; height: 100vh; background: #1a1a1a; margin: 0; }
        .caixa-confirmacao { background: white; padding: 40px; border-radius: 20px; text-align: center; width: 450px; box-shadow: 0 10px 25px rgba(0,0,0,0.3); }
        .btn-imprimir { background: #00843D; color: white; padding: 15px 30px; border: none; border-radius: 10px; cursor: pointer; font-weight: bold; width: 100%; font-size: 1.1em; }
        
        #comprovativo { display: none; }
        
        @media print {
            body { background: white; height: auto; display: block; }
            .caixa-confirmacao { display: none; }
            #comprovativo { display: block; width: 100%; color: black; font-family: 'Courier New', Courier, monospace; }
            table { width: 100%; border-collapse: collapse; margin-top: 10px; }
            th { border-bottom: 1px solid #000; }
        }
    </style>
</head>
<body>

    <div class="caixa-confirmacao">
        <h2 style="color: #00843D;">Fecho de Caixa Pronto!</h2>
        <p>Data: <strong><?php echo $data_pdf; ?></strong></p>
        <p>Total: <span style="font-size: 1.5em; font-weight: bold;">Kz <?php echo number_format($total, 2, ',', '.'); ?></span></p>
        <button onclick="gerarImpressao()" class="btn-imprimir">🖨️ IMPRIMIR / SALVAR PDF</button>
    </div>

    <div id="comprovativo">
        <center>
            <h2 style="margin:0;">SABOR D'ÁFRICA</h2>
            <p>RELATÓRIO DE FECHO DIÁRIO</p>
            <p>DATA: <?php echo $data_pdf; ?> | ABERTURA: <?php echo $hora_abertura; ?></p>
        </center>
        <hr style="border: 0.5px dashed #000;">
        
        <table cellpadding="5">
            <thead>
                <tr style="text-align: left;">
                    <th>PRODUTO</th>
                    <th style="text-align: center;">QTD</th>
                    <th style="text-align: right;">SUBTOTAL</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($produtos as $p): ?>
                <tr>
                    <td><?php echo $p['nome']; ?></td>
                    <td style="text-align: center;"><?php echo $p['quantidade']; ?></td>
                    <td style="text-align: right;">Kz <?php echo number_format($p['subtotal'], 2, ',', '.'); ?></td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>

        <div style="text-align: right; font-weight: bold; font-size: 18px; margin-top: 15px; border-top: 1px solid #000; padding-top: 5px;">
            TOTAL GERAL: Kz <?php echo number_format($total, 2, ',', '.'); ?>
        </div>
        <center>
            <p style="font-size: 11px; margin-top: 40px;">Documento gerado eletronicamente às <?php echo $hora_fecho; ?></p>
        </center>
    </div>

    <script>
        function gerarImpressao() {
            // Define o título novamente antes de imprimir para garantir
            document.title = "Relatorio_Fecho_<?php echo $data_pdf; ?>";
            window.print();
            
            // Redireciona após fechar a janela de impressão
            setTimeout(function() {
                window.location.href = "login.php?status=caixa_fechado";
            }, 1000);
        }
    </script>
</body>
</html>