<?php
declare(strict_types=1);
session_start();
require_once __DIR__ . '/../src/bootstrap.php';
$auth = new AuthController();
$path = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH) ?: '/';
$base = rtrim(dirname($_SERVER['SCRIPT_NAME'] ?? ''), '/\\');
$path = '/' . ltrim(substr($path, strlen($base)), '/');
if ($path === '//') $path='/';
if (str_starts_with($path, '/api/')) { (new ApiRouter())->dispatch(); exit; }
if ($path === '/logout') { $auth->logout(); exit; }
if (!isset($_SESSION['user'])) { if ($_SERVER['REQUEST_METHOD']==='POST' && ($_POST['action']??'')==='login') { $auth->login(); } else { $auth->loginPage(); } exit; }
(new DashboardController())->handle();
