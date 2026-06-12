-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1:3308
-- Generation Time: Jun 12, 2026 at 01:51 PM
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
-- Database: `demo_project`
--

-- --------------------------------------------------------

--
-- Table structure for table `header_tbl`
--

CREATE TABLE `header_tbl` (
  `id` int(11) NOT NULL,
  `name` varchar(200) NOT NULL,
  `icon` text NOT NULL,
  `status` int(11) NOT NULL DEFAULT 1,
  `date_created` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `header_tbl`
--

INSERT INTO `header_tbl` (`id`, `name`, `icon`, `status`, `date_created`) VALUES
(1, 'Header new', '134224389098906105.jpg', 1, '2026-06-12 06:13:32'),
(2, 'learning HTML', '134153450218659675.jpg', 1, '2026-06-10 18:26:26'),
(3, 'learning', '134112956619344501.jpg', 1, '2026-06-10 13:04:55'),
(4, 'head 2', '134141761990900106.jpg', 1, '2026-06-10 13:07:59'),
(5, 'hgh', '134126788104060631.jpg', 0, '2026-06-10 18:59:11');

-- --------------------------------------------------------

--
-- Table structure for table `slider_tbl`
--

CREATE TABLE `slider_tbl` (
  `id` int(11) NOT NULL,
  `header_id` int(11) NOT NULL,
  `heading` varchar(200) NOT NULL,
  `sub_heading` varchar(200) NOT NULL,
  `description` text NOT NULL,
  `image` text NOT NULL,
  `button_text` varchar(150) NOT NULL,
  `button_link` text NOT NULL,
  `status` int(11) NOT NULL DEFAULT 1,
  `date_created` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `slider_tbl`
--

INSERT INTO `slider_tbl` (`id`, `header_id`, `heading`, `sub_heading`, `description`, `image`, `button_text`, `button_link`, `status`, `date_created`) VALUES
(1, 1, 'Learning Tech', 'This is Short Description of learning', 'This is Main Description of learning to show all information about learnings', '134112956619344501.jpg', 'learn more', 'www.google.com', 1, '2026-06-11 13:36:40'),
(2, 2, 'Learn JS', 'Make your learning Easier', 'This full learing tutorial for you.', '134177081329584756.jpg', 'Learn more JS', 'www.w3school.com', 1, '2026-06-11 16:01:19'),
(3, 1, 'head2 new headingsss', 'head2 new heading sub headingss', 'this is descriptionsss', '134141761990900106.jpg', 'learn about head233', 'www.facebooks.com', 1, '2026-06-11 13:37:03'),
(4, 3, 'Technology Department', 'Join Us with Technology Department', 'Here you can Build Best Website with us.', '134201295849792097.jpg', 'Join Now', 'www.w3school.com', 1, '2026-06-12 11:06:02'),
(5, 4, 'Explore new Tehchnology', 'Explore new Technology with this best Practice', 'Test Descriopn for Head 2 to Explore new Technology.', '134244624795171469.jpg', 'Explore', 'www.facebook.com', 1, '2026-06-12 11:08:17');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `header_tbl`
--
ALTER TABLE `header_tbl`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `slider_tbl`
--
ALTER TABLE `slider_tbl`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `header_tbl`
--
ALTER TABLE `header_tbl`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `slider_tbl`
--
ALTER TABLE `slider_tbl`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
