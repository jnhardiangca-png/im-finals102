-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Jun 29, 2026 at 12:25 PM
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
-- Database: `im-finals102`
--

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `username` varchar(50) NOT NULL,
  `password_hash` varchar(255) NOT NULL,
  `full_name` varchar(100) NOT NULL,
  `role` enum('admin','staff') NOT NULL DEFAULT 'staff',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `username`, `password_hash`, `full_name`, `role`, `created_at`) VALUES
(1, 'admin', '$2y$10$iJfUOX.5Xn.w/KjSaCf8pO26j8Iy5yujrqbYgj1oWNqQlNwEGLsNa', 'Nesh Admin', 'admin', '2026-06-29 09:15:22'),
(2, 'staff1', '$2y$10$sfYda0iqY3J.VJks3QMVze2dhHAlx/Y0OMWBrtiaNdV2ol3w1h6KS', 'Mia Santos', 'staff', '2026-06-29 09:15:22'),
(3, 'staff2', '$2y$10$pX489ArtvFYO2QrqvOH/oOp16aRIWezLQfrERngybLLEcxQkjVIya', 'Rey Cruz', 'staff', '2026-06-29 09:15:22'),
(4, 'staff3', '$2y$10$iJvhjmts0HESj7NF9EPsj.IVTvGymjY5sQv.GVy54vSVilQaDQBOG', 'Ana Lim', 'staff', '2026-06-29 09:15:22'),
(5, 'staff4', '$2y$10$aqifxK17uUR.hAI1YM6WQ.iEeLfENCmpwp6PUGPH1pX2Z5TrSBwSa', 'Jessa Dela Cruz', 'staff', '2026-06-29 09:15:22'),
(6, 'staff5', '$2y$10$MpenaZ5SzLt5Zl/vLk2y0O51kOqb4bYm45/5G5KDwso0pNr0FqP56', 'Luis Gomez', 'staff', '2026-06-29 09:15:22'),
(7, 'staff6', '$2y$10$73iwnMxihIZYjB3jIRqanOXcx4/yxqWrkp53W7cneBTn4XWK.gtd.', 'Joyce Rivera', 'staff', '2026-06-29 09:15:22'),
(8, 'staff7', '$2y$10$atNdAL/3rHIQKeu3uSTg/.7lwcAixVbDUZ8cORcCklAl8V9OsouZu', 'Carlo Mendez', 'staff', '2026-06-29 09:15:22'),
(9, 'staff8', '$2y$10$2IMeR381syRBoWxaT0vBj.5mwMHZ8NHfHW3rNY50bC8KQEnKIGy4.', 'Tina Ferrer', 'staff', '2026-06-29 09:15:22'),
(10, 'staff9', '$2y$10$uoA0PNaqNvBAjs0SxFOTD.LxBffdFWNinjTV4/TSSsFXpNHunV/7K', 'Mark Aquino', 'staff', '2026-06-29 09:15:22'),
(511, 'saf11', '$2y$10$5nOsl7PGjP7nPkYQwa5xquBG6K2RFcRZtj7i0xtSjzyl2L0CQSXU.', 'marco', 'staff', '2026-06-29 10:18:37');

--
-- Indexes for dumped tables
--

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
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=932;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
