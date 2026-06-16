<?php

namespace SaborDAfrica;

/**
 * Input validation and sanitisation helpers extracted from various modules.
 */
class InputValidator
{
    /**
     * Validate and sanitise a product ID from user input.
     *
     * @param mixed $value Raw input value
     * @return int Sanitised positive integer
     */
    public function sanitizarId($value): int
    {
        $id = (int) $value;
        if ($id <= 0) {
            throw new \InvalidArgumentException('ID deve ser um inteiro positivo.');
        }
        return $id;
    }

    /**
     * Validate a quantity value (must be positive integer).
     *
     * @param mixed $value Raw input
     * @return int
     */
    public function validarQuantidade($value): int
    {
        $qtd = (int) $value;
        if ($qtd <= 0) {
            throw new \InvalidArgumentException('Quantidade deve ser maior que zero.');
        }
        return $qtd;
    }

    /**
     * Validate a price value (must be non-negative float).
     *
     * @param mixed $value Raw input
     * @return float
     */
    public function validarPreco($value): float
    {
        $preco = (float) $value;
        if ($preco < 0) {
            throw new \InvalidArgumentException('Preco nao pode ser negativo.');
        }
        return $preco;
    }

    /**
     * Validate a float quantity for stock operations (may be fractional, must be positive).
     *
     * @param mixed $value Raw input
     * @return float
     */
    public function validarQuantidadeFloat($value): float
    {
        $qtd = (float) $value;
        if ($qtd <= 0) {
            throw new \InvalidArgumentException('Quantidade deve ser maior que zero.');
        }
        return $qtd;
    }

    /**
     * Validate an allowed image file extension.
     *
     * @param string $filename Original filename
     * @param array  $allowed  Allowed extensions
     * @return string Lowercase extension
     */
    public function validarExtensaoImagem(string $filename, array $allowed = ['jpg', 'jpeg', 'png', 'gif', 'webp']): string
    {
        $ext = strtolower(pathinfo($filename, PATHINFO_EXTENSION));
        if (!in_array($ext, $allowed, true)) {
            throw new \InvalidArgumentException("Extensao '$ext' nao permitida. Permitidas: " . implode(', ', $allowed));
        }
        return $ext;
    }

    /**
     * Determine image filename: use a generated unique name or default.
     *
     * @param string|null $originalFilename  Original upload filename (null if no upload)
     * @param int         $uploadError       PHP upload error code
     * @param string      $defaultImage      Fallback image name
     * @return string
     */
    public function determinarNomeImagem(?string $originalFilename, int $uploadError, string $defaultImage = 'default.png'): string
    {
        if ($originalFilename === null || $uploadError !== UPLOAD_ERR_OK) {
            return $defaultImage;
        }

        $ext = strtolower(pathinfo($originalFilename, PATHINFO_EXTENSION));
        return uniqid() . '.' . $ext;
    }

    /**
     * Check if a product category is valid.
     *
     * @param string $categoria
     * @param array  $validas
     * @return bool
     */
    public function categoriaValida(string $categoria, array $validas = ['Fast-Food', 'Bebida']): bool
    {
        return in_array($categoria, $validas, true);
    }
}
