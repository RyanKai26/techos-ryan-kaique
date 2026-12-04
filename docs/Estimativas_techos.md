# Estimativas das Histórias de Usuário — TechOS

**Aluno:** Ryan Kaique  
**Projeto:** Sistema TechOS — Gestão de Ordens de Serviço  
**Metodologia:** Story Points com sequência de Fibonacci

## 1. Critério de estimativa

As histórias foram estimadas considerando esforço, complexidade e incerteza. Foi utilizada a sequência de Fibonacci: **1, 2, 3, 5, 8 e 13 pontos**.

- **1–2 pontos:** tarefa simples e bem definida.
- **3–5 pontos:** tarefa de complexidade média, com algumas validações.
- **8 pontos:** tarefa mais complexa, que envolve várias etapas ou regras.
- **13 pontos:** tarefa muito grande ou incerta, que deve ser dividida quando possível.

## 2. Estimativa das histórias

| ID | História de usuário | Story Points | Justificativa |
|---|---|---:|---|
| US01 | Login de usuário | 5 | Exige formulário, validação das credenciais e controle de acesso. |
| US02 | Cadastro de clientes | 3 | Possui formulário e validação dos dados obrigatórios. |
| US03 | Cadastro de equipamentos | 5 | Exige cadastro dos dados do equipamento e vínculo com um cliente. |
| US04 | Abertura de ordem de serviço | 8 | Reúne cliente, equipamento, descrição do defeito, protocolo e status inicial. |
| US05 | Atualização do status da ordem de serviço | 5 | Exige localizar a ordem e validar a mudança de status. |
| US06 | Geração de relatório | 8 | Reúne informações de diferentes registros e permite visualizar os resultados. |

**Total estimado: 34 Story Points.**

## 3. Distribuição em quatro sprints

| Sprint | Histórias | Pontos | Objetivo |
|---|---|---:|---|
| Sprint 1 — Concepção | US01 e US02 | 8 | Preparar acesso ao sistema e cadastro de clientes. |
| Sprint 2 — Estrutura | US03 | 5 | Implementar o cadastro de equipamentos e seu vínculo com clientes. |
| Sprint 3 — Integração | US04 e US05 | 13 | Implementar abertura e atualização das ordens de serviço. |
| Sprint 4 — Finalização | US06 | 8 | Implementar a geração de relatórios e finalizar as funcionalidades. |

## 4. Justificativa das histórias com 8 pontos

As histórias **US04 — Abertura de ordem de serviço** e **US06 — Geração de relatório** receberam 8 pontos porque possuem mais etapas e dependências.

- **US04:** precisa relacionar cliente e equipamento, registrar a descrição do defeito, gerar um protocolo e definir o status inicial da ordem.
- **US06:** precisa reunir dados de ordens de serviço, clientes e equipamentos para apresentar um relatório organizado.

## 5. Conclusão

A estimativa total do projeto é de **34 Story Points**, distribuídos em quatro sprints. A divisão ajuda a organizar o desenvolvimento por etapas, priorizando primeiro o acesso e os cadastros, depois as ordens de serviço e, por último, os relatórios.
