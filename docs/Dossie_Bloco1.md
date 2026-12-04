# Dossiê do Bloco 1 — Concepção do TechOS

**Aluno:** Ryan Kaique  
**Instituição:** SENAI Belo Jardim  
**Turma:** 251.009 NEM SESI  
**Professor:** Ryan Oliveira  
**Projeto:** Sistema TechOS — Gestão de Ordens de Serviço

## 1. Objetivo do projeto

O TechOS será um sistema web para auxiliar uma assistência técnica a organizar clientes, equipamentos e ordens de serviço. A proposta é centralizar os registros e facilitar o acompanhamento dos atendimentos.

## 2. Problema e solução proposta

O controle manual de clientes, equipamentos e serviços pode dificultar a localização de informações e o acompanhamento dos reparos. O TechOS propõe reunir esses dados em um único sistema, permitindo cadastrar clientes e equipamentos, abrir ordens de serviço, atualizar seus status e consultar relatórios.

## 3. Arquitetura inicial

A arquitetura foi planejada em três partes principais:

- **Frontend:** interface utilizada pelo usuário, construída com HTML, CSS e JavaScript.
- **Backend:** processamento das regras do sistema e comunicação com o banco, utilizando PHP.
- **Banco de dados:** armazenamento das informações, utilizando MySQL.

O diagrama correspondente está salvo em `docs/arquitetura-techos.png`.

## 4. Requisitos não funcionais

Os critérios de qualidade foram registrados em `docs/RNF.md`. Eles incluem desempenho, segurança, autenticação, validação, proteção contra SQL Injection, usabilidade, manutenibilidade, compatibilidade e integridade dos dados.

## 5. Histórias de usuário

Foram planejadas seis histórias principais:

1. Login de usuário.
2. Cadastro de clientes.
3. Cadastro de equipamentos.
4. Abertura de ordem de serviço.
5. Atualização do status da ordem de serviço.
6. Geração de relatórios.

As histórias detalhadas estão registradas no arquivo `docs/USER_STORIES_TECHOS.md`.

## 6. Estimativas e planejamento

As histórias foram estimadas utilizando a sequência Fibonacci de Story Points e distribuídas em quatro sprints. O planejamento está registrado em `docs/ESTIMATIVAS_TECHOS.md`.

## 7. Organização e acompanhamento

O termo de abertura do projeto está em `docs/DEV_CHARTER_TECHOS.md`. O acompanhamento será feito por meio do Git e GitHub, com commits para registrar as alterações e entregas organizadas por etapas.

## 8. Stack tecnológica

A stack escolhida foi:

- HTML5, CSS3 e JavaScript no frontend.
- PHP no backend.
- MySQL como banco de dados.
- XAMPP para o ambiente local.
- Visual Studio Code como editor.
- Git e GitHub para versionamento.

A comparação e a justificativa estão no arquivo `docs/STACK_TECNOLOGICA_TECHOS.md`.

## 9. Conclusão do bloco

O primeiro bloco estabeleceu a base de planejamento do TechOS: objetivo, arquitetura inicial, requisitos de qualidade, histórias de usuário, estimativas, organização do trabalho e tecnologias. Essa documentação servirá como referência para a próxima etapa, dedicada à estruturação do código e à arquitetura MVC.

## 10. Checklist de conferência

Antes de finalizar a entrega, conferir se a pasta `docs` contém:

- [ ] `arquitetura-techos.png`
- [ ] `RNF.md`
- [ ] `USER_STORIES_TECHOS.md`
- [ ] `ESTIMATIVAS_TECHOS.md`
- [ ] `DEV_CHARTER_TECHOS.md`
- [ ] `STACK_TECNOLOGICA_TECHOS.md`
- [ ] `Dossie_Bloco1.md`
