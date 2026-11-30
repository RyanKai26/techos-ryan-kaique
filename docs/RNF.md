# Requisitos Não Funcionais (RNF) — TechOS

Este documento define requisitos não funcionais mensuráveis para o Sistema TechOS, considerando qualidade de software, desempenho, segurança e acessibilidade.

## Requisitos

- **RNF01 [Desempenho — Eficiência de desempenho]:** Os endpoints da API devem responder em até **250 ms**, considerando uma carga de **50 requisições simultâneas** em ambiente de teste.

- **RNF02 [Segurança — Proteção de dados]:** As senhas dos usuários devem ser armazenadas somente como hash, utilizando **bcrypt** ou `password_hash`, com custo/fator de trabalho igual ou superior a **10**. Senhas em texto puro não devem ser armazenadas.

- **RNF03 [Segurança — Controle de acesso]:** As rotas privadas da API devem exigir autenticação por token **Bearer JWT**, com expiração máxima de **8 horas**. Requisições sem token válido devem ser recusadas.

- **RNF04 [Acessibilidade — WCAG 2.1]:** A interface deve apresentar contraste mínimo de **4,5:1** para textos comuns e permitir navegação por teclado em todos os campos e controles principais.

- **RNF05 [Confiabilidade]:** Em caso de falha de validação ao cadastrar ou atualizar uma ordem de serviço, o sistema deve apresentar uma mensagem de erro e preservar os dados já registrados no banco, sem criar registros incompletos.

- **RNF06 [Usabilidade]:** As ações principais (consultar, cadastrar e atualizar uma ordem de serviço) devem estar acessíveis a partir da interface principal em no máximo **3 etapas de navegação**.

- **RNF07 [Compatibilidade]:** A interface web deve funcionar nas versões estáveis atuais dos navegadores **Google Chrome, Microsoft Edge e Mozilla Firefox**, sem perda das funções principais de consulta e cadastro.

- **RNF08 [Manutenibilidade]:** O código-fonte deve ser organizado em camadas separadas (interface, regras de negócio e acesso a dados), e cada arquivo de código deve ter uma responsabilidade principal claramente identificável.

## Verificação

Os requisitos serão verificados por testes de desempenho da API, inspeção do armazenamento de senhas e autenticação, avaliação de contraste e navegação por teclado, testes funcionais nos navegadores indicados e revisão da organização do código.
