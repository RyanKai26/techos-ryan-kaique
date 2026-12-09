<?php
class OrdemServicoFactory { public static function criar(int $cliente,int $equipamento,string $descricao):OrdemServico{return new OrdemServico(null,$cliente,$equipamento,$descricao);} }
