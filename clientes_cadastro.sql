-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Tempo de geração: 05/09/2025 às 16:34
-- Versão do servidor: 10.4.32-MariaDB
-- Versão do PHP: 8.2.12

CREATE DATABASE cadastro_clientes;

USE cadastro_clientes;

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;


CREATE TABLE `cliente` (
  `id` int(11) NOT NULL,
  `nome` int(30) NOT NULL,
  `idade` int(11) NOT NULL,
  `email` int(11) NOT NULL,
  `data_cadastro` datetime NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

ALTER TABLE `cliente` MODIFY COLUMN idade TINYINT UNSIGNED NOT NULL DEFAULT 0;
ALTER TABLE  `cliente`   MODIFY COLUMN nome VARCHAR(30) NOT NULL;
ALTER TABLE `cliente` MODIFY COLUMN email VARCHAR(30) NOT NULL;

ALTER TABLE `cliente`
  ADD PRIMARY KEY (`id`);

ALTER TABLE `cliente` MODIFY COLUMN id int(20) NOT NULL 


--REMOVE PRIMARY KEY

ALTER TABLE `cliente`
DROP PRIMARY KEY ;

ALTER TABLE `cliente`
ADD PRIMARY KEY(id);

ALTER TABLE cliente 
RENAME to clientes;



UPDATE clientes SET data_cadastro = DATE_FORMAT(data_cadastro, '%d/%m/%y');


INSERT INTO clientes (nome,idade,email,data_cadastro) VALUES --id,nome,idade,email,data ;
('Andrey', 19, 'andreydamas861@gmail.com', '26/09/2027'),
('Andrey', 19, 'andreydamas861@gmail.com', '26/09/2025'),
('Andrey', 19, 'andreydamas861@gmail.com', '26/09/2027'),
('Andrey', 19, 'andreydamas861@gmail.com', '26/09/2025'),
('Andrey', 19, 'andreydamas861@gmail.com', '26/09/2027');




CREATE TABLE `produtos` (
  `id` int(15) NOT NULL ,
  `nome` varchar(11) NOT NULL,
  `preco` decimal(10,0) NOT NULL,
  `estoque` int(100) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;


ALTER TABLE `produtos` MODIFY COLUMN nome VARCHAR(100) NOT NULL;

ALTER TABLE produtos MODIFY COLUMN `estoque` int(11);

ALTER TABLE `produtos`
DROP PRIMARY KEY ;

ALTER TABLE `produtos`
ADD PRIMARY KEY(id);


ALTER TABLE produtos MODIFY COLUMN id int(15) NOT NULL AUTO_INCREMENT;



INSERT INTO `produtos` (nome, preco, estoque) VALUES
('produto1', 12, 1),
('produto2teste', 12, 12),
('PRODUTO3', 12, 12),
('produto 4 teste', 12, 12),
('produto 5', 9, 7);






CREATE TABLE fornecedores(
    id int(15) NOT NULL,
    nome varchar(100) NOT NULL,
    cnpj varchar(14) NOT NULL,
    telefone varchar(11) NOT NULL
)

ALTER TABLE fornecedores MODIFY COLUMN id int(15) NOT NULL AUTO_INCREMENT;

ALTER TABLE  fornecedores ADD PRIMARY KEY(id);

ALTER TABLE fornecedores 
ADD UNIQUE KEY(cnpj);

ALTER TABLE fornecedores MODIFY COLUMN cnpj BINARY(8) (UNHEX(REPLACE(), '-', ''))


INSERT INTO fornecedores (nome, cnpj, telefone) VALUES
('Sede', '39292392325678', '(55)12121212121'),
('Filial', '34789504783920', '(41) 27833782'),
('Contabil', '12785948392085', '(44) 12345678'),
('Saala', '27893849583728', '(41) 27283893'),
('Senai', '27383838383838', '(41) 92039223');


/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;