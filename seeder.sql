-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Gegenereerd op: 19 jan 2026 om 14:36
-- Serverversie: 10.4.32-MariaDB
-- PHP-versie: 8.2.12

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `uitgaven_tracker`
--
CREATE DATABASE IF NOT EXISTS `uitgaven_tracker` DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci;
USE `uitgaven_tracker`;

-- --------------------------------------------------------

--
-- Tabelstructuur voor tabel `budget`
--

DROP TABLE IF EXISTS `budget`;
CREATE TABLE `budget` (
  `id` int(11) NOT NULL,
  `naam` varchar(20) DEFAULT NULL,
  `budget` decimal(10,2) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Gegevens worden geëxporteerd voor tabel `budget`
--

INSERT INTO `budget` (`id`, `naam`, `budget`) VALUES
(1, 'auto', 400.00),
(2, 'boodschappen', 300.00),
(3, 'huur', 600.00),
(4, 'school', 200.00);

-- --------------------------------------------------------

--
-- Tabelstructuur voor tabel `uitgaven`
--

DROP TABLE IF EXISTS `uitgaven`;
CREATE TABLE `uitgaven` (
  `id` int(11) NOT NULL,
  `prijs` int(11) DEFAULT NULL,
  `beschrijving` text DEFAULT NULL,
  `datum` date DEFAULT NULL,
  `budget` varchar(255) NOT NULL DEFAULT 'UNKNOWN'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Gegevens worden geëxporteerd voor tabel `uitgaven`
--

INSERT INTO `uitgaven` (`id`, `prijs`, `beschrijving`, `datum`, `budget`) VALUES
(1, 500, '', '2026-01-14', 'auto'),
(2, 400, '', '2026-01-14', 'boodschappen'),
(3, 700, '', '2026-01-14', 'huur'),
(4, 300, '', '2026-01-14', 'school'),
(5, 300, '', '2026-01-14', 'school'),
(6, 300, '', '2026-01-14', 'school'),
(7, 300, '', '2026-01-14', 'school'),
(8, 300, '', '2026-01-14', 'school'),
(9, 20, 'fiets', '2026-01-16', 'school');

--
-- Indexen voor geëxporteerde tabellen
--

--
-- Indexen voor tabel `budget`
--
ALTER TABLE `budget`
  ADD PRIMARY KEY (`id`);

--
-- Indexen voor tabel `uitgaven`
--
ALTER TABLE `uitgaven`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT voor geëxporteerde tabellen
--

--
-- AUTO_INCREMENT voor een tabel `budget`
--
ALTER TABLE `budget`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT voor een tabel `uitgaven`
--
ALTER TABLE `uitgaven`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=72;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
