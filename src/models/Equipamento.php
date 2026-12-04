
<?php

class Equipamento {
    private $nome;
    private $marca;
    private $numeroSerie;

    public function __construct($nome, $marca, $numeroSerie) {
        $this->setNome($nome);
        $this->setMarca($marca);
        $this->setNumeroSerie($numeroSerie);
    }

    public function setNome($nome) {
        if (empty($nome)) {
            throw new Exception("O nome do equipamento não pode ficar vazio.");
        }

        $this->nome = $nome;
    }

    public function setMarca($marca) {
        if (empty($marca)) {
            throw new Exception("A marca não pode ficar vazia.");
        }

        $this->marca = $marca;
    }

    public function setNumeroSerie($numeroSerie) {
        if (empty($numeroSerie)) {
            throw new Exception("O número de série não pode ficar vazio.");
        }

        $this->numeroSerie = $numeroSerie;
    }

    public function exibirDados() {
        echo "Equipamento: " . $this->nome . PHP_EOL;
        echo "Marca: " . $this->marca . PHP_EOL;
        echo "Número de série: " . $this->numeroSerie . PHP_EOL;
    }
}
