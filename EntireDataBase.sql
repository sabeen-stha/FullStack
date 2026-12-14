-- phpMyAdmin SQL Dump
-- version 5.2.3deb1
-- https://www.phpmyadmin.net/
--
-- Host: localhost:3306
-- Generation Time: Dec 14, 2026 at 03:26 AM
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
-- Database: `np03cs4a250203`
--

-- --------------------------------------------------------

--
-- Table structure for table `Announcements`
--

CREATE TABLE `Announcements` (
  `AnnouncementID` int(11) NOT NULL,
  `Title` varchar(150) NOT NULL,
  `Description` text DEFAULT NULL,
  `Category` varchar(100) DEFAULT NULL,
  `PublishedAt` datetime NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_uca1400_ai_ci;

--
-- Dumping data for table `Announcements`
--

INSERT INTO `Announcements` (`AnnouncementID`, `Title`, `Description`, `Category`, `PublishedAt`) VALUES
(1, 'New Python Learning Materials Available', 'New Python programming learning materials have been added to the platform.', 'Academic Resources', '2026-12-01 09:00:00'),
(2, 'Machine Learning Workshop', 'An upcoming workshop covering machine learning concepts and applications.', 'Upcoming Event', '2026-12-05 10:00:00'),
(3, 'Updated Academic Resources', 'The academic resources section has been updated with new learning materials.', 'Platform Update', '2026-12-10 11:00:00');

-- --------------------------------------------------------

--
-- Table structure for table `Categories`
--

CREATE TABLE `Categories` (
  `CategoryID` int(11) NOT NULL,
  `CategoryName` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_uca1400_ai_ci;

--
-- Dumping data for table `Categories`
--

INSERT INTO `Categories` (`CategoryID`, `CategoryName`) VALUES
(1, 'Artificial Intelligence'),
(5, 'Backend & Databases'),
(8, 'Cloud & Infrastructure'),
(4, 'Data Science'),
(7, 'Design'),
(9, 'Mobile Development'),
(2, 'Programming'),
(6, 'Security'),
(3, 'Web Technologies');

-- --------------------------------------------------------

--
-- Stand-in structure for view `CourseResourceView`
-- (See below for the actual view)
--
CREATE TABLE `CourseResourceView` (
`CourseID` int(11)
,`CourseName` varchar(150)
,`ResourceID` int(11)
,`ResourceTitle` varchar(150)
,`ResourceType` varchar(50)
);

-- --------------------------------------------------------

--
-- Table structure for table `Courses`
--

CREATE TABLE `Courses` (
  `CourseID` int(11) NOT NULL,
  `CategoryID` int(11) NOT NULL,
  `CourseName` varchar(150) NOT NULL,
  `Description` text DEFAULT NULL,
  `Level` varchar(30) NOT NULL,
  `DurationWeeks` int(11) NOT NULL,
  `ImageURL` varchar(500) DEFAULT NULL,
  `ImageAlt` varchar(255) DEFAULT NULL,
  `CourseURL` varchar(500) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_uca1400_ai_ci;

--
-- Dumping data for table `Courses`
--

INSERT INTO `Courses` (`CourseID`, `CategoryID`, `CourseName`, `Description`, `Level`, `DurationWeeks`, `ImageURL`, `ImageAlt`, `CourseURL`) VALUES
(1, 1, 'Machine Learning', 'Learn machine learning concepts and algorithms.', 'Intermediate', 12, NULL, 'Machine Learning Course', '#'),
(2, 2, 'Python Programming', 'Learn Python programming from the basics.', 'Beginner', 6, NULL, 'Python Programming Course', '#'),
(3, 3, 'Web Development', 'Learn modern web development technologies.', 'Intermediate', 10, NULL, 'Web Development Course', '#'),
(4, 4, 'Data Science & Analytics', 'Explore data analysis and visualization.', 'Intermediate', 14, NULL, 'Data Science Course', '#'),
(5, 5, 'Database Management', 'Understand database design and management.', 'Beginner', 5, NULL, 'Database Management Course', '#'),
(6, 6, 'Cybersecurity Fundamentals', 'Learn the fundamentals of cybersecurity.', 'Advanced', 16, NULL, 'Cybersecurity Course', '#'),
(7, 7, 'UI/UX Design', 'Learn user interface and user experience design.', 'Beginner', 4, NULL, 'UI UX Design Course', '#'),
(8, 2, 'Java Object-Oriented Programming', 'Learn object-oriented programming using Java.', 'Intermediate', 8, NULL, 'Java Programming Course', '#'),
(9, 8, 'Cloud Computing & DevOps', 'Explore cloud computing and DevOps practices.', 'Advanced', 15, NULL, 'Cloud Computing Course', '#'),
(10, 9, 'Mobile App Development', 'Learn mobile application development.', 'Intermediate', 9, NULL, 'Mobile App Development Course', '#'),
(11, 1, 'Deep Learning & Neural Networks', 'Understand deep learning and neural networks.', 'Advanced', 13, NULL, 'Deep Learning Course', '#');

-- --------------------------------------------------------

--
-- Table structure for table `Enrollments`
--

CREATE TABLE `Enrollments` (
  `EnrollmentID` int(11) NOT NULL,
  `StudentID` int(11) NOT NULL,
  `CourseID` int(11) NOT NULL,
  `EnrollmentDate` date NOT NULL,
  `Status` varchar(30) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_uca1400_ai_ci;

--
-- Dumping data for table `Enrollments`
--

INSERT INTO `Enrollments` (`EnrollmentID`, `StudentID`, `CourseID`, `EnrollmentDate`, `Status`) VALUES
(1, 1, 2, '2026-11-01', 'Active'),
(2, 1, 3, '2026-11-03', 'Active'),
(3, 2, 1, '2026-11-05', 'Active'),
(4, 2, 8, '2026-11-07', 'Completed'),
(5, 3, 5, '2026-11-10', 'Active'),
(6, 4, 7, '2026-11-12', 'Active');

-- --------------------------------------------------------

--
-- Table structure for table `Resources`
--

CREATE TABLE `Resources` (
  `ResourceID` int(11) NOT NULL,
  `CourseID` int(11) DEFAULT NULL,
  `Title` varchar(150) NOT NULL,
  `ResourceType` varchar(50) NOT NULL,
  `Description` text DEFAULT NULL,
  `ResourceURL` varchar(500) DEFAULT NULL,
  `PageCount` int(11) DEFAULT NULL,
  `DurationMinutes` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_uca1400_ai_ci;

--
-- Dumping data for table `Resources`
--

INSERT INTO `Resources` (`ResourceID`, `CourseID`, `Title`, `ResourceType`, `Description`, `ResourceURL`, `PageCount`, `DurationMinutes`) VALUES
(1, 2, 'Python Basics', 'PDF', 'Introduction to Python programming.', '#', 25, NULL),
(2, 2, 'Python Tutorial', 'Video', 'Video tutorial covering Python fundamentals.', '#', NULL, 35),
(3, 2, 'Python Programming Notes', 'Notes', 'Study notes for Python programming.', '#', 18, NULL),
(4, 1, 'ML Introduction', 'Video', 'Introduction to machine learning concepts.', '#', NULL, 40),
(5, 1, 'Machine Learning Research Paper', 'Research Paper', 'Research material about machine learning.', '#', 12, NULL),
(6, 8, 'Object-Oriented Programming with Java', 'Lecture Notes', 'Lecture notes covering Java OOP concepts.', '#', 18, NULL),
(7, 5, 'Database Fundamentals', 'PDF', 'Introduction to database management.', '#', 30, NULL),
(8, NULL, 'Introduction to Artificial Intelligence', 'PDF', 'General learning material about artificial intelligence.', '#', 25, NULL),
(9, NULL, 'Fundamentals of Computer Networks', 'Video', 'General video tutorial about computer networks.', '#', NULL, 35);

-- --------------------------------------------------------

--
-- Table structure for table `Students`
--

CREATE TABLE `Students` (
  `StudentID` int(11) NOT NULL,
  `StudentName` varchar(100) NOT NULL,
  `Email` varchar(150) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_uca1400_ai_ci;

--
-- Dumping data for table `Students`
--

INSERT INTO `Students` (`StudentID`, `StudentName`, `Email`) VALUES
(1, 'Ram Sharma', 'ram@example.com'),
(2, 'Sita Thapa', 'sita@example.com'),
(3, 'Hari Gurung', 'hari@example.com'),
(4, 'Anita Karki', 'anita@example.com');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `Announcements`
--
ALTER TABLE `Announcements`
  ADD PRIMARY KEY (`AnnouncementID`);

--
-- Indexes for table `Categories`
--
ALTER TABLE `Categories`
  ADD PRIMARY KEY (`CategoryID`),
  ADD UNIQUE KEY `CategoryName` (`CategoryName`);

--
-- Indexes for table `Courses`
--
ALTER TABLE `Courses`
  ADD PRIMARY KEY (`CourseID`),
  ADD KEY `CategoryID` (`CategoryID`);

--
-- Indexes for table `Enrollments`
--
ALTER TABLE `Enrollments`
  ADD PRIMARY KEY (`EnrollmentID`),
  ADD UNIQUE KEY `StudentID` (`StudentID`,`CourseID`),
  ADD KEY `CourseID` (`CourseID`);

--
-- Indexes for table `Resources`
--
ALTER TABLE `Resources`
  ADD PRIMARY KEY (`ResourceID`),
  ADD KEY `CourseID` (`CourseID`);

--
-- Indexes for table `Students`
--
ALTER TABLE `Students`
  ADD PRIMARY KEY (`StudentID`),
  ADD UNIQUE KEY `Email` (`Email`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `Announcements`
--
ALTER TABLE `Announcements`
  MODIFY `AnnouncementID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `Categories`
--
ALTER TABLE `Categories`
  MODIFY `CategoryID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT for table `Courses`
--
ALTER TABLE `Courses`
  MODIFY `CourseID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;

--
-- AUTO_INCREMENT for table `Enrollments`
--
ALTER TABLE `Enrollments`
  MODIFY `EnrollmentID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `Resources`
--
ALTER TABLE `Resources`
  MODIFY `ResourceID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT for table `Students`
--
ALTER TABLE `Students`
  MODIFY `StudentID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

-- --------------------------------------------------------

--
-- Structure for view `CourseResourceView`
--
DROP TABLE IF EXISTS `CourseResourceView`;

CREATE ALGORITHM=UNDEFINED DEFINER=`np03cs4a250203`@`localhost` SQL SECURITY DEFINER VIEW `CourseResourceView`  AS SELECT `Courses`.`CourseID` AS `CourseID`, `Courses`.`CourseName` AS `CourseName`, `Resources`.`ResourceID` AS `ResourceID`, `Resources`.`Title` AS `ResourceTitle`, `Resources`.`ResourceType` AS `ResourceType` FROM (`Courses` left join `Resources` on(`Courses`.`CourseID` = `Resources`.`CourseID`)) ;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `Courses`
--
ALTER TABLE `Courses`
  ADD CONSTRAINT `Courses_ibfk_1` FOREIGN KEY (`CategoryID`) REFERENCES `Categories` (`CategoryID`);

--
-- Constraints for table `Enrollments`
--
ALTER TABLE `Enrollments`
  ADD CONSTRAINT `Enrollments_ibfk_1` FOREIGN KEY (`StudentID`) REFERENCES `Students` (`StudentID`),
  ADD CONSTRAINT `Enrollments_ibfk_2` FOREIGN KEY (`CourseID`) REFERENCES `Courses` (`CourseID`);

--
-- Constraints for table `Resources`
--
ALTER TABLE `Resources`
  ADD CONSTRAINT `Resources_ibfk_1` FOREIGN KEY (`CourseID`) REFERENCES `Courses` (`CourseID`) ON DELETE SET NULL;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
