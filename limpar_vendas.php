<?php
session_start();
include('conexao.php');

$h_abertura = $_POST['h_abertura'] ?? "00:00:00";
$h_fecho = $_POST['h_fecho'] ?? date('H:i:s');
$data_hoje = date('d-m-Y');

// Caminho absoluto para evitar erros no XAMPP
$dir = __DIR__ . DIRECTORY_SEPARATOR . 'historico_fechamentos';
if (!file_exists($dir)) {
    if (!mkdir($dir, 0777, true)) {
        error_log("Erro ao criar diretório de histórico: $dir");
        die("Erro ao criar a pasta de histórico. Contacte o administrador.");
    }
}

$file = $dir . DIRECTORY_SEPARATOR . "fecho_" . $data_hoje . "_" . date('H-i') . ".txt";

$res = $conn->query("SELECT categoria, SUM(quantidade_vendida) as q, SUM(valor_total) as v FROM vendas GROUP BY categoria");

if (!$res) {
    error_log("Erro ao consultar vendas para fecho: " . $conn->error);
    die("Erro ao consultar as vendas. Contacte o administrador.");
}

$txt = "=== FECHO SABOR D'AFRICA ===\n";
$txt .= "DATA: $data_hoje\n";
$txt .= "ABERTURA: $h_abertura | FECHO: $h_fecho\n";
$txt .= "----------------------------\n";
$total = 0;
while($r = $res->fetch_assoc()) {
    $txt .= $r['categoria'] . " (".$r['q']."): Kz " . number_format($r['v'], 2) . "\n";
    $total += $r['v'];
}
$txt .= "----------------------------\n";
$txt .= "TOTAL GERAL: Kz " . number_format($total, 2) . "\n";
$txt .= "============================";

if (file_put_contents($file, $txt)) {
    $res_truncate = $conn->query("TRUNCATE TABLE vendas");
    if (!$res_truncate) {
        error_log("Erro ao limpar tabela vendas: " . $conn->error);
        die("Erro ao limpar as vendas. O relatório foi salvo em: $file");
    }
    unset($_SESSION['hora_abertura']);
    header("Location: login.php?status=caixa_fechado");
    exit();
} else {
    error_log("Erro ao salvar ficheiro de histórico: $file");
    die("Erro ao salvar histórico na pasta: " . $dir);
}
