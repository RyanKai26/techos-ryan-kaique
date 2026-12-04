# Requisitos Não Funcionais (RNF) — TechOS

Os requisitos não funcionais definem critérios de qualidade que o Sistema TechOS deverá atender.

## RNF01 — Desempenho
As principais páginas do sistema deverão carregar em até 3 segundos em condições normais de uso no ambiente de testes local.

## RNF02 — Segurança de senhas
As senhas dos usuários deverão ser armazenadas utilizando hash seguro, por meio de `password_hash()` do PHP, e verificadas com `password_verify()`. Senhas não poderão ser salvas em texto puro.

## RNF03 — Controle de acesso
As páginas internas deverão exigir autenticação. Usuários não autenticados deverão ser encaminhados para a tela de login.

## RNF04 — Validação de dados
Os campos obrigatórios deverão ser validados antes do cadastro ou alteração. O sistema deverá apresentar mensagens claras quando houver dados inválidos.

## RNF05 — Proteção contra SQL Injection
As operações no banco de dados deverão utilizar consultas preparadas com PDO ou MySQLi, evitando concatenar diretamente dados digitados pelo usuário nos comandos SQL.

## RNF06 — Usabilidade
As telas deverão apresentar nomes claros para campos, botões e ações. Mensagens de sucesso e erro deverão informar ao usuário o resultado da operação.

## RNF07 — Manutenibilidade
O código deverá ser organizado em arquivos e pastas com responsabilidades separadas, utilizando a arquitetura MVC na implementação do sistema.

## RNF08 — Compatibilidade
O sistema deverá funcionar nas versões atuais dos navegadores Google Chrome e Microsoft Edge, em computador.

## RNF09 — Integridade dos dados
O sistema deverá impedir operações que deixem registros relacionados inconsistentes, respeitando os relacionamentos definidos no banco de dados.

## RNF10 — Disponibilidade no ambiente de desenvolvimento
Durante os testes, o sistema deverá poder ser executado localmente por meio do XAMPP, com Apache e MySQL iniciados.

## Verificação
Cada requisito deverá ser conferido durante os testes do sistema. Quando possível, o resultado deverá ser registrado no relatório de testes.
