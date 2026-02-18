-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: localhost:3306
-- Generation Time: Apr 24, 2025 at 04:05 PM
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
-- Database: `placement_cell`
--

-- --------------------------------------------------------

--
-- Table structure for table `company_table`
--

CREATE TABLE `company_table` (
  `password` varchar(255) NOT NULL DEFAULT 'admin123',
  `status` varchar(50) NOT NULL DEFAULT 'pending',
  `full_name` varchar(255) NOT NULL,
  `designation` varchar(255) NOT NULL,
  `website` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `phone_number` int(10) NOT NULL,
  `country` varchar(255) NOT NULL,
  `roles_responsibility` text NOT NULL,
  `profile_picture` varchar(255) NOT NULL,
  `terms_accepted` tinyint(1) NOT NULL DEFAULT 0,
  `registration_date` timestamp NOT NULL DEFAULT current_timestamp(),
  `username` varchar(255) NOT NULL DEFAULT 'admin',
  `id` int(11) NOT NULL,
  `company_password` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `company_table`
--

INSERT INTO `company_table` (`password`, `status`, `full_name`, `designation`, `website`, `email`, `phone_number`, `country`, `roles_responsibility`, `profile_picture`, `terms_accepted`, `registration_date`, `username`, `id`, `company_password`) VALUES
('$2y$10$US9Mo.TlFbqb0XvlD0VMeeCWq8JOSbD5EAaLjlQ2mPvVv8d1Onzga', 'approved', 'veeksha', 'IT', 'ocalhost:808/company_registration.php', 'jhegde@gmail.com', 2147483647, 'India', 'hr', 'uploads/company/1745141514_Screenshot 2025-03-28 182122.png', 0, '2025-04-20 09:31:54', 'admin', 1, ''),
('$2y$10$VZ3BcBPOdnkZ6h2.PUCniuPaOIfIbomMST.dgmRBV0LBa7iGJxtaa', 'rejected', 'amith', 'cognizant', 'http://github.com', 'amith@gmail.com', 1234567890, 'China', 'Hr uploading the company details in the website', 'uploads/company/1745142524_Screenshot 2025-04-08 151649.png', 0, '2025-04-20 09:48:44', 'admin', 2, ''),
('$2y$10$oBbcv5aj2/mJI5VhYsUm2.jdFQy2.bnbBu4D1AtUVvuSnLfeR5mtu', 'approved', 'harish', 'cognizant', 'http://github.com', 'harish@gmail.com', 1234567890, 'korea', 'hr', 'uploads/company/1745143261_Screenshot 2025-04-08 151649.png', 0, '2025-04-20 10:01:01', 'admin', 3, ''),
('', 'approved', 'kavya shetty', 'Infosy', 'http://github.com', 'kavya@gmail.com', 1234567890, 'korea', 'hr', 'uploads/company/1745144483_Screenshot 2025-03-28 182122.png', 0, '2025-04-20 10:21:23', 'admin', 4, ''),
('', 'approved', 'kavya shetty', 'Infosy', 'http://github.com', 'kavya@gmail.com', 1234567890, 'korea', 'hr', 'uploads/company/1745144540_Screenshot 2025-03-28 182122.png', 0, '2025-04-20 10:22:20', 'admin', 5, ''),
('$2y$10$Grx8Dk1iGjzU2l7jQgr8SewB/9Ss42WUcp2PvwKc1j1013OVqkgR2', 'Pending', 'kavya shetty', 'Infosy', 'http://github.com', 'kavya@gmail.com', 1234567890, 'korea', 'hr', 'uploads/company/1745144598_Screenshot 2025-03-28 182122.png', 0, '2025-04-20 10:23:18', 'admin', 6, ''),
('$2y$10$jLAMmffX/A7YRx0Qtcf2aebyy8tLDPFYQ5JDAjZ71IEXUXN.N71eu', 'Pending', 'kavya shetty', 'Infosy', 'http://github.com', 'kavya@gmail.com', 1234567890, 'korea', 'hr', 'uploads/company/1745144633_Screenshot 2025-03-28 182122.png', 0, '2025-04-20 10:23:53', 'admin', 7, ''),
('$2y$10$BH3Pt0BakSRVidyzKgouJ.sMEPYO71Pg9M7YsNwM7x4RbVKoUOcNK', 'Pending', 'kavya shetty', 'Infosy', 'http://github.com', 'kavya@gmail.com', 1234567890, 'korea', 'hr', 'uploads/company/1745144690_Screenshot 2025-03-28 182122.png', 0, '2025-04-20 10:24:50', 'admin', 8, ''),
('$2y$10$ozzxwVffBlSr8KrqkaAuruk.mQj5fAkbdA3MrK3XDXpbsMAw0qCaq', 'Pending', 'kavya shetty', 'Infosy', 'http://github.com', 'kavya@gmail.com', 1234567890, 'korea', 'hr', 'uploads/company/1745144709_Screenshot 2025-03-28 182122.png', 0, '2025-04-20 10:25:09', 'admin', 9, ''),
('$2y$10$F23kg7Y/LLzMuIP4LU3sQO5Dxpu.9dWxnhl33GpX7FpVpnxiDhJyS', 'Pending', 'kavya shetty', 'Infosy', 'http://github.com', 'kavya@gmail.com', 1234567890, 'korea', 'hr', 'uploads/company/1745144728_Screenshot 2025-03-28 182122.png', 0, '2025-04-20 10:25:28', 'admin', 10, ''),
('$2y$10$bZAAfBK6TkwbsynNj9ozt.h2uwkle7MeRHOVFtHEQeZ34cPhLFqdK', 'Pending', 'kavya shetty', 'Infosy', 'http://github.com', 'kavya@gmail.com', 1234567890, 'korea', 'hr', 'uploads/company/1745144743_Screenshot 2025-03-28 182122.png', 0, '2025-04-20 10:25:43', 'admin', 11, ''),
('', 'Pending', 'kavya shetty', 'Infosy', 'http://github.com', 'kavya@gmail.com', 1234567890, 'korea', 'hr', 'uploads/company/1745144760_Screenshot 2025-03-28 182122.png', 0, '2025-04-20 10:26:00', 'admin', 12, ''),
('', 'Pending', 'kavya shetty', 'Infosy', 'http://github.com', 'kavya@gmail.com', 1234567890, 'korea', 'hr', 'uploads/company/1745144819_Screenshot 2025-03-28 182122.png', 0, '2025-04-20 10:26:59', 'admin', 13, ''),
('', 'Pending', 'kavya shetty', 'Infosy', 'http://github.com', 'kavya1@gmail.com', 1234567890, 'korea', 'hr', 'uploads/company/1745144841_Screenshot 2025-03-13 203437.png', 0, '2025-04-20 10:27:21', 'admin', 14, ''),
('admin123', 'approved', 'hhh', 'hhhh', 'http://tcs.com', 'hhh@gmail.com', 1234567890, 'india', 'hr', 'uploads/Screenshot 2025-04-08 151708.png', 0, '2025-04-20 07:20:54', 'admin', 15, '$2y$10$l/hfT4N8ibmGFfS8ZvjkW.oW8RAB/NDVWxaAuGJrpPs4DzU54tzR.'),
('admin123', 'approved', 'amith', 'tcs', 'http://tcs.com', 'amith12@gmail.com', 1234567890, 'China', 'hr', 'uploads/company/1745248615_Screenshot 2025-03-13 203451.png', 0, '2025-04-21 11:46:55', 'admin', 16, '$2y$10$8wyfQA2DCLH9/Szjzkxdm.KyeRsQv19edj0lxQeFi97/asO8I8lHG');

-- --------------------------------------------------------

--
-- Table structure for table `feedback`
--

CREATE TABLE `feedback` (
  `id` int(255) NOT NULL,
  `student_id` int(11) NOT NULL,
  `feedback_text` varchar(255) NOT NULL,
  `submitted_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `feedback`
--

INSERT INTO `feedback` (`id`, `student_id`, `feedback_text`, `submitted_at`) VALUES
(1, 10, 'i have to change my feedbcak', '2025-04-18 06:45:36'),
(2, 10, 'i want to change my name in the my form', '2025-04-18 06:46:06'),
(3, 10, 'i have', '2025-04-18 07:11:35'),
(5, 10, 'i have logout problem', '2025-04-20 08:22:33'),
(6, 11, 'hello my dear', '2025-04-22 08:36:35'),
(7, 11, 'hello my dear', '2025-04-22 08:36:47'),
(8, 12, 'hello', '2025-04-24 10:27:58');

-- --------------------------------------------------------

--
-- Table structure for table `job_applications`
--

CREATE TABLE `job_applications` (
  `id` int(11) NOT NULL,
  `student_id` int(11) NOT NULL,
  `job_id` int(11) NOT NULL,
  `applied_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `job_applications`
--

INSERT INTO `job_applications` (`id`, `student_id`, `job_id`, `applied_at`) VALUES
(1, 10, 1, '2025-04-18 05:07:07'),
(2, 10, 3, '2025-04-18 05:08:36'),
(3, 11, 1, '2025-04-21 15:35:41'),
(4, 11, 2, '2025-04-22 09:11:25'),
(5, 11, 6, '2025-04-22 10:11:52'),
(6, 11, 5, '2025-04-22 10:27:36'),
(7, 12, 1, '2025-04-24 10:27:42');

-- --------------------------------------------------------

--
-- Table structure for table `job_postings`
--

CREATE TABLE `job_postings` (
  `id` int(11) NOT NULL,
  `company_name` varchar(255) NOT NULL,
  `job_role` varchar(255) NOT NULL,
  `location` varchar(255) NOT NULL,
  `salary_package` varchar(200) NOT NULL,
  `eligibility` text NOT NULL,
  `last_date` date NOT NULL,
  `posted_on` timestamp NOT NULL DEFAULT current_timestamp(),
  `status` enum('pending','approved','rejected','') NOT NULL DEFAULT 'pending',
  `company_email` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `job_postings`
--

INSERT INTO `job_postings` (`id`, `company_name`, `job_role`, `location`, `salary_package`, `eligibility`, `last_date`, `posted_on`, `status`, `company_email`) VALUES
(1, 'coginizant', 'software developer', 'Bangalore', '6 LPA', 'BCA/MCA', '2025-04-30', '2024-12-11 04:42:03', 'approved', ''),
(2, 'coginizant', 'software developer', 'Bangalore', '6 LPA', 'BCA/MCA', '2025-04-30', '2024-12-11 04:42:03', 'approved', ''),
(3, 'Almasons', 'Business Analyst', 'Mangalore', '3.6 LPA', 'BCA/BSC', '2025-01-29', '2024-08-13 07:47:37', 'approved', ''),
(5, 'amith', 'software engineer', 'bangalore', '20LPA', 'bca/bsc', '2025-04-01', '2025-04-21 15:32:47', 'approved', ''),
(6, 'hhh', 'engineer', 'bangalore', '20LPA', 'bca', '2025-04-01', '2025-04-21 15:38:09', 'approved', ''),
(7, 'hhh', 'database', 'bangalore', '21LPA', 'bca/bsc', '2025-01-14', '2025-04-21 16:45:19', '', 'pending'),
(8, 'hhh', 'bussiness analyst', 'chennai', '3.6LPA', 'bcom/bsc/bca/bba', '2025-04-02', '2025-04-21 16:57:34', 'approved', ''),
(9, 'hhh', 'bussiness ', 'udupi', '3.6LPA', 'bcom', '2025-04-30', '2025-04-24 09:17:39', 'pending', ''),
(10, 'hhh', 'bussiness ', 'udupi', '3.6LPA', 'bsc', '2025-04-10', '2025-04-24 10:28:59', 'approved', '');

-- --------------------------------------------------------

--
-- Table structure for table `recruiter_registration`
--

CREATE TABLE `recruiter_registration` (
  `id` int(11) NOT NULL,
  `name` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `contact_number` varchar(10) NOT NULL,
  `company_name` varchar(255) NOT NULL,
  `status` enum('pending','approve','rejected') NOT NULL DEFAULT 'pending',
  `created_at` timestamp NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `registration_table`
--

CREATE TABLE `registration_table` (
  `id` int(11) NOT NULL,
  `first_name` varchar(255) NOT NULL,
  `last_name` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `password` varchar(255) NOT NULL,
  `address` varchar(255) NOT NULL,
  `city` varchar(255) NOT NULL,
  `state` varchar(255) NOT NULL,
  `contact_number` varchar(100) DEFAULT NULL,
  `qualification` varchar(100) NOT NULL,
  `stream` varchar(100) NOT NULL,
  `passing_year` varchar(255) NOT NULL DEFAULT current_timestamp(),
  `dob` date NOT NULL,
  `age` int(255) NOT NULL,
  `designation` varchar(255) NOT NULL,
  `resume` varchar(255) NOT NULL,
  `skill` varchar(255) NOT NULL,
  `about_me` varchar(255) NOT NULL,
  `hobby` varchar(255) NOT NULL,
  `ug_marks` decimal(5,2) NOT NULL,
  `pg_marks` decimal(5,2) NOT NULL,
  `resume_path` varchar(255) NOT NULL,
  `status` enum('pending','approved','rejected') NOT NULL DEFAULT 'pending'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `registration_table`
--

INSERT INTO `registration_table` (`id`, `first_name`, `last_name`, `email`, `password`, `address`, `city`, `state`, `contact_number`, `qualification`, `stream`, `passing_year`, `dob`, `age`, `designation`, `resume`, `skill`, `about_me`, `hobby`, `ug_marks`, `pg_marks`, `resume_path`, `status`) VALUES
(1, 'veeksha', 'shetty', 'vishwa123@gmail.com', '0', '1-128 Nisarga Hulipanjara Jeddu Rattadi', 'kundapura', 'Karnataka', '7899082116', 'bca', 'computer science', '2025', '2025-04-16', 20, 'IT', '', 'computer', 'hello', 'dance', 85.30, 56.50, 'uploads/67f9168e9ea62_AI Assignment  (3).pdf', 'approved'),
(2, 'nidhisha', 'bangera', 'nidhi123@gmail.com', '0', '1-128 Nisarga Hulipanjara Jeddu Rattadi kundapura', 'Udupi', 'Karnataka', '1234567890', 'bca', 'computer science', '2025', '2009-10-29', 20, 'IT', '', 'computer', 'hello', 'dance', 85.30, 56.50, 'uploads/67f91b33849e8_systemdesign (1).pdf', 'approved'),
(3, 'nidhisha', 'bangera', 'nidhi12@gmail.com', '0', '1-128 Nisarga Hulipanjara Jeddu Rattadi', 'Udupi', 'Karnataka', '1234567890', 'bca', 'computer science', '2025', '2009-01-06', 20, 'IT', '', 'computer', 'hello', 'dance', 85.30, 56.50, 'uploads/67f91b8eaa000_AI Assignment  (3).pdf', 'rejected'),
(4, 'nidhisha', 'bangera', 'nid23@gmail.com', '0', '1-128 Nisarga Hulipanjara Jeddu Rattadi kundapura', 'Udupi', 'Karnataka', '1234567890', 'bca', 'computer science', '2025', '2019-01-14', 20, 'IT', '', 'computer', 'hello', 'dance', 85.30, 56.50, 'uploads/67f91c598291e_AI Assignment  (4).pdf', 'pending'),
(5, 'jyothi', 'hegde', 'jhegde@gmail.com', '0', 'hfhdjf', 'kundapura', 'Karnataka', '7899040388', 'bca', 'computer science', '2025', '2009-10-26', 27, 'it', '', 'computer', 'my self veeksha', 'dance', 86.60, 93.08, 'uploads/67f93d6ac238d_AI Assignment  (3).pdf', 'pending'),
(6, 'jyothi', 'hegde', 'admin@gmail.com', '0', '1-128 Nisarga Hulipanjara Jeddu Rattadi', 'kundapura', 'Karnataka', '7899040388', 'bca', 'computer science', '2025', '2025-04-22', 27, 'it', '', 'computer', 'efergrh', 'dance', 86.60, 93.08, 'uploads/67fa2297c8ac2_AI Assignment  (4).pdf', 'pending'),
(7, 'navya', 'hegde', 'navya123@gmail.com', '0', 'navya nivas udupi', 'kundapura', 'Karnataka', '9449714425', 'bsc', 'science', '2024', '2005-10-26', 20, 'IT', '', 'singer', 'hello my name navya', 'singer', 58.93, 99.90, 'uploads/67fcd88a5c9bc_AI Assignment  (2).pdf', 'pending'),
(8, 'shravya', 'shetty', 'shravya123@gmail.com', '0', '1-123 kundapura', 'karkala', 'Karnataka', '789945623', 'bba', 'bussiness', '2024', '2004-10-26', 20, 'IT', '', 'programmer', 'it me shravya', 'singer', 58.93, 99.90, 'uploads/67fcded6d00f4_AI Assignment  (1).pdf', 'rejected'),
(9, 'geetha', 'hegde', 'geetha123@gmail.com', '$2y$10$Tvr5p9wn.iyYmEa47VMMMO3fd1hxy9ojCtQdwC6fgrqr80p3q8bLC', 'navya nivasa karkala udupi', 'kundapura', 'udupi', '9535377517', 'bcom', 'commerce', '2024', '2007-10-15', 20, 'IT', '', 'programmer', 'my self geetha', 'singer', 83.50, 89.30, 'uploads/67fce022f0ed7_AI Assignment  (3).pdf', 'approved'),
(10, 'shraddha', 'acharya', 'shraddhaacharya@gmail.com', '$2y$10$Xv46xCrhUIlDfeMlFscwm.BoZLVMt94GDYmCup0UZ6yIaiDwTlRz.', 'kota,kundapura', 'kota', 'Karnataka', '1234567890', 'bca', 'computer science', '2026', '2004-06-09', 20, 'IT', '', 'coder', 'hello everyone my name is shraddha', 'dance', 89.03, 78.32, 'uploads/6801d6b3af8f3_67e6a501cee59.pdf', 'approved'),
(11, 'veeksha', 'hegde', 'veeksha@gmail.com', '$2y$10$CZvvm8R90PaiPCHOL9eBWu.lcLIuHFjHa8toxtqsWvB0.Rn4KEMQK', 'hfhdjf', 'kundapura', 'Karnataka', '7899022776', 'bca', 'computer science', '2025', '2025-04-02', 26, 'IT', '', 'computer', 'shsfh', 'dance', 23.50, 89.30, 'uploads/680754f90f57d_63be49cd1ceca.pdf', 'approved'),
(12, 'xxx', 'yyy', 'xy@gmail.com', '$2y$10$V7uvUJOuuOkEwQjJ0z6voeOGLH7F9EnDSnSTcTbi5MfH23SYl18Ba', 'hhhhh', 'jjjj', 'iiii', '1234567890', 'bca', 'computer science', '2024', '2019-09-16', 19, 'IT', '', 'computer', 'rrrrrrr', 'eeeeee', 73.50, 89.30, 'uploads/680a121366fcc_67e55d2ec25a1.pdf', 'pending');

-- --------------------------------------------------------

--
-- Table structure for table `resumes`
--

CREATE TABLE `resumes` (
  `id` int(11) NOT NULL,
  `student_id` int(11) NOT NULL,
  `file_path` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `resumes`
--

INSERT INTO `resumes` (`id`, `student_id`, `file_path`) VALUES
(1, 10, 'resumes/resume_10_1744959630.pdf'),
(2, 10, 'resumes/resume_10_1744959667.pdf'),
(3, 11, 'resumes/resume_11_1745316773.pdf');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `company_table`
--
ALTER TABLE `company_table`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `feedback`
--
ALTER TABLE `feedback`
  ADD PRIMARY KEY (`id`),
  ADD KEY `student_id` (`student_id`);

--
-- Indexes for table `job_applications`
--
ALTER TABLE `job_applications`
  ADD PRIMARY KEY (`id`),
  ADD KEY `fk_student_id` (`student_id`),
  ADD KEY `fk_job_id` (`job_id`);

--
-- Indexes for table `job_postings`
--
ALTER TABLE `job_postings`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `recruiter_registration`
--
ALTER TABLE `recruiter_registration`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `registration_table`
--
ALTER TABLE `registration_table`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `resumes`
--
ALTER TABLE `resumes`
  ADD PRIMARY KEY (`id`),
  ADD KEY `resumes_ibfk_1` (`student_id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `company_table`
--
ALTER TABLE `company_table`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=17;

--
-- AUTO_INCREMENT for table `feedback`
--
ALTER TABLE `feedback`
  MODIFY `id` int(255) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT for table `job_applications`
--
ALTER TABLE `job_applications`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `job_postings`
--
ALTER TABLE `job_postings`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT for table `recruiter_registration`
--
ALTER TABLE `recruiter_registration`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `registration_table`
--
ALTER TABLE `registration_table`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;

--
-- AUTO_INCREMENT for table `resumes`
--
ALTER TABLE `resumes`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `feedback`
--
ALTER TABLE `feedback`
  ADD CONSTRAINT `feedback_ibfk_1` FOREIGN KEY (`student_id`) REFERENCES `registration_table` (`id`);

--
-- Constraints for table `job_applications`
--
ALTER TABLE `job_applications`
  ADD CONSTRAINT `fk_job_id` FOREIGN KEY (`job_id`) REFERENCES `job_postings` (`id`),
  ADD CONSTRAINT `fk_student_id` FOREIGN KEY (`student_id`) REFERENCES `registration_table` (`id`) ON DELETE NO ACTION ON UPDATE NO ACTION;

--
-- Constraints for table `resumes`
--
ALTER TABLE `resumes`
  ADD CONSTRAINT `resumes_ibfk_1` FOREIGN KEY (`student_id`) REFERENCES `registration_table` (`id`) ON DELETE CASCADE ON UPDATE NO ACTION;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
