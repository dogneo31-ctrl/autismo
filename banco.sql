CREATE DATABASE sistema_autismo;

USE sistema_autismo;

CREATE TABLE pessoas (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nome VARCHAR(100),
    cpf VARCHAR(14) UNIQUE,
    nivel_suporte ENUM('1','2','3'),
    necessidades TEXT,
    contato_emergencia VARCHAR(20),
    foto VARCHAR(255),
    data_cadastro TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);