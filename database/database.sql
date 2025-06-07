-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Jun 07, 2025 at 05:17 PM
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
-- Database: `simrs`
--

-- --------------------------------------------------------

--
-- Table structure for table `admin`
--

CREATE TABLE `admin` (
  `aemail` varchar(100) NOT NULL,
  `apassword` varchar(200) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `admin`
--

INSERT INTO `admin` (`aemail`, `apassword`) VALUES
('superadmin@simrs.com', 'password12345');

-- --------------------------------------------------------

--
-- Table structure for table `appointment`
--

CREATE TABLE `appointment` (
  `appoid` int(10) NOT NULL,
  `pid` int(10) NOT NULL,
  `apponum` int(5) NOT NULL,
  `scheduleid` int(10) NOT NULL,
  `status` varchar(100) NOT NULL,
  `appodate` date NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `appointment`
--

INSERT INTO `appointment` (`appoid`, `pid`, `apponum`, `scheduleid`, `status`, `appodate`) VALUES
(1, 1, 1, 1, 'finished', '0000-00-00'),
(2, 1, 2, 1, 'finished', '0000-00-00'),
(3, 1, 1, 6, 'finished', '0000-00-00'),
(4, 1, 1, 5, 'finished', '0000-00-00'),
(5, 2, 1, 7, 'finished', '0000-00-00');

-- --------------------------------------------------------

--
-- Table structure for table `appointment_history`
--

CREATE TABLE `appointment_history` (
  `appoid` int(10) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `appointment_history`
--

INSERT INTO `appointment_history` (`appoid`) VALUES
(1),
(2),
(3),
(4),
(5);

-- --------------------------------------------------------

--
-- Table structure for table `doctor`
--

CREATE TABLE `doctor` (
  `docid` int(10) NOT NULL,
  `docemail` varchar(100) NOT NULL,
  `docname` varchar(200) NOT NULL,
  `docpassword` varchar(100) NOT NULL,
  `docnic` bigint(16) NOT NULL,
  `doctel` varchar(15) NOT NULL,
  `specialties` int(2) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `doctor`
--

INSERT INTO `doctor` (`docid`, `docemail`, `docname`, `docpassword`, `docnic`, `doctel`, `specialties`) VALUES
(1, 'doctor@simrs.com', 'dr. Desi Pratiwi Sitorus, MARS', 'password12345', 3271044702980012, '0821824731', 18),
(2, 'andi.wijaya@example.com', 'dr. Andi Wijaya', 'password12345', 3175091201980001, '081234567890', 2),
(3, 'sri.lestari@example.com', 'dr. Sri Lestari', 'password12345', 3276011502870002, '081223344556', 3),
(4, 'budi.santoso@example.com', 'dr. Budi Santoso', 'password12345', 3377020403900003, '081298765432', 19),
(5, 'ratna.dewi@example.com', 'dr. Ratna Dewi', 'password12345', 3478032205920004, '081212345678', 13),
(6, 'joko.prabowo@example.com', 'dr. Joko Prabowo', 'password12345', 3579041806830005, '081234443321', 10),
(7, 'lina.mulyani@example.com', 'dr. Lina Mulyani', 'password12345', 3678050604850006, '081212987654', 54),
(8, 'agus.hartono@example.com', 'dr. Agus Hartono', 'password12345', 3779061903770007, '081256789012', 45),
(9, 'fitri.handayani@example.com', 'dr. Fitri Handayani', 'password12345', 3870072705800008, '081278901234', 29),
(10, 'eko.susanto@example.com', 'dr. Eko Susanto', 'password12345', 3971083006810009, '081267890123', 11);

-- --------------------------------------------------------

--
-- Table structure for table `medicine`
--

CREATE TABLE `medicine` (
  `medicineid` int(10) NOT NULL,
  `mname` varchar(200) NOT NULL,
  `stock` int(10) NOT NULL,
  `price` decimal(10,2) NOT NULL,
  `categoryid` int(10) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `medicine`
--

INSERT INTO `medicine` (`medicineid`, `mname`, `stock`, `price`, `categoryid`) VALUES
(1, 'Paracetamol', 90, 5000.00, 1),
(2, 'Amoxicillin', 100, 15000.00, 2),
(3, 'Diphenhydramine', 100, 8000.00, 3),
(4, 'Vitamin C', 100, 12000.00, 4),
(6, 'Ibuprofen Lysine', 100, 32000.00, 1);

-- --------------------------------------------------------

--
-- Table structure for table `medicine_category`
--

CREATE TABLE `medicine_category` (
  `categoryid` int(10) NOT NULL,
  `cname` varchar(255) NOT NULL,
  `cdesc` text NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `medicine_category`
--

INSERT INTO `medicine_category` (`categoryid`, `cname`, `cdesc`) VALUES
(1, 'Painkiller', 'Medicines used to relieve pain'),
(2, 'Antibiotic', 'Medicines used to treat bacterial infections'),
(3, 'Antihistamine', 'Medicines used for allergy relief'),
(4, 'Vitamins', 'Health supplements to improve well-being'),
(6, 'Analgesic', 'Medicines used to relieve pain without affecting consciousness'),
(7, 'Antiviral', 'Medicines used to treat viral infections by inhibiting the growth of viruses'),
(8, 'Antacid', 'Medicines used to neutralize stomach acid and relieve heartburn or indigestion');

-- --------------------------------------------------------

--
-- Table structure for table `medicine_request`
--

CREATE TABLE `medicine_request` (
  `medreqid` int(10) NOT NULL,
  `parid` int(11) DEFAULT NULL,
  `preid` int(10) NOT NULL,
  `medicineid` int(10) NOT NULL,
  `amount` bigint(100) NOT NULL,
  `reqdesc` text NOT NULL,
  `status` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `medicine_request`
--

INSERT INTO `medicine_request` (`medreqid`, `parid`, `preid`, `medicineid`, `amount`, `reqdesc`, `status`) VALUES
(1, NULL, 1, 1, 5, '2x sehari setelah makan', 'pending'),
(2, NULL, 1, 4, 5, '1x dalam 2 hari setelah makan', 'pending'),
(3, 1, 2, 1, 10, '3x sehari.', 'approved');

-- --------------------------------------------------------

--
-- Table structure for table `patient`
--

CREATE TABLE `patient` (
  `pid` int(10) NOT NULL,
  `pemail` varchar(100) NOT NULL,
  `pname` varchar(200) NOT NULL,
  `ppassword` varchar(100) NOT NULL,
  `paddress` varchar(255) NOT NULL,
  `pnic` bigint(16) NOT NULL,
  `pdob` date NOT NULL,
  `ptel` varchar(15) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `patient`
--

INSERT INTO `patient` (`pid`, `pemail`, `pname`, `ppassword`, `paddress`, `pnic`, `pdob`, `ptel`) VALUES
(1, 'galang@gmail.com', ' Galang Indra Dewanto', 'qwerty', 'Jakarta Timur', 3507049091391381, '1996-06-09', '081223396455'),
(2, 'gid@gmai.com', ' ', 'qwerty', '', 0, '0000-00-00', '082293232818');

-- --------------------------------------------------------

--
-- Table structure for table `pharmacist`
--

CREATE TABLE `pharmacist` (
  `parid` int(10) NOT NULL,
  `paremail` varchar(100) NOT NULL,
  `parname` varchar(200) NOT NULL,
  `parpassword` varchar(100) NOT NULL,
  `parnic` bigint(16) NOT NULL,
  `partel` varchar(15) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `pharmacist`
--

INSERT INTO `pharmacist` (`parid`, `paremail`, `parname`, `parpassword`, `parnic`, `partel`) VALUES
(1, 'pharmacist@simrs.com', ' Galang Indra Dewanto', 'password12345', 3271044702980012, '081298765435');

-- --------------------------------------------------------

--
-- Table structure for table `prescription`
--

CREATE TABLE `prescription` (
  `preid` int(10) NOT NULL,
  `appoid` int(10) NOT NULL,
  `docid` int(10) NOT NULL,
  `predesc` text NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `prescription`
--

INSERT INTO `prescription` (`preid`, `appoid`, `docid`, `predesc`) VALUES
(1, 3, 1, 'Headache'),
(2, 4, 1, 'Sakit kepala');

-- --------------------------------------------------------

--
-- Table structure for table `schedule`
--

CREATE TABLE `schedule` (
  `scheduleid` int(10) NOT NULL,
  `docid` int(10) NOT NULL,
  `title` varchar(200) NOT NULL,
  `scheduledate` date NOT NULL,
  `scheduletime` time NOT NULL,
  `nop` int(5) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `schedule`
--

INSERT INTO `schedule` (`scheduleid`, `docid`, `title`, `scheduledate`, `scheduletime`, `nop`) VALUES
(1, 1, '1', '2025-06-09', '08:00:00', 4),
(2, 1, '2', '2025-06-09', '09:00:00', 4),
(3, 1, '3', '2025-06-09', '10:00:00', 4),
(4, 1, '4', '2025-06-09', '11:00:00', 4),
(5, 1, '5', '2025-06-09', '12:00:00', 4),
(6, 1, '6', '2025-06-09', '13:00:00', 4),
(7, 1, '7', '2025-06-09', '14:00:00', 4),
(8, 2, '1', '2025-06-09', '15:00:00', 4),
(9, 2, '2', '2025-06-09', '16:00:00', 4),
(10, 2, '3', '2025-06-09', '17:00:00', 4),
(11, 2, '4', '2025-06-09', '18:00:00', 4),
(12, 2, '5', '2025-06-09', '19:00:00', 4),
(13, 2, '6', '2025-06-09', '20:00:00', 4),
(14, 2, '7', '2025-06-09', '21:00:00', 4),
(15, 3, '1', '2025-06-09', '22:00:00', 4),
(16, 3, '2', '2025-06-09', '23:00:00', 4),
(17, 3, '3', '2025-06-10', '00:00:00', 4),
(18, 3, '4', '2025-06-10', '01:00:00', 4),
(19, 3, '5', '2025-06-10', '02:00:00', 4),
(20, 3, '6', '2025-06-10', '03:00:00', 4),
(21, 3, '7', '2025-06-10', '04:00:00', 4),
(22, 4, '1', '2025-06-10', '05:00:00', 4),
(23, 4, '2', '2025-06-10', '06:00:00', 4),
(24, 4, '3', '2025-06-10', '07:00:00', 4),
(25, 4, '4', '2025-06-10', '08:00:00', 4),
(26, 4, '5', '2025-06-10', '09:00:00', 4),
(27, 4, '6', '2025-06-10', '10:00:00', 4),
(28, 4, '7', '2025-06-10', '11:00:00', 4),
(29, 5, '1', '2025-06-10', '12:00:00', 4),
(30, 5, '2', '2025-06-10', '13:00:00', 4),
(31, 5, '3', '2025-06-10', '14:00:00', 4),
(32, 5, '4', '2025-06-10', '15:00:00', 4),
(33, 5, '5', '2025-06-10', '16:00:00', 4),
(34, 5, '6', '2025-06-10', '17:00:00', 4),
(35, 5, '7', '2025-06-10', '18:00:00', 4),
(36, 6, '1', '2025-06-10', '19:00:00', 4),
(37, 6, '2', '2025-06-10', '20:00:00', 4),
(38, 6, '3', '2025-06-10', '21:00:00', 4),
(39, 6, '4', '2025-06-10', '22:00:00', 4),
(40, 6, '5', '2025-06-10', '23:00:00', 4),
(41, 6, '6', '2025-06-11', '00:00:00', 4),
(42, 6, '7', '2025-06-11', '01:00:00', 4),
(43, 7, '1', '2025-06-11', '02:00:00', 4),
(44, 7, '2', '2025-06-11', '03:00:00', 4),
(45, 7, '3', '2025-06-11', '04:00:00', 4),
(46, 7, '4', '2025-06-11', '05:00:00', 4),
(47, 7, '5', '2025-06-11', '06:00:00', 4),
(48, 7, '6', '2025-06-11', '07:00:00', 4),
(49, 7, '7', '2025-06-11', '08:00:00', 4),
(50, 8, '1', '2025-06-11', '09:00:00', 4),
(51, 8, '2', '2025-06-11', '10:00:00', 4),
(52, 8, '3', '2025-06-11', '11:00:00', 4),
(53, 8, '4', '2025-06-11', '12:00:00', 4),
(54, 8, '5', '2025-06-11', '13:00:00', 4),
(55, 8, '6', '2025-06-11', '14:00:00', 4),
(56, 8, '7', '2025-06-11', '15:00:00', 4),
(57, 9, '1', '2025-06-11', '16:00:00', 4),
(58, 9, '2', '2025-06-11', '17:00:00', 4),
(59, 9, '3', '2025-06-11', '18:00:00', 4),
(60, 9, '4', '2025-06-11', '19:00:00', 4),
(61, 9, '5', '2025-06-11', '20:00:00', 4),
(62, 9, '6', '2025-06-11', '21:00:00', 4),
(63, 9, '7', '2025-06-11', '22:00:00', 4),
(64, 10, '1', '2025-06-11', '23:00:00', 4),
(65, 10, '2', '2025-06-12', '00:00:00', 4),
(66, 10, '3', '2025-06-12', '01:00:00', 4),
(67, 10, '4', '2025-06-12', '02:00:00', 4),
(68, 10, '5', '2025-06-12', '03:00:00', 4),
(69, 10, '6', '2025-06-12', '04:00:00', 4),
(70, 10, '7', '2025-06-12', '05:00:00', 4);

-- --------------------------------------------------------

--
-- Table structure for table `specialties`
--

CREATE TABLE `specialties` (
  `id` int(2) NOT NULL,
  `sname` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `specialties`
--

INSERT INTO `specialties` (`id`, `sname`) VALUES
(1, 'Accident and emergency medicine'),
(2, 'Allergology'),
(3, 'Anaesthetics'),
(4, 'Biological hematology'),
(5, 'Cardiology'),
(6, 'Child psychiatry'),
(7, 'Clinical biology'),
(8, 'Clinical chemistry'),
(9, 'Clinical neurophysiology'),
(10, 'Clinical radiology'),
(11, 'Dental, oral and maxillo-facial surgery'),
(12, 'Dermato-venerology'),
(13, 'Dermatology'),
(14, 'Endocrinology'),
(15, 'Gastro-enterologic surgery'),
(16, 'Gastroenterology'),
(17, 'General hematology'),
(18, 'General Practice'),
(19, 'General surgery'),
(20, 'Geriatrics'),
(21, 'Immunology'),
(22, 'Infectious diseases'),
(23, 'Internal medicine'),
(24, 'Laboratory medicine'),
(25, 'Maxillo-facial surgery'),
(26, 'Microbiology'),
(27, 'Nephrology'),
(28, 'Neuro-psychiatry'),
(29, 'Neurology'),
(30, 'Neurosurgery'),
(31, 'Nuclear medicine'),
(32, 'Obstetrics and gynecology'),
(33, 'Occupational medicine'),
(34, 'Ophthalmology'),
(35, 'Orthopaedics'),
(36, 'Otorhinolaryngology'),
(37, 'Paediatric surgery'),
(38, 'Paediatrics'),
(39, 'Pathology'),
(40, 'Pharmacology'),
(41, 'Physical medicine and rehabilitation'),
(42, 'Plastic surgery'),
(43, 'Podiatric Medicine'),
(44, 'Podiatric Surgery'),
(45, 'Psychiatry'),
(46, 'Public health and Preventive Medicine'),
(47, 'Radiology'),
(48, 'Radiotherapy'),
(49, 'Respiratory medicine'),
(50, 'Rheumatology'),
(51, 'Stomatology'),
(52, 'Thoracic surgery'),
(53, 'Tropical medicine'),
(54, 'Urology'),
(55, 'Vascular surgery'),
(56, 'Venereology');

-- --------------------------------------------------------

--
-- Table structure for table `webuser`
--

CREATE TABLE `webuser` (
  `email` varchar(100) NOT NULL,
  `usertype` varchar(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `webuser`
--

INSERT INTO `webuser` (`email`, `usertype`) VALUES
('agus.hartono@example.com', 'd'),
('andi.wijaya@example.com', 'd'),
('budi.santoso@example.com', 'd'),
('doctor@simrs.com', 'd'),
('eko.susanto@example.com', 'd'),
('fitri.handayani@example.com', 'd'),
('galang@gmail.com', 'p'),
('gid@gmai.com', 'p'),
('joko.prabowo@example.com', 'd'),
('lina.mulyani@example.com', 'd'),
('pharmacist@simrs.com', 'ph'),
('ratna.dewi@example.com', 'd'),
('sri.lestari@example.com', 'd'),
('superadmin@simrs.com', 'a');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `admin`
--
ALTER TABLE `admin`
  ADD PRIMARY KEY (`aemail`);

--
-- Indexes for table `appointment`
--
ALTER TABLE `appointment`
  ADD PRIMARY KEY (`appoid`),
  ADD KEY `pid` (`pid`),
  ADD KEY `scheduleid` (`scheduleid`);

--
-- Indexes for table `appointment_history`
--
ALTER TABLE `appointment_history`
  ADD KEY `appoid` (`appoid`);

--
-- Indexes for table `doctor`
--
ALTER TABLE `doctor`
  ADD PRIMARY KEY (`docid`),
  ADD KEY `docemail` (`docemail`),
  ADD KEY `specialties` (`specialties`);

--
-- Indexes for table `medicine`
--
ALTER TABLE `medicine`
  ADD PRIMARY KEY (`medicineid`),
  ADD KEY `category_id` (`categoryid`);

--
-- Indexes for table `medicine_category`
--
ALTER TABLE `medicine_category`
  ADD PRIMARY KEY (`categoryid`);

--
-- Indexes for table `medicine_request`
--
ALTER TABLE `medicine_request`
  ADD PRIMARY KEY (`medreqid`),
  ADD KEY `parid` (`parid`),
  ADD KEY `preid` (`preid`),
  ADD KEY `medicineid` (`medicineid`);

--
-- Indexes for table `patient`
--
ALTER TABLE `patient`
  ADD PRIMARY KEY (`pid`),
  ADD KEY `pemail` (`pemail`);

--
-- Indexes for table `pharmacist`
--
ALTER TABLE `pharmacist`
  ADD PRIMARY KEY (`parid`),
  ADD KEY `paremail` (`paremail`);

--
-- Indexes for table `prescription`
--
ALTER TABLE `prescription`
  ADD PRIMARY KEY (`preid`),
  ADD KEY `docid` (`docid`),
  ADD KEY `appoid` (`appoid`);

--
-- Indexes for table `schedule`
--
ALTER TABLE `schedule`
  ADD PRIMARY KEY (`scheduleid`),
  ADD KEY `docid` (`docid`);

--
-- Indexes for table `specialties`
--
ALTER TABLE `specialties`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `webuser`
--
ALTER TABLE `webuser`
  ADD PRIMARY KEY (`email`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `appointment`
--
ALTER TABLE `appointment`
  MODIFY `appoid` int(10) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `doctor`
--
ALTER TABLE `doctor`
  MODIFY `docid` int(10) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT for table `medicine`
--
ALTER TABLE `medicine`
  MODIFY `medicineid` int(10) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `medicine_category`
--
ALTER TABLE `medicine_category`
  MODIFY `categoryid` int(10) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT for table `medicine_request`
--
ALTER TABLE `medicine_request`
  MODIFY `medreqid` int(10) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `patient`
--
ALTER TABLE `patient`
  MODIFY `pid` int(10) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `pharmacist`
--
ALTER TABLE `pharmacist`
  MODIFY `parid` int(10) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `prescription`
--
ALTER TABLE `prescription`
  MODIFY `preid` int(10) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `schedule`
--
ALTER TABLE `schedule`
  MODIFY `scheduleid` int(10) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=83;

--
-- AUTO_INCREMENT for table `specialties`
--
ALTER TABLE `specialties`
  MODIFY `id` int(2) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=57;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `admin`
--
ALTER TABLE `admin`
  ADD CONSTRAINT `admin_ibfk_1` FOREIGN KEY (`aemail`) REFERENCES `webuser` (`email`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Constraints for table `appointment`
--
ALTER TABLE `appointment`
  ADD CONSTRAINT `appointment_ibfk_1` FOREIGN KEY (`pid`) REFERENCES `patient` (`pid`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Constraints for table `appointment_history`
--
ALTER TABLE `appointment_history`
  ADD CONSTRAINT `appointment_history_ibfk_1` FOREIGN KEY (`appoid`) REFERENCES `appointment` (`appoid`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Constraints for table `doctor`
--
ALTER TABLE `doctor`
  ADD CONSTRAINT `doctor_ibfk_1` FOREIGN KEY (`docemail`) REFERENCES `webuser` (`email`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `doctor_ibfk_2` FOREIGN KEY (`specialties`) REFERENCES `specialties` (`id`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Constraints for table `medicine`
--
ALTER TABLE `medicine`
  ADD CONSTRAINT `medicine_ibfk_1` FOREIGN KEY (`categoryid`) REFERENCES `medicine_category` (`categoryid`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Constraints for table `medicine_request`
--
ALTER TABLE `medicine_request`
  ADD CONSTRAINT `medicine_request_ibfk_1` FOREIGN KEY (`parid`) REFERENCES `pharmacist` (`parid`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `medicine_request_ibfk_2` FOREIGN KEY (`preid`) REFERENCES `prescription` (`preid`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `medicine_request_ibfk_3` FOREIGN KEY (`medicineid`) REFERENCES `medicine` (`medicineid`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Constraints for table `patient`
--
ALTER TABLE `patient`
  ADD CONSTRAINT `patient_ibfk_1` FOREIGN KEY (`pemail`) REFERENCES `webuser` (`email`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Constraints for table `pharmacist`
--
ALTER TABLE `pharmacist`
  ADD CONSTRAINT `pharmacist_ibfk_1` FOREIGN KEY (`paremail`) REFERENCES `webuser` (`email`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Constraints for table `prescription`
--
ALTER TABLE `prescription`
  ADD CONSTRAINT `prescription_ibfk_1` FOREIGN KEY (`docid`) REFERENCES `doctor` (`docid`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `prescription_ibfk_2` FOREIGN KEY (`appoid`) REFERENCES `appointment` (`appoid`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Constraints for table `schedule`
--
ALTER TABLE `schedule`
  ADD CONSTRAINT `schedule_ibfk_1` FOREIGN KEY (`docid`) REFERENCES `doctor` (`docid`) ON DELETE CASCADE ON UPDATE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
