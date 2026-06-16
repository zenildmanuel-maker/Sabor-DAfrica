<?php

namespace SaborDAfrica;

/**
 * Generates text reports for cash register closings.
 * Extracted from processar_fecho.php and limpar_vendas.php.
 */
class ReportGenerator
{
    /**
     * Generate the closing report text (fecho de caixa).
     *
     * @param string $data            Date string (e.g. "16/06/2026")
     * @param array  $produtosVendidos Array of ['nome' => string, 'quantidade' => int, 'subtotal' => float]
     * @param float  $totalFaturado   Total revenue
     * @return string
     */
    public function gerarRelatorioFecho(string $data, array $produtosVendidos, float $totalFaturado): string
    {
        $txt = "=== FECHO SABOR D'AFRICA ===\nData: {$data}\n\n";

        foreach ($produtosVendidos as $p) {
            $subtotalFormatado = number_format($p['subtotal'], 2, ',', '.');
            $txt .= "{$p['nome']} x{$p['quantidade']} - Kz {$subtotalFormatado}\n";
        }

        $txt .= "\nTOTAL: Kz " . number_format($totalFaturado, 2, ',', '.');

        return $txt;
    }

    /**
     * Generate the detailed closing report (from limpar_vendas.php style).
     *
     * @param string $data       Date string
     * @param string $abertura   Opening time
     * @param string $fecho      Closing time
     * @param array  $categorias Array of ['categoria' => string, 'q' => int, 'v' => float]
     * @return string
     */
    public function gerarRelatorioDetalhado(
        string $data,
        string $abertura,
        string $fecho,
        array $categorias
    ): string {
        $txt  = "=== FECHO SABOR D'AFRICA ===\n";
        $txt .= "DATA: {$data}\n";
        $txt .= "ABERTURA: {$abertura} | FECHO: {$fecho}\n";
        $txt .= "----------------------------\n";

        $total = 0.0;
        foreach ($categorias as $r) {
            $txt .= "{$r['categoria']} ({$r['q']}): Kz " . number_format($r['v'], 2) . "\n";
            $total += $r['v'];
        }

        $txt .= "----------------------------\n";
        $txt .= "TOTAL GERAL: Kz " . number_format($total, 2) . "\n";
        $txt .= "============================";

        return $txt;
    }

    /**
     * Build the backup filename for a closing report.
     *
     * @param string $dataFormatada Date formatted as "dd-mm-YYYY_HH-ii"
     * @param string $diretorio     Base directory
     * @return string
     */
    public function construirCaminhoArquivo(string $dataFormatada, string $diretorio = 'historico_fechamentos'): string
    {
        return rtrim($diretorio, '/\\') . DIRECTORY_SEPARATOR . "fecho_{$dataFormatada}.txt";
    }
}
