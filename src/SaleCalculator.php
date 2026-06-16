<?php

namespace SaborDAfrica;

/**
 * Handles sale-related calculations extracted from processar_venda.php.
 */
class SaleCalculator
{
    /**
     * Calculate the total value of a sale.
     *
     * @param float $precoUnitario Unit price of the product
     * @param int   $quantidade    Quantity sold
     * @return float
     */
    public function calcularTotalVenda(float $precoUnitario, int $quantidade): float
    {
        if ($precoUnitario < 0) {
            throw new \InvalidArgumentException('Preco unitario nao pode ser negativo.');
        }
        if ($quantidade < 0) {
            throw new \InvalidArgumentException('Quantidade nao pode ser negativa.');
        }

        return $precoUnitario * $quantidade;
    }

    /**
     * Calculate ingredient consumption for a sale.
     *
     * @param float $quantidadeUsadaPorUnidade Amount of ingredient used per product unit
     * @param int   $quantidadeVendida         Number of products sold
     * @return float
     */
    public function calcularConsumoIngrediente(float $quantidadeUsadaPorUnidade, int $quantidadeVendida): float
    {
        if ($quantidadeUsadaPorUnidade < 0 || $quantidadeVendida < 0) {
            throw new \InvalidArgumentException('Valores nao podem ser negativos.');
        }

        return $quantidadeUsadaPorUnidade * $quantidadeVendida;
    }

    /**
     * Aggregate sold products into a summary with subtotals.
     *
     * @param array $vendas Array of ['nome' => string, 'quantidade' => int, 'preco_venda' => float]
     * @return array{produtos: array, total: float}
     */
    public function gerarResumoVendas(array $vendas): array
    {
        $produtos = [];
        $total = 0.0;

        foreach ($vendas as $venda) {
            $subtotal = $venda['quantidade'] * $venda['preco_venda'];
            $produtos[] = [
                'nome'       => $venda['nome'],
                'quantidade' => $venda['quantidade'],
                'preco_venda' => $venda['preco_venda'],
                'subtotal'   => $subtotal,
            ];
            $total += $subtotal;
        }

        return ['produtos' => $produtos, 'total' => $total];
    }
}
