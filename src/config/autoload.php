<?php
$autoload=dirname(__DIR__,2).'/vendor/autoload.php';
if(!file_exists($autoload)) throw new RuntimeException('Execute composer install na raiz do projeto.');
require_once $autoload;
