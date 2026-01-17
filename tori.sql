-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Sep 25, 2023 at 02:07 PM
-- Server version: 10.4.28-MariaDB
-- PHP Version: 8.2.4

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `tori`
--

-- --------------------------------------------------------

--
-- Table structure for table `bogart`
--

CREATE TABLE `bogart` (
  `id` int(11) NOT NULL,
  `queries` varchar(300) NOT NULL,
  `replies` varchar(300) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `bogart`
--

INSERT INTO `bogart` (`id`, `queries`, `replies`) VALUES
(2, 'tangina mo | tanginamo | tenamo | taena mo |\r\ntaina ', 'TANGINA MO REN HAYOP KA GAGO SIRA ULO!!!'),
(3, 'hello ', 'Hi, kamusta?'),
(4, 'hi', 'Hello, kamusta?'),
(5, 'mahal kita | i love you ', 'yuck kadiri mo naman!'),
(6, 'sino ka?', 'Sino ka rin? Bastos ka mag tanong!'),
(7, 'ano pangalan mo?', 'Hindi mo ba nababasa yung nasa taas \"bogart\" ?'),
(8, 'saan ka galing | san ka galing | taga saan ka | taga san ka | tiga saan ka | tiga san ka ', 'To the moon'),
(9, 'kamusta ka | musta ka | kamusta | musta', 'Ayos lang naman, ikaw kamusta ka?'),
(10, 'ikaw kamusta | ikaw musta | ', 'Eto relax lang sa heaven'),
(11, 'ikaw | kaw ', 'ako?'),
(12, 'oo | ou | yes | yup', 'Malay ko HAHAHAHA'),
(13, 'ayos lang | oks lang | ok lang | ayus lang', 'ok.'),
(14, 'sorry na | sowey na | sori na | sorri na | sorry | pasensiya na | sensiya na | pasensiya | sensiya | pasensya | pasensya na ', 'OK.');

-- --------------------------------------------------------

--
-- Table structure for table `friend_request`
--

CREATE TABLE `friend_request` (
  `request_id` int(11) NOT NULL,
  `request_from_id` int(11) NOT NULL,
  `request_to_id` int(11) NOT NULL,
  `request_status` enum('Pending','Confirm','Reject') NOT NULL,
  `request_notification_status` enum('No','Yes') NOT NULL,
  `request_datetime` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

-- --------------------------------------------------------

--
-- Table structure for table `globalchat`
--

CREATE TABLE `globalchat` (
  `id` int(11) NOT NULL,
  `Nickname` varchar(100) NOT NULL,
  `msg` varchar(400) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `messages`
--

CREATE TABLE `messages` (
  `msg_id` int(11) NOT NULL,
  `incoming_msg_id` int(255) NOT NULL,
  `outgoing_msg_id` int(255) NOT NULL,
  `msg` varchar(1000) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `messages`
--

INSERT INTO `messages` (`msg_id`, `incoming_msg_id`, `outgoing_msg_id`, `msg`) VALUES
(41, 1231953766, 1056817544, '👍'),
(42, 1231953766, 1056817544, '1695524354pngtree-robot-white-cute-robot-blue-light-background-image_2199825.jpg'),
(43, 1056817544, 1460840848, 'hi'),
(44, 1056817544, 1460840848, '1695557826pngtree-robot-white-cute-robot-blue-light-background-image_2199825.jpg');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `user_id` int(11) NOT NULL,
  `unique_id` int(200) NOT NULL,
  `fname` varchar(255) NOT NULL,
  `lname` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `password` varchar(255) NOT NULL,
  `img` varchar(400) NOT NULL,
  `status` varchar(255) NOT NULL,
  `otp` int(50) NOT NULL,
  `verification_status` varchar(50) NOT NULL,
  `Role` varchar(50) NOT NULL,
  `Nickname` varchar(50) NOT NULL,
  `reset_token_hash` varchar(64) DEFAULT NULL,
  `reset_token_expires_at` datetime DEFAULT NULL,
  `bio` varchar(50) DEFAULT NULL,
  `follower_number` int(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`user_id`, `unique_id`, `fname`, `lname`, `email`, `password`, `img`, `status`, `otp`, `verification_status`, `Role`, `Nickname`, `reset_token_hash`, `reset_token_expires_at`, `bio`, `follower_number`) VALUES
(1, 1056817544, 'RA', 'villaflor', 'my.collection.collection.12@gmail.com', '202cb962ac59075b964b07152d234b70', '1695398473373583003_1628377867570997_714129238115551079_n.jpg', 'Active now', 0, 'Verified', 'user', 'ar', NULL, NULL, 'hi', NULL),
(2, 1231953766, 'Zy', 'bondoc', 'rodadrianvillaflor1@gmail.com', '76d80224611fc919a5d54f0ff9fba446', '1695432120pngtree-robot-white-cute-robot-blue-light-background-image_2199825.jpg', 'Active now', 0, 'Verified', 'user', 'nhiero', NULL, NULL, 'hi', NULL),
(3, 789938764, 'jp', 'gatoc', 'jp@gmail.com', '202cb962ac59075b964b07152d234b70', 'defaultDP.jpg', 'Offline now', 0, 'Verified', 'user', 'jp', NULL, NULL, NULL, NULL),
(4, 1477418134, 'zk', 'bose', 'zk@gmail.com', '202cb962ac59075b964b07152d234b70', 'defaultDP.jpg', 'Offline now', 0, 'Verified', 'user', 'zikee', NULL, NULL, NULL, NULL),
(5, 954469137, 'rejie', 'maximo', 'rejie@gmail.com', '202cb962ac59075b964b07152d234b70', 'defaultDP.jpg', 'Offline now', 0, 'Verified', 'user', 'rejiee', NULL, NULL, NULL, NULL),
(6, 1460840848, 'abraham', 'imperio', 'abraham@gmail.com', '202cb962ac59075b964b07152d234b70', 'defaultDP.jpg', 'Active now', 0, 'Verified', 'user', 'abraham', NULL, NULL, NULL, NULL);

--
-- Indexes for dumped tables
--

--
-- Indexes for table `bogart`
--
ALTER TABLE `bogart`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `friend_request`
--
ALTER TABLE `friend_request`
  ADD PRIMARY KEY (`request_id`);

--
-- Indexes for table `globalchat`
--
ALTER TABLE `globalchat`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `messages`
--
ALTER TABLE `messages`
  ADD PRIMARY KEY (`msg_id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`user_id`),
  ADD UNIQUE KEY `reset_token_hash` (`reset_token_hash`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `bogart`
--
ALTER TABLE `bogart`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=15;

--
-- AUTO_INCREMENT for table `friend_request`
--
ALTER TABLE `friend_request`
  MODIFY `request_id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `globalchat`
--
ALTER TABLE `globalchat`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=175;

--
-- AUTO_INCREMENT for table `messages`
--
ALTER TABLE `messages`
  MODIFY `msg_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=45;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `user_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=180;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
