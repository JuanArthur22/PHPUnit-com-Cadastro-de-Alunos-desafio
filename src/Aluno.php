<?php

class Aluno
{
    private string $nome;
    private int $idade;
    private string $matricula;
    private float $nota1;
    private float $nota2;
    private float $peso1;
    private float $peso2;

    public function __construct(string $nome, int $idade, string $matricula, float $nota1, float $nota2, float $peso1, float $peso2)
    {
        $this->nome = $nome;
        $this->idade = $idade;
        $this->matricula = $matricula;
        $this->nota1 = $nota1;
        $this->nota2 = $nota2;
        $this->peso1 = $peso1;
        $this->peso2 = $peso2;
    }

    public function calcularMedia(): float
    {
        return ($this->nota1 * $this->peso1 + $this->nota2 * $this->peso2) / ($this->peso1 + $this->peso2);
    }

    public function verificarAprovacao(): bool
    {
        return $this->calcularMedia() >= 7;
    }

    public function exibirDados(): string
    {
        $media = number_format($this->calcularMedia(), 2);
        $status = $this->verificarAprovacao() ? "Aprovado" : "Reprovado";

        return "Nome: {$this->nome}, Idade: {$this->idade}, Matrícula: {$this->matricula}, Média: {$media}, Status: {$status}";
    }
}
