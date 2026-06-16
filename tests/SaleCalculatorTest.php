<?php

namespace SaborDAfrica\Tests;

use PHPUnit\Framework\TestCase;
use SaborDAfrica\SaleCalculator;

class SaleCalculatorTest extends TestCase
{
    private SaleCalculator $calc;

    protected function setUp(): void
    {
        $this->calc = new SaleCalculator();
    }

    // --- calcularTotalVenda ---

    public function testTotalVendaBasico(): void
    {
        $this->assertSame(5000.0, $this->calc->calcularTotalVenda(2500.0, 2));
    }

    public function testTotalVendaQuantidadeUm(): void
    {
        $this->assertSame(1500.0, $this->calc->calcularTotalVenda(1500.0, 1));
    }

    public function testTotalVendaQuantidadeZero(): void
    {
        $this->assertSame(0.0, $this->calc->calcularTotalVenda(1500.0, 0));
    }

    public function testTotalVendaPrecoZero(): void
    {
        $this->assertSame(0.0, $this->calc->calcularTotalVenda(0.0, 5));
    }

    public function testTotalVendaPrecoNegativoLancaExcecao(): void
    {
        $this->expectException(\InvalidArgumentException::class);
        $this->calc->calcularTotalVenda(-100.0, 1);
    }

    public function testTotalVendaQuantidadeNegativaLancaExcecao(): void
    {
        $this->expectException(\InvalidArgumentException::class);
        $this->calc->calcularTotalVenda(100.0, -1);
    }

    // --- calcularConsumoIngrediente ---

    public function testConsumoIngredienteBasico(): void
    {
        // 0.5 units of ingredient per product, sold 10 => 5.0 consumed
        $this->assertSame(5.0, $this->calc->calcularConsumoIngrediente(0.5, 10));
    }

    public function testConsumoIngredienteZeroVendido(): void
    {
        $this->assertSame(0.0, $this->calc->calcularConsumoIngrediente(2.0, 0));
    }

    public function testConsumoIngredienteNegativoLancaExcecao(): void
    {
        $this->expectException(\InvalidArgumentException::class);
        $this->calc->calcularConsumoIngrediente(-1.0, 5);
    }

    // --- gerarResumoVendas ---

    public function testResumoVendasComProdutos(): void
    {
        $vendas = [
            ['nome' => 'Hamburguer', 'quantidade' => 3, 'preco_venda' => 1500.0],
            ['nome' => 'Coca-Cola',  'quantidade' => 5, 'preco_venda' => 500.0],
        ];

        $resumo = $this->calc->gerarResumoVendas($vendas);

        $this->assertCount(2, $resumo['produtos']);
        $this->assertSame(4500.0, $resumo['produtos'][0]['subtotal']);
        $this->assertSame(2500.0, $resumo['produtos'][1]['subtotal']);
        $this->assertSame(7000.0, $resumo['total']);
    }

    public function testResumoVendasVazio(): void
    {
        $resumo = $this->calc->gerarResumoVendas([]);

        $this->assertEmpty($resumo['produtos']);
        $this->assertSame(0.0, $resumo['total']);
    }

    public function testResumoVendasProdutoUnico(): void
    {
        $vendas = [
            ['nome' => 'Hot Dog', 'quantidade' => 1, 'preco_venda' => 800.0],
        ];

        $resumo = $this->calc->gerarResumoVendas($vendas);

        $this->assertCount(1, $resumo['produtos']);
        $this->assertSame(800.0, $resumo['total']);
        $this->assertSame('Hot Dog', $resumo['produtos'][0]['nome']);
    }

    public function testResumoVendasGrandeQuantidade(): void
    {
        $vendas = [
            ['nome' => 'Hamburguer', 'quantidade' => 100, 'preco_venda' => 1500.0],
        ];

        $resumo = $this->calc->gerarResumoVendas($vendas);

        $this->assertSame(150000.0, $resumo['total']);
    }
}
