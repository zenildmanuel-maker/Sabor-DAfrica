<?php

namespace SaborDAfrica\Tests;

use PHPUnit\Framework\TestCase;
use SaborDAfrica\InputValidator;

class InputValidatorTest extends TestCase
{
    private InputValidator $val;

    protected function setUp(): void
    {
        $this->val = new InputValidator();
    }

    // --- sanitizarId ---

    public function testSanitizarIdValido(): void
    {
        $this->assertSame(5, $this->val->sanitizarId('5'));
        $this->assertSame(1, $this->val->sanitizarId(1));
        $this->assertSame(999, $this->val->sanitizarId('999'));
    }

    public function testSanitizarIdZeroLancaExcecao(): void
    {
        $this->expectException(\InvalidArgumentException::class);
        $this->val->sanitizarId(0);
    }

    public function testSanitizarIdNegativoLancaExcecao(): void
    {
        $this->expectException(\InvalidArgumentException::class);
        $this->val->sanitizarId(-3);
    }

    public function testSanitizarIdStringNaoNumericaLancaExcecao(): void
    {
        $this->expectException(\InvalidArgumentException::class);
        $this->val->sanitizarId('abc');
    }

    // --- validarQuantidade ---

    public function testValidarQuantidadeValida(): void
    {
        $this->assertSame(10, $this->val->validarQuantidade('10'));
        $this->assertSame(1, $this->val->validarQuantidade(1));
    }

    public function testValidarQuantidadeZeroLancaExcecao(): void
    {
        $this->expectException(\InvalidArgumentException::class);
        $this->val->validarQuantidade(0);
    }

    public function testValidarQuantidadeNegativaLancaExcecao(): void
    {
        $this->expectException(\InvalidArgumentException::class);
        $this->val->validarQuantidade(-5);
    }

    // --- validarPreco ---

    public function testValidarPrecoValido(): void
    {
        $this->assertSame(1500.0, $this->val->validarPreco('1500'));
        $this->assertSame(0.0, $this->val->validarPreco(0));
        $this->assertSame(99.99, $this->val->validarPreco(99.99));
    }

    public function testValidarPrecoNegativoLancaExcecao(): void
    {
        $this->expectException(\InvalidArgumentException::class);
        $this->val->validarPreco(-10);
    }

    // --- validarQuantidadeFloat ---

    public function testValidarQuantidadeFloatValida(): void
    {
        $this->assertSame(2.5, $this->val->validarQuantidadeFloat('2.5'));
        $this->assertSame(0.1, $this->val->validarQuantidadeFloat(0.1));
    }

    public function testValidarQuantidadeFloatZeroLancaExcecao(): void
    {
        $this->expectException(\InvalidArgumentException::class);
        $this->val->validarQuantidadeFloat(0);
    }

    // --- validarExtensaoImagem ---

    public function testExtensaoImagemValida(): void
    {
        $this->assertSame('jpg', $this->val->validarExtensaoImagem('foto.jpg'));
        $this->assertSame('png', $this->val->validarExtensaoImagem('IMAGEM.PNG'));
        $this->assertSame('gif', $this->val->validarExtensaoImagem('anim.gif'));
        $this->assertSame('webp', $this->val->validarExtensaoImagem('photo.webp'));
        $this->assertSame('jpeg', $this->val->validarExtensaoImagem('teste.jpeg'));
    }

    public function testExtensaoImagemInvalidaLancaExcecao(): void
    {
        $this->expectException(\InvalidArgumentException::class);
        $this->val->validarExtensaoImagem('script.php');
    }

    public function testExtensaoImagemExeInvalidaLancaExcecao(): void
    {
        $this->expectException(\InvalidArgumentException::class);
        $this->val->validarExtensaoImagem('malware.exe');
    }

    public function testExtensaoImagemComListaCustom(): void
    {
        $this->assertSame('svg', $this->val->validarExtensaoImagem('icon.svg', ['svg', 'png']));
    }

    // --- determinarNomeImagem ---

    public function testNomeImagemSemUpload(): void
    {
        $this->assertSame('default.png', $this->val->determinarNomeImagem(null, UPLOAD_ERR_NO_FILE));
    }

    public function testNomeImagemComErroUpload(): void
    {
        $this->assertSame('default.png', $this->val->determinarNomeImagem('foto.jpg', UPLOAD_ERR_INI_SIZE));
    }

    public function testNomeImagemComUploadSucesso(): void
    {
        $nome = $this->val->determinarNomeImagem('foto.jpg', UPLOAD_ERR_OK);
        $this->assertMatchesRegularExpression('/^[a-f0-9]+\.jpg$/', $nome);
    }

    public function testNomeImagemComUploadPng(): void
    {
        $nome = $this->val->determinarNomeImagem('screenshot.PNG', UPLOAD_ERR_OK);
        $this->assertStringEndsWith('.png', $nome);
    }

    public function testNomeImagemDefaultCustom(): void
    {
        $this->assertSame('sem_foto.jpg', $this->val->determinarNomeImagem(null, UPLOAD_ERR_NO_FILE, 'sem_foto.jpg'));
    }

    // --- categoriaValida ---

    public function testCategoriaValida(): void
    {
        $this->assertTrue($this->val->categoriaValida('Fast-Food'));
        $this->assertTrue($this->val->categoriaValida('Bebida'));
    }

    public function testCategoriaInvalida(): void
    {
        $this->assertFalse($this->val->categoriaValida('Sobremesa'));
        $this->assertFalse($this->val->categoriaValida(''));
        $this->assertFalse($this->val->categoriaValida('fast-food')); // case sensitive
    }

    public function testCategoriaComListaCustom(): void
    {
        $this->assertTrue($this->val->categoriaValida('Sobremesa', ['Fast-Food', 'Bebida', 'Sobremesa']));
    }
}
