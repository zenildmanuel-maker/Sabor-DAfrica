<?php

namespace SaborDAfrica;

/**
 * Handles stock/inventory calculations extracted from index.php and estoque_insumos.php.
 */
class StockCalculator
{
    /**
     * Calculate how many units of a product can be produced given its recipe and ingredient stock.
     *
     * Each recipe item has: ['quantidade_usada' => float, 'quantidade_estoque' => float]
     *
     * @param array $receitaItens Array of recipe items
     * @return int Maximum producible units (0 if no recipe or ingredients are exhausted)
     */
    public function calcularProducaoPossivel(array $receitaItens): int
    {
        if (empty($receitaItens)) {
            return 0;
        }

        $possivel = [];

        foreach ($receitaItens as $item) {
            $usada = (float) $item['quantidade_usada'];
            $estoque = (float) $item['quantidade_estoque'];

            if ($usada <= 0) {
                continue;
            }

            $possivel[] = (int) floor($estoque / $usada);
        }

        return count($possivel) > 0 ? min($possivel) : 0;
    }

    /**
     * Calculate new stock level after adding inventory.
     *
     * @param float $estoqueAtual  Current stock quantity
     * @param float $quantidadeNova Quantity to add
     * @return float
     */
    public function calcularNovoEstoque(float $estoqueAtual, float $quantidadeNova): float
    {
        if ($quantidadeNova < 0) {
            throw new \InvalidArgumentException('Quantidade a adicionar nao pode ser negativa.');
        }

        return $estoqueAtual + $quantidadeNova;
    }

    /**
     * Calculate new stock level after reducing inventory (sale/consumption).
     *
     * @param float $estoqueAtual Current stock quantity
     * @param float $quantidadeBaixa Quantity to subtract
     * @return float
     */
    public function calcularEstoqueAposBaixa(float $estoqueAtual, float $quantidadeBaixa): float
    {
        if ($quantidadeBaixa < 0) {
            throw new \InvalidArgumentException('Quantidade de baixa nao pode ser negativa.');
        }

        return $estoqueAtual - $quantidadeBaixa;
    }

    /**
     * Check if an ingredient is below its critical threshold.
     *
     * @param float $quantidadeAtual Current quantity
     * @param float $limiar          Critical threshold (default: 5)
     * @return bool
     */
    public function estoqueCritico(float $quantidadeAtual, float $limiar = 5.0): bool
    {
        return $quantidadeAtual <= $limiar;
    }

    /**
     * Count how many ingredients are below the critical threshold.
     *
     * @param array $ingredientes Array of ['quantidade_estoque' => float]
     * @param float $limiar       Critical threshold
     * @return int
     */
    public function contarItensCriticos(array $ingredientes, float $limiar = 5.0): int
    {
        $count = 0;
        foreach ($ingredientes as $ing) {
            if ((float) $ing['quantidade_estoque'] <= $limiar) {
                $count++;
            }
        }
        return $count;
    }
}
