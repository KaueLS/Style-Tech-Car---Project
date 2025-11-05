CREATE DATABASE StyleTechCar 
USE StyleTechCar;


CREATE TABLE `usuario` (
    `id_usuario` INT(11) NOT NULL AUTO_INCREMENT,
    `nome` VARCHAR(100) NOT NULL,
    `email` VARCHAR(100) NOT NULL UNIQUE,
    `senha` VARCHAR(255) NOT NULL, -- Armazenar a senha HASHEADA (Ex: usando password_hash() do PHP)
    `telefone` VARCHAR(20) NULL,
    `cpf` VARCHAR(14) NOT NULL UNIQUE,
    `cep` VARCHAR(10) NOT NULL,
    `logradouro` VARCHAR(100) NOT NULL,
    `numero` VARCHAR(10) NOT NULL,
    `bairro` VARCHAR(50) NOT NULL,
    `cidade` VARCHAR(50) NOT NULL,
    `uf` CHAR(2) NOT NULL,
    PRIMARY KEY (`id_usuario`)
) 
CREATE TABLE `carro_estilizado` (
    `id_carro_est` INT(11) NOT NULL AUTO_INCREMENT,
    `marca` VARCHAR(50) NOT NULL,
    `modelo` VARCHAR(50) NOT NULL,
    `ano` YEAR NOT NULL,
    `tema_estilo` VARCHAR(50) NOT NULL, -- Ex: Anime, Filmes, Esportes
    `descricao` TEXT NULL,
    `valor` DECIMAL(10,2) NOT NULL,
    `imagem_url` VARCHAR(255) NULL, -- Caminho para a imagem
    `disponivel` BOOLEAN NOT NULL DEFAULT 1,
    PRIMARY KEY (`id_carro_est`)
) 

CREATE TABLE `carro_cliente` (
    `id_carro_cli` INT(11) NOT NULL AUTO_INCREMENT,
    `id_usuario` INT(11) NOT NULL, -- Chave Estrangeira
    `marca` VARCHAR(50) NOT NULL,
    `modelo` VARCHAR(50) NOT NULL,
    `ano` YEAR NOT NULL,
    `cor` VARCHAR(30) NOT NULL,
    PRIMARY KEY (`id_carro_cli`),
    -- Definindo a Chave Estrangeira (FOREIGN KEY)
    FOREIGN KEY (`id_usuario`) REFERENCES `usuario`(`id_usuario`)
        ON DELETE CASCADE -- Se o usuário for excluído, os carros dele também
        ON UPDATE CASCADE
) 
-- Clientes
INSERT INTO clientes (nome, senha, telefone, email, cpf, cep) VALUES
('Eduardo','123456','1199999-9999','eduardo@gmail.com'),
('Gustavo','456123','1198888-8888','gustavo@gmail.com'),
('Kaue','789456','1197777-7777','kaue@gmail.com');
 
-- Administradores
INSERT INTO administradores (email, senha) VALUES
('Admin1','admin1','admin123'),
('Admin2','admin2','admin456'),
('Admin3','admin3','admin789');

