# Histórias de Usuário — TechOS

Este documento reúne as seis histórias solicitadas no Encontro 05. Cada história segue o formato INVEST e contém critérios de aceitação em BDD (Dado–Quando–Então).

---

## US01 — Login de usuário

**História:** Como usuário da TechServices, quero entrar no sistema com meu e-mail e senha, para acessar as funcionalidades conforme meu perfil.

**BDD:**
- **Dado** que estou na tela de login e informo e-mail e senha válidos;
- **Quando** clico em “Entrar”;
- **Então** o sistema autentica meu usuário e permite acesso às funcionalidades autorizadas.
- **Dado** que informo credenciais inválidas;
- **Quando** tento entrar;
- **Então** o sistema recusa o acesso e exibe uma mensagem informando que os dados são inválidos.

## US02 — Cadastro de clientes

**História:** Como atendente da TechServices, quero cadastrar um cliente com nome e telefone, para manter seus dados disponíveis no atendimento.

**BDD:**
- **Dado** que estou autenticado e preenchi nome e telefone válidos;
- **Quando** seleciono “Cadastrar cliente”;
- **Então** o sistema salva o cliente e confirma o cadastro.
- **Dado** que deixei um campo obrigatório sem preencher;
- **Quando** tento salvar;
- **Então** o sistema informa quais dados precisam ser corrigidos e não salva o cadastro incompleto.

## US03 — Cadastro de equipamentos

**História:** Como atendente da TechServices, quero cadastrar um equipamento vinculado a um cliente, informando modelo e número de série, para identificar corretamente o item que receberá manutenção.

**BDD:**
- **Dado** que estou autenticado e selecionei um cliente existente;
- **Quando** informo modelo e número de série e salvo;
- **Então** o sistema registra o equipamento vinculado ao cliente selecionado.
- **Dado** que tento cadastrar um equipamento sem selecionar um cliente;
- **Quando** salvo o formulário;
- **Então** o sistema solicita a seleção de um cliente e não conclui o cadastro.

## US04 — Abertura de Ordem de Serviço

**História:** Como atendente da TechServices, quero registrar uma nova Ordem de Serviço vinculada a um cliente e equipamento, para iniciar o atendimento técnico.

**BDD:**
- **Dado** que estou autenticado e informo cliente, equipamento e descrição do defeito;
- **Quando** clico em “Salvar OS”;
- **Então** o sistema gera um protocolo único com status “Aberta” e confirma o registro.
- **Dado** que não informei a descrição do defeito ou não selecionei cliente e equipamento;
- **Quando** tento salvar a OS;
- **Então** o sistema informa os campos obrigatórios e não cria a ordem incompleta.

## US05 — Atualização do status da Ordem de Serviço

**História:** Como técnico da TechServices, quero atualizar o status de uma Ordem de Serviço, para manter o andamento do atendimento atualizado.

**BDD:**
- **Dado** que estou autenticado e existe uma Ordem de Serviço cadastrada;
- **Quando** altero seu status para “Em andamento” ou “Concluída” e confirmo;
- **Então** o sistema salva o novo status e apresenta a atualização.
- **Dado** que tento atualizar uma ordem inexistente;
- **Quando** solicito a alteração;
- **Então** o sistema informa que a Ordem de Serviço não foi encontrada.

## US06 — Geração de relatório

**História:** Como gestor da TechServices, quero consultar um relatório das Ordens de Serviço, para acompanhar os atendimentos e seus status.

**BDD:**
- **Dado** que estou autenticado e existem Ordens de Serviço cadastradas;
- **Quando** acesso a opção “Relatórios”;
- **Então** o sistema apresenta a listagem das ordens com protocolo, cliente, equipamento, data e status.
- **Dado** que não existem ordens cadastradas para o período consultado;
- **Quando** gero o relatório;
- **Então** o sistema informa que não há registros para exibir.

---

**Nota:** As histórias foram estruturadas para serem independentes, negociáveis, úteis, estimáveis, pequenas e testáveis (INVEST). Os critérios BDD descrevem situações verificáveis.
