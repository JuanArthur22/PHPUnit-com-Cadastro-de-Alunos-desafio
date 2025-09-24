<?php

use PHPUnit\Framework\TestCase;
require_once __DIR__ . '/../src/Aluno.php';

class AlunoTest extends TestCase
{
    public function testCalcularMedia()
    {
        $aluno = new Aluno("João", 20, "12345", 8.0, 6.0, 2, 3);
        $media = $aluno->calcularMedia();

        $this->assertEquals(6.8, $media, "", 0.01); // margem de erro de 0.01
    }

    public function testVerificarAprovacao()
    {
        $aluno = new Aluno("Maria", 22, "54321", 9.0, 8.0, 2, 2);
        $this->assertTrue($aluno->verificarAprovacao());

        $aluno2 = new Aluno("Carlos", 19, "98765", 5.0, 6.0, 1, 1);
        $this->assertFalse($aluno2->verificarAprovacao());
    }

    public function testExibirDados()
    {
        $aluno = new Aluno("Ana", 21, "11223", 7.0, 7.0, 1, 1);
        $saida = $aluno->exibirDados();

        $this->assertStringContainsString("Nome: Ana", $saida);
        $this->assertStringContainsString("Média: 7.00", $saida);
        $this->assertStringContainsString("Status: Aprovado", $saida);
    }
}
