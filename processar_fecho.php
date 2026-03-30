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

// 1. Procurar DETALHES dos produtos vendidos hoje
$sql_detalhes = "SELECT p.nome, v.quantidade, p.preco_venda, (v.quantidade * p.preco_venda) as subtotal 
                 FROM vendas v 
                 JOIN produtos p ON v.produto_id = p.id 
                 WHERE DATE(v.data_venda) = '$data_hoje'";
$res_detalhes = $conn->query($sql_detalhes);

$produtos_vendidos = [];
$total_faturado = 0;

while ($row = $res_detalhes->fetch_assoc()) {
    $produtos_vendidos[] = $row;
    $total_faturado += $row['subtotal'];
}

$_SESSION['relatorio_vendas'] = $produtos_vendidos;

// 2. Salvar no Banco
$stmt = $conn->prepare("INSERT INTO historico_caixas (data_dia, hora_abertura, hora_fecho, total_faturado) VALUES (?, ?, ?, ?)");
$stmt->bind_param("sssd", $data_hoje, $hora_abertura, $hora_fecho, $total_faturado);
$stmt->execute();

// 3. Salvar no TXT
$nome_arquivo = "historico_fechamentos/fecho_" . $data_formatada . ".txt";
$conteudo_txt = "=== FECHO SABOR D'ÁFRICA ===\nData: ".date('d/m/Y')."\n\n";
foreach ($produtos_vendidos as $p) {
    $conteudo_txt .= $p['nome'] . " x" . $p['quantidade'] . " - Kz " . number_format($p['subtotal'], 2, ',', '.') . "\n";
}
$conteudo_txt .= "\nTOTAL: Kz " . number_format($total_faturado, 2, ',', '.');
file_put_contents($nome_arquivo, $conteudo_txt);

// 4. LIMPAR VENDAS DO DIA
$conn->query("DELETE FROM vendas WHERE DATE(data_venda) = '$data_hoje'");

// 5. Ir para o PDF enviando a data na URL para o título
header("Location: gerar_pdf_fecho.php?total=$total_faturado&abertura=$hora_abertura&data=" . date('d-m-Y'));
exit();
?>