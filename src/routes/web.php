<?php

require_once __DIR__ . '/../controllers/UsuarioController.php';

$controller = new UsuarioController();

$rota = $_GET['rota'] ?? 'usuarios';

switch ($rota) {
    case 'usuarios':
        $controller->listar();
        break;

    default:
        http_response_code(404);
        echo "Página não encontrada.";
        break;
}