-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Feb 01, 2026 at 11:03 PM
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
-- Database: `pushimet_perfekte`
--

-- --------------------------------------------------------

--
-- Table structure for table `posts`
--

CREATE TABLE `posts` (
  `id` int(10) NOT NULL,
  `title` varchar(25) NOT NULL,
  `description` text NOT NULL,
  `location` varchar(40) NOT NULL,
  `photo` varchar(255) NOT NULL,
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  `user_id` int(8) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `posts`
--

INSERT INTO `posts` (`id`, `title`, `description`, `location`, `photo`, `created_at`, `user_id`) VALUES
(1, 'Plazhi i Dhërmiut', 'Dhermi is the perfect place for those looking for clear water but also services, bars, restaurants and markets, in a relaxed environment.', 'Dhermi Beach in Himare, Albania', '1769981765_download.jfif', '2026-02-01 22:36:05', 1),
(3, 'Saranda', 'Saranda is a premier, rapidly growing coastal city on the Albanian Riviera in southern Albania, known for its, crystal-clear Ionian Sea waters, over 300 sunny days annually', 'Jugu i Shqiperise', '1769982494_images.jfif', '2026-02-01 22:48:14', 1),
(4, 'Brezovica', 'Dicka ndryshe jo vetem bore', 'Kosovë', '1769982993_images (1).jfif', '2026-02-01 22:56:33', 2),
(5, 'Pogradeci', 'qyteti bregliqenor qe ofron relaks', 'juglindje Shqiperise', '1769983087_382987679_716486793847191_2421249654549898265_n.jpg', '2026-02-01 22:58:07', 1),
(6, 'Theth', 'alpet Shqiptare pushime perfekte', 'Shkodër', '1769983195_theth.jfif', '2026-02-01 22:59:55', 3);

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(8) NOT NULL,
  `fullname` varchar(40) NOT NULL,
  `username` varchar(15) NOT NULL,
  `email` varchar(40) NOT NULL,
  `password` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `fullname`, `username`, `email`, `password`) VALUES
(1, 'abriela gozhdari', 'abrie', 'abrielagozhdari@yahoo.com', '12345678'),
(2, 'Rafael Gozhdari', 'rafaelx', 'rgozhdari@gmail.com', '12345678'),
(3, 'Serxhio Pambuku', 'sergio', 'spambuku@gmail.com', '12345678');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `posts`
--
ALTER TABLE `posts`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_id` (`user_id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `posts`
--
ALTER TABLE `posts`
  MODIFY `id` int(10) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(8) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `posts`
--
ALTER TABLE `posts`
  ADD CONSTRAINT `posts_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE ON UPDATE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
