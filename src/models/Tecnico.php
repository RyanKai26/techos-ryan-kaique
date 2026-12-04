
<?php

require_once __DIR__ . '/Usuario.php';

class Tecnico extends Usuario {

    public function __construct($nome, $email) {
        parent::__construct($nome, $email, "Técnico");
    }

    public function obterPermissoes() {
        return [
            "Visualizar equipamentos",
            "Cadastrar equipamentos",
            "Gerenciar ordens de serviço"
        ];
    }
}
