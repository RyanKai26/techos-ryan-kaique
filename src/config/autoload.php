
<?php

$autoload = __DIR__ . '/../../vendor/autoload.php';

if (!file_exists($autoload)) {
    throw new RuntimeException(
        'Autoload do Composer não encontrado. Execute composer install na raiz do projeto.'
    );
}

require_once $autoload;
