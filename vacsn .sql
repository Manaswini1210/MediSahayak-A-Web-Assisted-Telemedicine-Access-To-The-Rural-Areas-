-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: May 02, 2025 at 08:47 AM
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
-- Database: `vacsn`
--

-- --------------------------------------------------------

--
-- Table structure for table `babmst`
--

CREATE TABLE `babmst` (
  `user_name` text NOT NULL,
  `pass` text NOT NULL,
  `add1` text NOT NULL,
  `state` varchar(200) NOT NULL,
  `zip_code` text NOT NULL,
  `bab_name` text NOT NULL,
  `bab_bod` date NOT NULL DEFAULT current_timestamp(),
  `bab_gen` text NOT NULL,
  `bab_age` int(2) NOT NULL,
  `reg_no` int(10) NOT NULL,
  `city` text NOT NULL,
  `mob_no` varchar(12) NOT NULL,
  `type` varchar(100) NOT NULL,
  `remk` varchar(250) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `babmst`
--

INSERT INTO `babmst` (`user_name`, `pass`, `add1`, `state`, `zip_code`, `bab_name`, `bab_bod`, `bab_gen`, `bab_age`, `reg_no`, `city`, `mob_no`, `type`, `remk`) VALUES
('sunil@gmail.com', '123', '', 'Maharashtra', '416410', 'bab birth', '2024-02-29', 'Male', 3, 1, 'sangli', '', 'asha', ''),
('sunilf@gmail.com', '258', '12354 bobb', 'Maharashtra', '416410', 'bab birth', '2024-02-09', 'Male', 6, 2, 'sangli', '', 'user', ''),
('sunil@gmail.com', '254', 'kk', 'Maharashtra', '416410', 'bab birth', '2024-02-09', 'Male', 6, 3, 'sangli', '', 'user', ''),
('sunil@gmail.com', '12544', 'd', 'Maharashtra', '416410', 'bab birth', '2024-02-05', 'Male', 4, 4, 'sangli', '917385751017', 'asha', ''),
('sunil@gmail.com', '258', 'd', 'Maharashtra', '416410', 'bab birth', '2024-03-09', 'Male', 2, 5, 'sangli', '', 'asha', ''),
('sunil@gmail.com', '1234', '', 'Maharashtra', '416410', 'bab birth', '2024-03-01', 'Male', 3, 6, 'sangli', '', 'user', ''),
('sunilf@gmail.com', '555', 'd', 'Maharashtra', '416410', 'bab birth', '2024-03-02', 'Male', 3, 7, 'sangli', '', 'asha', ''),
('info@galaxycorp.in', '1234', 'Sangli', 'Maharashtra', '416436', 'Rahul', '2024-04-01', 'Male', 6, 8, 'sangli', '', 'asha', ''),
('info@galaxycorp.in', '2548', '', 'Maharashtra', '416436', 'bab birth', '2024-04-29', 'Male', 3, 12, 'sangli', '', 'user', ''),
('asha1', '123', 'ABC Raod', 'Maharshtra', '414141', '', '2025-04-27', '', 0, 13, 'Sangli', '7845124585', 'Asha', ''),
('Asha Worker', '123456', 'ABC Raod', 'Maharshtra', '411114', '', '2025-04-29', '', 0, 14, 'Sangli', '7845124585', 'User', '');

-- --------------------------------------------------------

--
-- Table structure for table `botrepl`
--

CREATE TABLE `botrepl` (
  `symptom` varchar(254) NOT NULL,
  `botrep` text NOT NULL,
  `keyno` int(100) NOT NULL,
  `type` varchar(250) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `botrepl`
--

INSERT INTO `botrepl` (`symptom`, `botrep`, `keyno`, `type`) VALUES
('Tension headache', 'Often caused by stress, muscle tension, or poor posture', 1, 'med'),
('Migraine', 'A neurological condition characterized by severe headaches often accompanied by nausea and sensitivity to light', 2, 'med');

-- --------------------------------------------------------

--
-- Table structure for table `drmst`
--

CREATE TABLE `drmst` (
  `dr_name` text NOT NULL,
  `add1` text NOT NULL,
  `city` text NOT NULL,
  `zip_code` int(10) NOT NULL,
  `mob_no` int(10) NOT NULL,
  `password` text NOT NULL,
  `state` text NOT NULL,
  `email` text NOT NULL,
  `avl_st` text NOT NULL,
  `bok_no` int(11) NOT NULL,
  `vlink` longtext NOT NULL,
  `type` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `drmst`
--

INSERT INTO `drmst` (`dr_name`, `add1`, `city`, `zip_code`, `mob_no`, `password`, `state`, `email`, `avl_st`, `bok_no`, `vlink`, `type`) VALUES
('Dr Abhijit', 'Chavan Hospetal Miraj', 'Miraj', 416410, 777777777, '', '', '', '', 0, '', 'Dr'),
('sunil', 'Sangli', 'sangli', 416410, 2147483647, '123456', 'maharshtra', 'sunil@gmail.com', 'Wednesday, Friday', 3, 'https://meet.jit.si/xpLiavzGkEnPnwTLGGXnLe1GFsIjLJ', 'Dr'),
('Amit Sir', 'Sangli', 'sangli', 416416, 1354879524, '123456', 'maharshtra', 'amit@gmail.com', 'Wednesday, Thursday', 4, 'https://meet.jit.si/xpLiavzGkEnPnwTLGGXnLe1GFsIjLJ', 'Dr'),
('AMIT ', 'ABC Raod', 'Sangli', 416416, 2147483647, '12345', 'Maharshtra', 'amit@gmail.com', 'Wednesday, Thursday', 4, 'https://meet.jit.si/xpLiavzGkEnPnwTLGGXnLe1GFsIjLJ', 'Dr'),
('Asha Worker', 'ABC Raod', 'Sangli', 456123, 2147483647, '123456', 'Maharshtra', 'asha@gmail.com', '', 0, '', 'Asha');

-- --------------------------------------------------------

--
-- Table structure for table `fedbk`
--

CREATE TABLE `fedbk` (
  `user_name` varchar(200) NOT NULL,
  `dr_name` varchar(200) NOT NULL,
  `date` date NOT NULL DEFAULT current_timestamp(),
  `rmk` longtext NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `fedbk`
--

INSERT INTO `fedbk` (`user_name`, `dr_name`, `date`, `rmk`) VALUES
('sunil@gmail.com', 'sunil', '2025-04-29', 'good');

-- --------------------------------------------------------

--
-- Table structure for table `schdbk`
--

CREATE TABLE `schdbk` (
  `dr_name` varchar(250) NOT NULL,
  `schd_date` date NOT NULL DEFAULT current_timestamp(),
  `schd_time` time NOT NULL DEFAULT current_timestamp(),
  `usr_name` varchar(250) NOT NULL,
  `bok_no` int(10) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `schdbk`
--

INSERT INTO `schdbk` (`dr_name`, `schd_date`, `schd_time`, `usr_name`, `bok_no`) VALUES
('sunil', '2025-03-19', '15:08:00', 'sunil@gmail.com', 1),
('sunil', '2025-03-12', '12:24:00', 'sunil@gmail.com', 2),
('sunil', '2025-03-12', '19:12:00', 'sunil@gmail.com', 3),
('sunil', '2025-03-18', '20:12:00', 'sunil@gmail.com', 4),
('sunil', '2025-04-28', '20:49:00', 'sunil@gmail.com', 5),
('sunil', '2025-04-24', '18:47:00', 'sunil@gmail.com', 6);

-- --------------------------------------------------------

--
-- Table structure for table `vacdtl`
--

CREATE TABLE `vacdtl` (
  `dr_name` text NOT NULL,
  `vac_name` text NOT NULL,
  `vac_detl` text NOT NULL,
  `ex_date` date NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `vacdtl`
--

INSERT INTO `vacdtl` (`dr_name`, `vac_name`, `vac_detl`, `ex_date`) VALUES
('sunil@gmail.com', 'B4', 'V112 D111', '2024-05-16');

-- --------------------------------------------------------

--
-- Table structure for table `vacmst`
--

CREATE TABLE `vacmst` (
  `age_grt` int(10) NOT NULL,
  `age_less` int(10) NOT NULL,
  `vac_name` text NOT NULL,
  `dose` int(10) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `vacmst`
--

INSERT INTO `vacmst` (`age_grt`, `age_less`, `vac_name`, `dose`) VALUES
(0, 1, 'OPV (oral polio vaccine)', 1),
(0, 1, 'BCG', 0),
(0, 1, 'Hep B', 1),
(6, 8, 'Rotavirus/Hib/IPV', 1),
(7, 11, 'OPV-2,Pentavalent-3', 1);

--
-- Indexes for dumped tables
--

--
-- Indexes for table `babmst`
--
ALTER TABLE `babmst`
  ADD PRIMARY KEY (`reg_no`);

--
-- Indexes for table `schdbk`
--
ALTER TABLE `schdbk`
  ADD PRIMARY KEY (`bok_no`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `babmst`
--
ALTER TABLE `babmst`
  MODIFY `reg_no` int(10) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=15;

--
-- AUTO_INCREMENT for table `schdbk`
--
ALTER TABLE `schdbk`
  MODIFY `bok_no` int(10) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
