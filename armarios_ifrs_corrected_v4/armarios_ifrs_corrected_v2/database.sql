-- Script SQL para criação do banco de dados e tabelas
-- Nome do Banco de Dados: armarios_ifrs

CREATE DATABASE IF NOT EXISTS armarios_ifrs CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE armarios_ifrs;

CREATE TABLE IF NOT EXISTS usuarios (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nome VARCHAR(100) NOT NULL,
    email VARCHAR(100) NOT NULL UNIQUE,
    senha_hash VARCHAR(255) NOT NULL, -- Armazena a senha em texto simples (Contorno para ambiente do usuário)
    nivel_acesso ENUM('admin', 'usuario') DEFAULT 'usuario',
    data_cadastro TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE IF NOT EXISTS alunos (
    id INT AUTO_INCREMENT PRIMARY KEY,
    matricula VARCHAR(20) NOT NULL UNIQUE,
    nome VARCHAR(100) NOT NULL,
    curso VARCHAR(100) NOT NULL,
    email VARCHAR(100) UNIQUE,
    telefone VARCHAR(20),
    data_cadastro TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Tabela de Armários (entidade principal para o CRUD)
CREATE TABLE IF NOT EXISTS armarios (
    id INT AUTO_INCREMENT PRIMARY KEY,
    numero VARCHAR(10) NOT NULL UNIQUE,
    localizacao VARCHAR(100) NOT NULL, -- Ex: Bloco A, Corredor 3
    status ENUM('disponivel', 'ocupado', 'manutencao') DEFAULT 'disponivel',
    aluno_id INT NULL, -- Chave estrangeira para a tabela alunos
    data_ocupacao DATE NULL,
    data_devolucao DATE NULL,
    observacoes TEXT,
    data_cadastro TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    
    FOREIGN KEY (aluno_id) REFERENCES alunos(id) ON DELETE SET NULL
);

-- Inserção de um usuário administrador inicial (senha: admin123)
-- Senha em texto simples (Contorno para ambiente do usuário)
INSERT INTO usuarios (nome, email, senha_hash, nivel_acesso) VALUES 
('Administrador IFRS', 'admin@ifrs.edu.br', 'admin123', 'admin');

-- Inserção de dados de exemplo para Armários
INSERT INTO armarios (numero, localizacao, status) VALUES 
('A001', 'Bloco A - Térreo', 'disponivel'),
('A002', 'Bloco A - Térreo', 'disponivel'),
('B101', 'Bloco B - 1º Andar', 'manutencao'),
('B102', 'Bloco B - 1º Andar', 'disponivel');
