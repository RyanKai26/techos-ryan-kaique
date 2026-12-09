# TechOS — Gestão de Ordens de Serviço

Projeto acadêmico SENAI Belo Jardim. Aplicação PHP 8 + MySQL/MariaDB com autenticação, clientes, equipamentos, ordens de serviço, API JWT e arquitetura MVC.

## Requisitos
- XAMPP com PHP 8+ e MySQL/MariaDB;
- Composer 2;
- Git (opcional).

## Instalação local (Windows/XAMPP)
1. Extraia a pasta `techos-ryan-kaique` em `C:\xampp\htdocs\techos-ryan-kaique`.
2. Inicie Apache e MySQL no XAMPP.
3. Abra `http://localhost/phpmyadmin`, importe `database/schema.sql`.
4. Copie `.env.example` para `.env` e ajuste banco e `JWT_SECRET`.
5. No terminal, dentro da pasta do projeto, execute `composer install`.
6. Abra `http://localhost/techos-ryan-kaique/public/`.

## Primeiro acesso
- E-mail: `admin@techos.local`
- Senha: `Admin@123`
Altere a senha do administrador após o primeiro acesso. A senha inicial é configurada pelo hash inserido no schema.

## Funcionalidades
- Login com sessão PHP e hash de senha;
- Cadastro de clientes e equipamentos;
- Abertura de OS e atualização de status/valor;
- API: `GET /api/health`, `POST /api/login`, `GET /api/clientes`, `GET /api/ordens`;
- JWT HS256 com expiração de 8 horas;
- PDO, prepared statements, transação e índice;
- UI responsiva, documentação OpenAPI e testes básicos.

## Testes
`composer install` e `php tests/run.php`. Verifique sintaxe com `php -l`. A pipeline está em `.github/workflows/ci.yml`.

## Estrutura
`public/` interface e ponto de entrada; `src/models`, `controllers`, `repositories`, `views`, `routes`, `config`; `database/` schema; `docs/` documentação; `tests/` testes.

## Observações honestas de entrega
O pacote não cria Issues, Projects, PRs, tags/releases nem publica hospedagem automaticamente. A hospedagem em nuvem, HTTPS, métricas reais de carga, auditoria Lighthouse e aprovação do GitHub Actions precisam ser executadas e comprovadas no ambiente correspondente. Veja `docs/DOSSIE_SPRINTS.md` e `docs/DEPLOY.md`.
