<?php

class UsuarioController {

    public function listar() {
        require_once __DIR__ . '/../views/usuarios/lista.php';
    }

    public function mostrar($nome) {
        echo "Usuário: " . $nome;
    }

}