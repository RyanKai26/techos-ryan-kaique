
<?php

class OrdemServico {
    private $numero;
    private $descricao;
    private $status;
    private $valor;

    public function __construct($numero, $descricao, $status, $valor) {
        $this->setNumero($numero);
        $this->setDescricao($descricao);
        $this->setStatus($status);
        $this->setValor($valor);
    }

    public function setNumero($numero) {
        if ($numero <= 0) {
            throw new Exception("O número da ordem deve ser positivo.");
        }

        $this->numero = $numero;
    }

    public function setDescricao($descricao) {
        if (empty($descricao)) {
            throw new Exception("A descrição não pode ficar vazia.");
        }

        $this->descricao = $descricao;
    }

    public function setStatus($status) {
        if (empty($status)) {
            throw new Exception("O status não pode ficar vazio.");
        }

        $this->status = $status;
    }

    public function setValor($valor) {
        if ($valor < 0) {
            throw new Exception("O valor não pode ser negativo.");
        }

        $this->valor = $valor;
    }

    public function exibirDados() {
        echo "Número: " . $this->numero . PHP_EOL;
        echo "Descrição: " . $this->descricao . PHP_EOL;
        echo "Status: " . $this->status . PHP_EOL;
        echo "Valor: R$ " . $this->valor . PHP_EOL;
    }
}
