-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Aug 11, 2024 at 06:25 PM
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
-- Database: `feedback`
--

-- --------------------------------------------------------

--
-- Table structure for table `barangay`
--

CREATE TABLE `barangay` (
  `id` int(255) NOT NULL,
  `barangay_name` text NOT NULL,
  `barangay_cap` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `barangay`
--

INSERT INTO `barangay` (`id`, `barangay_name`, `barangay_cap`) VALUES
(1, 'Bangag', 'Tabbada'),
(2, 'Binalan', 'Eslabon'),
(4, 'Bisagu', 'Danilo'),
(5, 'Caagaman', 'Quillopo');

-- --------------------------------------------------------

--
-- Table structure for table `department`
--

CREATE TABLE `department` (
  `id` int(100) NOT NULL,
  `office` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `department`
--

INSERT INTO `department` (`id`, `office`) VALUES
(1, 'Office of the Mayor'),
(2, 'Office of the Treasurer'),
(3, 'Office of the Budget Officer'),
(4, 'Office of the MSWD'),
(5, 'Office of the Accountant'),
(6, 'Office of the MPDC'),
(7, 'Office of the Engineer'),
(8, 'Office of the Assessor'),
(9, 'Office of the Civil Registrar'),
(10, 'Office of the LDRRMO'),
(11, 'Office of the MENRO'),
(12, 'Office of the Agriculturist'),
(13, 'Office of the Municipal GSO'),
(14, 'Office of the MHO');

-- --------------------------------------------------------

--
-- Table structure for table `events`
--

CREATE TABLE `events` (
  `id` int(11) NOT NULL,
  `title` varchar(255) NOT NULL,
  `description` varchar(255) NOT NULL,
  `start_date` date NOT NULL,
  `end_date` date NOT NULL,
  `created` varchar(255) NOT NULL,
  `status` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `events`
--

INSERT INTO `events` (`id`, `title`, `description`, `start_date`, `end_date`, `created`, `status`) VALUES
(1, 'Kent\'s monthly checkup', 'check for his eyes', '2023-02-20', '2023-02-21', 'today', 'qweqweqwe');

-- --------------------------------------------------------

--
-- Table structure for table `ratings`
--

CREATE TABLE `ratings` (
  `id` int(20) NOT NULL,
  `office` varchar(255) NOT NULL,
  `SQD1` tinyint(4) NOT NULL,
  `SQD2` tinyint(4) NOT NULL,
  `SQD3` tinyint(4) NOT NULL,
  `SQD4` tinyint(4) NOT NULL,
  `SQD5` tinyint(4) NOT NULL,
  `SQD6` tinyint(4) NOT NULL,
  `SQD7` tinyint(4) NOT NULL,
  `SQD8` tinyint(4) NOT NULL,
  `rating` int(5) NOT NULL,
  `comment` varchar(255) NOT NULL,
  `date` date DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `ratings`
--

INSERT INTO `ratings` (`id`, `office`, `SQD1`, `SQD2`, `SQD3`, `SQD4`, `SQD5`, `SQD6`, `SQD7`, `SQD8`, `rating`, `comment`, `date`) VALUES
(2, 'Office of the Treasurer', 0, 0, 0, 0, 0, 0, 0, 0, 4, 'G', '2024-05-01'),
(3, 'Office of the Accountant', 0, 0, 0, 0, 0, 0, 0, 0, 4, 'gg', '2024-05-01'),
(10, 'Office of the Accountant', 0, 0, 0, 0, 0, 0, 0, 0, 5, '<p>qweqwe</p>', '2024-05-01'),
(26, 'Office of the Mayor', 0, 0, 0, 0, 0, 0, 0, 0, 4, '<p>qweqwe</p>', '2024-05-01'),
(27, 'Office of the Mayor', 0, 0, 0, 0, 0, 0, 0, 0, 3, '<p>q</p>', '2024-05-02'),
(28, 'Office of the Mayor', 0, 0, 0, 0, 0, 0, 0, 0, 1, '<p>qweqwe</p>', '2024-05-14'),
(29, 'Office of the Budget Officer', 0, 0, 0, 0, 0, 0, 0, 0, 5, '<p>qqq</p>', '2024-05-02'),
(30, 'Office of the Budget Officer', 0, 0, 0, 0, 0, 0, 0, 0, 3, '<p>qwe</p>', '2024-05-02'),
(31, 'Office of the MSWD', 0, 0, 0, 0, 0, 0, 0, 0, 4, '<p>qqq</p>', '2024-05-01'),
(32, 'Office of the Budget Officer', 0, 0, 0, 0, 0, 0, 0, 0, 4, '<p>THank you!</p>', '2024-05-01'),
(33, 'Office of the Budget Officer', 0, 0, 0, 0, 0, 0, 0, 0, 4, '<p>GOod</p>', '2024-05-02'),
(34, 'Office of the Treasurer', 0, 0, 0, 0, 0, 0, 0, 0, 3, '<p>Masungit yung nasa cashier.</p>', '2024-05-08'),
(35, 'Office of the Mayor', 0, 0, 0, 0, 0, 0, 0, 0, 5, '<p>hjgdgfdgfjh</p>', '2024-05-08'),
(36, 'Office of the Treasurer', 0, 0, 0, 0, 0, 0, 0, 0, 4, '<p>jjjj</p>', '2024-05-08'),
(37, 'Office of the Mayor', 0, 0, 0, 0, 0, 0, 0, 0, 5, '<p>test</p>', '2024-05-09'),
(38, 'Office of the Mayor', 0, 0, 0, 0, 0, 0, 0, 0, 5, '<p>qweqweqwe</p>', '2024-05-09'),
(39, 'Office of the Mayor', 0, 0, 0, 0, 0, 0, 0, 0, 5, '<p>good service</p>', '2024-05-09'),
(40, 'Office of the Mayor', 0, 0, 0, 0, 0, 0, 0, 0, 5, '<p>qweqweqweeeewqwe</p>', '2024-05-14'),
(42, 'Office of the Mayor', 0, 0, 0, 0, 0, 0, 0, 0, 5, '<pre>Very good Service</pre>', '2024-05-19'),
(43, 'Office of the Accountant', 0, 0, 0, 0, 0, 0, 0, 0, 2, 'Not Satisfied', '2024-05-20'),
(44, 'Office of the Mayor', 0, 0, 0, 0, 0, 0, 0, 0, 1, 'Not Satisfied', '2024-05-17'),
(45, 'Office of the Mayor', 0, 0, 0, 0, 0, 0, 0, 0, 5, 'qweqaaaaaa', '2024-05-19'),
(46, 'Office of the Treasurer', 0, 0, 0, 0, 0, 0, 0, 0, 5, 'Excellent', '2024-05-19'),
(47, 'Office of the MSWD', 0, 0, 0, 0, 0, 0, 0, 0, 5, 'good', '2024-05-19'),
(48, 'Office of the Budget Officer', 0, 0, 0, 0, 0, 0, 0, 0, 1, 'Not Satisfied', '2024-05-19'),
(55, 'Office of the Mayor', 1, 1, 1, 1, 1, 1, 1, 1, 1, 'eqweqweqweqweqwe', '2024-06-23'),
(56, 'Office of the Mayor', 4, 4, 4, 4, 4, 4, 5, 5, 4, 'assdasasd', '2024-08-07'),
(58, 'Office of the MPDC', 5, 4, 5, 4, 5, 4, 5, 4, 4, 'qweqwe', '2024-08-07'),
(59, 'Office of the Municipal Environment and Natural Resources Officer', 5, 5, 5, 5, 4, 5, 5, 4, 4, 'good', '2024-08-08'),
(60, 'Office of the Local Disaster Risk Reduction Management Officer', 5, 4, 4, 5, 5, 5, 5, 5, 4, 'G', '2024-08-08'),
(61, 'Office of the Municipal Agriculturist', 5, 5, 5, 5, 5, 5, 4, 5, 4, 'Good', '2024-08-12'),
(62, 'Office of the Municipal Health Officer', 5, 4, 5, 4, 5, 5, 5, 5, 4, 'G', '2024-08-12'),
(63, 'Office of the Municipal General Services Officer', 5, 4, 5, 4, 5, 4, 5, 4, 4, 'G', '2024-08-12'),
(64, 'Office of the Municipal Assessor', 5, 5, 5, 5, 5, 5, 5, 5, 5, 'G', '2024-08-12'),
(65, 'Office of the Municipal Engineer', 5, 5, 5, 5, 5, 5, 5, 5, 5, 'G', '2024-08-12'),
(66, 'Office of the Municipal Civil Registrar', 5, 5, 4, 5, 4, 5, 5, 5, 4, 'G', '2024-08-12');

-- --------------------------------------------------------

--
-- Table structure for table `ratings1`
--

CREATE TABLE `ratings1` (
  `id` int(11) NOT NULL,
  `office` varchar(255) NOT NULL,
  `SQD1` tinyint(4) NOT NULL,
  `SQD2` tinyint(4) NOT NULL,
  `SQD3` tinyint(4) NOT NULL,
  `SQD4` tinyint(4) NOT NULL,
  `SQD5` tinyint(4) NOT NULL,
  `SQD6` tinyint(4) NOT NULL,
  `SQD7` tinyint(4) NOT NULL,
  `SQD8` tinyint(4) NOT NULL,
  `overall_rating` tinyint(4) NOT NULL,
  `date` date NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `ratings1`
--

INSERT INTO `ratings1` (`id`, `office`, `SQD1`, `SQD2`, `SQD3`, `SQD4`, `SQD5`, `SQD6`, `SQD7`, `SQD8`, `overall_rating`, `date`) VALUES
(1, 'Office of the Municipal Mayor', 5, 5, 5, 5, 5, 5, 5, 5, 0, '2024-06-20'),
(2, '', 2, 3, 3, 4, 5, 1, 5, 5, 3, '2024-06-22'),
(3, 'Office of the Municipal Mayor', 5, 4, 4, 4, 4, 5, 4, 5, 0, '2024-06-22');

-- --------------------------------------------------------

--
-- Table structure for table `tblbrgy_info`
--

CREATE TABLE `tblbrgy_info` (
  `id` int(11) NOT NULL,
  `province` varchar(100) DEFAULT NULL,
  `town` varchar(100) DEFAULT NULL,
  `brgy_name` varchar(50) DEFAULT NULL,
  `number` varchar(50) DEFAULT NULL,
  `text` text DEFAULT NULL,
  `image` varchar(200) DEFAULT NULL,
  `city_logo` varchar(100) DEFAULT NULL,
  `brgy_logo` varchar(100) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tblbrgy_info`
--

INSERT INTO `tblbrgy_info` (`id`, `province`, `town`, `brgy_name`, `number`, `text`, `image`, `city_logo`, `brgy_logo`) VALUES
(1, 'CAGAYAN', 'CAMALANIUGAN', 'DACAL - LA - FUGU', '09211234567', 'qweqweqweqwe', '2503202408285729012024055134camal.png', '2503202408285729012024055134camal.png', '2503202408285729012024055134camal.png');

-- --------------------------------------------------------

--
-- Table structure for table `tblchairmanship`
--

CREATE TABLE `tblchairmanship` (
  `id` int(11) NOT NULL,
  `title` varchar(100) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tblchairmanship`
--

INSERT INTO `tblchairmanship` (`id`, `title`) VALUES
(2, 'Office of the Mayor'),
(3, 'Office of the Municipal Treasurer'),
(4, 'Office of the Municipal Accountant'),
(5, 'Office of the MSWD'),
(6, 'Office of the Municipal Budget Officer');

-- --------------------------------------------------------

--
-- Table structure for table `tblofficials`
--

CREATE TABLE `tblofficials` (
  `id` int(11) NOT NULL,
  `name` varchar(50) DEFAULT NULL,
  `chairmanship` varchar(50) DEFAULT NULL,
  `position` varchar(50) DEFAULT NULL,
  `termstart` date DEFAULT NULL,
  `termend` date DEFAULT NULL,
  `status` varchar(20) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tblofficials`
--

INSERT INTO `tblofficials` (`id`, `name`, `chairmanship`, `position`, `termstart`, `termend`, `status`) VALUES
(12, 'kent', '11', '15', '2021-04-03', '2021-04-03', 'Active'),
(14, 'MARY ANN', '2', '4', '0000-00-00', '0000-00-00', 'Active'),
(15, 'Kharl Vincent Andres', '3', '7', '0000-00-00', '0000-00-00', 'Active'),
(16, 'qweqwe', '6', '4', '0000-00-00', '0000-00-00', 'Active');

-- --------------------------------------------------------

--
-- Table structure for table `tblposition`
--

CREATE TABLE `tblposition` (
  `id` int(11) NOT NULL,
  `position` varchar(50) DEFAULT NULL,
  `order` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tblposition`
--

INSERT INTO `tblposition` (`id`, `position`, `order`) VALUES
(4, 'Head', 1),
(7, 'Staff', 2);

-- --------------------------------------------------------

--
-- Table structure for table `tblprecinct`
--

CREATE TABLE `tblprecinct` (
  `id` int(11) NOT NULL,
  `precinct` varchar(100) DEFAULT NULL,
  `details` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `tblrecords1`
--

CREATE TABLE `tblrecords1` (
  `id` int(11) NOT NULL,
  `name` varchar(100) DEFAULT NULL,
  `age` varchar(100) DEFAULT NULL,
  `address` varchar(100) DEFAULT NULL,
  `health` varchar(100) DEFAULT NULL,
  `location` varchar(100) DEFAULT NULL,
  `date` date DEFAULT NULL,
  `time` time DEFAULT NULL,
  `details` varchar(10000) DEFAULT NULL,
  `status` varchar(50) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

-- --------------------------------------------------------

--
-- Table structure for table `tblresident`
--

CREATE TABLE `tblresident` (
  `id` int(11) NOT NULL,
  `national_id` varchar(100) DEFAULT NULL,
  `citizenship` varchar(50) DEFAULT NULL,
  `picture` text CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `firstname` varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `middlename` varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `lastname` varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `alias` varchar(20) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `birthplace` varchar(80) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `birthdate` date DEFAULT NULL,
  `age` int(11) DEFAULT NULL,
  `civilstatus` varchar(20) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `gender` varchar(20) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `zone` varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `voterstatus` varchar(20) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `identified_as` varchar(30) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `phone` varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `email` varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `occupation` varchar(100) DEFAULT NULL,
  `address` text CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `resident_type` int(11) DEFAULT 1,
  `remarks` text DEFAULT NULL
) ENGINE=MyISAM DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `tblresident`
--

INSERT INTO `tblresident` (`id`, `national_id`, `citizenship`, `picture`, `firstname`, `middlename`, `lastname`, `alias`, `birthplace`, `birthdate`, `age`, `civilstatus`, `gender`, `zone`, `voterstatus`, `identified_as`, `phone`, `email`, `occupation`, `address`, `resident_type`, `remarks`) VALUES
(183, '111', 'FILIPINO', 'person.png', 'kent', 'TOLENTINO', 'bautista', 'qw', 'APARRI', '1992-11-11', 21, 'Single', 'Male', 'Zone 1', 'Yes', 'Positive', '09122226644', 'qwe@gmail.com', '', 'qwe', 1, ''),
(184, '123123123', 'FILIPINO', 'person.png', 'kent', 'qwe', 'qwe', 'qw', 'aparri', '1993-11-11', 21, 'Married', 'Male', 'Zone 4', 'No', '', '09122226644', 'qwe@gmail.com', 'SELF-EMPLOYED', 'qwe', 1, '111'),
(185, '112222', 'FILIPINO', 'person.png', 'qwe', '123', '232', '123', 'aparri', '1991-11-11', 21, 'Single', 'Female', 'Zone 6', 'Yes', 'Positive', '09122226644', 'qwe@gmail.com', 'SELF-EMPLOYED', '123', 1, '123123123123'),
(181, '1111111111', 'FILIPINO', 'person.png', 'JASON', 'TOLENTINO', 'MABBUN', 'amats', 'APARRI', '1992-11-30', 21, 'Single', 'Male', 'Zone 2', 'Yes', 'Negative', '09616161362', 'mabbun.jason30@gmail.com', 'SELF-EMPLOYED', 'qwe', 1, ''),
(182, '1111', 'FILIPINO', 'data:image/jpeg;base64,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', 'kent', 'asd', 'bautista', 'mata', 'aparri', '1993-11-11', 29, 'Single', 'Male', 'Zone 1', 'Yes', 'Positive', '09122226644', 'mata@gmail.com', 'SELF-EMPLOYED', 'zone 2 st. anthony', 1, 'qweqweqwe');

-- --------------------------------------------------------

--
-- Table structure for table `tbl_support`
--

CREATE TABLE `tbl_support` (
  `id` int(11) NOT NULL,
  `name` varchar(50) DEFAULT NULL,
  `email` varchar(60) DEFAULT NULL,
  `number` varchar(20) DEFAULT NULL,
  `subject` varchar(100) DEFAULT NULL,
  `message` text DEFAULT NULL,
  `date` timestamp NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tbl_support`
--

INSERT INTO `tbl_support` (`id`, `name`, `email`, `number`, `subject`, `message`, `date`) VALUES
(4, 'Trisha', 'qwe@gmail.com', '09616161362', 'Issue', 'asjdghagsjdakjhsdasd', '2024-05-19 13:15:06');

-- --------------------------------------------------------

--
-- Table structure for table `tbl_users`
--

CREATE TABLE `tbl_users` (
  `id` int(11) NOT NULL,
  `username` varchar(50) DEFAULT NULL,
  `password` varchar(100) DEFAULT NULL,
  `user_type` varchar(20) DEFAULT NULL,
  `avatar` text DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tbl_users`
--

INSERT INTO `tbl_users` (`id`, `username`, `password`, `user_type`, `avatar`, `created_at`) VALUES
(11, 'admin', 'f865b53623b121fd34ee5426c792e5c33af8c227', 'administrator', '2503202408273629012024055134camal.png', '2021-05-03 02:33:03'),
(24, 'superadmin', '1363d4641c5b52056c9998d640d0757ffed1505a', 'superadmin', NULL, '2024-08-07 06:11:07'),
(43, 'staff', '6ccb4b7c39a6e77f76ecfa935a855c6c46ad5611', 'staff', '11082024175810person.png', '2024-08-11 15:58:10'),
(44, 'superadmin1', '1363d4641c5b52056c9998d640d0757ffed1505a', 'superadmin', '1108202417583318052021113745sl9JaS.jpg', '2024-08-11 15:58:33');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `barangay`
--
ALTER TABLE `barangay`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `department`
--
ALTER TABLE `department`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `events`
--
ALTER TABLE `events`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `ratings`
--
ALTER TABLE `ratings`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `ratings1`
--
ALTER TABLE `ratings1`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `tblbrgy_info`
--
ALTER TABLE `tblbrgy_info`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `tblchairmanship`
--
ALTER TABLE `tblchairmanship`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `tblofficials`
--
ALTER TABLE `tblofficials`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `tblposition`
--
ALTER TABLE `tblposition`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `tblprecinct`
--
ALTER TABLE `tblprecinct`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `tblrecords1`
--
ALTER TABLE `tblrecords1`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `tblresident`
--
ALTER TABLE `tblresident`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `tbl_support`
--
ALTER TABLE `tbl_support`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `tbl_users`
--
ALTER TABLE `tbl_users`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `barangay`
--
ALTER TABLE `barangay`
  MODIFY `id` int(255) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `department`
--
ALTER TABLE `department`
  MODIFY `id` int(100) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=15;

--
-- AUTO_INCREMENT for table `events`
--
ALTER TABLE `events`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `ratings`
--
ALTER TABLE `ratings`
  MODIFY `id` int(20) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=67;

--
-- AUTO_INCREMENT for table `ratings1`
--
ALTER TABLE `ratings1`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `tblbrgy_info`
--
ALTER TABLE `tblbrgy_info`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `tblchairmanship`
--
ALTER TABLE `tblchairmanship`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;

--
-- AUTO_INCREMENT for table `tblofficials`
--
ALTER TABLE `tblofficials`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=17;

--
-- AUTO_INCREMENT for table `tblposition`
--
ALTER TABLE `tblposition`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=17;

--
-- AUTO_INCREMENT for table `tblprecinct`
--
ALTER TABLE `tblprecinct`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `tblrecords1`
--
ALTER TABLE `tblrecords1`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=31;

--
-- AUTO_INCREMENT for table `tblresident`
--
ALTER TABLE `tblresident`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=186;

--
-- AUTO_INCREMENT for table `tbl_support`
--
ALTER TABLE `tbl_support`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `tbl_users`
--
ALTER TABLE `tbl_users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=45;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
