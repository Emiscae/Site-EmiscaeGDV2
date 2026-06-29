-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: localhost
-- Tempo de geração: 29/06/2026 às 05:11
-- Versão do servidor: 10.4.32-MariaDB
-- Versão do PHP: 8.2.12

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Banco de dados: `EmiscaeGD`
--

-- --------------------------------------------------------

--
-- Estrutura para tabela `POST`
--

CREATE TABLE `POST` (
  `IDPOST` int(11) NOT NULL,
  `IDUSUARIO` int(11) NOT NULL,
  `TITULO` varchar(100) NOT NULL,
  `CONTEUDO` varchar(500) NOT NULL,
  `FOTOPOST` varchar(250) NOT NULL,
  `PRIVACIDADE` varchar(20) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Despejando dados para a tabela `POST`
--

INSERT INTO `POST` (`IDPOST`, `IDUSUARIO`, `TITULO`, `CONTEUDO`, `FOTOPOST`, `PRIVACIDADE`) VALUES
(9, 2, 'Teste', 'Teste', 'assets/img/posts/9.jpg', 'publico');

-- --------------------------------------------------------

--
-- Estrutura para tabela `PRODUTO`
--

CREATE TABLE `PRODUTO` (
  `IDPRODUTO` int(11) NOT NULL,
  `TITULOPRODUTO` varchar(100) NOT NULL,
  `CATEGORIAPRODUTO` varchar(30) NOT NULL,
  `FOTOPRODUTO` varchar(250) NOT NULL,
  `DESCRICAOPRODUTO` varchar(500) NOT NULL,
  `VALORPRODUTO` decimal(10,2) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Despejando dados para a tabela `PRODUTO`
--

INSERT INTO `PRODUTO` (`IDPRODUTO`, `TITULOPRODUTO`, `CATEGORIAPRODUTO`, `FOTOPRODUTO`, `DESCRICAOPRODUTO`, `VALORPRODUTO`) VALUES
(4, 'Cachorro Feio', 'Outra', 'assets/img/anuncios/4.jpg', 'Misericódia que cachorro feio. Você compraria este cachorro feio?', 999.99),
(5, 'Camiseta #1', 'Vestuário', 'assets/img/anuncios/5.png', 'Uma linda camiseta, que linda.', 49.90),
(6, 'Camiseta #2', 'Vestuário', 'assets/img/anuncios/6.png', 'Outra linda camiseta.', 49.90),
(7, 'Chaveiro', 'Outra', 'assets/img/anuncios/7.png', 'Que lindo este chaveiro.', 14.90);

-- --------------------------------------------------------

--
-- Estrutura para tabela `USUARIO`
--

CREATE TABLE `USUARIO` (
  `ID` int(11) NOT NULL,
  `NOME` varchar(100) NOT NULL,
  `EMAIL` varchar(100) NOT NULL,
  `SENHA` varchar(150) NOT NULL,
  `FOTO` varchar(250) NOT NULL,
  `DATANASCIMENTO` date NOT NULL,
  `PRIVILEGIO` varchar(20) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Despejando dados para a tabela `USUARIO`
--

INSERT INTO `USUARIO` (`ID`, `NOME`, `EMAIL`, `SENHA`, `FOTO`, `DATANASCIMENTO`, `PRIVILEGIO`) VALUES
(1, 'Emilly Ferreira Zanoni', 'emiscae@gmail.com', 'c16eed1305aba7f08f10cc910a6fc481', 'assets/img/users/1.webp', '2005-10-11', 'admin'),
(2, 'Raimundo João da Silva', 'raimundo@email.com', '25d55ad283aa400af464c76d713c07ad', 'assets/img/users/2.jpg', '1997-02-01', 'admin'),
(3, 'João Cachorro Horrível', 'cachorrofeio@email.com', '25d55ad283aa400af464c76d713c07ad', 'assets/img/users/3.jpg', '2020-05-10', 'usuario');

--
-- Índices para tabelas despejadas
--

--
-- Índices de tabela `POST`
--
ALTER TABLE `POST`
  ADD PRIMARY KEY (`IDPOST`),
  ADD KEY `fk_post_usuario` (`IDUSUARIO`);

--
-- Índices de tabela `PRODUTO`
--
ALTER TABLE `PRODUTO`
  ADD PRIMARY KEY (`IDPRODUTO`);

--
-- Índices de tabela `USUARIO`
--
ALTER TABLE `USUARIO`
  ADD PRIMARY KEY (`ID`);

--
-- AUTO_INCREMENT para tabelas despejadas
--

--
-- AUTO_INCREMENT de tabela `POST`
--
ALTER TABLE `POST`
  MODIFY `IDPOST` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT de tabela `PRODUTO`
--
ALTER TABLE `PRODUTO`
  MODIFY `IDPRODUTO` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT de tabela `USUARIO`
--
ALTER TABLE `USUARIO`
  MODIFY `ID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- Restrições para tabelas despejadas
--

--
-- Restrições para tabelas `POST`
--
ALTER TABLE `POST`
  ADD CONSTRAINT `fk_post_usuario` FOREIGN KEY (`IDUSUARIO`) REFERENCES `USUARIO` (`ID`) ON DELETE CASCADE ON UPDATE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
