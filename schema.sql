-- Atlas Money database structure (MySQL 8 / MariaDB 10.4+), no data.
-- Import into an empty database named `atlasmoney`, then (local demo only) seed_demo.sql.
-- Passwords are stored hashed (password_hash), amounts are decimals (fees of 1% have cents), the
-- administrator and the agents are columns (no hard-coded account), failed sign-ins are counted per account.

SET time_zone = "+00:00";

CREATE TABLE `atlasin` (
  `id` int(11) UNSIGNED NOT NULL AUTO_INCREMENT,
  `name` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `phone` varchar(15) NOT NULL,
  `password` varchar(255) NOT NULL COMMENT 'password_hash() output; "!" = no password yet (never matches)',
  `balance` decimal(15,2) NOT NULL DEFAULT 0.00,
  `is_admin` tinyint(1) NOT NULL DEFAULT 0,
  `role` varchar(16) NOT NULL DEFAULT 'user' COMMENT 'user or agent (withdrawals go to an agent)',
  `failed_logins` int(11) NOT NULL DEFAULT 0,
  `locked_until` datetime DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `phone` (`phone`),
  UNIQUE KEY `email` (`email`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE `transaction` (
  `transaction_id` int(11) NOT NULL AUTO_INCREMENT,
  `transaction_number` varchar(100) DEFAULT NULL,
  `sender` int(11) UNSIGNED NOT NULL,
  `receiver` int(11) UNSIGNED NOT NULL,
  `timestamp` timestamp NOT NULL DEFAULT current_timestamp(),
  `amount` decimal(15,2) NOT NULL,
  `fees` decimal(15,2) NOT NULL DEFAULT 0.00,
  PRIMARY KEY (`transaction_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE `assistance` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `name` varchar(100) NOT NULL,
  `phone` varchar(15) NOT NULL,
  `date` date NOT NULL,
  `issue` text NOT NULL,
  `expectation` text NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
