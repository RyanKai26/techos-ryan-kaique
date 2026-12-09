# Requisitos Não Funcionais — TechOS
- **RNF01 [Desempenho]:** endpoints devem responder em até 250 ms sob 50 requisições simultâneas (validar em ambiente de homologação).
- **RNF02 [Segurança]:** senhas armazenadas com `password_hash` e verificadas com `password_verify`.
- **RNF03 [Segurança/JWT]:** rotas privadas da API exigem Bearer JWT com expiração de 8 horas.
- **RNF04 [Acessibilidade]:** contraste mínimo 4.5:1 e navegação por teclado.
- **RNF05 [Compatibilidade]:** interface responsiva a partir de 360 px.
- **RNF06 [Manutenibilidade]:** MVC com responsabilidades separadas.
- **RNF07 [Confiabilidade]:** operações de atualização críticas usam transações PDO.
- **RNF08 [Integridade]:** chaves estrangeiras e índices nas consultas frequentes.
