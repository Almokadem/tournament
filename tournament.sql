-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Nov 01, 2024 at 08:04 PM
-- Server version: 10.4.32-MariaDB
-- PHP Version: 8.2.12

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `tournament`
--

-- --------------------------------------------------------

--
-- Table structure for table `teams`
--

CREATE TABLE `teams` (
  `id` int(11) NOT NULL,
  `team_name` varchar(255) NOT NULL,
  `memb1` varchar(255) NOT NULL,
  `memb2` varchar(255) NOT NULL,
  `memb3` varchar(255) NOT NULL,
  `memb4` varchar(255) NOT NULL,
  `memb5` varchar(255) NOT NULL,
  `score` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `teams`
--

INSERT INTO `teams` (`id`, `team_name`, `memb1`, `memb2`, `memb3`, `memb4`, `memb5`, `score`) VALUES
(2, 'team2', 'm1', 'm2', 'm3', 'm4', 'm5', 30),
(4, 'team4', 'm6', 'm2', 'm3', 'm4', 'm5', 39),
(5, 'team5', 'm1', 'm2', 'm3', 'm4', 'm5', 0),
(7, 'team1', 'm1', 'm2', 'm3', 'm4', 'm5', 0),
(8, 'team7', 'm1', 'm2', 'm3', 'm4', 'm5', 0);

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `username` varchar(50) NOT NULL,
  `passwords` varchar(255) DEFAULT NULL,
  `role` enum('Judge','Student') NOT NULL DEFAULT 'Student',
  `image` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `username`, `passwords`, `role`, `image`) VALUES
(1, 'mohamed', '$2y$10$L9OvfV3AZ003jr7coL8tM.yYZs1s6VpnoAJ9lhwiNItVNw420chYq', 'Judge', 'upload/th.jpg'),
(2, 'me', '$2y$10$9jf/.ve4PbalnXqWzD0aVe75oB3cfed9eDjtOnqbVsCtnEyuZM23a', 'Student', 'upload/th2.jpg'),
(3, 'me2', '$2y$10$8gksqa4m2EOgyEw0CTk1i.y9Sw1Fr.aGdECouLoo4pxftyTOUQr.K', 'Student', 'upload/th.jpg'),
(4, 'heba', '$2y$10$JmFr/1rgTVajxK2eQ37p.O7IJgU0GaybplFSbQkJIZsYzIgLpF0Fy', 'Student', 'upload/OIP.jpg'),
(5, 'nada', '$2y$10$KTTUgsb9x0yEfFM.Sj3kO.IDfHGVSfTUFXKs9qV6W5EDgLRwzj06y', 'Judge', 'upload/OIP.jpg'),
(6, 'faten', '$2y$10$blxAS9qSaItF4PQVxZUiFeMe0cJUmZ1dpA8mQ7JCua9lhijWuAe4.', 'Student', 'upload/OIP.jpg');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `teams`
--
ALTER TABLE `teams`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `username` (`username`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `teams`
--
ALTER TABLE `teams`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
