<?php
namespace App;

class Sistema {
    private array $diretores = [];
    private array $atores = [];
    private array $filmes = [];
    private array $materiais = [];

    private function indiceValido(array $arr, int $index): bool {
        return $index >= 0 && $index < count($arr);
    }

    // Função genérica para listar array (Diretores, Atores, Materiais)
    private function listarArray(string $titulo, array $arr): void {
        $total = count($arr); // count aqui serve para contar quantos itens existe dentro do array
        
        if ($total === 0) {
            echo "Nenhum $titulo cadastrado.\n";
            return;
        }
        
        echo "\n--- Lista de $titulo ---\n";
        
        for ($i = 0; $i < $total; $i++) {
            // Usa ($i + 1) para Diretores/Atores e $arr[$i] para Material.
            // Funciona porque todas as classes têm o método mágico __toString().
            echo ($i + 1) . ". " . $arr[$i] . "\n"; 
        }
    }

 public function run(): void {
        while (true) {
            echo "\n--- Menu ---\n";
            echo "1. Cadastrar Diretor\n2. Cadastrar Ator\n3. Cadastrar Filme\n";
            echo "4. Cadastrar Material\n5. Listar Atores\n6. Listar Diretores\n";
            echo "7. Listar Filmes\n8. Listar Materiais\n0. Sair\n";

            $opcao = readline("Escolha uma opção: ");
            switch ($opcao) {
                case "1": $this->cadastrarDiretor(); break;
                case "2": $this->cadastrarAtor(); break;
                case "3": $this->cadastrarFilme(); break;
                case "4": $this->cadastrarMaterial(); break;
                case "5": $this->listarArray("Atores", $this->atores); break;
                case "6": $this->listarArray("Diretores", $this->diretores); break;
                case "7": $this->listarFilmes(); break;                      
                case "8": $this->listarArray("Materiais", $this->materiais); break; // 
                case "0": echo "Saindo...\n"; return;
                default: echo "Opção inválida.\n";
            }
        }
    }

    private function cadastrarDiretor(): void {
        $this->diretores[] = new Diretor(
            readline("Nome do diretor: "), (int) readline("Idade do diretor: ")
        );
        echo "Diretor cadastrado com sucesso!\n";
    }

    private function cadastrarAtor(): void {
        $this->atores[] = new Ator(
            readline("Nome do ator: "), (int) readline("Idade do ator: ")
        );
        echo "Ator cadastrado com sucesso!\n";
    }

    private function cadastrarFilme(): void {
        if (count($this->diretores) === 0) {  // o count aqui faz umma "pergunta se o array de diretores ta vazio
            echo "Nenhum diretor cadastrado. Cadastre um diretor primeiro.\n"; 
            return;
        }

        $titulo = readline("Título do filme: ");
        echo "\nEscolha o diretor:\n";
        
        $totalDiretores = count($this->diretores);
        for ($i = 0; $i < $totalDiretores; $i++) { 
            echo ($i + 1) . " - " . $this->diretores[$i]->getNome() . "\n"; 
        }

        $op = (int) readline("Opção: ") - 1;
        if (!$this->indiceValido($this->diretores, $op)) { 
            echo "Opção inválida.\n"; return; 
        }

        $filme = new Filme($titulo, $this->diretores[$op]);

        if (count($this->atores) > 0) { // count aqui serve para ver se o numero de atores é maior  que  0
            $resp = readline("Deseja adicionar atores ao filme? (s/n): ");
           while ($resp === "s") { 
            echo "\nEscolha um ator:\n";
                
                $totalAtores = count($this->atores);
                for ($j = 0; $j < $totalAtores; $j++) { 
                    echo ($j + 1) . " - " . $this->atores[$j]->getNome() . "\n"; 
                }

                $atorOp = (int) readline("Opção: ") - 1;
                if ($this->indiceValido($this->atores, $atorOp)) {
                    $filme->adicionarAtor($this->atores[$atorOp]);
                    echo "Ator adicionado!\n";
                } else {
                    echo "Opção inválida.\n";
                }

                $resp = readline("Adicionar mais um ator? (s/n): ");
            }
        }

        $this->filmes[] = $filme;
        echo "Filme cadastrado com sucesso!\n";
    }

    private function listarFilmes(): void {
        $totalFilmes = count($this->filmes);
        if ($totalFilmes === 0) { 
            echo "Nenhum filme cadastrado.\n"; 
            return; 
        }

        echo "\n--- Lista de Filmes ---\n";
        
        for ($i = 0; $i < $totalFilmes; $i++) {
            echo ($i + 1) . ". " . $this->filmes[$i] . "\n";

            $atores = $this->filmes[$i]->getAtores();
            $totalAtores = count($atores);
            
            if ($totalAtores > 0) {
                echo "   Atores:\n";
                
                for ($j = 0; $j < $totalAtores; $j++) { 
                    echo "   - " . $atores[$j]->getNome() . "\n"; 
                }
            }
        }
    }

    private function cadastrarMaterial(): void {
        $this->materiais[] = new Material(
            readline("Título do material: "),
            readline("Tipo (Livro, Roteiro, etc): "),
            (int) readline("Ano: ")
        );
        echo "Material cadastrado com sucesso!\n";
    }
    
}