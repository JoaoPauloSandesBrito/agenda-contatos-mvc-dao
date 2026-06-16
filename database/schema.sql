-- =====================================
-- CRIAÇÃO DO BANCO
-- =====================================

CREATE DATABASE agenda_contatos;

USE agenda_contatos;

-- =====================================
-- TABELA DE USUÁRIOS
-- =====================================

CREATE TABLE users (

    id INT AUTO_INCREMENT PRIMARY KEY,

    name VARCHAR(100) NOT NULL,

    email VARCHAR(100) NOT NULL UNIQUE,

    password VARCHAR(255) NOT NULL

);

-- =====================================
-- TABELA DE CONTATOS
-- =====================================

CREATE TABLE contacts (

    id INT AUTO_INCREMENT PRIMARY KEY,

    name VARCHAR(100) NOT NULL,

    phone VARCHAR(20) NOT NULL,

    email VARCHAR(100),

    user_id INT NOT NULL,

    FOREIGN KEY (user_id)
    REFERENCES users(id)

);