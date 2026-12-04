<?php

require_once 'src/config/Conexao.php';

try {
    $conexao1 = Conexao::getInstancia();
    $conexao2 = Conexao::getInstancia();

    if ($conexao1 === $conexao2) {
        echo "Singleton funcionando: as duas chamadas retornaram a mesma instancia." . PHP_EOL;
    } else {
        echo "Erro: foram criadas instancias diferentes." . PHP_EOL;
    }

    echo "Conexao com o banco realizada com sucesso!" . PHP_EOL;

} catch (PDOException $erro) {
    echo "Erro na conexao: " . $erro->getMessage() . PHP_EOL;
}