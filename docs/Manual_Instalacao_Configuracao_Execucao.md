# Manual de Instalação, Configuração e Execução

## 1. Objetivo

Este documento descreve os procedimentos necessários para instalar, configurar e executar a aplicação Agenda de Contatos Web.

## 2. Tecnologias Utilizadas

* PHP
* MariaDB
* HTML5
* CSS3
* JavaScript
* Apache/Nginx

## 3. Requisitos

### Software

* PHP 8 ou superior
* MariaDB 10 ou superior
* Servidor Web Apache ou Nginx
* Navegador Web atualizado

### Hardware

* Processador compatível com PHP
* 4 GB de memória RAM
* Conexão local para acesso ao banco de dados

## 4. Estrutura do Projeto

```text
agenda-contatos-mvc-dao_UESB/

app/
config/
database/
public/
docs/
```

## 5. Configuração do Banco de Dados

Criar o banco de dados:

```sql
CREATE DATABASE agenda_contatos;
```

Importar o arquivo:

```text
database/schema.sql
```

## 6. Configuração da Conexão

Editar o arquivo:

```text
config/Database.php
```

Configurar:

```php
private $host = "localhost";
private $dbname = "agenda_contatos";
private $user = "root";
private $password = "";
```

## 7. Criação do Usuário Inicial

Executar:

```sql
INSERT INTO users
(name,email,password)
VALUES
(
'Administrador',
'admin@email.com',
'$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi'
);
```

## 8. Execução

Copiar o projeto para o diretório do servidor Web.

Exemplo:

```text
C:\xampp\htdocs\agenda-contatos-mvc-dao_UESB
```

Acessar:

```text
http://localhost/agenda-contatos-mvc-dao_UESB/public/index.php
```

## 9. Credenciais de Teste

Email:

```text
admin@email.com
```

Senha:

```text
password
```

## 10. Testes Realizados

* Autenticação de usuários
* Cadastro de contatos
* Consulta de contatos
* Atualização de contatos
* Exclusão de contatos
* Encerramento de sessão

## 11. Conclusão

A aplicação foi configurada utilizando PHP, MariaDB, MVC e DAO, atendendo aos requisitos propostos para a atividade.
