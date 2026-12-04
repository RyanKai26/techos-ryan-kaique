
<?php

require_once 'src/models/Usuario.php';
require_once 'src/models/Equipamento.php';
require_once 'src/models/OrdemServico.php';
require_once 'src/models/Tecnico.php';
require_once 'src/models/Atendente.php';

echo "=== USUARIO ===\n";

try {
    $usuario = new Usuario("Carlos", "carlos@techos.com", "Técnico");
    $usuario->exibirDados();

    echo "\n=== TESTE DE VALIDACAO ===\n";
    $usuario->setEmail("email_invalido");

} catch (Exception $erro) {
    echo "Erro: " . $erro->getMessage() . PHP_EOL;
}

echo "\n=== EQUIPAMENTO ===\n";
$equipamento = new Equipamento("Notebook", "Dell", "NT-001");
$equipamento->exibirDados();

echo "\n=== ORDEM DE SERVIÇO ===\n";
$ordem = new OrdemServico(1, "Troca de tela", "Aberta", 350.00);
$ordem->exibirDados();

echo "\n=== HERANCA E POLIMORFISMO ===\n";

$tecnico = new Tecnico("Carlos", "carlos@techos.com");
$atendente = new Atendente("Ana", "ana@techos.com");

$usuarios = [$tecnico, $atendente];

foreach ($usuarios as $pessoa) {
    echo "\nTipo: " . get_class($pessoa) . "\n";

    echo "Permissões:\n";

    foreach ($pessoa->obterPermissoes() as $permissao) {
        echo "- " . $permissao . "\n";
    }
}

?>
