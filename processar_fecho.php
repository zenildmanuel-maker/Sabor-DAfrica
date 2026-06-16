<?php
include('conexao.php');
session_start();

if (!isset($_SESSION['hora_abertura'])) {
    header("Location: login.php");
    exit();
}

$data_hoje = date('Y-m-d');
$data_formatada = date('d-m-Y_H-i');
$hora_abertura = $_SESSION['hora_abertura'];
$hora_fecho = date('H:i:s');

// 1. Buscar detalhes dos produtos vendidos hoje
$stmt_det = $conn->prepare("SELECT p.nome, v.quantidade, p.preco_venda, (v.quantidade * p.preco_venda) as subtotal 
                 FROM vendas v 
                 JOIN produtos p ON v.produto_id = p.id 
                 WHERE DATE(v.data_venda) = ?");
$stmt_det->bind_param("s", $data_hoje);
$stmt_det->execute();
$res_detalhes = $stmt_det->get_result();

$produtos_vendidos = [];
$total_faturado = 0;

while ($row = $res_detalhes->fetch_assoc()) {
    $produtos_vendidos[] = $row;
    $total_faturado += $row['subtotal'];
}
$stmt_det->close();

$_SESSION['relatorio_vendas'] = $produtos_vendidos;

// 2. Salvar no Banco
$stmt = $conn->prepare("INSERT INTO historico_caixas (data_dia, hora_abertura, hora_fecho, total_faturado) VALUES (?, ?, ?, ?)");
$stmt->bind_param("sssd", $data_hoje, $hora_abertura, $hora_fecho, $total_faturado);
$stmt->execute();
$stmt->close();

// 3. Salvar no TXT
$dir = __DIR__ . DIRECTORY_SEPARATOR . 'historico_fechamentos';
if (!file_exists($dir)) { mkdir($dir, 0755, true); }

$nome_arquivo = $dir . DIRECTORY_SEPARATOR . "fecho_" . $data_formatada . ".txt";
$conteudo_txt = "=== FECHO SABOR D'AFRICA ===\nData: " . date('d/m/Y') . "\n\n";
foreach ($produtos_vendidos as $p) {
    $conteudo_txt .= $p['nome'] . " x" . $p['quantidade'] . " - Kz " . number_format($p['subtotal'], 2, ',', '.') . "\n";
}
$conteudo_txt .= "\nTOTAL: Kz " . number_format($total_faturado, 2, ',', '.');
file_put_contents($nome_arquivo, $conteudo_txt);

// 4. LIMPAR VENDAS DO DIA
$stmt_del = $conn->prepare("DELETE FROM vendas WHERE DATE(data_venda) = ?");
$stmt_del->bind_param("s", $data_hoje);
$stmt_del->execute();
$stmt_del->close();

// 5. Ir para o PDF
$total_enc = urlencode($total_faturado);
$abertura_enc = urlencode($hora_abertura);
$data_enc = urlencode(date('d-m-Y'));
header("Location: gerar_pdf_fecho.php?total=$total_enc&abertura=$abertura_enc&data=$data_enc");
exit();
?>
