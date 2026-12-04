<?php

require_once 'src/factories/OrdemServicoFactory.php';

try {
    $ordem = OrdemServicoFactory::criar(
        1,
        'Manutenção de computador',
        'Aberta',
        150.00
    );

    echo "Factory Method funcionando!" . PHP_EOL;
    $ordem->exibirDados();

} catch (Exception $erro) {
    echo "Erro: " . $erro->getMessage() . PHP_EOL;
}