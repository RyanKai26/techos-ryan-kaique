<?php

class Equipamento {
    public $nome;
    public $marca;
    public $numeroSerie;

    public function __construct($nome, $marca, $numeroSerie) {
        $this->nome = $nome;
        $this->marca = $marca;
        $this->numeroSerie = $numeroSerie;
    }

    public function exibirDados() {
        echo "Equipamento: " . $this->nome . PHP_EOL;
        echo "Marca: " . $this->marca . PHP_EOL;
        echo "Número de série: " . $this->numeroSerie . PHP_EOL;
    }
}