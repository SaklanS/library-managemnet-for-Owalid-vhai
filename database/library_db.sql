-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Apr 26, 2026 at 06:37 AM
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
-- Database: `library_db`
--

-- --------------------------------------------------------

--
-- Table structure for table `books`
--

CREATE TABLE `books` (
  `id` int(11) NOT NULL,
  `title` varchar(255) NOT NULL,
  `author` varchar(255) NOT NULL,
  `category` varchar(100) DEFAULT NULL,
  `isbn` varchar(20) DEFAULT NULL,
  `quantity` int(11) DEFAULT 0,
  `available` int(11) DEFAULT 0,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `books`
--

INSERT INTO `books` (`id`, `title`, `author`, `category`, `isbn`, `quantity`, `available`, `created_at`, `updated_at`) VALUES
(1, 'The Great Gatsby', 'F. Scott Fitzgerald', 'Fiction', '978-0743273565', 5, 3, '2026-04-26 04:30:26', '2026-04-26 04:30:26'),
(2, 'To Kill a Mockingbird', 'Harper Lee', 'Fiction', '978-0061120084', 4, 2, '2026-04-26 04:30:26', '2026-04-26 04:30:26'),
(3, '1984', 'George Orwell', 'Dystopian', '978-0451524935', 6, 4, '2026-04-26 04:30:26', '2026-04-26 04:30:26'),
(4, 'Pride and Prejudice', 'Jane Austen', 'Romance', '978-0141439518', 3, 1, '2026-04-26 04:30:26', '2026-04-26 04:30:26'),
(5, 'The Catcher in the Rye', 'J.D. Salinger', 'Fiction', '978-0316769174', 4, 2, '2026-04-26 04:30:26', '2026-04-26 04:30:26'),
(6, 'Wuthering Heights', 'Emily Bronte', 'Romance', '978-0141439556', 3, 3, '2026-04-26 04:30:26', '2026-04-26 04:30:26'),
(7, 'The Hobbit', 'J.R.R. Tolkien', 'Fantasy', '978-0547928227', 7, 5, '2026-04-26 04:30:26', '2026-04-26 04:30:26'),
(8, 'Harry Potter and the Philosopher Stone', 'J.K. Rowling', 'Fantasy', '978-0747532699', 8, 4, '2026-04-26 04:30:26', '2026-04-26 04:30:26'),
(9, 'The Lord of the Rings', 'J.R.R. Tolkien', 'Fantasy', '978-0544003415', 5, 2, '2026-04-26 04:30:26', '2026-04-26 04:30:26'),
(10, 'Sherlock Holmes: Complete Collection', 'Arthur Conan Doyle', 'Mystery', '978-0517189733', 4, 3, '2026-04-26 04:30:26', '2026-04-26 04:30:26');

-- --------------------------------------------------------

--
-- Table structure for table `borrow_records`
--

CREATE TABLE `borrow_records` (
  `id` int(11) NOT NULL,
  `book_id` int(11) NOT NULL,
  `member_id` int(11) NOT NULL,
  `issue_date` date NOT NULL,
  `due_date` date NOT NULL,
  `return_date` date DEFAULT NULL,
  `status` enum('active','returned','overdue') DEFAULT 'active',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `borrow_records`
--

INSERT INTO `borrow_records` (`id`, `book_id`, `member_id`, `issue_date`, `due_date`, `return_date`, `status`, `created_at`) VALUES
(1, 1, 1, '2026-04-15', '2026-04-29', NULL, 'active', '2026-04-26 04:30:38'),
(2, 2, 2, '2026-04-18', '2026-05-02', NULL, 'active', '2026-04-26 04:30:38'),
(3, 3, 3, '2026-04-10', '2026-04-24', '2026-04-24', 'returned', '2026-04-26 04:30:38'),
(4, 4, 4, '2026-04-05', '2026-04-19', NULL, 'overdue', '2026-04-26 04:30:38'),
(5, 5, 5, '2026-04-20', '2026-05-04', NULL, 'active', '2026-04-26 04:30:38'),
(6, 6, 6, '2026-04-12', '2026-04-26', NULL, 'active', '2026-04-26 04:30:38'),
(7, 7, 7, '2026-04-08', '2026-04-22', NULL, 'overdue', '2026-04-26 04:30:38'),
(8, 8, 8, '2026-04-19', '2026-05-03', NULL, 'active', '2026-04-26 04:30:38'),
(9, 9, 9, '2026-04-14', '2026-04-28', NULL, 'active', '2026-04-26 04:30:38'),
(10, 10, 10, '2026-04-16', '2026-04-30', NULL, 'active', '2026-04-26 04:30:38'),
(11, 1, 2, '2026-04-13', '2026-04-27', '2026-04-25', 'returned', '2026-04-26 04:30:38'),
(12, 2, 3, '2026-04-17', '2026-05-01', NULL, 'active', '2026-04-26 04:30:38');

-- --------------------------------------------------------

--
-- Table structure for table `members`
--

CREATE TABLE `members` (
  `id` int(11) NOT NULL,
  `name` varchar(255) NOT NULL,
  `roll_number` varchar(50) DEFAULT NULL,
  `department` varchar(100) DEFAULT NULL,
  `contact` varchar(15) DEFAULT NULL,
  `email` varchar(100) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `members`
--

INSERT INTO `members` (`id`, `name`, `roll_number`, `department`, `contact`, `email`, `created_at`, `updated_at`) VALUES
(1, 'Rajesh Kumar', 'CS001', 'Computer Science', '9876543210', 'rajesh@college.edu', '2026-04-26 04:30:31', '2026-04-26 04:30:31'),
(2, 'Priya Singh', 'CS002', 'Computer Science', '9876543211', 'priya@college.edu', '2026-04-26 04:30:31', '2026-04-26 04:30:31'),
(3, 'Amit Patel', 'CS003', 'Computer Science', '9876543212', 'amit@college.edu', '2026-04-26 04:30:31', '2026-04-26 04:30:31'),
(4, 'Neha Sharma', 'EE001', 'Electrical Engineering', '9876543213', 'neha@college.edu', '2026-04-26 04:30:31', '2026-04-26 04:30:31'),
(5, 'Vikas Gupta', 'EE002', 'Electrical Engineering', '9876543214', 'vikas@college.edu', '2026-04-26 04:30:31', '2026-04-26 04:30:31'),
(6, 'Anjali Reddy', 'ME001', 'Mechanical Engineering', '9876543215', 'anjali@college.edu', '2026-04-26 04:30:31', '2026-04-26 04:30:31'),
(7, 'Arjun Nair', 'ME002', 'Mechanical Engineering', '9876543216', 'arjun@college.edu', '2026-04-26 04:30:31', '2026-04-26 04:30:31'),
(8, 'Sneha Verma', 'CE001', 'Civil Engineering', '9876543217', 'sneha@college.edu', '2026-04-26 04:30:31', '2026-04-26 04:30:31'),
(9, 'Rohan Desai', 'CE002', 'Civil Engineering', '9876543218', 'rohan@college.edu', '2026-04-26 04:30:31', '2026-04-26 04:30:31'),
(10, 'Divya Malhotra', 'BBA001', 'Business Administration', '9876543219', 'divya@college.edu', '2026-04-26 04:30:31', '2026-04-26 04:30:31');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `username` varchar(50) NOT NULL,
  `password` varchar(255) NOT NULL,
  `role` enum('admin','librarian') DEFAULT 'librarian',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `username`, `password`, `role`, `created_at`) VALUES
(1, 'admin', 'admin123', 'admin', '2026-04-26 04:29:22');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `books`
--
ALTER TABLE `books`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `isbn` (`isbn`);

--
-- Indexes for table `borrow_records`
--
ALTER TABLE `borrow_records`
  ADD PRIMARY KEY (`id`),
  ADD KEY `book_id` (`book_id`),
  ADD KEY `member_id` (`member_id`);

--
-- Indexes for table `members`
--
ALTER TABLE `members`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `roll_number` (`roll_number`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `username` (`username`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `books`
--
ALTER TABLE `books`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT for table `borrow_records`
--
ALTER TABLE `borrow_records`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;

--
-- AUTO_INCREMENT for table `members`
--
ALTER TABLE `members`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `borrow_records`
--
ALTER TABLE `borrow_records`
  ADD CONSTRAINT `borrow_records_ibfk_1` FOREIGN KEY (`book_id`) REFERENCES `books` (`id`),
  ADD CONSTRAINT `borrow_records_ibfk_2` FOREIGN KEY (`member_id`) REFERENCES `members` (`id`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
