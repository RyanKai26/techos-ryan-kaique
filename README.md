# Sistema TechOS - Gestão de Ordens de Serviço

**Aluno:** Ryan Kaique  
**Instituição:** SENAI Belo Jardim  
**Turma:** 251.009 NEM SESI  
**Professor:** Ryan Oliveira  

## Descrição
Sistema de gestão de ordens de serviço, desenvolvido como atividade prática do curso de Desenvolvimento de Sistemas.

## Objetivo
Organizar clientes, equipamentos e ordens de serviço, aplicando conceitos de desenvolvimento de sistemas.

## Arquitetura do Sistema

O TechOS utiliza uma arquitetura cliente-servidor dividida em três camadas:

- **Frontend:** interface web desenvolvida com HTML5, CSS3 e JavaScript.## Configuração do ambiente

O projeto utiliza variáveis de ambiente para configurar o servidor e a conexão com o banco de dados.

### Como configurar

1. Crie uma cópia do arquivo `.env.example`.
2. Renomeie a cópia para `.env`.
3. Ajuste os valores conforme seu ambiente local.

### Variáveis disponíveis

- APP_PORT: porta do servidor.
- DB_HOST: endereço do banco de dados.
- DB_PORT: porta do MySQL.
- DB_NAME: nome do banco de dados.
- DB_USER: usuário do banco.
- DB_PASS: senha do banco.
- JWT_SECRET: chave secreta para autenticação.

**Importante:** o arquivo `.env` não deve ser enviado ao GitHub.
- **Backend:** API desenvolvida com Node.js ou PHP/XAMPP, responsável pelas regras de negócio.
- **Banco de dados:** MySQL, responsável pelo armazenamento das informações.

A comunicação entre Frontend e Backend utiliza HTTP e JSON.
O Backend se comunica com o MySQL por SQL/TCP, na porta 3306.

### Diagrama de Arquitetura

![Arquitetura TechOS](docs/arquitetura-techos.png)



## Gerenciamento de dependências PHP

O TechOS utiliza o Composer para gerenciar suas bibliotecas PHP.

### Requisitos

- PHP 8.0 ou superior
- Composer
- MySQL ou MariaDB

### Instalação

1. Instale o Composer: https://getcomposer.org/
2. Abra o terminal na pasta raiz do projeto.
3. Execute o comando:

```bash
composer install
```

### Dependências utilizadas

- firebase/php-jwt: gerenciamento de tokens JWT.
- vlucas/phpdotenv: carregamento de variáveis de ambiente do arquivo .env.

O arquivo composer.json contém as dependências e as configurações de carregamento automático das classes.
