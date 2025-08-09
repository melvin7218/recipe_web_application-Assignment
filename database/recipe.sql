-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- 主机： 127.0.0.1
-- 生成日期： 2025-04-18 10:47:02
-- 服务器版本： 10.4.32-MariaDB
-- PHP 版本： 8.2.12

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- 数据库： `recipe`
--

-- --------------------------------------------------------

--
-- 表的结构 `comment`
--

CREATE TABLE `comment` (
  `id` int(11) NOT NULL,
  `post_id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `username` varchar(50) NOT NULL,
  `comment` text NOT NULL,
  `liked` tinyint(1) DEFAULT NULL,
  `rating` float DEFAULT NULL,
  `created_at` datetime NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- 转存表中的数据 `comment`
--

INSERT INTO `comment` (`id`, `post_id`, `user_id`, `username`, `comment`, `liked`, `rating`, `created_at`) VALUES
(20, 8, 21, 'tan', 'hi', 1, 5, '2025-04-14 17:44:55'),
(21, 8, 25, 'onechance', 'hi\r\n', 1, 0, '2025-04-16 00:02:16');

-- --------------------------------------------------------

--
-- 表的结构 `comments`
--

CREATE TABLE `comments` (
  `id` int(11) NOT NULL,
  `recipe_id` int(11) NOT NULL,
  `username` varchar(255) NOT NULL,
  `user_id` int(11) NOT NULL,
  `comment` text NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- 转存表中的数据 `comments`
--

INSERT INTO `comments` (`id`, `recipe_id`, `username`, `user_id`, `comment`, `created_at`) VALUES
(7, 17, 'd', 1, 'sdfs', '2025-04-03 15:04:38'),
(17, 17, 'Ong', 5, 's', '2025-04-04 06:46:11'),
(23, 17, 'd', 1, 'a', '2025-04-12 18:33:36'),
(30, 24, 'onechance', 25, 'q', '2025-04-13 17:09:29'),
(31, 27, 'onechance', 25, 'any', '2025-04-17 09:45:55'),
(32, 27, 'ZhongYew12', 26, 'good taste', '2025-04-17 09:59:39'),
(33, 27, 'DIUNIAMA', 24, 'ss', '2025-04-18 07:55:10');

-- --------------------------------------------------------

--
-- 表的结构 `contest_participants`
--

CREATE TABLE `contest_participants` (
  `participant_id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `recipe_id` int(11) NOT NULL,
  `submission_date` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- 转存表中的数据 `contest_participants`
--

INSERT INTO `contest_participants` (`participant_id`, `user_id`, `recipe_id`, `submission_date`) VALUES
(3, 24, 44, '2025-04-13 15:25:03'),
(5, 24, 27, '2025-04-13 17:49:08'),
(7, 24, 44, '2025-04-13 17:53:11'),
(12, 25, 46, '2025-04-16 09:32:00'),
(13, 25, 46, '2025-04-16 09:32:35'),
(14, 25, 47, '2025-04-16 09:32:56'),
(15, 24, 48, '2025-04-16 12:35:40'),
(19, 26, 51, '2025-04-17 10:01:46'),
(22, 24, 32, '2025-04-18 07:55:17');

-- --------------------------------------------------------

--
-- 表的结构 `follow`
--

CREATE TABLE `follow` (
  `id` int(11) NOT NULL,
  `follow_user` int(11) NOT NULL,
  `username` varchar(50) NOT NULL,
  `user_id` int(11) NOT NULL,
  `created_at` datetime NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- 转存表中的数据 `follow`
--

INSERT INTO `follow` (`id`, `follow_user`, `username`, `user_id`, `created_at`) VALUES
(7, 21, 'tan2', 22, '2025-04-14 17:43:53');

-- --------------------------------------------------------

--
-- 表的结构 `ingredients`
--

CREATE TABLE `ingredients` (
  `ingredient_id` int(11) NOT NULL,
  `recipe_id` int(11) NOT NULL,
  `name` varchar(255) NOT NULL,
  `quantity` decimal(10,2) NOT NULL,
  `unit` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- 转存表中的数据 `ingredients`
--

INSERT INTO `ingredients` (`ingredient_id`, `recipe_id`, `name`, `quantity`, `unit`) VALUES
(109, 17, '11', 11.00, '11'),
(110, 19, '1', 1.00, '1'),
(111, 19, '2', 2.00, '2'),
(112, 21, '1', 2.00, '3'),
(113, 21, '4', 5.00, '5'),
(114, 23, '2e', 0.00, ''),
(115, 24, '2e', 0.00, ''),
(116, 26, 'qweqweqweqw', 0.00, ''),
(118, 28, 'qweqweqweqw', 0.00, ''),
(119, 29, 'qweqweqweqw', 0.00, ''),
(120, 30, 'qweqweqweqw', 0.00, ''),
(121, 31, 'qweqweqweqw', 0.00, ''),
(122, 32, '12', 0.00, ''),
(123, 33, '12', 0.00, ''),
(124, 34, '12', 0.00, ''),
(125, 35, '12', 0.00, ''),
(126, 36, '12', 0.00, ''),
(127, 37, '12', 0.00, ''),
(128, 38, '12', 0.00, ''),
(129, 39, '12', 0.00, ''),
(130, 40, '12', 0.00, ''),
(131, 41, '12', 0.00, ''),
(132, 42, '12', 0.00, ''),
(133, 43, '12', 0.00, ''),
(135, 45, '12', 0.00, ''),
(136, 46, 'qewq', 1.00, 'cc'),
(153, 44, '12', 0.00, 'cm'),
(154, 44, 'wqeq', 12.00, 'a'),
(159, 27, 'qweqweqweqw', 0.00, ''),
(160, 27, 'test', 0.00, ''),
(161, 48, 'qq', 0.00, ''),
(162, 49, 'wq', 1.00, '1'),
(163, 47, 'carrot', 1.00, '2'),
(166, 51, 'qwe', 1.00, 'qw'),
(167, 50, 'qweq', 1.00, '1');

-- --------------------------------------------------------

--
-- 表的结构 `logs`
--

CREATE TABLE `logs` (
  `id` int(11) NOT NULL,
  `user_id` int(11) DEFAULT NULL,
  `action` varchar(255) DEFAULT NULL,
  `timestamp` datetime DEFAULT current_timestamp(),
  `details` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- 转存表中的数据 `logs`
--

INSERT INTO `logs` (`id`, `user_id`, `action`, `timestamp`, `details`) VALUES
(448, 1, 'Login', '2025-04-15 23:50:38', 'User logged in from IP: ::1'),
(449, 25, 'Login', '2025-04-16 00:01:19', 'User logged in from IP: ::1'),
(450, 25, 'Vote', '2025-04-16 00:12:25', 'User voted for recipe ID: 27'),
(451, 25, 'Vote', '2025-04-16 00:12:50', 'User voted for recipe ID: 24'),
(452, 25, 'Vote', '2025-04-16 00:16:20', 'User voted for recipe ID: 24'),
(453, 25, 'Vote', '2025-04-16 00:18:11', 'User voted for recipe ID: 24'),
(454, 25, 'Vote', '2025-04-16 00:18:17', 'User voted for recipe ID: 24'),
(455, 25, 'Vote', '2025-04-16 00:19:30', 'User voted for recipe ID: 24'),
(456, 25, 'Vote', '2025-04-16 00:22:40', 'User voted for recipe ID: 24'),
(457, 25, 'Unvote', '2025-04-16 00:22:41', 'User unvoted for recipe ID: 24'),
(458, 25, 'Vote', '2025-04-16 00:22:42', 'User voted for recipe ID: 24'),
(459, 25, 'Unvote', '2025-04-16 00:22:42', 'User unvoted for recipe ID: 24'),
(460, 25, 'Vote', '2025-04-16 00:22:43', 'User voted for recipe ID: 24'),
(461, 25, 'Unvote', '2025-04-16 00:22:43', 'User unvoted for recipe ID: 24'),
(462, 25, 'Vote', '2025-04-16 00:22:43', 'User voted for recipe ID: 24'),
(463, 25, 'Unvote', '2025-04-16 00:22:44', 'User unvoted for recipe ID: 24'),
(464, 24, 'Login', '2025-04-16 09:45:22', 'User logged in from IP: ::1'),
(465, 21, 'Login', '2025-04-16 09:45:55', 'User logged in from IP: ::1'),
(466, 1, 'Login', '2025-04-16 13:19:55', 'User logged in from IP: ::1'),
(467, 1, 'Login', '2025-04-16 13:38:34', 'User logged in from IP: ::1'),
(468, 1, 'Login', '2025-04-16 13:51:11', 'User logged in from IP: ::1'),
(469, 1, 'Login', '2025-04-16 14:07:19', 'User logged in from IP: ::1'),
(470, 1, 'Login', '2025-04-16 16:55:21', 'User logged in from IP: ::1'),
(471, 24, 'Login', '2025-04-16 17:20:14', 'User logged in from IP: ::1'),
(472, 25, 'Login', '2025-04-16 17:31:41', 'User logged in from IP: ::1'),
(473, 25, 'Vote', '2025-04-16 17:36:56', 'User voted for recipe ID: 24'),
(474, 25, 'Unvote', '2025-04-16 17:36:57', 'User unvoted for recipe ID: 24'),
(475, 24, 'Login', '2025-04-16 17:39:29', 'User logged in from IP: ::1'),
(476, 25, 'Login', '2025-04-16 18:03:15', 'User logged in from IP: ::1'),
(477, 25, 'Vote', '2025-04-16 18:03:20', 'User voted for recipe ID: 24'),
(478, 25, 'Unvote', '2025-04-16 18:03:25', 'User unvoted for recipe ID: 24'),
(479, 25, 'Vote', '2025-04-16 18:04:02', 'User voted for recipe ID: 24'),
(480, 25, 'Unvote', '2025-04-16 18:04:11', 'User unvoted for recipe ID: 24'),
(481, 25, 'Vote', '2025-04-16 18:27:12', 'User voted for recipe ID: 24'),
(482, 5, 'Login', '2025-04-16 18:28:18', 'User logged in from IP: ::1'),
(483, 5, 'Vote', '2025-04-16 18:28:31', 'User voted for recipe ID: 24'),
(484, 5, 'Unvote', '2025-04-16 18:30:44', 'User unvoted for recipe ID: 24'),
(485, 5, 'Vote', '2025-04-16 18:30:48', 'User voted for recipe ID: 24'),
(486, 12, 'Login', '2025-04-16 18:32:06', 'User logged in from IP: ::1'),
(487, 12, 'Vote', '2025-04-16 18:32:11', 'User voted for recipe ID: 27'),
(488, 3, 'Login', '2025-04-16 18:32:43', 'User logged in from IP: ::1'),
(489, 3, 'Vote', '2025-04-16 18:32:49', 'User voted for recipe ID: 45'),
(490, 24, 'Login', '2025-04-16 19:05:45', 'User logged in from IP: ::1'),
(491, 24, 'Login', '2025-04-16 19:13:44', 'User logged in from IP: ::1'),
(492, 24, 'Login', '2025-04-16 20:32:59', 'User logged in from IP: ::1'),
(493, 25, 'Login', '2025-04-16 21:09:55', 'User logged in from IP: ::1'),
(494, 26, 'Account Registered', '2025-04-16 21:32:12', 'User registered an account.'),
(495, 26, 'Login', '2025-04-16 21:32:23', 'User logged in from IP: ::1'),
(496, 26, 'Vote', '2025-04-16 21:33:00', 'User voted for recipe ID: 27'),
(497, 26, 'Unvote', '2025-04-16 21:33:02', 'User unvoted for recipe ID: 27'),
(498, 26, 'Login', '2025-04-16 21:39:23', 'User logged in from IP: ::1'),
(499, 26, 'Login', '2025-04-16 21:50:30', 'User logged in from IP: ::1'),
(500, 25, 'Login', '2025-04-17 17:39:26', 'User logged in from IP: ::1'),
(501, 25, 'Comment Submission', '2025-04-17 17:45:55', 'Commented on recipe ID: 27'),
(502, 26, 'Login', '2025-04-17 17:47:42', 'User logged in from IP: ::1'),
(503, 26, 'Login', '2025-04-17 17:58:35', 'User logged in from IP: ::1'),
(504, 26, 'Comment Submission', '2025-04-17 17:59:39', 'Commented on recipe ID: 27'),
(505, 26, 'Vote', '2025-04-17 17:59:54', 'User voted for recipe ID: 27'),
(506, 26, 'Unvote', '2025-04-17 17:59:59', 'User unvoted for recipe ID: 27'),
(507, 26, 'Vote', '2025-04-17 18:00:35', 'User voted for recipe ID: 27'),
(508, 26, 'Unvote', '2025-04-17 18:00:37', 'User unvoted for recipe ID: 27'),
(509, 26, 'Vote', '2025-04-17 18:00:38', 'User voted for recipe ID: 27'),
(510, 24, 'Login', '2025-04-18 15:54:23', 'User logged in from IP: ::1'),
(511, 24, 'Comment Submission', '2025-04-18 15:55:10', 'Commented on recipe ID: 27'),
(512, 24, 'Vote', '2025-04-18 15:55:12', 'User voted for recipe ID: 27');

-- --------------------------------------------------------

--
-- 表的结构 `meal_plans`
--

CREATE TABLE `meal_plans` (
  `plan_id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `week_start_date` date NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- 转存表中的数据 `meal_plans`
--

INSERT INTO `meal_plans` (`plan_id`, `user_id`, `week_start_date`, `created_at`) VALUES
(1, 21, '2025-04-07', '2025-04-11 09:59:57'),
(2, 21, '2025-04-14', '2025-04-11 10:00:05'),
(6, 21, '1969-12-29', '2025-04-11 14:41:01'),
(7, 24, '2025-04-07', '2025-04-13 15:34:48'),
(8, 22, '2025-04-07', '2025-04-13 18:42:26'),
(9, 25, '2025-04-14', '2025-04-15 16:03:41'),
(10, 25, '1969-12-29', '2025-04-15 16:11:16'),
(11, 24, '2025-04-14', '2025-04-16 01:45:26'),
(12, 21, '2025-04-21', '2025-04-16 01:46:50'),
(15, 1, '2025-04-07', '2025-04-16 05:22:16'),
(19, 1, '2025-04-14', '2025-04-16 05:42:07'),
(20, 1, '2025-04-21', '2025-04-16 05:51:16'),
(21, 1, '2025-05-05', '2025-04-16 06:00:07'),
(23, 1, '2025-05-12', '2025-04-16 06:11:15'),
(24, 1, '2025-04-28', '2025-04-16 06:13:34'),
(25, 26, '2025-04-14', '2025-04-16 13:50:41');

-- --------------------------------------------------------

--
-- 表的结构 `meal_plan_recipes`
--

CREATE TABLE `meal_plan_recipes` (
  `id` int(11) NOT NULL,
  `plan_id` int(11) NOT NULL,
  `day_of_week` tinyint(1) NOT NULL COMMENT '0=Sunday, 1=Monday, etc.',
  `recipe_id` int(11) NOT NULL,
  `meal_type` varchar(50) NOT NULL COMMENT 'breakfast, lunch, dinner'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- 转存表中的数据 `meal_plan_recipes`
--

INSERT INTO `meal_plan_recipes` (`id`, `plan_id`, `day_of_week`, `recipe_id`, `meal_type`) VALUES
(25, 1, 0, 19, 'lunch'),
(26, 1, 0, 19, 'dinner'),
(43, 12, 0, 17, 'breakfast'),
(44, 12, 1, 19, 'breakfast'),
(46, 12, 1, 17, 'dinner'),
(207, 20, 0, 17, 'breakfast'),
(208, 20, 0, 19, 'lunch'),
(209, 20, 0, 17, 'dinner'),
(210, 20, 1, 19, 'breakfast'),
(211, 20, 1, 19, 'lunch'),
(212, 20, 1, 19, 'dinner'),
(213, 20, 2, 19, 'breakfast'),
(214, 20, 2, 19, 'lunch'),
(215, 20, 2, 17, 'dinner'),
(216, 20, 3, 17, 'breakfast'),
(217, 20, 3, 19, 'lunch'),
(218, 20, 3, 19, 'dinner'),
(219, 20, 4, 19, 'breakfast'),
(220, 20, 4, 17, 'lunch'),
(221, 20, 4, 19, 'dinner'),
(222, 20, 5, 19, 'breakfast'),
(223, 20, 5, 19, 'lunch'),
(224, 20, 5, 19, 'dinner'),
(225, 20, 6, 17, 'breakfast'),
(226, 20, 6, 17, 'lunch'),
(227, 20, 6, 19, 'dinner'),
(470, 19, 0, 19, 'lunch'),
(471, 19, 0, 17, 'dinner'),
(472, 19, 1, 19, 'lunch'),
(473, 19, 1, 19, 'dinner'),
(474, 19, 2, 19, 'breakfast'),
(475, 19, 2, 19, 'lunch'),
(476, 19, 2, 17, 'dinner'),
(477, 19, 3, 17, 'breakfast'),
(478, 19, 3, 19, 'lunch'),
(479, 19, 3, 19, 'dinner'),
(480, 19, 4, 19, 'breakfast'),
(481, 19, 4, 17, 'lunch'),
(482, 19, 4, 19, 'dinner'),
(483, 19, 5, 19, 'breakfast'),
(484, 19, 5, 19, 'lunch'),
(485, 19, 5, 19, 'dinner'),
(486, 19, 6, 17, 'breakfast'),
(487, 19, 6, 17, 'lunch');

-- --------------------------------------------------------

--
-- 表的结构 `post`
--

CREATE TABLE `post` (
  `id` int(11) NOT NULL,
  `post_title` varchar(255) NOT NULL,
  `post_content` text NOT NULL,
  `images` varchar(255) NOT NULL,
  `user_id` int(11) NOT NULL,
  `username` varchar(50) NOT NULL,
  `created_at` datetime NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- 转存表中的数据 `post`
--

INSERT INTO `post` (`id`, `post_title`, `post_content`, `images`, `user_id`, `username`, `created_at`) VALUES
(8, 'hi', 'This is good', 'Screenshot 2025-02-21 233053.png', 21, 'tan', '2025-04-14 17:41:56');

-- --------------------------------------------------------

--
-- 表的结构 `recipes`
--

CREATE TABLE `recipes` (
  `recipe_id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `title` varchar(255) NOT NULL,
  `description` text NOT NULL,
  `cuisine_category` varchar(255) NOT NULL,
  `meal_type` varchar(255) NOT NULL,
  `prep_time` int(11) NOT NULL,
  `prep_time_unit` varchar(255) NOT NULL,
  `cook_time` int(11) NOT NULL,
  `cook_time_unit` varchar(255) NOT NULL,
  `servings` int(11) NOT NULL,
  `image_path` varchar(255) NOT NULL,
  `notes` text NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- 转存表中的数据 `recipes`
--

INSERT INTO `recipes` (`recipe_id`, `user_id`, `title`, `description`, `cuisine_category`, `meal_type`, `prep_time`, `prep_time_unit`, `cook_time`, `cook_time_unit`, `servings`, `image_path`, `notes`, `created_at`, `updated_at`) VALUES
(17, 21, 'adad22', '', 'Chinese', 'Breakfast', 12, 'minutes', 12, 'minutes', 12, 'images/recipes/67f659826dd14_2.jpeg', 'fadsasd', '2025-04-09 10:36:42', '2025-04-09 15:47:25'),
(19, 22, 'adasda', 'ads', 'Vietnamese', 'Appetizer', 1, 'minutes', 1, 'minutes', 1, 'images/recipes/67f6609aa9483_3.jpeg', '1', '2025-04-09 11:57:14', '2025-04-09 15:48:44'),
(21, 21, 'noodle', 'fffffffffff', 'Chinese', 'Dinner', 33, 'minutes', 33, '0', 3, 'images/recipes/67f6978008b7e_download.jpg', '34555', '2025-04-09 15:51:28', '2025-04-09 15:51:28'),
(22, 24, 'eew', '', 'wd', 'wq', 12, '', 12, '', 0, '', '', '2025-04-13 14:11:57', '2025-04-13 14:11:57'),
(23, 24, 'eew', '', 'wd', 'wq', 12, '', 12, '', 0, '', '', '2025-04-13 14:17:21', '2025-04-13 14:17:21'),
(24, 24, 'eew', '', 'wd', 'wq', 12, '', 12, '', 0, '', '', '2025-04-13 14:18:29', '2025-04-13 14:18:29'),
(26, 24, 'ee21312312312', '', '21312312', 'qweqweqweqweqw', 121, '', 1212, '', 0, '', '', '2025-04-13 14:32:42', '2025-04-13 14:32:42'),
(27, 24, 'ee21312312312', '', '21312312', 'qweqweqweqweqw', 121, '', 1212, '0', 3, 'images/recipes/67ffa028c3cf2.png', '', '2025-04-13 14:34:17', '2025-04-16 12:18:48'),
(28, 24, 'ee21312312312', '', '21312312', 'qweqweqweqweqw', 121, '', 1212, '', 0, '', '', '2025-04-13 14:35:05', '2025-04-13 14:35:05'),
(29, 24, 'ee21312312312', '', '21312312', 'qweqweqweqweqw', 121, '', 1212, '', 0, '', '', '2025-04-13 14:35:48', '2025-04-13 14:35:48'),
(30, 24, 'ee21312312312', '', '21312312', 'qweqweqweqweqw', 121, '', 1212, '', 0, '', '', '2025-04-13 14:36:33', '2025-04-13 14:36:33'),
(31, 24, 'ee21312312312', '', '21312312', 'qweqweqweqweqw', 121, '', 1212, '', 0, '', '', '2025-04-13 14:37:22', '2025-04-13 14:37:22'),
(32, 24, 'qweqwe', '', 'weq', 'q', 12, '', 21, '', 0, '', '', '2025-04-13 14:37:34', '2025-04-13 14:37:34'),
(33, 24, 'qweqwe', '', 'weq', 'q', 12, '', 21, '', 0, '', '', '2025-04-13 14:38:31', '2025-04-13 14:38:31'),
(34, 24, 'qweqwe', '', 'weq', 'q', 12, '', 21, '', 0, '', '', '2025-04-13 14:42:38', '2025-04-13 14:42:38'),
(35, 24, 'qweqwe', '', 'weq', 'q', 12, '', 21, '', 0, '', '', '2025-04-13 14:42:50', '2025-04-13 14:42:50'),
(36, 24, 'qweqwe', '', 'weq', 'q', 12, '', 21, '', 0, '', '', '2025-04-13 14:43:39', '2025-04-13 14:43:39'),
(37, 24, 'qweqwe', '', 'weq', 'q', 12, '', 21, '', 0, 'recipe_image/img_67fbcda595ba83.67701179.png', '', '2025-04-13 14:43:49', '2025-04-13 14:43:49'),
(38, 24, 'qweqwe', '', 'weq', 'q', 12, '', 21, '', 0, 'recipe_image/img_67fbce09d4d107.22743220.png', '', '2025-04-13 14:45:29', '2025-04-13 14:45:29'),
(39, 24, 'qweqwe', '', 'weq', 'q', 12, '', 21, '', 0, 'recipe_image/img_67fbd4d4d95c85.94818139.png', '', '2025-04-13 15:14:28', '2025-04-13 15:14:28'),
(40, 24, 'qweqwe', '', 'weq', 'q', 12, '', 21, '', 0, 'recipe_image/img_67fbd52ce4f5c8.24328797.png', '', '2025-04-13 15:15:56', '2025-04-13 15:15:56'),
(41, 24, 'qweqwe', '', 'weq', 'q', 12, '', 21, '', 0, 'recipe_image/img_67fbd6e8b9b569.06219625.png', '', '2025-04-13 15:23:20', '2025-04-13 15:23:20'),
(42, 24, 'qweqwe', '', 'weq', 'q', 12, '', 21, '', 0, 'recipe_image/img_67fbd70382c996.37077174.png', '', '2025-04-13 15:23:47', '2025-04-13 15:23:47'),
(43, 24, 'qweqwe', '', 'weq', 'q', 12, '', 21, '', 0, 'recipe_image/img_67fbd737678ba5.30984596.png', '', '2025-04-13 15:24:39', '2025-04-13 15:24:39'),
(44, 24, 'qweqwe', '', 'weq', 'q', 12, '', 21, '0', 0, 'images/recipes/67ffa00e76cca.png', '', '2025-04-13 15:25:03', '2025-04-16 12:18:22'),
(45, 24, 'ee', '', 'weq', 'qweqweqweqweqw', 2, '', 3, '', 0, '', '', '2025-04-13 15:30:56', '2025-04-13 15:30:56'),
(46, 25, 'qweq', 'q', 'Italian', 'Dinner', 1, 'minutes', 1, '0', 2, '', 'q', '2025-04-16 09:32:00', '2025-04-16 09:32:00'),
(47, 25, 'wqeq', 'q', 'Chinese', 'Dinner', 21, 'minutes', 12, '0', 1, '', 'w', '2025-04-16 09:32:56', '2025-04-16 09:32:56'),
(48, 24, 'ee21312312312', 'q', 'Chinese', 'Dinner', 12, 'minutes', 12, '0', 1, '', 'q', '2025-04-16 12:35:40', '2025-04-16 12:35:40'),
(49, 24, 'ee21312312312', 'q', 'Mexican', 'Lunch', 12, 'minutes', 12, '0', 1, '', 'w', '2025-04-16 12:37:36', '2025-04-16 12:37:36'),
(50, 26, 'Chicken', '', 'Indian', 'Breakfast', 12, 'minutes', 12, '0', 1, 'images/recipes/6800d28494de7.jpg', 'w', '2025-04-16 13:33:47', '2025-04-17 10:05:56'),
(51, 26, 'Spaghetti', 'asas', 'Chinese', 'Breakfast', 1, 'minutes', 1, '0', 12, '', 'q', '2025-04-17 10:01:46', '2025-04-17 10:01:46');

-- --------------------------------------------------------

--
-- 表的结构 `report`
--

CREATE TABLE `report` (
  `id` int(11) NOT NULL,
  `post_id` int(11) NOT NULL,
  `username` varchar(50) NOT NULL,
  `user_id` int(11) NOT NULL,
  `created_at` datetime NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- 表的结构 `steps`
--

CREATE TABLE `steps` (
  `step_id` int(11) NOT NULL,
  `recipe_id` int(11) NOT NULL,
  `step_number` int(11) NOT NULL,
  `description` text NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- 转存表中的数据 `steps`
--

INSERT INTO `steps` (`step_id`, `recipe_id`, `step_number`, `description`) VALUES
(110, 17, 1, '11'),
(111, 19, 1, '1'),
(112, 19, 2, '2'),
(113, 19, 3, '3'),
(114, 21, 1, '555'),
(115, 21, 2, '4333'),
(116, 41, 1, 'qe'),
(117, 42, 1, 'qe'),
(118, 43, 1, 'qe'),
(120, 45, 1, '11'),
(121, 46, 1, 'q'),
(130, 44, 1, 'qe'),
(137, 27, 1, 'aaaaaa'),
(138, 27, 2, 'aa'),
(139, 27, 3, 'qweqwe'),
(140, 48, 1, 'qwqw'),
(141, 49, 1, 'wq'),
(142, 47, 1, 'w'),
(145, 51, 1, 'q'),
(146, 50, 1, 'w');

-- --------------------------------------------------------

--
-- 表的结构 `user`
--

CREATE TABLE `user` (
  `ID` int(11) NOT NULL,
  `name` varchar(50) NOT NULL,
  `password` varchar(50) NOT NULL,
  `email` varchar(50) NOT NULL,
  `mobile` varchar(20) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- 转存表中的数据 `user`
--

INSERT INTO `user` (`ID`, `name`, `password`, `email`, `mobile`) VALUES
(1, 'd', 'HAHAHA', 'dd@w.com', '12'),
(3, 'NIUBI', 'ee', 'yewyap02@gma.com', '12'),
(4, 'POKAI', 'POKAI', 'yewyap02@gmail.com', '12'),
(5, 'Ong', 'POKAI', 'yewyap02@1utar.my', '12'),
(9, 'ZhongYew', '$2y$10$uVD46z0rsTcMnv.pILtl1OHhhUHaVcDzCjphMtpsexJ', 'yewyap02@gmail.com', '12'),
(10, 'Yiwen', '$2y$10$uVD46z0rsTcMnv.pILtl1OHhhUHaVcDzCjphMtpsexJ', 'yewyap02@gmail.com', '12'),
(11, 'jinyee', 'asasaaassaas', 'yewyap02@gmail.com', '12'),
(12, 'kin foong', 'kinfoong', 'yewyap02@gmail.com', '12'),
(16, 'AAAAAA王总', 'zzaaaabc', 'yewyap02@gmail.com', '012-12132434'),
(17, 'BANANA', 'BANANA', 'yewyap02@gmail.com', '012-1314144'),
(18, '你好', 'zzzz', 'yewyap02@gmail.com', '012-13143444'),
(20, 'qweqweqwe', 'aaa', 'yewyap02@gmail.com', '012-32323333'),
(21, 'tan', 'tan', 'jamesyasuo2001@gmail.com', '011-12345678'),
(22, 'tan2', 'tan2', 'jamesyasuo2001@gmail.com', '011-12345678'),
(23, '1', '111', 'melvin7787@gmail.com', '010-9163944'),
(24, 'DIUNIAMA', 'aaa', 'yewyap02@gmail.com', '012-3223132'),
(25, 'onechance', 'w', 'yewyap02@gmail.com', '012-1312332'),
(26, 'ZhongYew12', 'abc', 'yewyap02@gmail.com', '012-52591222');

-- --------------------------------------------------------

--
-- 表的结构 `votes`
--

CREATE TABLE `votes` (
  `vote_id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `recipe_id` int(11) NOT NULL,
  `vote_time` datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- 转存表中的数据 `votes`
--

INSERT INTO `votes` (`vote_id`, `user_id`, `recipe_id`, `vote_time`) VALUES
(98, 25, 24, '2025-04-16 18:27:12'),
(100, 5, 24, '2025-04-16 18:30:48'),
(102, 3, 45, '2025-04-16 18:32:49'),
(106, 26, 27, '2025-04-17 18:00:38'),
(107, 24, 27, '2025-04-18 15:55:12');

--
-- 转储表的索引
--

--
-- 表的索引 `comment`
--
ALTER TABLE `comment`
  ADD PRIMARY KEY (`id`),
  ADD KEY `post_id` (`post_id`),
  ADD KEY `user_id` (`user_id`);

--
-- 表的索引 `comments`
--
ALTER TABLE `comments`
  ADD PRIMARY KEY (`id`),
  ADD KEY `recipe_id` (`recipe_id`),
  ADD KEY `user_id` (`user_id`);

--
-- 表的索引 `contest_participants`
--
ALTER TABLE `contest_participants`
  ADD PRIMARY KEY (`participant_id`),
  ADD KEY `user_id` (`user_id`),
  ADD KEY `recipe_id` (`recipe_id`);

--
-- 表的索引 `follow`
--
ALTER TABLE `follow`
  ADD PRIMARY KEY (`id`),
  ADD KEY `follow_user` (`follow_user`),
  ADD KEY `user_id` (`user_id`);

--
-- 表的索引 `ingredients`
--
ALTER TABLE `ingredients`
  ADD PRIMARY KEY (`ingredient_id`),
  ADD KEY `ingredients_ibfk_1` (`recipe_id`);

--
-- 表的索引 `logs`
--
ALTER TABLE `logs`
  ADD PRIMARY KEY (`id`),
  ADD KEY `fk_user` (`user_id`);

--
-- 表的索引 `meal_plans`
--
ALTER TABLE `meal_plans`
  ADD PRIMARY KEY (`plan_id`),
  ADD KEY `user_id` (`user_id`);

--
-- 表的索引 `meal_plan_recipes`
--
ALTER TABLE `meal_plan_recipes`
  ADD PRIMARY KEY (`id`),
  ADD KEY `plan_id` (`plan_id`),
  ADD KEY `recipe_id` (`recipe_id`);

--
-- 表的索引 `post`
--
ALTER TABLE `post`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_id` (`user_id`);

--
-- 表的索引 `recipes`
--
ALTER TABLE `recipes`
  ADD PRIMARY KEY (`recipe_id`),
  ADD KEY `recipes_ibfk_1` (`user_id`);

--
-- 表的索引 `report`
--
ALTER TABLE `report`
  ADD PRIMARY KEY (`id`),
  ADD KEY `post_id` (`post_id`),
  ADD KEY `user_id` (`user_id`);

--
-- 表的索引 `steps`
--
ALTER TABLE `steps`
  ADD PRIMARY KEY (`step_id`),
  ADD KEY `steps_ibfk_1` (`recipe_id`);

--
-- 表的索引 `user`
--
ALTER TABLE `user`
  ADD PRIMARY KEY (`ID`);

--
-- 表的索引 `votes`
--
ALTER TABLE `votes`
  ADD PRIMARY KEY (`vote_id`),
  ADD UNIQUE KEY `unique_vote` (`user_id`),
  ADD KEY `fk_recipe` (`recipe_id`);

--
-- 在导出的表使用AUTO_INCREMENT
--

--
-- 使用表AUTO_INCREMENT `comment`
--
ALTER TABLE `comment`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=22;

--
-- 使用表AUTO_INCREMENT `comments`
--
ALTER TABLE `comments`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=34;

--
-- 使用表AUTO_INCREMENT `contest_participants`
--
ALTER TABLE `contest_participants`
  MODIFY `participant_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=23;

--
-- 使用表AUTO_INCREMENT `follow`
--
ALTER TABLE `follow`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- 使用表AUTO_INCREMENT `ingredients`
--
ALTER TABLE `ingredients`
  MODIFY `ingredient_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=168;

--
-- 使用表AUTO_INCREMENT `logs`
--
ALTER TABLE `logs`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=513;

--
-- 使用表AUTO_INCREMENT `meal_plans`
--
ALTER TABLE `meal_plans`
  MODIFY `plan_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=26;

--
-- 使用表AUTO_INCREMENT `meal_plan_recipes`
--
ALTER TABLE `meal_plan_recipes`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=510;

--
-- 使用表AUTO_INCREMENT `post`
--
ALTER TABLE `post`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- 使用表AUTO_INCREMENT `recipes`
--
ALTER TABLE `recipes`
  MODIFY `recipe_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=52;

--
-- 使用表AUTO_INCREMENT `report`
--
ALTER TABLE `report`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- 使用表AUTO_INCREMENT `steps`
--
ALTER TABLE `steps`
  MODIFY `step_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=147;

--
-- 使用表AUTO_INCREMENT `user`
--
ALTER TABLE `user`
  MODIFY `ID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=27;

--
-- 使用表AUTO_INCREMENT `votes`
--
ALTER TABLE `votes`
  MODIFY `vote_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=108;

--
-- 限制导出的表
--

--
-- 限制表 `comment`
--
ALTER TABLE `comment`
  ADD CONSTRAINT `comment_ibfk_1` FOREIGN KEY (`post_id`) REFERENCES `post` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `comment_ibfk_2` FOREIGN KEY (`user_id`) REFERENCES `user` (`ID`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- 限制表 `comments`
--
ALTER TABLE `comments`
  ADD CONSTRAINT `comments_ibfk_1` FOREIGN KEY (`recipe_id`) REFERENCES `recipes` (`recipe_id`),
  ADD CONSTRAINT `comments_ibfk_2` FOREIGN KEY (`user_id`) REFERENCES `user` (`ID`);

--
-- 限制表 `contest_participants`
--
ALTER TABLE `contest_participants`
  ADD CONSTRAINT `contest_participants_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `user` (`ID`),
  ADD CONSTRAINT `contest_participants_ibfk_2` FOREIGN KEY (`recipe_id`) REFERENCES `recipes` (`recipe_id`);

--
-- 限制表 `ingredients`
--
ALTER TABLE `ingredients`
  ADD CONSTRAINT `ingredients_ibfk_1` FOREIGN KEY (`recipe_id`) REFERENCES `recipes` (`recipe_id`) ON DELETE CASCADE;

--
-- 限制表 `logs`
--
ALTER TABLE `logs`
  ADD CONSTRAINT `fk_user` FOREIGN KEY (`user_id`) REFERENCES `user` (`ID`);

--
-- 限制表 `meal_plans`
--
ALTER TABLE `meal_plans`
  ADD CONSTRAINT `meal_plans_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `user` (`ID`) ON DELETE CASCADE;

--
-- 限制表 `meal_plan_recipes`
--
ALTER TABLE `meal_plan_recipes`
  ADD CONSTRAINT `meal_plan_recipes_ibfk_1` FOREIGN KEY (`plan_id`) REFERENCES `meal_plans` (`plan_id`) ON DELETE CASCADE,
  ADD CONSTRAINT `meal_plan_recipes_ibfk_2` FOREIGN KEY (`recipe_id`) REFERENCES `recipes` (`recipe_id`) ON DELETE CASCADE;

--
-- 限制表 `post`
--
ALTER TABLE `post`
  ADD CONSTRAINT `post_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `user` (`ID`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- 限制表 `recipes`
--
ALTER TABLE `recipes`
  ADD CONSTRAINT `recipes_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `user` (`ID`) ON DELETE CASCADE;

--
-- 限制表 `report`
--
ALTER TABLE `report`
  ADD CONSTRAINT `report_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `user` (`ID`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `report_ibfk_2` FOREIGN KEY (`post_id`) REFERENCES `post` (`id`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- 限制表 `steps`
--
ALTER TABLE `steps`
  ADD CONSTRAINT `steps_ibfk_1` FOREIGN KEY (`recipe_id`) REFERENCES `recipes` (`recipe_id`) ON DELETE CASCADE;

--
-- 限制表 `votes`
--
ALTER TABLE `votes`
  ADD CONSTRAINT `fk_recipe` FOREIGN KEY (`recipe_id`) REFERENCES `recipes` (`recipe_id`),
  ADD CONSTRAINT `fk_vote` FOREIGN KEY (`user_id`) REFERENCES `user` (`ID`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
