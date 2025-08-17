-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1:3306
-- Generation Time: May 03, 2025 at 01:55 PM
-- Server version: 8.3.0
-- PHP Version: 8.2.18

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `dpportal`
--

-- --------------------------------------------------------

--
-- Table structure for table `admin`
--

DROP TABLE IF EXISTS `admin`;
CREATE TABLE IF NOT EXISTS `admin` (
  `adminname` varchar(20) NOT NULL,
  `adminpass` varchar(30) NOT NULL
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `admin`
--

INSERT INTO `admin` (`adminname`, `adminpass`) VALUES
('admin', 'admin');

-- --------------------------------------------------------

--
-- Table structure for table `booking_table`
--

DROP TABLE IF EXISTS `booking_table`;
CREATE TABLE IF NOT EXISTS `booking_table` (
  `bid` int NOT NULL AUTO_INCREMENT,
  `pid` int NOT NULL,
  `docid` int NOT NULL,
  `slotid` int NOT NULL,
  `did` int NOT NULL,
  `cdate` varchar(20) NOT NULL,
  `adate` varchar(20) NOT NULL,
  `price` int NOT NULL,
  `status` int NOT NULL DEFAULT '1',
  PRIMARY KEY (`bid`)
) ENGINE=MyISAM AUTO_INCREMENT=31 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `booking_table`
--

INSERT INTO `booking_table` (`bid`, `pid`, `docid`, `slotid`, `did`, `cdate`, `adate`, `price`, `status`) VALUES
(18, 2, 2, 1, 2, '2024-10-13', '2024-10-13', 1500, 1),
(17, 1, 1, 1, 5, '2024-10-13', '2024-10-13', 1000, 1),
(16, 1, 2, 2, 2, '2024-10-12', '2024-10-15', 1500, 1),
(19, 1, 2, 1, 2, '2024-10-17', '2024-10-25', 1500, 2),
(20, 1, 2, 1, 2, '2024-10-18', '2024-10-18', 1500, 1),
(21, 1, 2, 1, 2, '2024-10-19', '2024-10-19', 1500, 1),
(22, 1, 7, 2, 4, '2024-10-21', '2024-10-23', 1500, 1),
(23, 1, 1, 7, 5, '2024-10-24', '2024-10-24', 1000, 1),
(24, 2, 1, 12, 5, '2024-10-24', '2024-10-24', 1000, 1),
(25, 1, 1, 4, 5, '2024-10-25', '2024-10-28', 1000, 1),
(26, 1, 1, 12, 5, '2024-11-27', '2024-11-27', 1000, 3),
(27, 2, 2, 9, 2, '2024-11-27', '2024-11-27', 1500, 3),
(28, 1, 2, 4, 2, '2024-12-03', '2024-12-07', 1500, 1),
(29, 1, 1, 6, 5, '2024-12-03', '2024-12-03', 1000, 1),
(30, 1, 2, 8, 2, '2024-12-03', '2024-12-04', 1500, 1);

-- --------------------------------------------------------

--
-- Table structure for table `dept`
--

DROP TABLE IF EXISTS `dept`;
CREATE TABLE IF NOT EXISTS `dept` (
  `did` int NOT NULL AUTO_INCREMENT,
  `dname` varchar(30) NOT NULL,
  `dimage` varchar(200) NOT NULL,
  `status` int NOT NULL DEFAULT '1',
  PRIMARY KEY (`did`)
) ENGINE=MyISAM AUTO_INCREMENT=8 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `dept`
--

INSERT INTO `dept` (`did`, `dname`, `dimage`, `status`) VALUES
(1, 'oncology', '0f14c4f92157671713e39fcc3c2c5ebc_4b9093ae0cf7c525be50.jpg', 1),
(2, 'ENT', '7d5ad5cddcf95087394030de406fc0d6_480ed224683500.jpg', 1),
(4, 'cardiology', '58724d821f5943714252c95e2662d615_9888a91414772.jpg', 1),
(5, 'neurology', '0bac38f65439527ec141de321e188df5_90a36184d91f.jpg', 1),
(6, 'hepatology', 'd7ab66f7a5033d08cffa80d09f73ac4b_8f13fb7eaa599bf8.jpg', 1),
(7, 'pediatrics', '3a754fe7fdcd45569ec96fc454499dbb_f1c34260b8326e.jpg', 1);

-- --------------------------------------------------------

--
-- Table structure for table `doc_leave_table`
--

DROP TABLE IF EXISTS `doc_leave_table`;
CREATE TABLE IF NOT EXISTS `doc_leave_table` (
  `leaveid` int NOT NULL AUTO_INCREMENT,
  `docid` int NOT NULL,
  `did` int NOT NULL,
  `fdate` varchar(30) NOT NULL,
  `tdate` varchar(30) NOT NULL,
  `reason` varchar(255) NOT NULL,
  `status` int NOT NULL DEFAULT '0',
  PRIMARY KEY (`leaveid`)
) ENGINE=MyISAM AUTO_INCREMENT=8 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `doc_leave_table`
--

INSERT INTO `doc_leave_table` (`leaveid`, `docid`, `did`, `fdate`, `tdate`, `reason`, `status`) VALUES
(6, 1, 5, '2024-10-09', '2024-10-22', 'marriage', 2),
(7, 1, 5, '2024-10-09', '2024-10-22', 'marriage', 3);

-- --------------------------------------------------------

--
-- Table structure for table `doc_table`
--

DROP TABLE IF EXISTS `doc_table`;
CREATE TABLE IF NOT EXISTS `doc_table` (
  `docid` int NOT NULL AUTO_INCREMENT,
  `docname` varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci NOT NULL,
  `rid` int NOT NULL,
  `pass` varchar(50) NOT NULL,
  `did` int NOT NULL,
  `quali` varchar(50) NOT NULL,
  `email` varchar(50) NOT NULL,
  `dob` varchar(10) NOT NULL,
  `phone` varchar(10) NOT NULL,
  `joindate` varchar(10) NOT NULL,
  `docimage` varchar(200) CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci NOT NULL,
  `fees` int NOT NULL,
  `status` int NOT NULL DEFAULT '1',
  PRIMARY KEY (`docid`)
) ENGINE=MyISAM AUTO_INCREMENT=9 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `doc_table`
--

INSERT INTO `doc_table` (`docid`, `docname`, `rid`, `pass`, `did`, `quali`, `email`, `dob`, `phone`, `joindate`, `docimage`, `fees`, `status`) VALUES
(1, 'anjana', 55555, 'anjana', 5, 'MBBS', 'anjana@gmail.com', '2024-08-01', '7894561230', '2024-08-28', '336ca872678115731fb02e8c4df3b708_1c36dc8fd894.jpg', 1000, 1),
(2, 'aleena', 66666, 'aleena', 2, 'nursing', 'aleena@gmail.com', '2024-07-29', '1234567890', '2024-09-21', '201a9e6665c4e634a6849be2a120ccf9_f6dd72893fc.jpg', 1500, 1),
(7, 'jerin', 33333, 'jerin', 4, 'MBBS', 'jerinreji357@gmail.com', '2024-09-03', '7894561230', '2024-08-06', '9ee3dd657fbde6aac6bcebbd0fdbc466_2d6bbb2412dd6d1f702e.jpg', 1500, 1),
(8, 'jerin', 33333, 'jerin', 7, 'MBBS', 'jerin@gmail.com', '2024-09-03', '7894561230', '2024-08-06', 'fd379ef9cb250999737cefc6391fcad4_4ec939fe518ede.jpg', 1500, 2);

-- --------------------------------------------------------

--
-- Table structure for table `feedback`
--

DROP TABLE IF EXISTS `feedback`;
CREATE TABLE IF NOT EXISTS `feedback` (
  `fid` int NOT NULL AUTO_INCREMENT,
  `feedback` varchar(255) NOT NULL,
  `docid` int NOT NULL,
  `status` int NOT NULL DEFAULT '1',
  PRIMARY KEY (`fid`)
) ENGINE=MyISAM AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `feedback`
--

INSERT INTO `feedback` (`fid`, `feedback`, `docid`, `status`) VALUES
(1, 'excellent', 2, 1),
(2, 'good', 2, 1);

-- --------------------------------------------------------

--
-- Table structure for table `medical_table`
--

DROP TABLE IF EXISTS `medical_table`;
CREATE TABLE IF NOT EXISTS `medical_table` (
  `mid` int NOT NULL AUTO_INCREMENT,
  `pid` int NOT NULL,
  `disease` varchar(50) NOT NULL,
  `prescription` varchar(50) NOT NULL,
  `docid` int NOT NULL,
  `did` int NOT NULL,
  `slotid` int NOT NULL,
  `adate` varchar(30) NOT NULL,
  `nextap` varchar(20) NOT NULL,
  PRIMARY KEY (`mid`)
) ENGINE=MyISAM AUTO_INCREMENT=106 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `medical_table`
--

INSERT INTO `medical_table` (`mid`, `pid`, `disease`, `prescription`, `docid`, `did`, `slotid`, `adate`, `nextap`) VALUES
(101, 1, 'abcd', 'xyz', 1, 5, 12, '2024-11-20', '2024-11-29'),
(102, 2, 'qswdwsdsa', 'cscdsvsvdsd', 2, 2, 9, '2024-11-25', '2024-11-30'),
(103, 2, 'dsfscsc', 'csdcsvsdvsb', 2, 2, 9, '2024-11-27', '2024-11-28'),
(104, 2, 'dsfscsc', 'csdcsvsdvsb', 2, 2, 9, '2024-11-27', '2024-11-28'),
(105, 1, 'hfhgfhhf', 'hfghfhggfhf', 1, 5, 12, '2024-11-27', '2024-11-28');

-- --------------------------------------------------------

--
-- Table structure for table `patient_table`
--

DROP TABLE IF EXISTS `patient_table`;
CREATE TABLE IF NOT EXISTS `patient_table` (
  `pid` int NOT NULL AUTO_INCREMENT,
  `fname` varchar(20) NOT NULL,
  `lname` varchar(20) NOT NULL,
  `dob` varchar(30) NOT NULL,
  `gender` char(1) CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci NOT NULL,
  `email` varchar(50) NOT NULL,
  `phno` varchar(10) NOT NULL,
  `addr` varchar(30) NOT NULL,
  `pwrd` varchar(30) NOT NULL,
  PRIMARY KEY (`pid`)
) ENGINE=MyISAM AUTO_INCREMENT=12 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `patient_table`
--

INSERT INTO `patient_table` (`pid`, `fname`, `lname`, `dob`, `gender`, `email`, `phno`, `addr`, `pwrd`) VALUES
(1, 'eldhose', 'mathew', '2024-08-01', 'm', 'eldhose@gmail.com', '4567891230', 'eldhfdsjfndsjb', 'eldhose'),
(2, 'peter', 'litto', '2024-08-05', 'm', 'peter@gmail.com', '4561237890', 'sdfewddewd', 'peter'),
(4, 'jerin', 'reji', '2024-10-01', 'm', 'jerin@gmail.com', '1234657891', 'ssdvdsvdsdbvsdnmvbsvbskvdsn', 'jerin'),
(5, 'amal', 'dev', '2024-10-02', 'm', 'amal@gmail.com', '456798123', 'dgfgfhhhtrt', 'amal'),
(6, 'jain', 'benny', '2024-10-01', 'f', 'jain@gmail.com', '0000000000', 'jainndkjasasbjaca', 'jain');

-- --------------------------------------------------------

--
-- Table structure for table `slot_table`
--

DROP TABLE IF EXISTS `slot_table`;
CREATE TABLE IF NOT EXISTS `slot_table` (
  `slotid` int NOT NULL AUTO_INCREMENT,
  `slotname` varchar(30) CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci NOT NULL,
  `status` int NOT NULL DEFAULT '1',
  PRIMARY KEY (`slotid`)
) ENGINE=MyISAM AUTO_INCREMENT=34 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `slot_table`
--

INSERT INTO `slot_table` (`slotid`, `slotname`, `status`) VALUES
(1, '6:30 am - 7 am ', 1),
(2, '7 am - 7:30 am', 1),
(3, '7.30 am - 8 am ', 1),
(4, '8 am - 8:30 pm', 1),
(5, '8:30 am - 9 am', 1),
(6, '9 am - 9:30 am', 1),
(7, '9:30 am - 10 am', 1),
(8, '10 am - 10:30 am', 1),
(9, '10:30 am - 11 am ', 1),
(10, '11 am - 11:30 am', 1),
(11, '11:30 am - 12 pm', 1),
(12, '12 pm - 12:30 pm', 1),
(13, '12:30 pm - 1 pm', 1),
(14, '1 pm - 1:30 pm', 1),
(15, '1:30 pm - 2 pm', 1),
(16, '2 pm - 2:30 pm', 1),
(17, '2:30 pm - 3 pm', 1),
(18, '3 pm - 3:30 pm', 1),
(19, '3:30 pm - 4 pm', 1),
(20, '4 pm - 4:30 pm', 1),
(21, '4:30 pm - 5 pm', 1),
(22, '5 pm - 5:30 pm', 1),
(23, '5:30 pm - 6 pm', 1),
(24, '6 pm - 6:30 pm', 1),
(25, '6:30 pm - 7 pm', 1),
(26, '7 pm - 7:30 pm', 1),
(27, '7:30 pm - 8 pm', 1),
(28, '8 pm - 8:30 pm', 1),
(29, '8:30 pm - 9 pm', 1),
(30, '9 pm - 9:30 pm', 1),
(31, '9:30 pm - 10 pm', 1),
(32, '10 pm - 10:30 pm', 1),
(33, '10:30 pm - 11 pm', 1);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
