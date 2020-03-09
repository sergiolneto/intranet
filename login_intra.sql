-- phpMyAdmin SQL Dump
-- version 5.0.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Tempo de geração: 09-Mar-2020 às 16:00
-- Versão do servidor: 10.4.11-MariaDB
-- versão do PHP: 7.4.1

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
SET AUTOCOMMIT = 0;
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Banco de dados: `intra_iso`
--

-- --------------------------------------------------------

--
-- Estrutura da tabela `login_intra`
--

CREATE TABLE `login_intra` (
  `id` int(11) UNSIGNED NOT NULL,
  `userName` varchar(32) DEFAULT NULL,
  `password` varchar(32) DEFAULT NULL,
  `realName` varchar(32) DEFAULT NULL,
  `id_Unidade` int(8) NOT NULL,
  `id_perm` int(8) NOT NULL,
  `ativo` int(1) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

--
-- Extraindo dados da tabela `login_intra`
--

INSERT INTO `login_intra` (`id`, `userName`, `password`, `realName`, `id_Unidade`, `id_perm`, `ativo`) VALUES
(1, 'sneto', 'intranet', 'Sergio Neto', 10, 0, 1),
(2, 'tjesus', '4321', 'Tiago Jesus', 10, 5, 1),
(3, 'kiazoli', '1234', 'Kelly Iazoli', 10, 3, 1),
(4, 'emonteiro', '1234', 'Érica Monteiro', 10, 3, 1),
(5, 'fferreira', '1234', 'Fernanda Ferreira', 10, 2, 1),
(6, 'gsilva', '1234', 'Gisele Silva', 10, 2, 1),
(7, 'dtrinanes', '1234', 'Diego Trinanes', 6, 4, 1),
(8, 'galmeida', '1234', 'Gabrielly Almeida', 6, 4, 1),
(9, 'baraujo', '1234', 'Bruna Araujo', 6, 7, 1),
(10, 'csiqueira', '1234', 'Carolina Siqueira', 6, 10, 1);

--
-- Índices para tabelas despejadas
--

--
-- Índices para tabela `login_intra`
--
ALTER TABLE `login_intra`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT de tabelas despejadas
--

--
-- AUTO_INCREMENT de tabela `login_intra`
--
ALTER TABLE `login_intra`
  MODIFY `id` int(11) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=30;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
