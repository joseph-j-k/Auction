-- phpMyAdmin SQL Dump
-- version 5.1.3
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Oct 04, 2025 at 09:38 PM
-- Server version: 10.4.24-MariaDB
-- PHP Version: 8.1.5

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `db_shibil`
--

-- --------------------------------------------------------

--
-- Table structure for table `tbl_admin`
--

CREATE TABLE `tbl_admin` (
  `admin_id` int(11) NOT NULL,
  `admin_name` varchar(80) NOT NULL,
  `admin_email` varchar(90) NOT NULL,
  `admin_password` varchar(80) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `tbl_admin`
--

INSERT INTO `tbl_admin` (`admin_id`, `admin_name`, `admin_email`, `admin_password`) VALUES
(1, 'Admin', 'admin@gmail.com', 'Admin@123');

-- --------------------------------------------------------

--
-- Table structure for table `tbl_auction_body`
--

CREATE TABLE `tbl_auction_body` (
  `auction_body_id` int(11) NOT NULL,
  `manager_id` int(11) NOT NULL,
  `auction_body_status` int(20) NOT NULL DEFAULT 0,
  `auction_head_id` int(11) NOT NULL,
  `player_id` int(11) NOT NULL,
  `auction_body_point` varchar(100) NOT NULL,
  `higest_bid_point` varchar(100) NOT NULL,
  `head_id` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `tbl_auction_body`
--

INSERT INTO `tbl_auction_body` (`auction_body_id`, `manager_id`, `auction_body_status`, `auction_head_id`, `player_id`, `auction_body_point`, `higest_bid_point`, `head_id`) VALUES
(1, 0, 0, 1, 1, '100', '', 1),
(2, 1, 0, 1, 1, '500', '500', 1),
(3, 1, 0, 1, 1, '600', '600', 1),
(4, 0, 1, 1, 2, '150', '', 1),
(5, 1, 3, 1, 1, '700', '700', 1),
(6, 0, 1, 1, 3, '200', '', 1);

-- --------------------------------------------------------

--
-- Table structure for table `tbl_auction_head`
--

CREATE TABLE `tbl_auction_head` (
  `auction_head_id` int(11) NOT NULL,
  `auction_head_date` varchar(100) NOT NULL,
  `auction_head_details` varchar(500) NOT NULL,
  `head_id` int(11) NOT NULL,
  `auction_head_title` varchar(100) NOT NULL,
  `auction_end_time` varchar(100) NOT NULL,
  `auction_start_ms` varchar(100) NOT NULL,
  `auction_duration` varchar(100) NOT NULL,
  `player_id` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `tbl_auction_head`
--

INSERT INTO `tbl_auction_head` (`auction_head_id`, `auction_head_date`, `auction_head_details`, `head_id`, `auction_head_title`, `auction_end_time`, `auction_start_ms`, `auction_duration`, `player_id`) VALUES
(1, '2025-10-03', 'Top football clubs bid for elite players across all positions to strengthen their squads for the upcoming season.', 1, 'Premier League 2025 Player Auction', '2025-10-04 16:08:17', '1759586597418', '300', 0);

-- --------------------------------------------------------

--
-- Table structure for table `tbl_category`
--

CREATE TABLE `tbl_category` (
  `category_id` int(11) NOT NULL,
  `category_name` varchar(80) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `tbl_category`
--

INSERT INTO `tbl_category` (`category_id`, `category_name`) VALUES
(1, 'Goalkeeper (GK)'),
(2, 'Defender (DF)'),
(3, 'Midfielder (MF)'),
(4, 'Forward (FW)');

-- --------------------------------------------------------

--
-- Table structure for table `tbl_complaint`
--

CREATE TABLE `tbl_complaint` (
  `complaint_id` int(11) NOT NULL,
  `complaint_title` varchar(200) NOT NULL,
  `complaint_Content` varchar(100) NOT NULL,
  `complaint_reply` varchar(100) NOT NULL,
  `complaint_status` int(11) NOT NULL DEFAULT 0,
  `manager_id` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `tbl_complaint`
--

INSERT INTO `tbl_complaint` (`complaint_id`, `complaint_title`, `complaint_Content`, `complaint_reply`, `complaint_status`, `manager_id`) VALUES
(1, 'title', 'fsfs', '', 0, 0),
(2, 'dfsdfsd', 'rwerw', 'fsfsfdf', 1, 2);

-- --------------------------------------------------------

--
-- Table structure for table `tbl_district`
--

CREATE TABLE `tbl_district` (
  `district_id` int(11) NOT NULL,
  `district_name` varchar(80) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- --------------------------------------------------------

--
-- Table structure for table `tbl_feedback`
--

CREATE TABLE `tbl_feedback` (
  `feedback_id` int(11) NOT NULL,
  `feedback_content` varchar(200) NOT NULL,
  `manager_id` int(11) NOT NULL,
  `head_id` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `tbl_feedback`
--

INSERT INTO `tbl_feedback` (`feedback_id`, `feedback_content`, `manager_id`, `head_id`) VALUES
(1, 'fsdfsf', 0, 0),
(2, 'dvvd', 0, 0),
(3, 'vdvdf', 0, 0),
(4, 'fsdfsd', 0, 0),
(5, 'fsdfsdsd', 0, 0),
(6, 'fsdfsdsd', 2, 0);

-- --------------------------------------------------------

--
-- Table structure for table `tbl_manager`
--

CREATE TABLE `tbl_manager` (
  `manager_id` int(11) NOT NULL,
  `manager_name` varchar(50) NOT NULL,
  `manager_email` varchar(90) NOT NULL,
  `manager_password` varchar(80) NOT NULL,
  `manager_address` varchar(150) NOT NULL,
  `manager_photo` varchar(500) NOT NULL,
  `manager_proof` varchar(200) NOT NULL,
  `manager_status` int(11) NOT NULL DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `tbl_manager`
--

INSERT INTO `tbl_manager` (`manager_id`, `manager_name`, `manager_email`, `manager_password`, `manager_address`, `manager_photo`, `manager_proof`, `manager_status`) VALUES
(1, 'Manager1', 'manager1@gmail.com', 'Manager1@123', 'Manager Home', 'smiling-young-male-professional-standing-with-arms-crossed-while-making-eye-contact-against-isolated-background_662251-838.jpg', 'Proof.jpg', 1),
(2, 'Manager2', 'manager2@gmail.com', 'Manager2@123', 'Manager2 House', 'handsome-male-manager-portrait-260nw-437434816.webp', 'Proof.jpg', 1),
(3, 'dfsfsdffsd', 'fsdff@gmail.com', 'Manager@123', 'fssf', 'handsome-male-manager-portrait-260nw-437434816.webp', 'smiling-young-male-professional-standing-with-arms-crossed-while-making-eye-contact-against-isolated-background_662251-838.jpg', 0);

-- --------------------------------------------------------

--
-- Table structure for table `tbl_manage_bid`
--

CREATE TABLE `tbl_manage_bid` (
  `bid_id` int(11) NOT NULL,
  `auctionbody_id` int(11) NOT NULL,
  `manager_id` int(11) NOT NULL,
  `bid_point` int(11) NOT NULL,
  `bid_time` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- --------------------------------------------------------

--
-- Table structure for table `tbl_payment`
--

CREATE TABLE `tbl_payment` (
  `payment_id` int(11) NOT NULL,
  `payment_amount` varchar(100) NOT NULL,
  `payment_date` varchar(100) NOT NULL,
  `payment_status` int(20) NOT NULL DEFAULT 0,
  `manager_id` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- --------------------------------------------------------

--
-- Table structure for table `tbl_place`
--

CREATE TABLE `tbl_place` (
  `place_id` int(11) NOT NULL,
  `place_name` varchar(300) NOT NULL,
  `district_id` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- --------------------------------------------------------

--
-- Table structure for table `tbl_player`
--

CREATE TABLE `tbl_player` (
  `player_id` int(100) NOT NULL,
  `player_name` varchar(200) NOT NULL,
  `player_details` varchar(200) NOT NULL,
  `subcategory_id` int(11) NOT NULL,
  `player_acheivements` varchar(100) NOT NULL,
  `head_id` int(11) NOT NULL,
  `player_basepoint` varchar(100) NOT NULL,
  `player_photo` varchar(500) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `tbl_player`
--

INSERT INTO `tbl_player` (`player_id`, `player_name`, `player_details`, `subcategory_id`, `player_acheivements`, `head_id`, `player_basepoint`, `player_photo`) VALUES
(1, 'Lionel Silva', 'A clinical finisher with sharp instincts inside the box.', 7, 'Golden Boot 2023, 2× League Champion, Player of the Year 2022', 1, '100', 'images (1).jpeg'),
(2, 'Marco Fernandes', 'Best Playmaker Award 2024, 3× Assist Leader, UEFA Team of the Year 2023', 5, 'Liverpool, Arsenal', 1, '150', 'images (2).jpeg'),
(3, 'fdgdf', 'dfgfdgd', 1, 'ffdgd', 1, '200', '83bfddbc27d437a54c6ce68d380bf324 (2).jpg');

-- --------------------------------------------------------

--
-- Table structure for table `tbl_points`
--

CREATE TABLE `tbl_points` (
  `points_id` int(11) NOT NULL,
  `manager_id` int(11) NOT NULL,
  `total_points` varchar(100) NOT NULL,
  `remaining_points` varchar(100) NOT NULL,
  `head_id` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `tbl_points`
--

INSERT INTO `tbl_points` (`points_id`, `manager_id`, `total_points`, `remaining_points`, `head_id`) VALUES
(1, 1, '5000', '100', 1),
(4, 2, '6000', '', 1);

-- --------------------------------------------------------

--
-- Table structure for table `tbl_subcategory`
--

CREATE TABLE `tbl_subcategory` (
  `subcategory_id` int(11) NOT NULL,
  `subcategory_name` varchar(100) NOT NULL,
  `category_id` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `tbl_subcategory`
--

INSERT INTO `tbl_subcategory` (`subcategory_id`, `subcategory_name`, `category_id`) VALUES
(1, 'Shot Stopper', 1),
(2, 'Center Back (CB)', 2),
(3, 'Full Back (LB/RB)', 2),
(4, 'Defensive Midfielder (CDM)', 3),
(5, 'Attacking Midfielder (CAM)', 3),
(6, 'Center Forward (CF)', 4),
(7, 'Second Striker (SS)', 4);

-- --------------------------------------------------------

--
-- Table structure for table `tbl_tournamenthead`
--

CREATE TABLE `tbl_tournamenthead` (
  `head_id` int(11) NOT NULL,
  `head_name` varchar(300) NOT NULL,
  `head_email` varchar(400) NOT NULL,
  `head_password` varchar(100) NOT NULL,
  `head_address` varchar(150) NOT NULL,
  `head_photo` varchar(200) NOT NULL,
  `head_proof` varchar(200) NOT NULL,
  `head_number` varchar(200) NOT NULL,
  `head_status` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `tbl_tournamenthead`
--

INSERT INTO `tbl_tournamenthead` (`head_id`, `head_name`, `head_email`, `head_password`, `head_address`, `head_photo`, `head_proof`, `head_number`, `head_status`) VALUES
(1, 'Head', 'head@gmail.com', 'Head@123', 'Head Bhavan', 'a5131744-8ef5-4928-aa0d-e3ebb880131c-AP25022229224493.webp', 'Proof.jpg', '1234567777666', 1),
(2, 'dsfsfsf', 'sffsf@gmail.com', 'Manager@123', 'fsdfdf', 'images (2).jpeg', 'Yellow Gold Durga Puja Greeting Instagram Post.png', '1234567891', 1);

--
-- Indexes for dumped tables
--

--
-- Indexes for table `tbl_admin`
--
ALTER TABLE `tbl_admin`
  ADD PRIMARY KEY (`admin_id`);

--
-- Indexes for table `tbl_auction_body`
--
ALTER TABLE `tbl_auction_body`
  ADD PRIMARY KEY (`auction_body_id`);

--
-- Indexes for table `tbl_auction_head`
--
ALTER TABLE `tbl_auction_head`
  ADD PRIMARY KEY (`auction_head_id`);

--
-- Indexes for table `tbl_category`
--
ALTER TABLE `tbl_category`
  ADD PRIMARY KEY (`category_id`);

--
-- Indexes for table `tbl_complaint`
--
ALTER TABLE `tbl_complaint`
  ADD PRIMARY KEY (`complaint_id`);

--
-- Indexes for table `tbl_district`
--
ALTER TABLE `tbl_district`
  ADD PRIMARY KEY (`district_id`);

--
-- Indexes for table `tbl_feedback`
--
ALTER TABLE `tbl_feedback`
  ADD PRIMARY KEY (`feedback_id`);

--
-- Indexes for table `tbl_manager`
--
ALTER TABLE `tbl_manager`
  ADD PRIMARY KEY (`manager_id`);

--
-- Indexes for table `tbl_manage_bid`
--
ALTER TABLE `tbl_manage_bid`
  ADD PRIMARY KEY (`bid_id`);

--
-- Indexes for table `tbl_payment`
--
ALTER TABLE `tbl_payment`
  ADD PRIMARY KEY (`payment_id`);

--
-- Indexes for table `tbl_place`
--
ALTER TABLE `tbl_place`
  ADD PRIMARY KEY (`place_id`);

--
-- Indexes for table `tbl_player`
--
ALTER TABLE `tbl_player`
  ADD PRIMARY KEY (`player_id`);

--
-- Indexes for table `tbl_points`
--
ALTER TABLE `tbl_points`
  ADD PRIMARY KEY (`points_id`);

--
-- Indexes for table `tbl_subcategory`
--
ALTER TABLE `tbl_subcategory`
  ADD PRIMARY KEY (`subcategory_id`);

--
-- Indexes for table `tbl_tournamenthead`
--
ALTER TABLE `tbl_tournamenthead`
  ADD PRIMARY KEY (`head_id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `tbl_admin`
--
ALTER TABLE `tbl_admin`
  MODIFY `admin_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `tbl_auction_body`
--
ALTER TABLE `tbl_auction_body`
  MODIFY `auction_body_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `tbl_auction_head`
--
ALTER TABLE `tbl_auction_head`
  MODIFY `auction_head_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `tbl_category`
--
ALTER TABLE `tbl_category`
  MODIFY `category_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `tbl_complaint`
--
ALTER TABLE `tbl_complaint`
  MODIFY `complaint_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `tbl_district`
--
ALTER TABLE `tbl_district`
  MODIFY `district_id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `tbl_feedback`
--
ALTER TABLE `tbl_feedback`
  MODIFY `feedback_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `tbl_manager`
--
ALTER TABLE `tbl_manager`
  MODIFY `manager_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `tbl_manage_bid`
--
ALTER TABLE `tbl_manage_bid`
  MODIFY `bid_id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `tbl_payment`
--
ALTER TABLE `tbl_payment`
  MODIFY `payment_id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `tbl_place`
--
ALTER TABLE `tbl_place`
  MODIFY `place_id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `tbl_player`
--
ALTER TABLE `tbl_player`
  MODIFY `player_id` int(100) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `tbl_points`
--
ALTER TABLE `tbl_points`
  MODIFY `points_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `tbl_subcategory`
--
ALTER TABLE `tbl_subcategory`
  MODIFY `subcategory_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `tbl_tournamenthead`
--
ALTER TABLE `tbl_tournamenthead`
  MODIFY `head_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
