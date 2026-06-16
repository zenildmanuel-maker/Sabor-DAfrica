<?php
session_start();
include('helpers.php');

$h_abertura = $_POST['h_abertura'] ?? "00:00:00";
$h_fecho = $_POST['h_fecho'] ?? date('H:i:s');
$data_hoje = date('d-m-Y');

// Caminho absoluto para evitar erros no XAMPP
$dir = __DIR__ . DIRECTORY_SEPARATOR . 'historico_fechamentos';
if (!file_exists($dir)) { mkdir($dir, 0777, true); }

$file = $dir . DIRECTORY_SEPARATOR . "fecho_" . $data_hoje . "_" . date('H-i') . ".txt";

$res = $conn->query("SELECT categoria, SUM(quantidade_vendida) as q, SUM(valor_total) as v FROM vendas GROUP BY categoria");

$txt = "=== FECHO SABOR D'ÁFRICA ===\n";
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
    $conn->query("TRUNCATE TABLE vendas");
    unset($_SESSION['hora_abertura']);
    header("Location: login.php?status=caixa_fechado");
    exit();
} else {
    die("Erro ao salvar histórico na pasta: " . $dir);
}