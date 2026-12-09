<?php
final class Conexao {
 private static ?self $instancia=null; private PDO $pdo;
 private function __construct(){
  $host=$_ENV['DB_HOST']??getenv('DB_HOST')?:'127.0.0.1'; $port=$_ENV['DB_PORT']??getenv('DB_PORT')?:'3306';
  $db=$_ENV['DB_NAME']??getenv('DB_NAME')?:'techos_db'; $user=$_ENV['DB_USER']??getenv('DB_USER')?:'root'; $pass=$_ENV['DB_PASS']??getenv('DB_PASS')?:'';
  $this->pdo=new PDO("mysql:host=$host;port=$port;dbname=$db;charset=utf8mb4",$user,$pass,[PDO::ATTR_ERRMODE=>PDO::ERRMODE_EXCEPTION,PDO::ATTR_DEFAULT_FETCH_MODE=>PDO::FETCH_ASSOC,PDO::ATTR_EMULATE_PREPARES=>false]);
 }
 public static function getInstancia():self{return self::$instancia??=new self();}
 public function getConexao():PDO{return $this->pdo;}
}
