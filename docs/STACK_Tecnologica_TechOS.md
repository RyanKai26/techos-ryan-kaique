# STACK TECNOLOGICA — Sistema TechOS

## 1. Comparação das opções de backend

| Critério | Node.js + Express | PHP + XAMPP |
|---|---|---|
| Linguagem | JavaScript | PHP |
| Ambiente local | Node.js e dependências instaladas pelo npm | XAMPP |
| Banco de dados | Pode utilizar MySQL | Pode utilizar MySQL |
| Organização | Permite criar APIs e separar rotas e serviços | Permite criar páginas e APIs, inclusive com MVC |
| Uso no projeto | Atende aos requisitos do TechOS | Atende aos requisitos do TechOS |

## 2. Stack escolhida

A stack escolhida para o TechOS será:

- **Frontend:** HTML5, CSS3 e JavaScript.
- **Backend:** PHP.
- **Banco de dados:** MySQL.
- **Ambiente local:** XAMPP.
- **Editor:** Visual Studio Code.
- **Versionamento:** Git e GitHub.

## 3. Justificativa da escolha

Foi escolhido PHP com XAMPP porque essas ferramentas já fazem parte do ambiente utilizado no desenvolvimento e permitem executar o sistema localmente. O PHP pode realizar as operações do backend, validar informações e se comunicar com o banco MySQL.

A escolha também facilita a integração com o MySQL e permite organizar o projeto utilizando o padrão MVC. Node.js com Express também seria uma opção válida, mas exigiria utilizar outro ambiente de backend.

## 4. Relação com os requisitos não funcionais

A stack escolhida pode atender aos requisitos de qualidade do projeto desde que seja implementada corretamente:

- **Desempenho:** consultas e operações no banco devem ser otimizadas.
- **Segurança:** senhas devem ser protegidas com funções de hash, e os dados devem ser validados.
- **Manutenibilidade:** o código será separado em pastas e camadas, seguindo MVC.
- **Usabilidade:** a interface será construída com HTML, CSS e JavaScript.
- **Confiabilidade:** as operações importantes deverão tratar erros e validar os dados.

## 5. Conclusão

PHP, XAMPP e MySQL foram escolhidos por serem compatíveis com o projeto, atenderem às funcionalidades previstas e permitirem desenvolver e testar o TechOS em ambiente local.
