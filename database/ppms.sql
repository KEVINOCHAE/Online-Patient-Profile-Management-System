-- phpMyAdmin SQL Dump
-- version 4.8.3
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Jun 09, 2020 at 11:30 AM
-- Server version: 10.1.36-MariaDB
-- PHP Version: 7.2.11

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
SET AUTOCOMMIT = 0;
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `ppms`
--

-- --------------------------------------------------------

--
-- Table structure for table `admin`
--

CREATE TABLE `admin` (
  `id` int(11) NOT NULL,
  `username` varchar(100) NOT NULL,
  `password` varchar(255) N
  OT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

--
-- Dumping data for table `admin`
--

INSERT INTO `admin` (`id`, `username`, `password`) VALUES
(1111, 'k.ochae', '4d62d27f25c52e7012622b245711c531');

-- --------------------------------------------------------

--
-- Table structure for table `booking`
--

CREATE TABLE `booking` (
  `id` int(11) NOT NULL,
  `p_id` int(11) DEFAULT NULL,
  `p_name` varchar(110) NOT NULL,
  `d_id` int(11) DEFAULT NULL,
  `reason` varchar(100) NOT NULL,
  `time` time NOT NULL,
  `date` date NOT NULL,
  `status` int(11) NOT NULL DEFAULT '0',
  `rea_status` int(11) NOT NULL DEFAULT '0',
  `token` varchar(50) NOT NULL,
  `created_on` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

--
-- Dumping data for table `booking`
--

INSERT INTO `booking` (`id`, `p_id`, `p_name`, `d_id`, `reason`, `time`, `date`, `status`, `rea_status`, `token`, `created_on`) VALUES
(29, 24, 'henry afuya', 33, 'X-RAY', '00:12:00', '2020-04-22', 4, 0, 'DE34A6', '2020-04-25 08:29:02'),
(30, 27, 'reba salim', 33, 'CT SCAN', '16:55:00', '2021-04-15', 4, 0, 'DD367E6', '2020-04-26 07:33:02'),
(31, 27, 'reba salim', 33, 'MRI', '04:37:00', '2017-04-19', 4, 0, 'D7A7E49', '2020-04-22 20:31:10'),
(32, 27, 'reba salim', 33, 'CT SCAN', '20:09:00', '2015-04-15', 6, 0, '0EBA86C', '2020-04-22 16:03:05'),
(33, 27, 'reba salim', 33, 'X-RAY', '16:55:00', '2021-04-07', 4, 0, '953989A', '2020-05-17 13:15:57'),
(34, 24, 'henry afuya', 33, 'X-RAY', '12:33:00', '2020-04-29', 4, 0, '6E13873', '2020-04-22 20:39:48'),
(35, 24, 'henry afuya', 33, 'MRI', '14:34:00', '2020-04-23', 4, 0, '69D39B4', '2020-04-26 08:05:20'),
(36, 24, 'henry afuya', 33, 'CT SCAN', '15:45:00', '2020-04-25', 4, 0, 'C5FFE27', '2020-04-26 08:05:24'),
(37, 24, 'henry afuya', 33, 'MRI', '16:57:00', '2020-04-10', 4, 0, 'F890D04', '2020-04-22 20:30:55'),
(38, 24, 'henry afuya', 33, 'MRI', '14:43:00', '2020-04-21', 1, 0, 'DDD29EB', '2020-05-19 16:20:09'),
(39, 24, 'henry afuya', 33, 'CT SCAN', '02:34:00', '2020-04-04', 4, 0, '53F3DEE', '2020-04-22 20:37:43'),
(40, 24, 'henry afuya', 33, 'MRI', '19:07:00', '2020-05-09', 4, 0, '8F5A4E9', '2020-04-25 08:28:53'),
(41, 24, 'henry afuya', 33, 'X-RAY', '02:13:00', '2020-04-30', 4, 0, '813F8C8', '2020-04-26 07:32:56'),
(42, 24, 'henry afuya', 33, 'MRI', '01:32:00', '2020-05-08', 4, 0, 'E9A76BD', '2020-04-22 20:23:26'),
(43, 24, 'henry afuya', 33, 'CONSULTANT', '00:34:00', '2020-04-24', 4, 0, '1EC012F', '2020-04-25 08:29:06'),
(44, 27, 'reba salim', 35, 'CONSULTANT', '12:33:00', '2020-04-24', 3, 0, 'EC40039', '2020-04-24 11:06:19'),
(45, 27, 'reba salim', 35, 'MRI', '14:35:00', '2020-04-30', 0, 0, 'B7DED72', '2020-04-24 11:02:31'),
(46, 27, 'reba salim', 35, 'CT SCAN', '00:34:00', '2020-04-13', 1, 0, '0B6E5A6', '2020-04-24 11:03:22'),
(47, 27, 'reba salim', 33, 'X-RAY', '00:23:00', '2020-04-20', 4, 0, 'A085F16', '2020-04-26 08:05:28'),
(48, 27, 'reba salim', 33, 'MRI', '12:07:00', '2020-04-30', 4, 0, 'EB89DCE', '2020-05-03 07:12:45'),
(49, 27, 'reba salim', 33, 'X-RAY', '02:34:00', '2020-04-02', 4, 0, '2B2B53C', '2020-04-26 08:05:32'),
(50, 27, 'reba salim', 33, 'CT SCAN', '00:09:00', '2020-04-13', 4, 0, '15389F3', '2020-05-03 07:11:07'),
(51, 27, 'reba salim', 33, 'CT SCAN', '03:44:00', '2020-04-30', 4, 0, '993F565', '2020-05-17 12:55:02'),
(52, 27, 'reba salim', 33, 'MRI', '09:09:00', '2020-05-01', 4, 0, '5EA36E9', '2020-04-26 08:05:17'),
(53, 27, 'reba salim', 33, 'X-RAY', '04:55:00', '2020-05-09', 0, 0, 'C859E2D', '2020-04-26 07:36:05'),
(54, 27, 'reba salim', 33, 'MRI', '20:09:00', '2020-04-27', 1, 0, '298DBB3', '2020-05-04 11:48:14'),
(55, 27, 'reba salim', 33, 'CT SCAN', '02:33:00', '2020-05-20', 4, 0, '7076699', '2020-04-26 08:04:23'),
(56, 24, 'henry afuya', 42, 'MRI', '03:43:00', '2020-06-06', 0, 0, 'DE01875', '2020-05-02 20:04:47'),
(57, 24, 'henry afuya', 53, 'CONSULTANT', '06:55:00', '2020-05-03', 0, 0, 'CDE3175', '2020-05-03 06:55:54');

-- --------------------------------------------------------

--
-- Table structure for table `doctor`
--

CREATE TABLE `doctor` (
  `d_id` int(11) NOT NULL,
  `dname` varchar(50) NOT NULL,
  `idno` int(11) NOT NULL,
  `email` varchar(255) NOT NULL,
  `password` varchar(255) NOT NULL,
  `doctype` varchar(20) NOT NULL,
  `pic` varchar(110) NOT NULL,
  `age` int(11) NOT NULL,
  `sex` varchar(100) NOT NULL,
  `phone` int(25) NOT NULL,
  `dfield` varchar(255) NOT NULL,
  `status` int(11) NOT NULL DEFAULT '0',
  `Availability` int(11) NOT NULL DEFAULT '1',
  `date` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=MyISAM DEFAULT CHARSET=latin1;

--
-- Dumping data for table `doctor`
--

INSERT INTO `doctor` (`d_id`, `dname`, `idno`, `email`, `password`, `doctype`, `pic`, `age`, `sex`, `phone`, `dfield`, `status`, `Availability`, `date`) VALUES
(33, 'henry bulimo', 0, 'afuya.b@gmail.com', '857767f520b7adad1b16ea8b9c164ecd71bbdeaa', '', '2020.01.15Koala.jpg', 26, 'M', 700622298, 'dentist', 2, 1, '2020-05-19 11:18:25'),
(39, 'enock maembe', 0, 'enock@gmail.com', '4456d0bcde17f2280b93877cff7b3c36', '', '', 45, 'm', 787545454, '', 4, 1, '2020-05-04 11:47:59'),
(40, 'sarah ayoma', 0, 'sa@yahoo.com', '4456d0bcde17f2280b93877cff7b3c36', '', '', 120, 'f', 723212333, '', 2, 1, '2020-05-02 19:57:00'),
(42, 'sarah ayoma', 0, 'sa@yahoo.com', '4456d0bcde17f2280b93877cff7b3c36', '', '', 120, 'f', 723212333, '', 1, 1, '2020-04-25 01:37:02'),
(44, 'sarah ayoma', 0, 'sa@yahoo.com', '4456d0bcde17f2280b93877cff7b3c36', '', '', 120, 'f', 723212333, '', 4, 1, '2020-04-26 07:52:14'),
(45, 'enock maembe', 0, 'enock@gmail.com', '4456d0bcde17f2280b93877cff7b3c36', '', '', 45, 'm', 787545454, '', 4, 1, '2020-04-26 03:47:37'),
(46, 'sarah ayoma', 0, 'sa@yahoo.com', '4456d0bcde17f2280b93877cff7b3c36', '', '', 120, 'f', 723212333, '', 4, 1, '2020-05-02 19:56:48'),
(47, 'enock maembe', 0, 'enock@gmail.com', '4456d0bcde17f2280b93877cff7b3c36', '', '', 45, 'm', 787545454, '', 1, 1, '2020-05-04 10:34:44'),
(48, 'sarah ayoma', 0, 'sa@yahoo.com', '4456d0bcde17f2280b93877cff7b3c36', '', '', 120, 'f', 723212333, '', 2, 1, '2020-05-19 12:37:21'),
(49, 'enock maembe', 0, 'enock@gmail.com', '4456d0bcde17f2280b93877cff7b3c36', '', '', 45, 'm', 787545454, '', 2, 1, '2020-04-30 11:51:10'),
(50, 'sarah ayoma', 0, 'sa@yahoo.com', '4456d0bcde17f2280b93877cff7b3c36', '', '', 120, 'f', 723212333, '', 2, 1, '2020-05-02 14:22:32'),
(53, 'joj orwa', 0, 'joji@joji.joji', '857767f520b7adad1b16ea8b9c164ecd71bbdeaa', 'License', 'IMG-20191214-WA0016.jpeg', 46, 'M', 700845448, 'nutritionalist', 2, 1, '2020-04-30 11:58:44'),
(55, 'charity Achieng', 0, 'chartzachie@gmail.com', '857767f520b7adad1b16ea8b9c164ecd71bbdeaa', 'Certificate', 'kcharity3.jpg', 30, 'F', 2147483647, 'Dentist', 0, 1, '2020-05-19 13:10:53'),
(56, 'manucho mabomu', 0, 'andoi@gmail.com', '857767f520b7adad1b16ea8b9c164ecd71bbdeaa', 'Certificate', 'Multithreading and Multiplexing.docx', 24, 'M', 2147483647, 'Dentist', 0, 1, '2020-05-19 13:22:00'),
(57, 'Dr. Kevin Ochae', 0, 'kevinochae.ko@gmail.com', '857767f520b7adad1b16ea8b9c164ecd71bbdeaa', 'License', 'Cv_kevin_ochae2.pdf', 30, 'M', 703943236, 'psychiatrist', 0, 1, '2020-05-20 03:21:11'),
(58, 'happy arita', 0, 'happyarita@gmail.com', '857767f520b7adad1b16ea8b9c164ecd71bbdeaa', 'License', 'PMS FINAL.pdf', 18, 'F', 702278632, 'psychiatrist', 0, 1, '2020-05-21 12:28:31');

-- --------------------------------------------------------

--
-- Table structure for table `issue`
--

CREATE TABLE `issue` (
  `id` int(11) NOT NULL,
  `p_id` int(11) NOT NULL,
  `cdiagno` varchar(255) NOT NULL,
  `sex` varchar(255) NOT NULL,
  `diagno` varchar(255) NOT NULL,
  `med` varchar(255) NOT NULL,
  `dname` varchar(255) NOT NULL,
  `time` time NOT NULL,
  `cdate` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `ndate` varchar(255) NOT NULL
) ENGINE=MyISAM DEFAULT CHARSET=latin1;

--
-- Dumping data for table `issue`
--

INSERT INTO `issue` (`id`, `p_id`, `cdiagno`, `sex`, `diagno`, `med`, `dname`, `time`, `cdate`, `ndate`) VALUES
(28, 24, 'malaria', '', 'urine test, temperature, stool, raspiratory', 'malaria tablets', 'henry bulimo', '11:13:00', '2020-04-19 09:56:30', '2020-04-20'),
(29, 24, 'tuberclosis', 'male', 'ct scan', 'tb tablets', 'henry bulimo', '23:11:00', '2020-04-19 10:01:11', '2020-04-20'),
(38, 25, 'Tomography', 'male', 'urine test, temperature, stool, raspiratory', 'tomography tabs', 'Henry Bulimo', '11:23:00', '2020-04-19 18:41:07', '2020-04-21'),
(96, 33, 'cvcv', 'M', 'cvcv', 'cvcv', 'Admin', '09:04:00', '2020-05-02 20:02:33', '2020-05-04'),
(95, 33, 'bhbsjb ', 'M', 'jndn', ' bjjn', 'Admin', '03:23:00', '2020-04-23 20:19:41', '2020-04-23'),
(94, 27, 'tuberclosis', 'female', 'ct scan, chest xray', 'paracetamol, 2x3', 'Admin', '12:34:00', '2020-04-23 11:44:00', '2020-04-23'),
(93, 24, 'tugyu', 'male', 'uhi', 'yguyi', 'Admin', '02:35:00', '2020-04-23 11:36:53', '2020-05-05');

-- --------------------------------------------------------

--
-- Table structure for table `patient`
--

CREATE TABLE `patient` (
  `p_id` int(11) NOT NULL,
  `email` varchar(255) NOT NULL,
  `password` varchar(255) DEFAULT NULL,
  `pic` blob NOT NULL,
  `name` varchar(255) DEFAULT NULL,
  `age` varchar(255) DEFAULT NULL,
  `sex` varchar(255) DEFAULT NULL,
  `primaryD` varchar(255) DEFAULT NULL,
  `date` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=MyISAM DEFAULT CHARSET=latin1;

--
-- Dumping data for table `patient`
--

INSERT INTO `patient` (`p_id`, `email`, `password`, `pic`, `name`, `age`, `sex`, `primaryD`, `date`) VALUES
(24, 'afuya.b@gmail.com', '857767f520b7adad1b16ea8b9c164ecd71bbdeaa', 0x323032302e30312e31354b6f616c612e6a7067, 'henry afuya', '26', 'male', 'sijui ata', '2020-04-20 10:03:22'),
(25, 'afuya.c@gmail.com', '857767f520b7adad1b16ea8b9c164ecd71bbdeaa', 0x494d472d32303139313231342d5741303031362e6a706567, 'masasi risasi', '12', 'male', 'maleria', '2020-04-20 10:03:22'),
(27, 'reba@yahoo.com', '857767f520b7adad1b16ea8b9c164ecd71bbdeaa', 0x312e6a7067, 'reba salim', '56', 'female', 'high fever, flu, sneezing', '2020-04-20 10:03:22'),
(28, 'dorcus@gmail.com', '857767f520b7adad1b16ea8b9c164ecd71bbdeaa', 0x61646d696e322e6a7067, 'dorcus teddy', '27', 'female', 'typhoid', '2020-04-20 10:03:22'),
(33, 's@s.s', '857767f520b7adad1b16ea8b9c164ecd71bbdeaa', 0x6167656e742d322e6a7067, 'EVANS MOKAYA', '23', 'M', 'skin rashes', '2020-04-20 10:41:41'),
(34, 'happyarita@gmail.com', '857767f520b7adad1b16ea8b9c164ecd71bbdeaa', 0x504d532046494e414c2e706466, 'Happy Arita', '24', 'F', 'Neck pain', '2020-05-21 12:49:24');

-- --------------------------------------------------------

--
-- Table structure for table `report`
--

CREATE TABLE `report` (
  `id` int(11) NOT NULL,
  `p_id` int(11) NOT NULL,
  `rname` varchar(255) NOT NULL,
  `file` varchar(255) NOT NULL,
  `uname` varchar(110) NOT NULL,
  `date` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=MyISAM DEFAULT CHARSET=latin1;

--
-- Dumping data for table `report`
--

INSERT INTO `report` (`id`, `p_id`, `rname`, `file`, `uname`, `date`) VALUES
(1, 20, 'Biochemistry', 'Biochemistry.pdf', '', '0000-00-00 00:00:00'),
(2, 20, 'Dehydroepiandrosteron', 'Dehydroepiandrosteron Sulfate.pdf', '', '0000-00-00 00:00:00'),
(3, 20, 'Hematology', 'Hematology.pdf', '', '0000-00-00 00:00:00'),
(4, 20, 'Lipid Profile', 'Lipid Profile - Serum.pdf', '', '0000-00-00 00:00:00'),
(5, 20, 'Liver Function', 'Liver Function Test.pdf', '', '0000-00-00 00:00:00'),
(6, 21, 'Biochemistry', 'biochemistry report.pdf', '', '0000-00-00 00:00:00'),
(7, 21, 'culture test', 'culture test.pdf', '', '0000-00-00 00:00:00'),
(8, 21, 'Doppler study', 'Doppler study.pdf', '', '0000-00-00 00:00:00'),
(9, 21, 'hormone report', 'hormone report.pdf', '', '0000-00-00 00:00:00'),
(10, 21, 'tomography report', 'tomography report.pdf', '', '0000-00-00 00:00:00'),
(11, 14, 'Biochemical_analysis', 'Biochemical_analysis_report.pdf', '', '0000-00-00 00:00:00'),
(12, 14, 'Hematological_report', 'Hematological_report.pdf', '', '0000-00-00 00:00:00'),
(13, 14, 'Hematology_report-2', 'Hematology_report-2.pdf', '', '0000-00-00 00:00:00'),
(31, 27, 'alarm', 'alarm.png', 'self', '2020-04-20 06:18:21'),
(29, 24, 'mucus tezt result', 'admin1.jpg', 'self', '2020-04-19 16:16:18'),
(28, 24, 'urine test results', 'in10.jpg', 'henry bulimo', '2020-04-19 16:06:28'),
(37, 27, 'upload by tst', 'Online Property Management System.pdf', 'Admin', '2020-04-23 11:41:44'),
(36, 27, 'urine test results', '[Bookflare.net] - Hacking Into Computer Systems - A Beginners Guide (1).epub', 'Admin', '2020-04-23 11:39:05'),
(38, 24, 'mariam report', 'gretner.pdf', 'Admin', '2020-04-23 12:02:05'),
(45, 33, 'public key', 'Lesson 5 PUBLIC- KEY CRYPTOGRAPHY updated.doc', 'Admin', '2020-05-02 20:02:51'),
(44, 33, 'public key', 'Lesson 5 PUBLIC- KEY CRYPTOGRAPHY updated.doc', 'Admin', '2020-05-02 20:01:44'),
(42, 33, 'hj', '[Bookflare.net] - Hacking Into Computer Systems - A Beginners Guide (1).epub', 'Admin', '2020-04-25 07:11:02');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `admin`
--
ALTER TABLE `admin`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `booking`
--
ALTER TABLE `booking`
  ADD PRIMARY KEY (`id`),
  ADD KEY `p_id` (`p_id`),
  ADD KEY `d_id` (`d_id`);

--
-- Indexes for table `doctor`
--
ALTER TABLE `doctor`
  ADD PRIMARY KEY (`d_id`);

--
-- Indexes for table `issue`
--
ALTER TABLE `issue`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `patient`
--
ALTER TABLE `patient`
  ADD PRIMARY KEY (`p_id`);

--
-- Indexes for table `report`
--
ALTER TABLE `report`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `admin`
--
ALTER TABLE `admin`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=1112;

--
-- AUTO_INCREMENT for table `booking`
--
ALTER TABLE `booking`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=58;

--
-- AUTO_INCREMENT for table `doctor`
--
ALTER TABLE `doctor`
  MODIFY `d_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=59;

--
-- AUTO_INCREMENT for table `issue`
--
ALTER TABLE `issue`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=97;

--
-- AUTO_INCREMENT for table `patient`
--
ALTER TABLE `patient`
  MODIFY `p_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=35;

--
-- AUTO_INCREMENT for table `report`
--
ALTER TABLE `report`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=46;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
