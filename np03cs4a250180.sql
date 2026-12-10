-- phpMyAdmin SQL Dump
-- version 5.2.3deb1
-- https://www.phpmyadmin.net/
--
-- Host: localhost:3306
-- Generation Time: Dec 10, 2026 at 03:12 PM
-- Server version: 11.8.6-MariaDB-5ubuntu0.1 from Ubuntu
-- PHP Version: 8.5.4

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `np03cs4a250180`
--

-- --------------------------------------------------------

--
-- Table structure for table `courses`
--

CREATE TABLE `courses` (
  `course_id` int(11) NOT NULL,
  `title` varchar(150) NOT NULL,
  `description` text NOT NULL,
  `video_src` varchar(255) DEFAULT NULL,
  `poster_src` varchar(255) DEFAULT NULL,
  `alt_text` varchar(255) DEFAULT NULL,
  `duration_weeks` int(11) NOT NULL,
  `level_id` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_uca1400_ai_ci;

--
-- Dumping data for table `courses`
--

INSERT INTO `courses` (`course_id`, `title`, `description`, `video_src`, `poster_src`, `alt_text`, `duration_weeks`, `level_id`) VALUES
(1, 'Complete Python Course', 'Master Python programming from scratch with our Complete Python Course, designed for beginners and aspiring developers. This course 	takes you step by step through the fundamentals of Python, helping you build a strong programming foundation.', './Videos/python.mp4', './Photos/python.jpg', 'Python course preview', 6, 1),
(2, 'Full-Stack Web Development', 'Become a skilled web developer with our Complete Web Development Course! Learn how to design, develop, and build modern, responsive, 	 and interactive websites from scratch.', './Videos/webDev.mp4', './Photos/webDev.png', 'Full-stack web development course preview', 12, 2),
(3, 'Java Programming', 'Learn Java from the ground up, from syntax and object-oriented programming to problem solving with data structures. Build the skills 	 needed for backend development and technical interviews.', './Videos/java.mp4', './Photos/java.png', 'Java programming course preview', 8, 1);

-- --------------------------------------------------------

--
-- Stand-in structure for view `courses_and_levels`
-- (See below for the actual view)
--
CREATE TABLE `courses_and_levels` (
`course_id` int(11)
,`courses_title` varchar(150)
,`level_name` varchar(50)
,`duration_weeks` int(11)
,`description` text
);

-- --------------------------------------------------------

--
-- Table structure for table `levels`
--

CREATE TABLE `levels` (
  `level_id` int(11) NOT NULL,
  `level_name` varchar(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_uca1400_ai_ci;

--
-- Dumping data for table `levels`
--

INSERT INTO `levels` (`level_id`, `level_name`) VALUES
(1, 'Beginner'),
(2, 'Intermediate'),
(3, 'Advanced');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `courses`
--
ALTER TABLE `courses`
  ADD PRIMARY KEY (`course_id`),
  ADD KEY `level_id` (`level_id`);

--
-- Indexes for table `levels`
--
ALTER TABLE `levels`
  ADD PRIMARY KEY (`level_id`);

-- --------------------------------------------------------

--
-- Structure for view `courses_and_levels`
--
DROP TABLE IF EXISTS `courses_and_levels`;

CREATE ALGORITHM=UNDEFINED DEFINER=`np03cs4a250180`@`localhost` SQL SECURITY DEFINER VIEW `courses_and_levels`  AS SELECT `c`.`course_id` AS `course_id`, `c`.`title` AS `courses_title`, `l`.`level_name` AS `level_name`, `c`.`duration_weeks` AS `duration_weeks`, `c`.`description` AS `description` FROM (`courses` `c` join `levels` `l` on(`c`.`level_id` = `l`.`level_id`)) ;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `courses`
--
ALTER TABLE `courses`
  ADD CONSTRAINT `courses_ibfk_1` FOREIGN KEY (`level_id`) REFERENCES `levels` (`level_id`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
