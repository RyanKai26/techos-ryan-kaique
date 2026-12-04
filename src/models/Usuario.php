
<?php

class Usuario {
    private $nome;
    private $email;
    private $tipo;

    public function __construct($nome, $email, $tipo) {
        $this->setNome($nome);
        $this->setEmail($email);
        $this->setTipo($tipo);
    }

    public function setNome($nome) {
        if (empty($nome)) {
            throw new Exception("O nome não pode ficar vazio.");
        }

        $this->nome = $nome;
    }

    public function setEmail($email) {
        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            throw new Exception("Email inválido.");
        }

        $this->email = $email;
    }

    public function setTipo($tipo) {
        if (empty($tipo)) {
            throw new Exception("O tipo de usuário não pode ficar vazio.");
        }

        $this->tipo = $tipo;
    }

    public function obterPermissoes() {
        return ["Acessar sistema"];
    }

    public function exibirDados() {
        echo "Nome: " . $this->nome . PHP_EOL;
        echo "Email: " . $this->email . PHP_EOL;
        echo "Tipo: " . $this->tipo . PHP_EOL;
    }
}
