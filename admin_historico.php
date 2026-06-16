<?php 
include('conexao.php'); 
// Opcional: include('verificar_sessao.php'); se quiseres que só quem abriu o caixa veja isto
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Sabor D'África - Histórico de Gestão</title>
    <style>
        body { font-family: 'Segoe UI', sans-serif; background: #f0f2f5; margin: 0; padding: 20px; }
        .container { max-width: 1000px; margin: auto; background: white; padding: 30px; border-radius: 15px; box-shadow: 0 4px 20px rgba(0,0,0,0.08); }
        h1 { color: #1a1a1a; border-bottom: 3px solid #FFCD00; padding-bottom: 10px; }
        table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        th, td { padding: 15px; text-align: left; border-bottom: 1px solid #eee; }
        th { background: #1a1a1a; color: white; text-transform: uppercase; font-size: 0.85em; }
        tr:hover { background: #f9f9f9; }
        .faturamento { color: #00843D; font-weight: bold; }
        .btn-txt { 
            background: #FFCD00; color: #1a1a1a; padding: 8px 12px; 
            text-decoration: none; border-radius: 5px; font-size: 0.9em; font-weight: bold;
            transition: 0.3s;
        }
        .btn-txt:hover { background: #e6b800; }
        .voltar { display: inline-block; margin-bottom: 20px; color: #666; text-decoration: none; }
    </style>
</head>
<body>

<div class="container">
    <a href="index.php" class="voltar">⬅ Voltar ao Painel Principal</a>
    <h1>📜 Histórico de Fechamentos</h1>
    
    <table>
        <thead>
            <tr>
                <th>Data do Dia</th>
                <th>Abertura</th>
                <th>Fechamento</th>
                <th>Total Faturado</th>
                <th>Relatórios (.txt)</th>
            </tr>
        </thead>
        <tbody>
            <?php
            // Busca os dados no banco
            $sql = "SELECT * FROM historico_caixas ORDER BY data_dia DESC";
            $res = $conn->query($sql);

            if (!$res) {
                error_log("Erro ao consultar historico_caixas: " . $conn->error);
                echo "<tr><td colspan='5' style='text-align:center; color:red;'>Erro ao carregar o histórico.</td></tr>";
            } elseif ($res->num_rows > 0):
                while($h = $res->fetch_assoc()):
                    $data_db = $h['data_dia'];
                    $data_br = date('d/m/Y', strtotime($data_db));
                    
                    // Lógica para encontrar o arquivo .txt na pasta (baseado na data)
                    $data_busca = date('d-m-Y', strtotime($data_db));
                    $arquivos = glob("historico_fechamentos/fecho_" . $data_busca . "*.txt");
            ?>
                <tr>
                    <td><strong><?php echo $data_br; ?></strong></td>
                    <td><?php echo $h['hora_abertura']; ?></td>
                    <td><?php echo $h['hora_fecho']; ?></td>
                    <td class="faturamento">Kz <?php echo number_format($h['total_faturado'], 2, ',', '.'); ?></td>
                    <td>
                        <?php if(!empty($arquivos)): ?>
                            <a href="<?php echo $arquivos[0]; ?>" target="_blank" class="btn-txt">📄 Ver TXT</a>
                        <?php else: ?>
                            <span style="color:#ccc;">Sem backup</span>
                        <?php endif; ?>
                    </td>
                </tr>
            <?php 
                endwhile;
            else:
                echo "<tr><td colspan='5' style='text-align:center;'>Ainda não foram realizados fechamentos.</td></tr>";
            endif; 
            ?>
        </tbody>
    </table>
</div>

</body>
</html>