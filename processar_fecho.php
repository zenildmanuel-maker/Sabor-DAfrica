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

if (!$res_detalhes) {
    error_log("Erro ao consultar vendas do dia para fecho: " . $conn->error);
    die("Erro ao consultar as vendas do dia. Contacte o administrador.");
}

$produtos_vendidos = [];
$total_faturado = 0;

while ($row = $res_detalhes->fetch_assoc()) {
    $produtos_vendidos[] = $row;
    $total_faturado += $row['subtotal'];
}

$_SESSION['relatorio_vendas'] = $produtos_vendidos;

// 2. Salvar no Banco
$stmt = $conn->prepare("INSERT INTO historico_caixas (data_dia, hora_abertura, hora_fecho, total_faturado) VALUES (?, ?, ?, ?)");
if (!$stmt) {
    error_log("Erro ao preparar INSERT historico_caixas: " . $conn->error);
    die("Erro ao registar fecho no banco de dados. Contacte o administrador.");
}

$stmt->bind_param("sssd", $data_hoje, $hora_abertura, $hora_fecho, $total_faturado);

if (!$stmt->execute()) {
    error_log("Erro ao executar INSERT historico_caixas: " . $stmt->error);
    die("Erro ao salvar o fecho de caixa. Contacte o administrador.");
}
$stmt->close();

// 3. Salvar no TXT
$dir = dirname(__FILE__) . DIRECTORY_SEPARATOR . 'historico_fechamentos';
if (!file_exists($dir)) {
    if (!mkdir($dir, 0777, true)) {
        error_log("Erro ao criar diretório de histórico: $dir");
        die("Erro ao criar a pasta de histórico. Contacte o administrador.");
    }
}

$nome_arquivo = $dir . DIRECTORY_SEPARATOR . "fecho_" . $data_formatada . ".txt";
$conteudo_txt = "=== FECHO SABOR D'AFRICA ===\nData: ".date('d/m/Y')."\n\n";
foreach ($produtos_vendidos as $p) {
    $conteudo_txt .= $p['nome'] . " x" . $p['quantidade'] . " - Kz " . number_format($p['subtotal'], 2, ',', '.') . "\n";
}
$conteudo_txt .= "\nTOTAL: Kz " . number_format($total_faturado, 2, ',', '.');

if (file_put_contents($nome_arquivo, $conteudo_txt) === false) {
    error_log("Erro ao salvar ficheiro de fecho: $nome_arquivo");
    die("Erro ao salvar o relatório em ficheiro. Contacte o administrador.");
}

// 4. LIMPAR VENDAS DO DIA
$res_delete = $conn->query("DELETE FROM vendas WHERE DATE(data_venda) = '$data_hoje'");
if (!$res_delete) {
    error_log("Erro ao limpar vendas do dia: " . $conn->error);
    die("Erro ao limpar as vendas do dia. Contacte o administrador.");
}

// 5. Ir para o PDF enviando a data na URL para o titulo
header("Location: gerar_pdf_fecho.php?total=$total_faturado&abertura=$hora_abertura&data=" . date('d-m-Y'));
exit();
?>
