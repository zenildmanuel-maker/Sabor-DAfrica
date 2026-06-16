<?php

namespace SaborDAfrica\Tests;

use PHPUnit\Framework\TestCase;
use SaborDAfrica\StockCalculator;

class StockCalculatorTest extends TestCase
{
    private StockCalculator $calc;

    protected function setUp(): void
    {
        $this->calc = new StockCalculator();
    }

    // --- calcularProducaoPossivel ---

    public function testProducaoPossivelComReceitaSimples(): void
    {
        // 10 in stock, uses 2 per unit => can make 5
        $receita = [
            ['quantidade_usada' => 2.0, 'quantidade_estoque' => 10.0],
        ];
        $this->assertSame(5, $this->calc->calcularProducaoPossivel($receita));
    }

    public function testProducaoPossivelLimitadaPeloIngredienteMaisEscasso(): void
    {
        $receita = [
            ['quantidade_usada' => 1.0, 'quantidade_estoque' => 100.0], // 100 possible
            ['quantidade_usada' => 2.0, 'quantidade_estoque' => 6.0],   // 3 possible (bottleneck)
            ['quantidade_usada' => 0.5, 'quantidade_estoque' => 50.0],  // 100 possible
        ];
        $this->assertSame(3, $this->calc->calcularProducaoPossivel($receita));
    }

    public function testProducaoPossivelSemReceita(): void
    {
        $this->assertSame(0, $this->calc->calcularProducaoPossivel([]));
    }

    public function testProducaoPossivelEstoqueZero(): void
    {
        $receita = [
            ['quantidade_usada' => 1.0, 'quantidade_estoque' => 0.0],
        ];
        $this->assertSame(0, $this->calc->calcularProducaoPossivel($receita));
    }

    public function testProducaoPossivelQuantidadeUsadaZeroIgnorada(): void
    {
        // Items with quantidade_usada <= 0 should be skipped
        $receita = [
            ['quantidade_usada' => 0.0, 'quantidade_estoque' => 100.0],
            ['quantidade_usada' => 2.0, 'quantidade_estoque' => 10.0],
        ];
        $this->assertSame(5, $this->calc->calcularProducaoPossivel($receita));
    }

    public function testProducaoPossivelTodosIngredientesUsadaZero(): void
    {
        $receita = [
            ['quantidade_usada' => 0.0, 'quantidade_estoque' => 100.0],
        ];
        $this->assertSame(0, $this->calc->calcularProducaoPossivel($receita));
    }

    public function testProducaoPossivelArredondaParaBaixo(): void
    {
        // 7 / 2 = 3.5 => floor => 3
        $receita = [
            ['quantidade_usada' => 2.0, 'quantidade_estoque' => 7.0],
        ];
        $this->assertSame(3, $this->calc->calcularProducaoPossivel($receita));
    }

    // --- calcularNovoEstoque ---

    public function testNovoEstoqueAdicao(): void
    {
        $this->assertSame(150.0, $this->calc->calcularNovoEstoque(100.0, 50.0));
    }

    public function testNovoEstoqueAdicaoZero(): void
    {
        $this->assertSame(100.0, $this->calc->calcularNovoEstoque(100.0, 0.0));
    }

    public function testNovoEstoqueQuantidadeNegativaLancaExcecao(): void
    {
        $this->expectException(\InvalidArgumentException::class);
        $this->calc->calcularNovoEstoque(100.0, -10.0);
    }

    // --- calcularEstoqueAposBaixa ---

    public function testEstoqueAposBaixa(): void
    {
        $this->assertSame(90.0, $this->calc->calcularEstoqueAposBaixa(100.0, 10.0));
    }

    public function testEstoqueAposBaixaTotal(): void
    {
        $this->assertSame(0.0, $this->calc->calcularEstoqueAposBaixa(50.0, 50.0));
    }

    public function testEstoqueAposBaixaPodeSerNegativo(): void
    {
        // The method allows negative stock (overselling) - reflects DB behavior
        $this->assertSame(-5.0, $this->calc->calcularEstoqueAposBaixa(10.0, 15.0));
    }

    public function testEstoqueAposBaixaNegativaLancaExcecao(): void
    {
        $this->expectException(\InvalidArgumentException::class);
        $this->calc->calcularEstoqueAposBaixa(100.0, -10.0);
    }

    // --- estoqueCritico ---

    public function testEstoqueCriticoAbaixoLimiar(): void
    {
        $this->assertTrue($this->calc->estoqueCritico(3.0));
    }

    public function testEstoqueCriticoNoLimiar(): void
    {
        $this->assertTrue($this->calc->estoqueCritico(5.0));
    }

    public function testEstoqueCriticoAcimaLimiar(): void
    {
        $this->assertFalse($this->calc->estoqueCritico(10.0));
    }

    public function testEstoqueCriticoComLimiarPersonalizado(): void
    {
        $this->assertTrue($this->calc->estoqueCritico(8.0, 10.0));
        $this->assertFalse($this->calc->estoqueCritico(8.0, 3.0));
    }

    public function testEstoqueCriticoZero(): void
    {
        $this->assertTrue($this->calc->estoqueCritico(0.0));
    }

    // --- contarItensCriticos ---

    public function testContarItensCriticos(): void
    {
        $ingredientes = [
            ['quantidade_estoque' => 3.0],  // critical
            ['quantidade_estoque' => 10.0], // ok
            ['quantidade_estoque' => 5.0],  // critical (at threshold)
            ['quantidade_estoque' => 1.0],  // critical
        ];
        $this->assertSame(3, $this->calc->contarItensCriticos($ingredientes));
    }

    public function testContarItensCriticosNenhum(): void
    {
        $ingredientes = [
            ['quantidade_estoque' => 50.0],
            ['quantidade_estoque' => 100.0],
        ];
        $this->assertSame(0, $this->calc->contarItensCriticos($ingredientes));
    }

    public function testContarItensCriticosListaVazia(): void
    {
        $this->assertSame(0, $this->calc->contarItensCriticos([]));
    }

    public function testContarItensCriticosTodos(): void
    {
        $ingredientes = [
            ['quantidade_estoque' => 1.0],
            ['quantidade_estoque' => 2.0],
            ['quantidade_estoque' => 0.0],
        ];
        $this->assertSame(3, $this->calc->contarItensCriticos($ingredientes));
    }
}
