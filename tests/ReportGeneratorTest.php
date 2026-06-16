<?php

namespace SaborDAfrica\Tests;

use PHPUnit\Framework\TestCase;
use SaborDAfrica\ReportGenerator;

class ReportGeneratorTest extends TestCase
{
    private ReportGenerator $gen;

    protected function setUp(): void
    {
        $this->gen = new ReportGenerator();
    }

    // --- gerarRelatorioFecho ---

    public function testRelatorioFechoComProdutos(): void
    {
        $produtos = [
            ['nome' => 'Hamburguer', 'quantidade' => 3, 'subtotal' => 4500.0],
            ['nome' => 'Coca-Cola',  'quantidade' => 5, 'subtotal' => 2500.0],
        ];

        $txt = $this->gen->gerarRelatorioFecho('16/06/2026', $produtos, 7000.0);

        $this->assertStringContainsString("=== FECHO SABOR D'AFRICA ===", $txt);
        $this->assertStringContainsString("Data: 16/06/2026", $txt);
        $this->assertStringContainsString("Hamburguer x3 - Kz 4.500,00", $txt);
        $this->assertStringContainsString("Coca-Cola x5 - Kz 2.500,00", $txt);
        $this->assertStringContainsString("TOTAL: Kz 7.000,00", $txt);
    }

    public function testRelatorioFechoSemProdutos(): void
    {
        $txt = $this->gen->gerarRelatorioFecho('16/06/2026', [], 0.0);

        $this->assertStringContainsString("=== FECHO SABOR D'AFRICA ===", $txt);
        $this->assertStringContainsString("TOTAL: Kz 0,00", $txt);
    }

    public function testRelatorioFechoFormatoData(): void
    {
        $txt = $this->gen->gerarRelatorioFecho('01/01/2025', [], 0.0);
        $this->assertStringContainsString("Data: 01/01/2025", $txt);
    }

    // --- gerarRelatorioDetalhado ---

    public function testRelatorioDetalhadoComCategorias(): void
    {
        $categorias = [
            ['categoria' => 'Fast-Food', 'q' => 10, 'v' => 15000.0],
            ['categoria' => 'Bebida',    'q' => 20, 'v' => 10000.0],
        ];

        $txt = $this->gen->gerarRelatorioDetalhado('16-06-2026', '09:00:00', '22:00:00', $categorias);

        $this->assertStringContainsString("=== FECHO SABOR D'AFRICA ===", $txt);
        $this->assertStringContainsString("DATA: 16-06-2026", $txt);
        $this->assertStringContainsString("ABERTURA: 09:00:00 | FECHO: 22:00:00", $txt);
        $this->assertStringContainsString("Fast-Food (10): Kz 15,000.00", $txt);
        $this->assertStringContainsString("Bebida (20): Kz 10,000.00", $txt);
        $this->assertStringContainsString("TOTAL GERAL: Kz 25,000.00", $txt);
        $this->assertStringContainsString("============================", $txt);
    }

    public function testRelatorioDetalhadoSemCategorias(): void
    {
        $txt = $this->gen->gerarRelatorioDetalhado('16-06-2026', '09:00:00', '22:00:00', []);

        $this->assertStringContainsString("TOTAL GERAL: Kz 0.00", $txt);
    }

    public function testRelatorioDetalhadoCategoriasCalculaTotalCorretamente(): void
    {
        $categorias = [
            ['categoria' => 'A', 'q' => 1, 'v' => 100.0],
            ['categoria' => 'B', 'q' => 2, 'v' => 200.0],
            ['categoria' => 'C', 'q' => 3, 'v' => 300.0],
        ];

        $txt = $this->gen->gerarRelatorioDetalhado('01-01-2025', '08:00', '20:00', $categorias);

        $this->assertStringContainsString("TOTAL GERAL: Kz 600.00", $txt);
    }

    // --- construirCaminhoArquivo ---

    public function testCaminhoArquivoComDiretorioPadrao(): void
    {
        $path = $this->gen->construirCaminhoArquivo('16-06-2026_22-00');
        $this->assertSame('historico_fechamentos' . DIRECTORY_SEPARATOR . 'fecho_16-06-2026_22-00.txt', $path);
    }

    public function testCaminhoArquivoComDiretorioCustom(): void
    {
        $path = $this->gen->construirCaminhoArquivo('01-01-2025_10-30', '/var/backups');
        $this->assertSame('/var/backups' . DIRECTORY_SEPARATOR . 'fecho_01-01-2025_10-30.txt', $path);
    }

    public function testCaminhoArquivoRemoveBarraFinal(): void
    {
        $path = $this->gen->construirCaminhoArquivo('01-01-2025_10-30', 'backups/');
        $this->assertSame('backups' . DIRECTORY_SEPARATOR . 'fecho_01-01-2025_10-30.txt', $path);
    }
}
