<?php
abstract class Repository { protected PDO $db; public function __construct(){ $this->db=Conexao::getInstancia()->getConexao(); } }
