-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Aug 26, 2025 at 04:51 PM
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
-- Database: `student_mis`
--

-- --------------------------------------------------------

--
-- Table structure for table `login_attempts`
--

CREATE TABLE `login_attempts` (
  `attempt_id` int(11) NOT NULL,
  `student_id` varchar(11) DEFAULT NULL,
  `ip_address` varchar(45) DEFAULT NULL,
  `attempt_time` timestamp NOT NULL DEFAULT current_timestamp(),
  `success` tinyint(1) DEFAULT NULL,
  `login_attemps` int(11) NOT NULL,
  `user_agent` varchar(150) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `login_attempts`
--

INSERT INTO `login_attempts` (`attempt_id`, `student_id`, `ip_address`, `attempt_time`, `success`, `login_attemps`, `user_agent`) VALUES
(1, 'admin@test.', '127.0.0.1', '2025-08-22 22:31:10', NULL, 1, 'Mozilla/5.0 (Windows NT 10.0; Win64; x64; rv:141.0) Gecko/20100101 Firefox/141.0'),
(2, 'admin@test.', '127.0.0.1', '2025-08-22 22:32:34', NULL, 1, 'Mozilla/5.0 (Windows NT 10.0; Win64; x64; rv:141.0) Gecko/20100101 Firefox/141.0'),
(3, '2025002802', '127.0.0.1', '2025-08-22 22:51:04', NULL, 4, 'Mozilla/5.0 (Windows NT 10.0; Win64; x64; rv:141.0) Gecko/20100101 Firefox/141.0'),
(4, '20210404095', '127.0.0.1', '2025-08-22 22:57:04', NULL, 4, 'Mozilla/5.0 (Windows NT 10.0; Win64; x64; rv:141.0) Gecko/20100101 Firefox/141.0'),
(5, '20210404095', '127.0.0.1', '2025-08-22 23:00:30', NULL, 1, 'Mozilla/5.0 (Windows NT 10.0; Win64; x64; rv:141.0) Gecko/20100101 Firefox/141.0'),
(6, '20210404095', '127.0.0.1', '2025-08-22 23:01:28', NULL, 2, 'Mozilla/5.0 (Windows NT 10.0; Win64; x64; rv:141.0) Gecko/20100101 Firefox/141.0'),
(7, '20210454531', '127.0.0.1', '2025-08-22 23:02:01', NULL, 2, 'Mozilla/5.0 (Windows NT 10.0; Win64; x64; rv:141.0) Gecko/20100101 Firefox/141.0'),
(8, '20210404095', '127.0.0.1', '2025-08-22 23:02:18', NULL, 3, 'Mozilla/5.0 (Windows NT 10.0; Win64; x64; rv:141.0) Gecko/20100101 Firefox/141.0'),
(9, '20210404095', '127.0.0.1', '2025-08-22 23:02:59', NULL, 4, 'Mozilla/5.0 (Windows NT 10.0; Win64; x64; rv:141.0) Gecko/20100101 Firefox/141.0'),
(10, '20210454531', '127.0.0.1', '2025-08-22 23:03:17', NULL, 1, 'Mozilla/5.0 (Windows NT 10.0; Win64; x64; rv:141.0) Gecko/20100101 Firefox/141.0'),
(11, '20210404095', '127.0.0.1', '2025-08-23 08:15:52', NULL, 4, 'Mozilla/5.0 (Windows NT 10.0; Win64; x64; rv:141.0) Gecko/20100101 Firefox/141.0'),
(12, '20210454531', '127.0.0.1', '2025-08-23 08:17:11', NULL, 2, 'Mozilla/5.0 (Windows NT 10.0; Win64; x64; rv:141.0) Gecko/20100101 Firefox/141.0'),
(13, '20210454531', '127.0.0.1', '2025-08-23 08:19:07', NULL, 1, 'Mozilla/5.0 (Windows NT 10.0; Win64; x64; rv:141.0) Gecko/20100101 Firefox/141.0'),
(14, '20210404095', '127.0.0.1', '2025-08-23 08:19:24', NULL, 1, 'Mozilla/5.0 (Windows NT 10.0; Win64; x64; rv:141.0) Gecko/20100101 Firefox/141.0'),
(15, '20210404095', '127.0.0.1', '2025-08-23 08:20:37', NULL, 2, 'Mozilla/5.0 (Windows NT 10.0; Win64; x64; rv:141.0) Gecko/20100101 Firefox/141.0'),
(16, '20210404095', '127.0.0.1', '2025-08-23 08:21:51', NULL, 3, 'Mozilla/5.0 (Windows NT 10.0; Win64; x64; rv:141.0) Gecko/20100101 Firefox/141.0'),
(17, '20210404095', '127.0.0.1', '2025-08-23 08:22:20', 1, 4, 'Mozilla/5.0 (Windows NT 10.0; Win64; x64; rv:141.0) Gecko/20100101 Firefox/141.0'),
(18, '20210454531', '127.0.0.1', '2025-08-23 08:22:32', NULL, 2, 'Mozilla/5.0 (Windows NT 10.0; Win64; x64; rv:141.0) Gecko/20100101 Firefox/141.0'),
(19, '20210404095', '127.0.0.1', '2025-08-23 18:05:51', 1, 4, 'Mozilla/5.0 (Windows NT 10.0; Win64; x64; rv:141.0) Gecko/20100101 Firefox/141.0'),
(20, '20210404095', '127.0.0.1', '2025-08-23 18:06:46', 1, 1, 'Mozilla/5.0 (Windows NT 10.0; Win64; x64; rv:141.0) Gecko/20100101 Firefox/141.0'),
(21, '20210404095', '127.0.0.1', '2025-08-23 18:13:23', 1, 2, 'Mozilla/5.0 (Windows NT 10.0; Win64; x64; rv:141.0) Gecko/20100101 Firefox/141.0'),
(22, '20210404095', '127.0.0.1', '2025-08-25 21:12:50', 1, 0, 'Mozilla/5.0 (Windows NT 10.0; Win64; x64; rv:142.0) Gecko/20100101 Firefox/142.0'),
(23, '20210404095', '127.0.0.1', '2025-08-26 15:47:06', 1, 0, 'Mozilla/5.0 (Windows NT 10.0; Win64; x64; rv:142.0) Gecko/20100101 Firefox/142.0');

-- --------------------------------------------------------

--
-- Table structure for table `password_resets`
--

CREATE TABLE `password_resets` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `reset_token` varchar(255) NOT NULL,
  `expires_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `used` tinyint(1) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `password_resets`
--

INSERT INTO `password_resets` (`id`, `user_id`, `reset_token`, `expires_at`, `used`) VALUES
(1, 5, 'eyJ0eXAiOiJKV1QiLCJhbGciOiJIUzI1NiJ9.eyJ1c2VyX2lkIjo1LCJyb2xlIjoic3R1ZGVudCIsImV4cCI6IjIwMjUtMDgtMjQgMDM6MDI6MzAifQ.cwH6BV-UsnuqL47I4_X8s7VeNRpGJCncJodoU2xxlXk', '2025-08-24 02:02:30', 0),
(2, 6, 'eyJ0eXAiOiJKV1QiLCJhbGciOiJIUzI1NiJ9.eyJ1c2VyX2lkIjo2LCJyb2xlIjoic3R1ZGVudCIsImV4cCI6IjIwMjUtMDgtMjQgMDM6MDI6NTgifQ.L9-vzloqf7VDIew-CvB8vCMydCZEHrnMp97rgy5g21M', '2025-08-24 02:02:58', 0),
(3, 5, 'eyJ0eXAiOiJKV1QiLCJhbGciOiJIUzI1NiJ9.eyJ1c2VyX2lkIjo1LCJyb2xlIjoic3R1ZGVudCIsImV4cCI6IjIwMjUtMDgtMjQgMDM6MDk6NTUifQ.jR8tJIFlmoDCxryd1N8aiSeqw34F0ot4Rk9ZcysRNG4', '2025-08-24 02:09:55', 0),
(4, 5, 'eyJ0eXAiOiJKV1QiLCJhbGciOiJIUzI1NiJ9.eyJ1c2VyX2lkIjo1LCJyb2xlIjoic3R1ZGVudCIsImV4cCI6IjIwMjUtMDgtMjQgMDM6MTA6NTIifQ.xaF011PmQQdZJNAtAubZuvCV8L17NEwYr25G8DWMlS0', '2025-08-24 02:10:52', 0),
(5, 5, 'eyJ0eXAiOiJKV1QiLCJhbGciOiJIUzI1NiJ9.eyJ1c2VyX2lkIjo1LCJyb2xlIjoic3R1ZGVudCIsImV4cCI6IjIwMjUtMDgtMjQgMDM6MTU6NTUifQ.W0ENmdl95Y-Eo8a9DMwt5zu8XZhFVWDi5Vys6Z61rhE', '2025-08-24 02:15:55', 0),
(6, 5, 'eyJ0eXAiOiJKV1QiLCJhbGciOiJIUzI1NiJ9.eyJ1c2VyX2lkIjo1LCJyb2xlIjoic3R1ZGVudCIsImV4cCI6IjIwMjUtMDgtMjQgMDM6MTY6MDcifQ.d80K_M3DSyMD3VD2gXxWdGbMQ-CvXq7ZYrJ8wvCTE8U', '2025-08-24 02:16:07', 0),
(7, 5, 'eyJ0eXAiOiJKV1QiLCJhbGciOiJIUzI1NiJ9.eyJ1c2VyX2lkIjo1LCJyb2xlIjoic3R1ZGVudCIsImV4cCI6IjIwMjUtMDgtMjQgMDM6MTc6NDAifQ.uFbfRHvqGpl8nmoxQql4MaT_W86dtxnIagYw_k1rNEs', '2025-08-24 02:17:40', 0),
(8, 5, 'eyJ0eXAiOiJKV1QiLCJhbGciOiJIUzI1NiJ9.eyJ1c2VyX2lkIjo1LCJyb2xlIjoic3R1ZGVudCIsImV4cCI6IjIwMjUtMDgtMjQgMTE6MDg6NTgifQ.rVBscJUSrpujdDAJXYouLQ_3I98C80vngS7acDs8X9g', '2025-08-24 10:08:58', 0),
(9, 5, 'eyJ0eXAiOiJKV1QiLCJhbGciOiJIUzI1NiJ9.eyJ1c2VyX2lkIjo1LCJyb2xlIjoic3R1ZGVudCIsImV4cCI6IjIwMjUtMDgtMjQgMjA6NDM6MDIifQ._PtMdb40f6OS8_khRAiodF1VrMXKEb5VJDZx9KyxakI', '2025-08-24 19:43:02', 0),
(10, 5, 'eyJ0eXAiOiJKV1QiLCJhbGciOiJIUzI1NiJ9.eyJ1c2VyX2lkIjo1LCJyb2xlIjoic3R1ZGVudCIsImV4cCI6IjIwMjUtMDgtMjUgMDk6Mzk6MDkifQ.K5iTOXuGNWhf9dccY15fty3ZdrlAOUcVHmWMOnWpw-I', '2025-08-25 08:39:09', 0),
(11, 5, 'eyJ0eXAiOiJKV1QiLCJhbGciOiJIUzI1NiJ9.eyJ1c2VyX2lkIjo1LCJyb2xlIjoic3R1ZGVudCIsImV4cCI6IjIwMjUtMDgtMjUgMDk6Mzk6NDEifQ.MxcQNmQ1xafLJIEmUIoW458E_EaBSK9T_ePeO484_WY', '2025-08-25 08:39:41', 0),
(12, 5, 'eyJ0eXAiOiJKV1QiLCJhbGciOiJIUzI1NiJ9.eyJ1c2VyX2lkIjo1LCJyb2xlIjoic3R1ZGVudCIsImV4cCI6IjIwMjUtMDgtMjUgMDk6NTg6NTcifQ.tM7aSoxu2HjUGteqTLmYr_1rcpwLjzBO8yoIzy-rndc', '2025-08-25 08:58:57', 0),
(13, 5, 'eyJ0eXAiOiJKV1QiLCJhbGciOiJIUzI1NiJ9.eyJ1c2VyX2lkIjo1LCJyb2xlIjoic3R1ZGVudCIsImV4cCI6IjIwMjUtMDgtMjUgMTE6MjA6NTMifQ.1mU7pbKGbs0vWVAP4-0s6TcEyfwuJwEeBEW99Mnk-8I', '2025-08-25 10:20:53', 0);

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `user_id` int(11) NOT NULL,
  `student_id` varchar(50) NOT NULL,
  `email` varchar(100) NOT NULL,
  `password_hash` varchar(255) NOT NULL,
  `mfa_secret` varchar(255) DEFAULT NULL,
  `mfa_secret_expires` timestamp NULL DEFAULT NULL,
  `role` enum('student','staff','admin') DEFAULT 'student',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `last_login` datetime NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`user_id`, `student_id`, `email`, `password_hash`, `mfa_secret`, `mfa_secret_expires`, `role`, `created_at`, `last_login`) VALUES
(5, '20210404095', 'nlenjibitimo@gmail.com', '$2y$10$kT.DUtMtFg7Tq65AXW2r1evWvRm/fYmPGTjS2e//7U0i5uysmZBHa', '$2y$10$R5KkDDMZTG3bWfkKay9ZyOfXDZEAGQyne6Hwi./qg4fLZwlFa1OFW', '2025-08-26 16:07:06', 'student', '2025-08-22 19:31:22', '0000-00-00 00:00:00'),
(6, '20210404026', 'nlenjibit@gmail.com', '$argon2id$v=19$m=65536,t=4,p=1$ZlZNVFhKTHYvRGhmOE00ZQ$7vllLVT9QS+IoLOcEWLdO+2+kLnu9z9WRv0ohlDR1tg', NULL, NULL, 'student', '2025-08-23 17:50:15', '0000-00-00 00:00:00');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `login_attempts`
--
ALTER TABLE `login_attempts`
  ADD PRIMARY KEY (`attempt_id`);

--
-- Indexes for table `password_resets`
--
ALTER TABLE `password_resets`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_id` (`user_id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`user_id`),
  ADD UNIQUE KEY `student_id` (`student_id`),
  ADD UNIQUE KEY `email` (`email`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `login_attempts`
--
ALTER TABLE `login_attempts`
  MODIFY `attempt_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=24;

--
-- AUTO_INCREMENT for table `password_resets`
--
ALTER TABLE `password_resets`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=14;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `user_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `password_resets`
--
ALTER TABLE `password_resets`
  ADD CONSTRAINT `password_resets_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`user_id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
