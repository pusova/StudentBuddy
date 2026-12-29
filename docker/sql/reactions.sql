SET NAMES utf8;
SET time_zone = '+00:00';
SET foreign_key_checks = 0;
SET sql_mode = 'NO_AUTO_VALUE_ON_ZERO';

SET NAMES utf8mb4;

DROP TABLE IF EXISTS `reactions`;
CREATE TABLE `reactions` (
  `id_post` int(11) NOT NULL,
  `id_user` bigint(20) unsigned NOT NULL,
  `reaction` varchar(50) NOT NULL,
  PRIMARY KEY (`id_post`,`id_user`),
  KEY `fk_reactions_user` (`id_user`),
  CONSTRAINT `fk_reactions_post` FOREIGN KEY (`id_post`) REFERENCES `posts` (`id`) ON DELETE CASCADE,
  CONSTRAINT `fk_reactions_user` FOREIGN KEY (`id_user`) REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_uca1400_ai_ci;