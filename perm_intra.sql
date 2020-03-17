-- phpMyAdmin SQL Dump
-- version 5.0.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Tempo de geração: 12-Mar-2020 às 13:24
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

--
-- Extraindo dados da tabela `perm_intra`
--

INSERT INTO `perm_intra` (`id_perm`, `setor`) VALUES
(1, 'Diretoria'),
(2, 'Administracao'),
(3, 'Financeiro'),
(4, 'RH'),
(5, 'ServiceDesk'),
(6, 'Tomo'),
(7, 'Convenio'),
(8, 'SubGerente'),
(9, 'Dentista'),
(10, 'Recepcao'),
(11, 'Escritorio'),
(12, 'TSB'),
(13, 'Representantes'),
(14, 'Auxiliar de Limpez'),
(15, 'Estagiário'),
(16, 'Técnio RX');
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
