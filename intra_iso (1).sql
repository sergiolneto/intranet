-- phpMyAdmin SQL Dump
-- version 5.0.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Tempo de geração: 09-Mar-2020 às 15:56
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
  `topico` varchar(18) NOT NULL,
  `assunto` varchar(20) NOT NULL,
  `descric` text NOT NULL,
  `cliente` varchar(20) NOT NULL,
  `status` varchar(15) NOT NULL,
  `data_assumir` varchar(20) NOT NULL,
  `data_enc` varchar(20) NOT NULL,
  `resolucao` text NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- --------------------------------------------------------

--
-- Estrutura da tabela `ferias_rh`
--

CREATE TABLE `ferias_rh` (
  `id_fer` int(8) NOT NULL,
  `id_colab` int(8) NOT NULL,
  `solc_13` int(1) NOT NULL,
  `data_inc` date NOT NULL,
  `data_fim` date NOT NULL,
  `status` varchar(15) NOT NULL,
  `rh_resp` int(8) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- --------------------------------------------------------

--
-- Estrutura da tabela `itens_fin`
--

CREATE TABLE `itens_fin` (
  `id` int(2) NOT NULL,
  `item` varchar(35) NOT NULL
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
  `id_Unidade` int(8) NOT NULL,
  `id_perm` int(8) NOT NULL,
  `ativo` int(1) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

-- --------------------------------------------------------

--
-- Estrutura da tabela `pedidos_fin`
--

CREATE TABLE `pedidos_fin` (
  `id` int(2) NOT NULL,
  `id_item` int(2) NOT NULL,
  `quantidade` int(5) NOT NULL,
  `id_unidade` int(2) NOT NULL,
  `data_solicitacao` date NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- --------------------------------------------------------

--
-- Estrutura da tabela `perm_intra`
--

CREATE TABLE `perm_intra` (
  `id_perm` int(8) NOT NULL,
  `setor` varchar(18) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- --------------------------------------------------------

--
-- Estrutura da tabela `unidades`
--

CREATE TABLE `unidades` (
  `id` int(2) NOT NULL,
  `Unidade` varchar(20) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Índices para tabelas despejadas
--

--
-- Índices para tabela `chamados_ti`
--
ALTER TABLE `chamados_ti`
  ADD PRIMARY KEY (`id_cham`);

--
-- Índices para tabela `ferias_rh`
--
ALTER TABLE `ferias_rh`
  ADD PRIMARY KEY (`id_fer`);

--
-- Índices para tabela `itens_fin`
--
ALTER TABLE `itens_fin`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `id` (`id`);

--
-- Índices para tabela `login_intra`
--
ALTER TABLE `login_intra`
  ADD PRIMARY KEY (`id`);

--
-- Índices para tabela `pedidos_fin`
--
ALTER TABLE `pedidos_fin`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `id` (`id`);

--
-- Índices para tabela `perm_intra`
--
ALTER TABLE `perm_intra`
  ADD PRIMARY KEY (`id_perm`);

--
-- Índices para tabela `unidades`
--
ALTER TABLE `unidades`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT de tabelas despejadas
--

--
-- AUTO_INCREMENT de tabela `chamados_ti`
--
ALTER TABLE `chamados_ti`
  MODIFY `id_cham` int(9) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de tabela `ferias_rh`
--
ALTER TABLE `ferias_rh`
  MODIFY `id_fer` int(8) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de tabela `itens_fin`
--
ALTER TABLE `itens_fin`
  MODIFY `id` int(2) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de tabela `login_intra`
--
ALTER TABLE `login_intra`
  MODIFY `id` int(11) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de tabela `pedidos_fin`
--
ALTER TABLE `pedidos_fin`
  MODIFY `id` int(2) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de tabela `perm_intra`
--
ALTER TABLE `perm_intra`
  MODIFY `id_perm` int(8) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de tabela `unidades`
--
ALTER TABLE `unidades`
  MODIFY `id` int(2) NOT NULL AUTO_INCREMENT;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
