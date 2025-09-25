<?php
namespace App;

class Filme {
    private string $titulo;
    private Diretor $diretor;
    private array $atores = [];

    public function __construct(string $titulo, Diretor $diretor) {
        $this->titulo = $titulo;
        $this->diretor = $diretor;
    }

    public function getTitulo(): string {
        return $this->titulo;
    }

    public function getDiretor(): Diretor {
        return $this->diretor;
    }

    public function adicionarAtor(Ator $ator): void {
        $this->atores[] = $ator;
    }

    public function getAtores(): array {
        return $this->atores;
    }

    public function __toString(): string {
        return "Filme: {$this->titulo}, Diretor: {$this->diretor->getNome()}";
    }
}



