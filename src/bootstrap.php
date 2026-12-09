<?php
declare(strict_types=1);
$root = dirname(__DIR__);
if (file_exists($root . '/vendor/autoload.php')) require_once $root . '/vendor/autoload.php';
if (class_exists(Dotenv\Dotenv::class) && file_exists($root.'/.env')) Dotenv\Dotenv::createImmutable($root)->safeLoad();
foreach (glob(__DIR__.'/models/*.php') as $f) require_once $f;
foreach (glob(__DIR__.'/config/*.php') as $f) require_once $f;
foreach (glob(__DIR__.'/repositories/*.php') as $f) require_once $f;
foreach (glob(__DIR__.'/controllers/*.php') as $f) require_once $f;
foreach (glob(__DIR__.'/routes/*.php') as $f) require_once $f;
