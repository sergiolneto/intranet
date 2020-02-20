-- phpMyAdmin SQL Dump
-- version 5.0.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Tempo de geração: 20-Fev-2020 às 20:25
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

--
-- Extraindo dados da tabela `chamados_ti`
--

INSERT INTO `chamados_ti` (`id_cham`, `tecnico`, `data_abertura`, `topico`, `assunto`, `descric`, `cliente`, `status`, `data_assumir`, `data_enc`, `resolucao`) VALUES
(31, '', '18/02/2020 08:46', 'Easy Work', 'Licença expirada', 'Licença expirada.', 'Sergio Neto', '', '', '', '');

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
  `status` varchar(15) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Extraindo dados da tabela `ferias_rh`
--

INSERT INTO `ferias_rh` (`id_fer`, `id_colab`, `solc_13`, `data_inc`, `data_fim`, `status`) VALUES
(1, 1, 0, '2019-11-04', '2019-12-03', 'Histórico'),
(2, 1, 1, '2020-11-13', '2020-11-30', 'Reprovado'),
(3, 1, 0, '2020-02-17', '2020-03-15', 'Aprovado'),
(4, 2, 1, '2020-09-01', '2020-09-30', 'Pendente');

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
(1, 'sneto', 'intranet', 'Sergio Neto', 10, 4, 1),
(2, 'tjesus', '1234', 'Tiago Jesus', 10, 5, 1);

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
(11, 'TSB'),
(12, 'Representantes'),
(13, 'Auxiliar de Limpez'),
(14, 'Estagiário'),
(15, 'Técnio RX');

-- --------------------------------------------------------

--
-- Estrutura da tabela `unidades`
--

CREATE TABLE `unidades` (
  `id` int(2) NOT NULL,
  `Unidade` varchar(20) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Extraindo dados da tabela `unidades`
--

INSERT INTO `unidades` (`id`, `Unidade`) VALUES
(1, 'Vila Mariana'),
(2, 'Lapa'),
(3, 'São Mateus'),
(4, 'Santo Amaro'),
(5, 'Santana'),
(6, 'Ipiranga'),
(7, 'Cidade Dutra'),
(8, 'Tatuapé'),
(9, 'Campo Limpo'),
(10, 'CDI');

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
-- Índices para tabela `login_intra`
--
ALTER TABLE `login_intra`
  ADD PRIMARY KEY (`id`);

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
  MODIFY `id_cham` int(9) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=32;

--
-- AUTO_INCREMENT de tabela `ferias_rh`
--
ALTER TABLE `ferias_rh`
  MODIFY `id_fer` int(8) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT de tabela `login_intra`
--
ALTER TABLE `login_intra`
  MODIFY `id` int(11) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=18;

--
-- AUTO_INCREMENT de tabela `perm_intra`
--
ALTER TABLE `perm_intra`
  MODIFY `id_perm` int(8) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=16;

--
-- AUTO_INCREMENT de tabela `unidades`
--
ALTER TABLE `unidades`
  MODIFY `id` int(2) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
