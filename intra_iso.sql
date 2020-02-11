-- phpMyAdmin SQL Dump
-- version 5.0.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Tempo de geração: 11-Fev-2020 às 14:18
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
-- Estrutura da tabela `chamados_ti`
--

CREATE TABLE `chamados_ti` (
  `id_cham` int(9) NOT NULL,
  `tecnico` varchar(15) NOT NULL,
  `data_abertura` varchar(18) NOT NULL,
  `data_fecham` varchar(18) NOT NULL,
  `assunto` varchar(15) NOT NULL,
  `descric` text NOT NULL,
  `cliente` varchar(20) NOT NULL,
  `status` varchar(15) NOT NULL,
  `data_assumir` varchar(20) NOT NULL,
  `data_enc` varchar(20) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- --------------------------------------------------------

--
-- Estrutura da tabela `login_intra`
--

CREATE TABLE `login_intra` (
  `id` int(11) UNSIGNED NOT NULL,
  `userName` varchar(32) DEFAULT NULL,
  `password` varchar(32) DEFAULT NULL,
  `realName` varchar(32) DEFAULT NULL,
  `id_perm` int(8) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8;


-- --------------------------------------------------------

--
-- Estrutura da tabela `perm_intra`
--

CREATE TABLE `perm_intra` (
  `id_perm` int(8) NOT NULL,
  `setor` varchar(18) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Extraindo dados da tabela `perm_intra`
--

INSERT INTO `perm_intra` (`id_perm`, `setor`) VALUES
(1, 'Diretoria'),
(2, 'Administracao'),
(3, 'RH'),
(4, 'ServiceDesk'),
(5, 'Tomo'),
(6, 'Convenio'),
(7, 'SubGerente'),
(8, 'Dentista'),
(9, 'Recepcao'),
(10, 'Escritorio'),
(11, 'TSB');

--
-- Índices para tabelas despejadas
--

--
-- Índices para tabela `chamados_ti`
--
ALTER TABLE `chamados_ti`
  ADD PRIMARY KEY (`id_cham`);

--
-- Índices para tabela `login_intra`
--
ALTER TABLE `login_intra`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `id_perm` (`id_perm`);

--
-- Índices para tabela `perm_intra`
--
ALTER TABLE `perm_intra`
  ADD PRIMARY KEY (`id_perm`);

--
-- AUTO_INCREMENT de tabelas despejadas
--

--
-- AUTO_INCREMENT de tabela `chamados_ti`
--
ALTER TABLE `chamados_ti`
  MODIFY `id_cham` int(9) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=23;

--
-- AUTO_INCREMENT de tabela `login_intra`
--
ALTER TABLE `login_intra`
  MODIFY `id` int(11) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT de tabela `perm_intra`
--
ALTER TABLE `perm_intra`
  MODIFY `id_perm` int(8) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;

--
-- Restrições para despejos de tabelas
--

--
-- Limitadores para a tabela `login_intra`
--
ALTER TABLE `login_intra`
  ADD CONSTRAINT `login_intra_ibfk_1` FOREIGN KEY (`id_perm`) REFERENCES `perm_intra` (`id_perm`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
