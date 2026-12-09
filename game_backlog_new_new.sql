-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Sep 05, 2026 at 10:24 AM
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
-- Database: `game_backlog`
--

-- --------------------------------------------------------

--
-- Table structure for table `achievements`
--

CREATE TABLE `achievements` (
  `achievement_id` int(11) NOT NULL,
  `game_id` int(11) NOT NULL,
  `achievement_name` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `achievements`
--

INSERT INTO `achievements` (`achievement_id`, `game_id`, `achievement_name`) VALUES
(1, 1, 'Elden Ring Master'),
(8, 3, 'Defeat Chronos'),
(9, 5, 'Save Everyone');

-- --------------------------------------------------------

--
-- Table structure for table `activity_log`
--

CREATE TABLE `activity_log` (
  `log_id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `activity_type` varchar(50) NOT NULL,
  `description` text NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `activity_log`
--

INSERT INTO `activity_log` (`log_id`, `user_id`, `activity_type`, `description`, `created_at`) VALUES
(1, 2, 'status_update', 'Marked <strong>Batman Arkham Knight</strong> as <em>Completed</em>.', '2026-09-02 14:05:42'),
(2, 1, 'review_delete', 'Admin deleted review for <strong>Grand Theft Auto VI</strong>.', '2026-09-02 15:32:39'),
(3, 2, 'view_leaderboard', 'Viewed the top gamers leaderboard.', '2026-09-02 15:51:33'),
(4, 2, 'view_leaderboard', 'Viewed the top gamers leaderboard.', '2026-09-02 16:03:40'),
(5, 2, 'view_leaderboard', 'Viewed the top gamers leaderboard.', '2026-09-02 18:26:00'),
(6, 2, 'view_home', 'Visited the home dashboard.', '2026-09-02 18:33:06'),
(7, 2, 'view_backlog', 'Viewed their game backlog grid.', '2026-09-02 18:33:10'),
(8, 2, 'view_reviews', 'Viewed community reviews and the review submission form.', '2026-09-02 18:33:20'),
(9, 2, 'view_reviews', 'Viewed community reviews and the review submission form.', '2026-09-02 18:33:24'),
(10, 2, 'review', 'Reviewed <strong>Batman Arkham Knight</strong> with rating 6/5.', '2026-09-02 18:33:34'),
(11, 2, 'view_reviews', 'Viewed community reviews and the review submission form.', '2026-09-02 18:33:34'),
(12, 2, 'view_reviews', 'Viewed community reviews and the review submission form.', '2026-09-02 18:34:07'),
(13, 2, 'view_submit_feedback', 'Viewed feedback submission form.', '2026-09-02 18:34:08'),
(14, 2, 'view_home', 'Visited the home dashboard.', '2026-09-02 18:34:09'),
(15, 2, 'view_leaderboard', 'Viewed the top gamers leaderboard.', '2026-09-02 18:34:13'),
(16, 2, 'view_achievements', 'Viewed unlocked trophies and achievements.', '2026-09-02 18:34:14'),
(17, 2, 'view_home', 'Visited the home dashboard.', '2026-09-02 18:38:06'),
(18, 2, 'view_backlog', 'Viewed their game backlog grid.', '2026-09-02 18:38:12'),
(19, 2, 'view_backlog', 'Viewed their game backlog grid.', '2026-09-02 18:38:23'),
(20, 2, 'view_home', 'Visited the home dashboard.', '2026-09-02 18:42:12'),
(21, 2, 'view_backlog', 'Viewed their game backlog grid.', '2026-09-02 18:42:14'),
(22, 2, 'view_home', 'Visited the home dashboard.', '2026-09-02 18:42:18'),
(23, 2, 'view_reviews', 'Viewed community reviews and the review submission form.', '2026-09-02 18:42:20'),
(24, 2, 'view_submit_feedback', 'Viewed feedback submission form.', '2026-09-02 18:42:22'),
(25, 2, 'view_home', 'Visited the home dashboard.', '2026-09-02 18:42:23'),
(26, 2, 'view_leaderboard', 'Viewed the top gamers leaderboard.', '2026-09-02 18:42:24'),
(27, 2, 'view_achievements', 'Viewed unlocked trophies and achievements.', '2026-09-02 18:42:27'),
(28, 2, 'view_profile', 'Viewed profile dashboard.', '2026-09-02 18:42:29'),
(29, 2, 'view_submit_feedback', 'Viewed feedback submission form.', '2026-09-02 18:42:35'),
(30, 2, 'view_home', 'Visited the home dashboard.', '2026-09-02 18:42:36'),
(31, 2, 'view_backlog', 'Viewed their game backlog grid.', '2026-09-02 18:42:48'),
(32, 2, 'view_reviews', 'Viewed community reviews and the review submission form.', '2026-09-02 18:42:49'),
(33, 2, 'view_submit_feedback', 'Viewed feedback submission form.', '2026-09-02 18:42:58'),
(34, 2, 'view_home', 'Visited the home dashboard.', '2026-09-02 18:42:59'),
(35, 2, 'view_achievements', 'Viewed unlocked trophies and achievements.', '2026-09-02 18:43:01'),
(36, 2, 'view_reviews', 'Viewed community reviews and the review submission form.', '2026-09-02 18:43:02'),
(37, 2, 'view_backlog', 'Viewed their game backlog grid.', '2026-09-02 18:43:10'),
(38, 2, 'view_add_to_backlog', 'Viewed the form to add a game to their backlog.', '2026-09-02 18:43:17'),
(39, 2, 'view_home', 'Visited the home dashboard.', '2026-09-02 18:43:54'),
(40, 2, 'view_backlog', 'Viewed their game backlog grid.', '2026-09-02 18:47:19'),
(41, 2, 'view_add_to_backlog', 'Viewed the form to add a game to their backlog.', '2026-09-02 18:47:21'),
(42, 2, 'view_home', 'Visited the home dashboard.', '2026-09-02 18:47:23'),
(43, 2, 'view_reviews', 'Viewed community reviews and the review submission form.', '2026-09-02 18:47:25'),
(44, 2, 'view_submit_feedback', 'Viewed feedback submission form.', '2026-09-02 18:47:27'),
(45, 2, 'view_home', 'Visited the home dashboard.', '2026-09-02 18:47:28'),
(46, 2, 'view_leaderboard', 'Viewed the top gamers leaderboard.', '2026-09-02 18:47:29'),
(47, 2, 'view_achievements', 'Viewed unlocked trophies and achievements.', '2026-09-02 18:47:29'),
(48, 2, 'view_profile', 'Viewed profile dashboard.', '2026-09-02 18:47:30'),
(49, 2, 'view_home', 'Visited the home dashboard.', '2026-09-05 07:52:26'),
(50, 2, 'view_backlog', 'Viewed their game backlog grid.', '2026-09-05 07:52:34'),
(51, 2, 'view_reviews', 'Viewed community reviews and the review submission form.', '2026-09-05 07:52:36'),
(52, 2, 'view_submit_feedback', 'Viewed feedback submission form.', '2026-09-05 07:52:37'),
(53, 2, 'view_home', 'Visited the home dashboard.', '2026-09-05 07:52:38'),
(54, 2, 'view_leaderboard', 'Viewed the top gamers leaderboard.', '2026-09-05 07:52:39'),
(55, 2, 'view_submit_feedback', 'Viewed feedback submission form.', '2026-09-05 07:52:42'),
(56, 2, 'view_submit_feedback', 'Viewed feedback submission form.', '2026-09-05 07:53:26'),
(57, 2, 'submit_feedback', 'Submitted Feature Request feedback: Want a new feature but dont know what', '2026-09-05 07:53:26'),
(58, 2, 'view_home', 'Visited the home dashboard.', '2026-09-05 07:53:27'),
(59, 1, 'view_home', 'Visited the home dashboard.', '2026-09-05 07:53:39'),
(60, 1, 'view_home', 'Visited the home dashboard.', '2026-09-05 07:54:44'),
(61, 1, 'view_reviews', 'Viewed community reviews and the review submission form.', '2026-09-05 07:56:45'),
(62, 1, 'view_submit_feedback', 'Viewed feedback submission form.', '2026-09-05 07:56:45'),
(63, 1, 'view_home', 'Visited the home dashboard.', '2026-09-05 07:56:46'),
(64, 1, 'view_submit_feedback', 'Viewed feedback submission form.', '2026-09-05 08:00:22'),
(65, 1, 'view_home', 'Visited the home dashboard.', '2026-09-05 08:00:23'),
(66, 1, 'game_add', 'Added new game 🎮 <strong>The Blood of Dawnwalker</strong> to the database.', '2026-09-05 08:04:22'),
(67, 1, 'view_home', 'Visited the home dashboard.', '2026-09-05 08:04:22'),
(68, 1, 'view_backlog', 'Viewed their game backlog grid.', '2026-09-05 08:04:26'),
(69, 1, 'view_reviews', 'Viewed community reviews and the review submission form.', '2026-09-05 08:04:28'),
(70, 1, 'view_reviews', 'Viewed community reviews and the review submission form.', '2026-09-05 08:04:30'),
(71, 1, 'review', 'Reviewed <strong>Spiderman</strong> with rating 10/10.', '2026-09-05 08:04:41'),
(72, 1, 'view_reviews', 'Viewed community reviews and the review submission form.', '2026-09-05 08:04:41'),
(73, 1, 'view_home', 'Visited the home dashboard.', '2026-09-05 08:05:29'),
(74, 1, 'game_add', 'Added new game 🎮 <strong>Resident Evil Requiem</strong> to the database.', '2026-09-05 08:06:49'),
(75, 1, 'view_home', 'Visited the home dashboard.', '2026-09-05 08:06:49'),
(76, 1, 'game_add', 'Added new game 🎮 <strong>Slay the Spire</strong> to the database.', '2026-09-05 08:07:15'),
(77, 1, 'view_home', 'Visited the home dashboard.', '2026-09-05 08:07:15'),
(78, 1, 'game_add', 'Added new game 🎮 <strong>Dispatch</strong> to the database.', '2026-09-05 08:08:40'),
(79, 1, 'view_home', 'Visited the home dashboard.', '2026-09-05 08:08:40'),
(80, 1, 'view_home', 'Visited the home dashboard.', '2026-09-05 08:16:34'),
(81, 1, 'view_home', 'Visited the home dashboard.', '2026-09-05 08:16:34'),
(82, 1, 'view_home', 'Visited the home dashboard.', '2026-09-05 08:16:41'),
(83, 1, 'view_backlog', 'Viewed their game backlog grid.', '2026-09-05 08:16:41'),
(84, 1, 'view_home', 'Visited the home dashboard.', '2026-09-05 08:16:42'),
(85, 1, 'view_home', 'Visited the home dashboard.', '2026-09-05 08:16:44'),
(86, 1, 'view_home', 'Visited the home dashboard.', '2026-09-05 08:16:45'),
(87, 1, 'view_backlog', 'Viewed their game backlog grid.', '2026-09-05 08:16:49'),
(88, 1, 'view_home', 'Visited the home dashboard.', '2026-09-05 08:16:51'),
(89, 1, 'view_home', 'Visited the home dashboard.', '2026-09-05 08:19:00'),
(90, 1, 'view_backlog', 'Viewed their game backlog grid.', '2026-09-05 08:19:09'),
(91, 1, 'view_reviews', 'Viewed community reviews and the review submission form.', '2026-09-05 08:19:10'),
(92, 1, 'view_submit_feedback', 'Viewed feedback submission form.', '2026-09-05 08:19:16'),
(93, 1, 'view_home', 'Visited the home dashboard.', '2026-09-05 08:19:18'),
(94, 1, 'view_leaderboard', 'Viewed the top gamers leaderboard.', '2026-09-05 08:19:20'),
(95, 1, 'view_profile', 'Viewed profile dashboard.', '2026-09-05 08:19:24'),
(96, 2, 'view_home', 'Visited the home dashboard.', '2026-09-05 08:19:36'),
(97, 2, 'view_backlog', 'Viewed their game backlog grid.', '2026-09-05 08:19:47'),
(98, 2, 'view_reviews', 'Viewed community reviews and the review submission form.', '2026-09-05 08:19:50'),
(99, 2, 'view_reviews', 'Viewed community reviews and the review submission form.', '2026-09-05 08:19:52'),
(100, 2, 'view_submit_feedback', 'Viewed feedback submission form.', '2026-09-05 08:19:58'),
(101, 2, 'view_home', 'Visited the home dashboard.', '2026-09-05 08:19:59'),
(102, 2, 'view_leaderboard', 'Viewed the top gamers leaderboard.', '2026-09-05 08:20:00'),
(103, 2, 'view_profile', 'Viewed profile dashboard.', '2026-09-05 08:20:00');

-- --------------------------------------------------------

--
-- Table structure for table `collections`
--

CREATE TABLE `collections` (
  `collection_id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `collection_name` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `collections`
--

INSERT INTO `collections` (`collection_id`, `user_id`, `collection_name`) VALUES
(2, 2, 'My favourites');

-- --------------------------------------------------------

--
-- Table structure for table `collection_games`
--

CREATE TABLE `collection_games` (
  `collection_id` int(11) NOT NULL,
  `game_id` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `collection_games`
--

INSERT INTO `collection_games` (`collection_id`, `game_id`) VALUES
(2, 1),
(2, 3),
(2, 4),
(2, 5);

-- --------------------------------------------------------

--
-- Table structure for table `feedback`
--

CREATE TABLE `feedback` (
  `feedback_id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `category` varchar(50) NOT NULL,
  `subject` varchar(255) NOT NULL,
  `message` text NOT NULL,
  `status` enum('Pending','Reviewed','Resolved') DEFAULT 'Pending',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `feedback`
--

INSERT INTO `feedback` (`feedback_id`, `user_id`, `category`, `subject`, `message`, `status`, `created_at`) VALUES
(1, 2, 'Feature Request', 'Want a new feature but dont know what', 'Okay so we definitely need one more newer feature but I dont know what.', 'Pending', '2026-09-05 07:53:26');

-- --------------------------------------------------------

--
-- Table structure for table `games`
--

CREATE TABLE `games` (
  `game_id` int(11) NOT NULL,
  `title` varchar(150) NOT NULL,
  `release_date` date NOT NULL,
  `release_status` enum('Upcoming','Recently Released','Released') DEFAULT 'Released',
  `cover_url` varchar(500) DEFAULT 'https://via.placeholder.com/300x400/161c24/00e676?text=No+Cover'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `games`
--

INSERT INTO `games` (`game_id`, `title`, `release_date`, `release_status`, `cover_url`) VALUES
(1, 'Elden Ring', '2022-02-25', 'Released', 'img/covers/elden_ring.jpg'),
(2, 'Grand Theft Auto VI', '2025-11-18', 'Upcoming', 'img/covers/gta6.jpg'),
(3, 'Hades II', '2024-05-06', 'Recently Released', 'img/covers/hades2.jpg'),
(4, 'Spiderman', '2018-09-07', 'Released', 'img/covers/spiderman.jpg'),
(5, 'Persona 5', '2017-04-04', 'Released', 'img/covers/persona5.jpg'),
(6, 'Batman Arkham Knight', '2015-06-23', 'Released', 'img/covers/batman.jpg'),
(7, 'The Blood of Dawnwalker', '2026-09-04', 'Released', 'img/covers/blood.jpg'),
(8, 'Resident Evil Requiem', '2026-02-27', 'Released', 'img/covers/Resident.jpg'),
(9, 'Slay the Spire', '2026-03-05', 'Released', 'img/covers/Slay.jpg'),
(10, 'Dispatch', '2025-10-22', 'Released', 'img/covers/Dispatch.jpg');

-- --------------------------------------------------------

--
-- Table structure for table `game_genre`
--

CREATE TABLE `game_genre` (
  `game_id` int(11) NOT NULL,
  `genre_id` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `game_genre`
--

INSERT INTO `game_genre` (`game_id`, `genre_id`) VALUES
(4, 3),
(5, 1),
(6, 3),
(7, 1),
(8, 2),
(9, 5),
(10, 3);

-- --------------------------------------------------------

--
-- Table structure for table `game_platform`
--

CREATE TABLE `game_platform` (
  `game_id` int(11) NOT NULL,
  `platform_id` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `game_platform`
--

INSERT INTO `game_platform` (`game_id`, `platform_id`) VALUES
(1, 3),
(2, 1),
(3, 3),
(4, 1),
(5, 1),
(6, 3),
(7, 3),
(8, 1),
(9, 2),
(10, 2);

-- --------------------------------------------------------

--
-- Table structure for table `genre`
--

CREATE TABLE `genre` (
  `genre_id` int(11) NOT NULL,
  `genre_name` varchar(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `genre`
--

INSERT INTO `genre` (`genre_id`, `genre_name`) VALUES
(1, 'RPG'),
(2, 'Action'),
(3, 'Adventure'),
(4, 'Shooter'),
(5, 'Strategy'),
(6, 'Sports'),
(7, 'Puzzle');

-- --------------------------------------------------------

--
-- Table structure for table `platform`
--

CREATE TABLE `platform` (
  `platform_id` int(11) NOT NULL,
  `platform_name` enum('Playstation','Xbox','PC','Nintendo') NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `platform`
--

INSERT INTO `platform` (`platform_id`, `platform_name`) VALUES
(1, 'Playstation'),
(2, 'Xbox'),
(3, 'PC'),
(4, 'Nintendo');

-- --------------------------------------------------------

--
-- Table structure for table `reviews`
--

CREATE TABLE `reviews` (
  `review_id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `game_id` int(11) NOT NULL,
  `score` int(11) NOT NULL,
  `review_text` text NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `reviews`
--

INSERT INTO `reviews` (`review_id`, `user_id`, `game_id`, `score`, `review_text`) VALUES
(1, 2, 1, 9, 'Its a great game'),
(2, 2, 4, 5, 'It was alright'),
(3, 2, 5, 9, 'Stole my heart'),
(5, 2, 6, 6, 'Okayish'),
(6, 1, 4, 10, 'I loved it');

-- --------------------------------------------------------

--
-- Table structure for table `user`
--

CREATE TABLE `user` (
  `user_id` int(11) NOT NULL,
  `username` varchar(50) NOT NULL,
  `email` varchar(100) NOT NULL,
  `password` varchar(255) NOT NULL,
  `role` enum('admin','general') DEFAULT 'general',
  `avatar_url` varchar(255) DEFAULT 'img/default_avatar.png',
  `bio` varchar(255) DEFAULT 'Gamer, backlog conqueror.',
  `joined_date` date DEFAULT curdate()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `user`
--

INSERT INTO `user` (`user_id`, `username`, `email`, `password`, `role`, `avatar_url`, `bio`, `joined_date`) VALUES
(1, 'admin', 'admin@example.com', 'admin123', 'admin', 'img/default_avatar.png', 'Gamer, backlog conqueror.', '2026-09-01'),
(2, 'renqtc32', 'zarrafbn@gmail.com', '123456789', 'general', 'img/default_avatar.png', 'Gamer, backlog conqueror.', '2026-09-01'),
(3, 'juxtac', 'huxt@gmail.com', '12345', 'general', 'img/default_avatar.png', 'Gamer, backlog conqueror.', '2026-09-01');

-- --------------------------------------------------------

--
-- Table structure for table `user_achievements`
--

CREATE TABLE `user_achievements` (
  `user_id` int(11) NOT NULL,
  `achievement_id` int(11) NOT NULL,
  `unlocked_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `date_earned` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `user_achievements`
--

INSERT INTO `user_achievements` (`user_id`, `achievement_id`, `unlocked_at`, `date_earned`) VALUES
(1, 1, '2026-08-25 10:27:52', '2026-09-01 11:28:48'),
(2, 1, '2026-08-25 12:55:14', '2026-09-01 11:28:48'),
(2, 8, '2026-08-25 13:03:41', '2026-09-01 11:28:48'),
(2, 9, '2026-08-25 15:15:13', '2026-09-01 11:28:48');

-- --------------------------------------------------------

--
-- Table structure for table `user_game_progress`
--

CREATE TABLE `user_game_progress` (
  `user_id` int(11) NOT NULL,
  `game_id` int(11) NOT NULL,
  `status` enum('Completed','Playing','On-Hold','Dropped') DEFAULT 'Playing',
  `ownership_status` enum('Owned','Wishlist') DEFAULT 'Owned',
  `priority` enum('High','Medium','Low') DEFAULT 'Medium',
  `hours_played` int(11) DEFAULT 0,
  `rating` enum('Great','Good','Average','Bad','Unplayable') DEFAULT NULL,
  `star_rating` decimal(2,1) DEFAULT 0.0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `user_game_progress`
--

INSERT INTO `user_game_progress` (`user_id`, `game_id`, `status`, `ownership_status`, `priority`, `hours_played`, `rating`, `star_rating`) VALUES
(1, 4, 'Completed', 'Owned', 'Low', 12, 'Great', 0.0),
(2, 1, 'Playing', 'Owned', 'High', 9, 'Unplayable', 0.0),
(2, 3, 'Completed', 'Owned', 'High', 20, 'Great', 0.0),
(2, 4, 'Completed', 'Owned', 'High', 12, 'Unplayable', 0.0),
(2, 5, 'Completed', 'Owned', 'High', 200, '', 0.0),
(2, 6, 'Completed', 'Owned', 'Low', 62, 'Bad', 0.0);

--
-- Indexes for dumped tables
--

--
-- Indexes for table `achievements`
--
ALTER TABLE `achievements`
  ADD PRIMARY KEY (`achievement_id`),
  ADD KEY `game_id` (`game_id`);

--
-- Indexes for table `activity_log`
--
ALTER TABLE `activity_log`
  ADD PRIMARY KEY (`log_id`),
  ADD KEY `user_id` (`user_id`);

--
-- Indexes for table `collections`
--
ALTER TABLE `collections`
  ADD PRIMARY KEY (`collection_id`),
  ADD KEY `user_id` (`user_id`);

--
-- Indexes for table `collection_games`
--
ALTER TABLE `collection_games`
  ADD PRIMARY KEY (`collection_id`,`game_id`),
  ADD KEY `game_id` (`game_id`);

--
-- Indexes for table `feedback`
--
ALTER TABLE `feedback`
  ADD PRIMARY KEY (`feedback_id`),
  ADD KEY `user_id` (`user_id`);

--
-- Indexes for table `games`
--
ALTER TABLE `games`
  ADD PRIMARY KEY (`game_id`);

--
-- Indexes for table `game_genre`
--
ALTER TABLE `game_genre`
  ADD PRIMARY KEY (`game_id`,`genre_id`),
  ADD KEY `genre_id` (`genre_id`);

--
-- Indexes for table `game_platform`
--
ALTER TABLE `game_platform`
  ADD PRIMARY KEY (`game_id`,`platform_id`),
  ADD KEY `platform_id` (`platform_id`);

--
-- Indexes for table `genre`
--
ALTER TABLE `genre`
  ADD PRIMARY KEY (`genre_id`);

--
-- Indexes for table `platform`
--
ALTER TABLE `platform`
  ADD PRIMARY KEY (`platform_id`);

--
-- Indexes for table `reviews`
--
ALTER TABLE `reviews`
  ADD PRIMARY KEY (`review_id`),
  ADD UNIQUE KEY `user_game_review` (`user_id`,`game_id`),
  ADD KEY `game_id` (`game_id`);

--
-- Indexes for table `user`
--
ALTER TABLE `user`
  ADD PRIMARY KEY (`user_id`),
  ADD UNIQUE KEY `username` (`username`),
  ADD UNIQUE KEY `email` (`email`);

--
-- Indexes for table `user_achievements`
--
ALTER TABLE `user_achievements`
  ADD PRIMARY KEY (`user_id`,`achievement_id`),
  ADD KEY `achievement_id` (`achievement_id`);

--
-- Indexes for table `user_game_progress`
--
ALTER TABLE `user_game_progress`
  ADD PRIMARY KEY (`user_id`,`game_id`),
  ADD KEY `game_id` (`game_id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `achievements`
--
ALTER TABLE `achievements`
  MODIFY `achievement_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT for table `activity_log`
--
ALTER TABLE `activity_log`
  MODIFY `log_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=104;

--
-- AUTO_INCREMENT for table `collections`
--
ALTER TABLE `collections`
  MODIFY `collection_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `feedback`
--
ALTER TABLE `feedback`
  MODIFY `feedback_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `games`
--
ALTER TABLE `games`
  MODIFY `game_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT for table `genre`
--
ALTER TABLE `genre`
  MODIFY `genre_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `platform`
--
ALTER TABLE `platform`
  MODIFY `platform_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `reviews`
--
ALTER TABLE `reviews`
  MODIFY `review_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `user`
--
ALTER TABLE `user`
  MODIFY `user_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `achievements`
--
ALTER TABLE `achievements`
  ADD CONSTRAINT `achievements_ibfk_1` FOREIGN KEY (`game_id`) REFERENCES `games` (`game_id`) ON DELETE CASCADE;

--
-- Constraints for table `activity_log`
--
ALTER TABLE `activity_log`
  ADD CONSTRAINT `activity_log_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `user` (`user_id`) ON DELETE CASCADE;

--
-- Constraints for table `collections`
--
ALTER TABLE `collections`
  ADD CONSTRAINT `collections_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `user` (`user_id`) ON DELETE CASCADE;

--
-- Constraints for table `collection_games`
--
ALTER TABLE `collection_games`
  ADD CONSTRAINT `collection_games_ibfk_1` FOREIGN KEY (`collection_id`) REFERENCES `collections` (`collection_id`) ON DELETE CASCADE,
  ADD CONSTRAINT `collection_games_ibfk_2` FOREIGN KEY (`game_id`) REFERENCES `games` (`game_id`) ON DELETE CASCADE;

--
-- Constraints for table `feedback`
--
ALTER TABLE `feedback`
  ADD CONSTRAINT `feedback_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `user` (`user_id`) ON DELETE CASCADE;

--
-- Constraints for table `game_genre`
--
ALTER TABLE `game_genre`
  ADD CONSTRAINT `game_genre_ibfk_1` FOREIGN KEY (`game_id`) REFERENCES `games` (`game_id`) ON DELETE CASCADE,
  ADD CONSTRAINT `game_genre_ibfk_2` FOREIGN KEY (`genre_id`) REFERENCES `genre` (`genre_id`) ON DELETE CASCADE;

--
-- Constraints for table `game_platform`
--
ALTER TABLE `game_platform`
  ADD CONSTRAINT `game_platform_ibfk_1` FOREIGN KEY (`game_id`) REFERENCES `games` (`game_id`) ON DELETE CASCADE,
  ADD CONSTRAINT `game_platform_ibfk_2` FOREIGN KEY (`platform_id`) REFERENCES `platform` (`platform_id`) ON DELETE CASCADE;

--
-- Constraints for table `reviews`
--
ALTER TABLE `reviews`
  ADD CONSTRAINT `reviews_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `user` (`user_id`) ON DELETE CASCADE,
  ADD CONSTRAINT `reviews_ibfk_2` FOREIGN KEY (`game_id`) REFERENCES `games` (`game_id`) ON DELETE CASCADE;

--
-- Constraints for table `user_achievements`
--
ALTER TABLE `user_achievements`
  ADD CONSTRAINT `user_achievements_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `user` (`user_id`) ON DELETE CASCADE,
  ADD CONSTRAINT `user_achievements_ibfk_2` FOREIGN KEY (`achievement_id`) REFERENCES `achievements` (`achievement_id`) ON DELETE CASCADE;

--
-- Constraints for table `user_game_progress`
--
ALTER TABLE `user_game_progress`
  ADD CONSTRAINT `user_game_progress_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `user` (`user_id`) ON DELETE CASCADE,
  ADD CONSTRAINT `user_game_progress_ibfk_2` FOREIGN KEY (`game_id`) REFERENCES `games` (`game_id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
