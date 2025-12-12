-- SQL schema for Andon calls table
-- Run this in your MySQL database (xampp) for the project

CREATE TABLE IF NOT EXISTS `andon_calls` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `line` int(11) NOT NULL,
  `category` varchar(20) NOT NULL,
  `called_at` datetime NOT NULL,
  `arrived_at` datetime DEFAULT NULL,
  `finished_at` datetime DEFAULT NULL,
  `status` varchar(20) DEFAULT 'waiting',
  `response_time` int(11) DEFAULT NULL,
  `repair_time` int(11) DEFAULT NULL,
  `technician_name` varchar(255) DEFAULT NULL,
  `technician_nik` varchar(50) DEFAULT NULL,
  `verifier_name` varchar(255) DEFAULT NULL,
  `verifier_id` varchar(50) DEFAULT NULL,
  `note` text,
  PRIMARY KEY (`id`),
  KEY `idx_line` (`line`),
  KEY `idx_called_at` (`called_at`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
