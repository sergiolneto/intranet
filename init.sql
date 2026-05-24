CREATE TABLE IF NOT EXISTS `login_intra` (
   `id` int(11) UNSIGNED NOT NULL AUTO_INCREMENT,
   `userName` varchar(32) DEFAULT NULL,
   `password` varchar(32) DEFAULT NULL,
   `realName` varchar(32) DEFAULT NULL,
   `id_Unidade` int(8) NOT NULL,
   `id_perm` int(8) NOT NULL,
   `ativo` int(1) NOT NULL,
   PRIMARY KEY (`id`)
 ) ENGINE=InnoDB DEFAULT CHARSET=utf8;

 CREATE TABLE IF NOT EXISTS `perm_intra` (
   `id_perm` int(8) NOT NULL,
   `setor` varchar(32) DEFAULT NULL,
   PRIMARY KEY (`id_perm`)
 ) ENGINE=InnoDB DEFAULT CHARSET=utf8;

 CREATE TABLE IF NOT EXISTS `unidades` (
   `id` int(8) NOT NULL,
   `Unidade` varchar(32) DEFAULT NULL,
   PRIMARY KEY (`id`)
 ) ENGINE=InnoDB DEFAULT CHARSET=utf8;