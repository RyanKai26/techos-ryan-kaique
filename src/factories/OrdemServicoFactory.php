<?php

require_once __DIR__ . '/../models/OrdemServico.php';

class OrdemServicoFactory {

    public static function criar($numero, $descricao, $status, $valor) {
        return new OrdemServico($numero, $descricao, $status, $valor);
    }

}