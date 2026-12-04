-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Dec 04, 2026 at 10:52 AM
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
-- Database: `internship`
--

-- --------------------------------------------------------

--
-- Table structure for table `students`
--

CREATE TABLE `students` (
  `id` int(11) NOT NULL,
  `gr_no` varchar(50) NOT NULL,
  `firstname` varchar(100) NOT NULL,
  `middelname` varchar(100) DEFAULT NULL,
  `lastname` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `students`
--

INSERT INTO `students` (`id`, `gr_no`, `firstname`, `middelname`, `lastname`) VALUES
(1, 'GR101', 'Aarav', 'Rajeshbhai', 'Patel'),
(2, 'GR102', 'Diya', 'Maheshbhai', 'Shah'),
(3, 'GR103', 'Vihaan', 'Sureshbhai', 'Mehta'),
(4, 'GR104', 'Ananya', 'Kishorbhai', 'Joshi'),
(5, 'GR105', 'Kabir', 'Rameshbhai', 'Desai'),
(6, 'GR106', 'Meera', 'Hiteshbhai', 'Jadeja'),
(7, 'GR107', 'Rohan', 'Dineshbhai', 'Parmar'),
(8, 'GR108', 'Kavya', 'Nitinbhai', 'Trivedi'),
(9, 'GR109', 'Dev', 'Bharatbhai', 'Solanki'),
(10, 'GR110', 'Isha', 'Prakashbhai', 'Vyas'),
(11, 'GR111', 'Yash', 'Mukeshbhai', 'Chauhan'),
(12, 'GR112', 'Priya', 'Ashokbhai', 'Gohil');

-- --------------------------------------------------------

--
-- Table structure for table `students_detail`
--

CREATE TABLE `students_detail` (
  `gr_no` varchar(50) NOT NULL,
  `email` varchar(100) DEFAULT NULL,
  `phone` varchar(20) DEFAULT NULL,
  `parentphone` varchar(20) DEFAULT NULL,
  `gender` varchar(20) DEFAULT NULL,
  `birthday` date DEFAULT NULL,
  `address` text DEFAULT NULL,
  `pin` varchar(20) DEFAULT NULL,
  `state` varchar(50) DEFAULT NULL,
  `country` varchar(50) DEFAULT NULL,
  `hobby` varchar(255) DEFAULT NULL,
  `qualification` varchar(100) DEFAULT NULL,
  `course` varchar(100) DEFAULT NULL,
  `mark` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `students_detail`
--

INSERT INTO `students_detail` (`gr_no`, `email`, `phone`, `parentphone`, `gender`, `birthday`, `address`, `pin`, `state`, `country`, `hobby`, `qualification`, `course`, `mark`) VALUES
('GR101', 'aarav.patel@example.com', '9876543210', '9876543200', 'Male', '2005-03-15', 'Kalawad Road, Rajkot', '360005', 'Gujarat', 'India', 'Cricket, Coding', 'Graduation', 'BCA', 85),
('GR102', 'diya.shah@example.com', '9825011223', '9825011200', 'Female', '2005-07-22', 'University Road, Rajkot', '360005', 'Gujarat', 'India', 'Reading, Painting', 'Graduation', 'BCA', 91),
('GR103', 'vihaan.mehta@example.com', '9909022334', '9909022300', 'Male', '2004-11-10', 'Moti Baug, Junagadh', '362001', 'Gujarat', 'India', 'Gaming, Music', 'Graduation', 'B.Sc', 78),
('GR104', 'ananya.joshi@example.com', '9724033445', '9724033400', 'Female', '2006-01-05', 'Zanzarda Road, Junagadh', '362001', 'Gujarat', 'India', 'Writing, Coding', 'Post Graduation', 'MCA', 89),
('GR105', 'kabir.desai@example.com', '9638044556', '9638044500', 'Male', '2005-05-18', 'Yagnik Road, Rajkot', '360001', 'Gujarat', 'India', 'Football, Traveling', 'Graduation', 'B.Com', 74),
('GR106', 'meera.jadeja@example.com', '9510055667', '9510055600', 'Female', '2005-09-29', 'Patel Colony, Jamnagar', '361008', 'Gujarat', 'India', 'Dancing, Music', 'Graduation', 'BCA', 88),
('GR107', 'rohan.parmar@example.com', '9426066778', '9426066700', 'Male', '2004-12-03', '150 Feet Ring Road, Rajkot', '360004', 'Gujarat', 'India', 'Photography, Chess', 'Post Graduation', 'MCA', 82),
('GR108', 'kavya.trivedi@example.com', '9327077889', '9327077800', 'Female', '2006-02-14', 'Waghawadi Road, Bhavnagar', '364001', 'Gujarat', 'India', 'Singing, Reading', 'Graduation', 'BA', 80),
('GR109', 'dev.solanki@example.com', '9228088990', '9228088900', 'Male', '2005-06-25', 'MG Road, Porbandar', '360575', 'Gujarat', 'India', 'Swimming, Coding', 'Graduation', 'BCA', 76),
('GR110', 'isha.vyas@example.com', '9106099001', '9106099000', 'Female', '2005-08-19', 'Gondal Road, Rajkot', '360002', 'Gujarat', 'India', 'Drawing, Cooking', 'Post Graduation', 'M.Com', 84),
('GR111', 'yash.chauhan@example.com', '9099010102', '9099010100', 'Male', '2004-10-08', 'Talav Gate, Junagadh', '362001', 'Gujarat', 'India', 'Cricket, Cycling', 'Graduation', 'BCA', 79),
('GR112', 'priya.gohil@example.com', '9898020203', '9898020200', 'Female', '2006-04-12', 'Nana Mava Road, Rajkot', '360005', 'Gujarat', 'India', 'Reading, Craft', 'Graduation', 'B.Sc', 92);

--
-- Indexes for dumped tables
--

--
-- Indexes for table `students`
--
ALTER TABLE `students`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `gr_no` (`gr_no`);

--
-- Indexes for table `students_detail`
--
ALTER TABLE `students_detail`
  ADD PRIMARY KEY (`gr_no`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `students`
--
ALTER TABLE `students`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
