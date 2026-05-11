-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: May 11, 2026 at 08:10 PM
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
-- Database: `notes_db`
--

-- --------------------------------------------------------

--
-- Table structure for table `notes`
--

CREATE TABLE `notes` (
  `id` int(11) NOT NULL,
  `user_id` int(11) DEFAULT NULL,
  `title` varchar(255) DEFAULT NULL,
  `content` text DEFAULT NULL,
  `category` varchar(100) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `notes`
--

INSERT INTO `notes` (`id`, `user_id`, `title`, `content`, `category`, `created_at`) VALUES
(1, 1, 'dfghj', 'ufio hdejd udhid ijdosjd', 'dmnms', '2026-05-08 15:31:56'),
(2, 1, 'zzzzzzx', 'sssss', 'sssssssssss', '2026-05-08 15:32:58'),
(3, 1, 'ddddddd', 'ddddddddd', 'ddddddddd', '2026-05-08 15:33:07'),
(4, 1, 'aaaaaaaaaa', 'aaaaaaa', 'aaaaaaa', '2026-05-08 15:33:16'),
(5, 8, 'zxc', 'this is important because', 'maths', '2026-05-11 06:56:20'),
(6, 9, 'maths', '1+3=4', 'maths', '2026-05-11 07:20:20'),
(7, 9, 'select * from user', '1+3=4', 'maths', '2026-05-11 07:22:40');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `username` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `password` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `username`, `email`, `password`) VALUES
(4, 'z', 'z@gmail.com', '$2y$10$9NHsTC58QCqtdjkux/FT/e0Rs0Ck6EJbmcXDjHaPIVxRXgtN/V0Hi'),
(5, 'z', 'z@gmail.com', '$2y$10$tFycnTWP3zrphRv0zBRgb.cODRr96Zrf/.Xr2ZLoBteJNBEH3irJy'),
(8, 'zxc', 'zxc@gmail.com', '$2y$10$uKD./Ylsy9pe1uAG.xFwM.otskN7BsDSaHzL20W2YyuT5F33.BLTa'),
(9, 'Rozin', 'a@gmail.com', '$2y$10$jQza66RGnV/DR6N9Y7dZVOSw89VvoDxUv7paSShcTc5QchbKq79Qa');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `notes`
--
ALTER TABLE `notes`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `notes`
--
ALTER TABLE `notes`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
