<?php
session_start();
include('conexao.php');

if (!isset($_SESSION['hora_abertura'])) {
    header("Location: login.php");
    exit();
}

$h_abertura = $_POST['h_abertura'] ?? "00:00:00";
$h_fecho = $_POST['h_fecho'] ?? date('H:i:s');
$data_hoje = date('d-m-Y');

$dir = __DIR__ . DIRECTORY_SEPARATOR . 'historico_fechamentos';
if (!file_exists($dir)) { mkdir($dir, 0755, true); }

$file = $dir . DIRECTORY_SEPARATOR . "fecho_" . $data_hoje . "_" . date('H-i') . ".txt";

$stmt = $conn->prepare("SELECT categoria, SUM(quantidade_vendida) as q, SUM(valor_total) as v FROM vendas GROUP BY categoria");
$stmt->execute();
$res = $stmt->get_result();

$txt = "=== FECHO SABOR D'AFRICA ===\n";
$txt .= "DATA: $data_hoje\n";
$txt .= "ABERTURA: $h_abertura | FECHO: $h_fecho\n";
$txt .= "----------------------------\n";
$total = 0;
while($r = $res->fetch_assoc()) {
    $txt .= $r['categoria'] . " (" . $r['q'] . "): Kz " . number_format($r['v'], 2) . "\n";
    $total += $r['v'];
}
$stmt->close();
$txt .= "----------------------------\n";
$txt .= "TOTAL GERAL: Kz " . number_format($total, 2) . "\n";
$txt .= "============================";

if (file_put_contents($file, $txt)) {
    $conn->query("TRUNCATE TABLE vendas");
    unset($_SESSION['hora_abertura']);
    header("Location: login.php?status=caixa_fechado");
    exit();
} else {
    error_log("Erro ao salvar historico na pasta: " . $dir);
    die("Erro ao salvar historico. Tente novamente.");
}
