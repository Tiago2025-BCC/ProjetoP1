<?php
namespace App;

class Material {
    private string $titulo;
    private string $tipo;   // Exemplo: "Livro", "Roteiro", "Revista"
    private int $ano;

    public function __construct(string $titulo, string $tipo, int $ano) {
        $this->titulo = $titulo;
        $this->tipo   = $tipo;
        $this->ano    = $ano;
    }

    public function getTitulo(): string {
        return $this->titulo;
    }

    public function getTipo(): string {
        return $this->tipo;
    }

    public function getAno(): int {
        return $this->ano;
    }

    public function __toString(): string {
        return "{$this->titulo} ({$this->tipo}, {$this->ano})";
    }
}
