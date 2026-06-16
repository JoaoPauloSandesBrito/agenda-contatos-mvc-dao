# Arquitetura da Solução e Descrição das Funcionalidades

## 1. Introdução

A aplicação Agenda de Contatos Web foi desenvolvida com o objetivo de permitir o gerenciamento de contatos pessoais através de uma interface Web segura e organizada.

O sistema foi implementado utilizando os padrões MVC (Model View Controller) e DAO (Data Access Object), promovendo separação de responsabilidades, manutenção simplificada e reutilização de código.

---

## 2. Tecnologias Utilizadas

* PHP
* MariaDB
* HTML5
* CSS3
* JavaScript
* Apache/Nginx

---

## 3. Arquitetura da Aplicação

A aplicação foi estruturada seguindo o padrão MVC.

### Model

Responsável pela representação das entidades do sistema.

Arquivos:

```text
app/models/User.php
app/models/Contact.php
```

Funções:

* Representar usuários
* Representar contatos

---

### View

Responsável pela interface apresentada ao usuário.

Arquivos:

```text
app/views/login.php
app/views/dashboard.php
app/views/create.php
app/views/edit.php
```

Funções:

* Exibir formulários
* Exibir listagens
* Exibir mensagens ao usuário

---

### Controller

Responsável pelo processamento das requisições e regras de negócio.

Arquivos:

```text
app/controllers/AuthController.php
app/controllers/ContactController.php
```

Funções:

* Realizar autenticação
* Gerenciar sessões
* Processar operações CRUD

---

## 4. Padrão DAO

O padrão DAO foi utilizado para isolar o acesso ao banco de dados da lógica da aplicação.

### UserDAO

Arquivo:

```text
app/dao/UserDAO.php
```

Responsabilidades:

* Buscar usuário pelo e-mail
* Inserir usuários

### ContactDAO

Arquivo:

```text
app/dao/ContactDAO.php
```

Responsabilidades:

* Inserir contatos
* Listar contatos
* Buscar contatos
* Atualizar contatos
* Excluir contatos

---

## 5. Banco de Dados

O sistema utiliza o MariaDB para armazenamento das informações.

### Tabela users

Campos:

* id
* name
* email
* password

Finalidade:

Armazenar os usuários autorizados a acessar o sistema.

### Tabela contacts

Campos:

* id
* name
* phone
* email
* user_id

Finalidade:

Armazenar os contatos vinculados ao usuário autenticado.

---

## 6. Segurança

### Proteção de Senhas

As senhas são armazenadas utilizando hash gerado pela função:

```php
password_hash()
```

A autenticação é realizada utilizando:

```php
password_verify()
```

### Proteção contra SQL Injection

Todas as consultas ao banco utilizam Prepared Statements através do PDO.

Exemplo:

```php
$stmt = $pdo->prepare($sql);
```

### Proteção contra XSS

Os dados exibidos nas telas são tratados utilizando:

```php
htmlspecialchars()
```

### Controle de Sessão

O acesso à agenda é permitido somente para usuários autenticados.

As sessões são gerenciadas através de:

```php
$_SESSION
```

---

## 7. Acessibilidade

A interface foi desenvolvida considerando práticas básicas de acessibilidade.

Recursos implementados:

* Labels associados aos campos dos formulários
* Campos obrigatórios com atributo required
* Estrutura HTML semântica
* Navegação simplificada

---

## 8. Funcionalidades Implementadas

### RF01 – Login

Permite autenticar usuários através de e-mail e senha.

### RF02 – Cadastro de Contatos

Permite inserir novos contatos na agenda.

### RF03 – Consulta de Contatos

Permite visualizar todos os contatos cadastrados.

### RF04 – Atualização de Contatos

Permite alterar informações de contatos existentes.

### RF05 – Exclusão de Contatos

Permite remover contatos da agenda.

### RF06 – Logout

Permite encerrar a sessão do usuário.

---

## 9. Estrutura de Pastas

```text
agenda-contatos-mvc-dao_UESB/

app/
├── controllers/
├── dao/
├── models/
└── views/

config/
database/
public/
docs/
```

---

## 10. Conclusão

A aplicação Agenda de Contatos Web foi desenvolvida utilizando PHP e MariaDB, aplicando os padrões MVC e DAO. A solução atende aos requisitos funcionais e não funcionais propostos, incluindo autenticação segura, gerenciamento de contatos, proteção contra vulnerabilidades comuns e organização adequada do código-fonte.
