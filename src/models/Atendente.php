<?php
class Atendente extends Usuario { public function obterPermissoes():array{return ['DASHBOARD','CLIENTES','EQUIPAMENTOS','ORDENS','ABRIR_OS'];} }
