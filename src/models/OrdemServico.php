<?php

class OrdemServico {
    public $numero;
    public $descricao;
    public $status;
    public $valor;

    public function __construct($numero, $descricao, $status, $valor) {
        $this->numero = $numero;
        $this->descricao = $descricao;
        $this->status = $status;
        $this->valor = $valor;
    }

    public function exibirDados() {
        echo "Número: " . $this->numero . PHP_EOL;
        echo "Descrição: " . $this->descricao . PHP_EOL;
        echo "Status: " . $this->status . PHP_EOL;
        echo "Valor: R$ " . $this->valor . PHP_EOL;
    }
}