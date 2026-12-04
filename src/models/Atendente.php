
<?php

require_once __DIR__ . '/Usuario.php';

class Atendente extends Usuario {

    public function __construct($nome, $email) {
        parent::__construct($nome, $email, "Atendente");
    }

    public function obterPermissoes() {
        return [
            "Cadastrar clientes",
            "Consultar equipamentos",
            "Abrir ordens de serviço"
        ];
    }
}
