<?php
namespace App;

class Diretor extends Pessoa {

    public function __construct(string $nome, int $idade) {
        // Inicializando diretamente os atributos herdados de Pessoa
        $this->nome = $nome;
        $this->idade = $idade;
    }

    public function getDescricao(): string {
        return "Diretor: {$this->nome}, {$this->idade} anos";
    }

    public function __toString(): string {
        return $this->getDescricao();
    }
}


