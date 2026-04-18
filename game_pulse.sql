-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Apr 18, 2026 at 11:58 PM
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
-- Database: `game_pulse`
--

-- --------------------------------------------------------

--
-- Table structure for table `favorites`
--

CREATE TABLE `favorites` (
  `user_id` int(11) NOT NULL,
  `game_id` int(11) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `favorites`
--

INSERT INTO `favorites` (`user_id`, `game_id`, `created_at`) VALUES
(106, 2, '2026-04-18 15:40:11'),
(106, 6, '2026-04-18 15:40:25');

-- --------------------------------------------------------

--
-- Table structure for table `games`
--

CREATE TABLE `games` (
  `id` int(11) NOT NULL,
  `title` varchar(100) NOT NULL,
  `score` decimal(3,1) NOT NULL,
  `score_color` varchar(20) NOT NULL,
  `stars` decimal(2,1) NOT NULL,
  `desc_text` text NOT NULL,
  `image` varchar(255) NOT NULL,
  `border_color` varchar(20) NOT NULL,
  `director` varchar(100) DEFAULT 'Unknown',
  `publisher` varchar(100) DEFAULT 'Unknown',
  `release_date` date DEFAULT '2023-01-01'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `games`
--

INSERT INTO `games` (`id`, `title`, `score`, `score_color`, `stars`, `desc_text`, `image`, `border_color`, `director`, `publisher`, `release_date`) VALUES
(1, 'Elden Ring', 10.0, 'blue', 5.0, 'Elden Ring is a massive, incredibly rewarding action RPG. FromSoftware has taken the core mechanics of Dark Souls and translated them into an open world that is absolutely brimming with secrets, dangers, and stunning vistas. A true masterpiece of game design.', 'https://upload.wikimedia.org/wikipedia/en/b/b9/Elden_Ring_Box_art.jpg', 'blue', 'Hidetaka Miyazaki', 'Bandai Namco', '2022-02-25'),
(2, 'Baldur\'s Gate 3', 10.0, 'blue', 5.0, 'An absolute landmark achievement in the CRPG genre. Baldur\'s Gate 3 brings the depth of Dungeons & Dragons to life with unparalleled reactivity, a phenomenal cast of characters, and a staggering amount of choice and consequence.', 'https://upload.wikimedia.org/wikipedia/en/1/12/Baldur%27s_Gate_3_cover_art.jpg', 'blue', 'Swen Vincke', 'Larian Studios', '2023-08-03'),
(3, 'God of War Ragnarök', 9.5, 'purple', 5.0, 'A monumental achievement that improves on its predecessor in almost every way. Ragnarök delivers a breathtaking, emotional conclusion to Kratos and Atreus\' Norse saga, backed by best-in-class combat and stunning presentation.', 'https://upload.wikimedia.org/wikipedia/en/e/ee/God_of_War_Ragnar%C3%B6k_cover.jpg', 'purple', 'Eric Williams', 'Sony Interactive Entertainment', '2022-11-09'),
(4, 'Cyberpunk 2077', 9.0, 'pink', 4.5, 'With the Phantom Liberty expansion and standard updates, Cyberpunk 2077 has finally become the incredible, immersive sci-fi RPG it was always meant to be. Night City is one of the most compelling virtual locations ever built.', 'https://upload.wikimedia.org/wikipedia/en/9/9f/Cyberpunk_2077_box_art.jpg', 'pink', 'Gabe Amatangelo', 'CD Projekt', '2020-12-10'),
(5, 'Zelda: Tears of the Kingdom', 10.0, 'orange', 5.0, 'Tears of the Kingdom somehow expands upon the masterpiece that was Breath of the Wild, introducing physics-based building mechanics that fundamentally change how you interact with the world. A triumph of emergent gameplay.', 'https://upload.wikimedia.org/wikipedia/en/f/fb/The_Legend_of_Zelda_Tears_of_the_Kingdom_cover.jpg', 'orange', 'Hidemaro Fujibayashi', 'Nintendo', '2023-05-12'),
(6, 'Ghost of Tsushima', 9.0, 'orange', 4.5, 'Ghost of Tsushima is a breathtaking samurai epic. The island of Tsushima is gorgeous to explore, and the combat is incredibly satisfying and cinematic.', 'https://steamcdn-a.akamaihd.net/steam/apps/2215430/library_600x900_2x.jpg', 'orange', 'Nate Fox', 'Sony Interactive Entertainment', '2020-07-17'),
(7, 'Red Dead Redemption 2', 10.0, 'orange', 5.0, 'Experience the sprawling, epic tale of life in America\'s unforgiving heartland.', 'https://upload.wikimedia.org/wikipedia/en/4/44/Red_Dead_Redemption_II.jpg', 'orange', 'Rob Nelson', 'Rockstar Games', '2018-10-26'),
(8, 'Civilization VI', 8.8, 'blue', 4.5, 'Build an empire to stand the test of time in the latest entry of the legendary turn-based strategy franchise.', 'https://upload.wikimedia.org/wikipedia/en/3/3b/Civilization_VI_cover_art.jpg', 'blue', 'Ed Beach', '2K Games', '2016-10-21'),
(9, 'Age of Empires II: Definitive Edition', 9.0, 'pink', 4.5, 'Celebrate the 20th anniversary of one of the most popular strategy games ever with stunning 4K Ultra HD graphics.', 'https://images.igdb.com/igdb/image/upload/t_cover_big/co1x7d.jpg', 'pink', 'Forgotten Empires', 'Xbox Game Studios', '2019-11-14'),
(10, 'XCOM 2', 9.3, 'purple', 4.5, 'Earth has changed. Aliens rule the planet. Take command of a mobile base and lead a global resistance in this tactical strategy game.', 'https://images.igdb.com/igdb/image/upload/t_cover_big/co1tmn.jpg', 'purple', 'Jake Solomon', '2K Games', '2016-02-05'),
(11, 'The Witcher 3: Wild Hunt', 9.8, 'blue', 5.0, 'Play as Geralt of Rivia, a monster slayer on an epic quest.', 'https://images.igdb.com/igdb/image/upload/t_cover_big/co1wyy.jpg', 'blue', 'Konrad Tomaszkiewicz', 'CD Projekt', '2015-05-19'),
(12, 'Hades', 9.5, 'purple', 5.0, 'Defy the god of the dead as you hack and slash out of the Underworld.', 'https://images.igdb.com/igdb/image/upload/t_cover_big/co39ya.jpg', 'purple', 'Greg Kasavin', 'Supergiant Games', '2020-09-17'),
(13, 'Stardew Valley', 9.0, 'orange', 4.5, 'You\'ve inherited your grandfather\'s old farm plot in Stardew Valley.', 'https://images.igdb.com/igdb/image/upload/t_cover_big/co1x7b.jpg', 'orange', 'Eric Barone', 'ConcernedApe', '2016-02-26'),
(14, 'Final Fantasy VII Remake', 8.9, 'pink', 4.5, 'A spectacular reimagining of one of the most visionary games ever.', 'https://images.igdb.com/igdb/image/upload/t_cover_big/co1qxr.jpg', 'pink', 'Tetsuya Nomura', 'Square Enix', '2020-04-10');

-- --------------------------------------------------------

--
-- Table structure for table `game_genres`
--

CREATE TABLE `game_genres` (
  `game_id` int(11) NOT NULL,
  `genre_id` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `game_genres`
--

INSERT INTO `game_genres` (`game_id`, `genre_id`) VALUES
(1, 1),
(1, 2),
(1, 4),
(1, 5),
(2, 1),
(3, 1),
(3, 2),
(3, 4),
(4, 1),
(4, 2),
(4, 3),
(4, 5),
(5, 2),
(5, 4),
(5, 5),
(6, 2),
(6, 5),
(7, 2),
(7, 4),
(7, 5),
(7, 6),
(8, 6),
(9, 6),
(10, 1),
(10, 5),
(10, 6),
(11, 1),
(11, 2),
(11, 5),
(12, 1),
(12, 2),
(13, 1),
(13, 2),
(14, 1),
(14, 2);

-- --------------------------------------------------------

--
-- Table structure for table `game_platforms`
--

CREATE TABLE `game_platforms` (
  `game_id` int(11) NOT NULL,
  `platform_name` varchar(20) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `game_platforms`
--

INSERT INTO `game_platforms` (`game_id`, `platform_name`) VALUES
(1, 'PC'),
(1, 'PS5'),
(1, 'Xbox'),
(2, 'PC'),
(2, 'PS5'),
(2, 'Xbox'),
(3, 'PS5'),
(4, 'PC'),
(4, 'PS5'),
(4, 'Xbox'),
(5, 'Switch'),
(6, 'PS5'),
(7, 'PC'),
(7, 'PS5'),
(7, 'Switch'),
(7, 'Xbox'),
(8, 'PC'),
(8, 'Switch'),
(8, 'Xbox'),
(9, 'PC'),
(9, 'PS5'),
(9, 'Xbox'),
(10, 'PC'),
(10, 'PS5'),
(10, 'Xbox'),
(11, 'PC'),
(11, 'PS5'),
(11, 'Switch'),
(11, 'Xbox'),
(12, 'PC'),
(12, 'PS5'),
(12, 'Switch'),
(13, 'PC'),
(13, 'PS5'),
(13, 'Switch'),
(14, 'PC'),
(14, 'PS5');

-- --------------------------------------------------------

--
-- Table structure for table `genres`
--

CREATE TABLE `genres` (
  `id` int(11) NOT NULL,
  `name` varchar(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `genres`
--

INSERT INTO `genres` (`id`, `name`) VALUES
(2, 'Action'),
(4, 'Adventure'),
(5, 'Open World'),
(1, 'RPG'),
(3, 'Shooter'),
(6, 'Strategy');

-- --------------------------------------------------------

--
-- Table structure for table `reviews`
--

CREATE TABLE `reviews` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `game_id` int(11) NOT NULL,
  `rating` int(11) NOT NULL CHECK (`rating` >= 1 and `rating` <= 5),
  `comment` text NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `reviews`
--

INSERT INTO `reviews` (`id`, `user_id`, `game_id`, `rating`, `comment`, `created_at`) VALUES
(1, 101, 11, 5, 'The best RPG ever made hands down. Exploring Velen is unmatched.', '2026-04-18 14:52:03'),
(2, 103, 11, 4, 'Great story but the combat takes a bit to get used to.', '2026-04-18 14:52:03'),
(3, 101, 1, 5, 'Masterpiece of open world design, although Melania took me 5 hours.', '2026-04-18 14:52:03'),
(4, 102, 1, 5, 'I don\'t even like RPGs but this game is incredible.', '2026-04-18 14:52:03'),
(5, 103, 7, 5, 'Arthur Morgan is the best protagonist in gaming history.', '2026-04-18 14:52:03'),
(6, 104, 7, 4, 'A bit slow paced at the start but an amazing cinematic experience.', '2026-04-18 14:52:03'),
(7, 104, 8, 5, 'Just one more turn... and suddenly it\'s 4 AM.', '2026-04-18 14:52:03'),
(8, 101, 8, 4, 'Very complex but rewarding. A huge leap from Civ V.', '2026-04-18 14:52:03'),
(9, 102, 12, 5, 'The roguelike loop is perfect, and the art style is stunning.', '2026-04-18 14:52:03'),
(10, 103, 12, 5, 'I loved every single run. Great writing too.', '2026-04-18 14:52:03'),
(11, 102, 4, 4, 'Much better after all the patches and Phantom Liberty is a 10/10.', '2026-04-18 14:52:03'),
(12, 101, 4, 5, 'Night city feels incredibly alive now.', '2026-04-18 14:52:03'),
(13, 101, 2, 5, 'The greatest DnD game ever made.', '2026-04-18 14:52:03'),
(14, 104, 2, 5, 'Incredible amount of player agency.', '2026-04-18 14:52:03'),
(15, 3, 2, 5, 'asdasd', '2026-04-18 14:53:50'),
(16, 3, 12, 5, 'aaaaaa', '2026-04-18 14:54:14'),
(19, 106, 11, 5, 'this game is amazing', '2026-04-18 15:39:59'),
(21, 106, 6, 5, 'amazinggggggg', '2026-04-18 15:40:32'),
(22, 101, 10, 5, 'The best RPG ever made hands down.', '2026-04-18 21:49:46'),
(23, 103, 10, 4, 'Great story but combat takes getting used to.', '2026-04-18 21:49:46'),
(24, 101, 2, 5, 'Masterpiece of open world design.', '2026-04-18 21:49:46'),
(25, 102, 2, 5, 'I don\'t even like RPGs but this is incredible.', '2026-04-18 21:49:46'),
(26, 103, 1, 5, 'Arthur Morgan is the best protagonist.', '2026-04-18 21:49:46'),
(27, 104, 1, 4, 'A bit slow paced at the start.', '2026-04-18 21:49:46'),
(28, 104, 7, 5, 'Just one more turn...', '2026-04-18 21:49:46'),
(29, 101, 7, 4, 'Very complex but rewarding.', '2026-04-18 21:49:46'),
(30, 102, 11, 5, 'The roguelike loop is perfect.', '2026-04-18 21:49:46'),
(31, 103, 11, 5, 'I loved every single run.', '2026-04-18 21:49:46');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `username` varchar(50) NOT NULL,
  `email` varchar(100) NOT NULL,
  `password_hash` varchar(255) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `username`, `email`, `password_hash`, `created_at`) VALUES
(1, 'testuser', 'test@example.com', '$2y$10$Hc7FU.JktqqRF.CjEEuynOCw1Jej7zBGtp93Dq8kQN1H.iZzboCzu', '2026-03-28 23:27:48'),
(2, 'admin', 'admin@gmail.com', '$2y$10$EOV2zQqJEAiixCYuMGS8sOAd9obtj/I.m6WoKN8dHN4C5ENtSZVdG', '2026-03-29 00:32:03'),
(3, 'user', 'user@gmail.com', '$2y$10$Ajpph5AAVzSkpRL95A9GgeO2/gd2DAc/O0wEGIIuYnMDrPjZ63WKu', '2026-04-18 14:46:33'),
(101, 'RPGfan', 'rpg@test.com', 'dummy', '2026-04-18 14:52:03'),
(102, 'ShooterKing', 'shooter@test.com', 'dummy', '2026-04-18 14:52:03'),
(103, 'CasualGamer', 'casual@test.com', 'dummy', '2026-04-18 14:52:03'),
(104, 'StrategyMaster', 'strat@test.com', 'dummy', '2026-04-18 14:52:03'),
(105, 'user1', 'user1@gmail.com', '$2y$10$KrbZrKU8ZydXzYJRBufPtuEwUxLZhP5Bx0.e73.Q4RMX/SXPFiJxK', '2026-04-18 15:32:21'),
(106, 'user2', 'user2@gmail.com', '$2y$10$GQhqHiRwJWcoENGvVACebuxiHbmUtfDi7HythNuPYG6c3qCgtQ7qS', '2026-04-18 15:39:19');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `favorites`
--
ALTER TABLE `favorites`
  ADD PRIMARY KEY (`user_id`,`game_id`),
  ADD KEY `game_id` (`game_id`);

--
-- Indexes for table `games`
--
ALTER TABLE `games`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `game_genres`
--
ALTER TABLE `game_genres`
  ADD PRIMARY KEY (`game_id`,`genre_id`),
  ADD KEY `genre_id` (`genre_id`);

--
-- Indexes for table `game_platforms`
--
ALTER TABLE `game_platforms`
  ADD PRIMARY KEY (`game_id`,`platform_name`);

--
-- Indexes for table `genres`
--
ALTER TABLE `genres`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `name` (`name`);

--
-- Indexes for table `reviews`
--
ALTER TABLE `reviews`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_id` (`user_id`),
  ADD KEY `game_id` (`game_id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `username` (`username`),
  ADD UNIQUE KEY `email` (`email`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `games`
--
ALTER TABLE `games`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=15;

--
-- AUTO_INCREMENT for table `genres`
--
ALTER TABLE `genres`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `reviews`
--
ALTER TABLE `reviews`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=32;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=107;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `favorites`
--
ALTER TABLE `favorites`
  ADD CONSTRAINT `favorites_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `favorites_ibfk_2` FOREIGN KEY (`game_id`) REFERENCES `games` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `game_genres`
--
ALTER TABLE `game_genres`
  ADD CONSTRAINT `game_genres_ibfk_1` FOREIGN KEY (`game_id`) REFERENCES `games` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `game_genres_ibfk_2` FOREIGN KEY (`genre_id`) REFERENCES `genres` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `game_platforms`
--
ALTER TABLE `game_platforms`
  ADD CONSTRAINT `game_platforms_ibfk_1` FOREIGN KEY (`game_id`) REFERENCES `games` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `reviews`
--
ALTER TABLE `reviews`
  ADD CONSTRAINT `reviews_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `reviews_ibfk_2` FOREIGN KEY (`game_id`) REFERENCES `games` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
