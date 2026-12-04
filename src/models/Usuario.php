<?php

class Usuario {
    public $nome;
    public $email;
    public $tipo;

    public function __construct($nome, $email, $tipo) {
        $this->nome = $nome;
        $this->email = $email;
        $this->tipo = $tipo;
    }

    public function exibirDados() {
        echo "Nome: " . $this->nome . PHP_EOL;
        echo "Email: " . $this->email . PHP_EOL;
        echo "Tipo: " . $this->tipo . PHP_EOL;
    }
}