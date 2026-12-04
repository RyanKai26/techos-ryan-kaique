
<?php

class Conexao {
    private static $instancia = null;
    private $conexao;

    private function __construct() {
        $host = getenv('DB_HOST') ?: '127.0.0.1';
        $banco = getenv('DB_NAME') ?: 'techos_db';
        $usuario = getenv('DB_USER') ?: 'root';
        $senha = getenv('DB_PASS') ?: '';

        $this->conexao = new PDO(
            "mysql:host=$host;dbname=$banco;charset=utf8mb4",
            $usuario,
            $senha
        );

        $this->conexao->setAttribute(
            PDO::ATTR_ERRMODE,
            PDO::ERRMODE_EXCEPTION
        );
    }

    public static function getInstancia() {
        if (self::$instancia === null) {
            self::$instancia = new Conexao();
        }

        return self::$instancia;
    }

    public function getConexao() {
        return $this->conexao;
    }
}
