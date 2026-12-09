-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Dec 09, 2026 at 04:15 PM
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
-- Database: `personalproject`
--

-- --------------------------------------------------------

--
-- Table structure for table `books`
--

CREATE TABLE `books` (
  `id` int(255) NOT NULL,
  `book_name` varchar(255) NOT NULL,
  `book_author` varchar(255) NOT NULL,
  `book_desc` varchar(255) NOT NULL,
  `book_quantity` int(255) NOT NULL,
  `book_rating` int(255) NOT NULL,
  `book_img` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `books`
--

INSERT INTO `books` (`id`, `book_name`, `book_author`, `book_desc`, `book_quantity`, `book_rating`, `book_img`) VALUES
(1, 'Anne Frank', 'Anne Frank', 'The Diary of a Young Girl (also known as The Diary of Anne Frank) is a first-person diary written by Jewish teenager Anne Frank between June 1942 and August 1944 while hiding from Nazi persecution in Amsterdam during World War II.', 30, 5, 'https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcR-a_sf_rJJoeGXGuyhxwc9FLy-W3PIXjc1_XLC2jnzEQ&s=10'),
(3, 'Little Princess', 'Frances H. Burnett', 'A Little Princess is a classic 1905 children\'s novel by Frances Hodgson Burnett (expanded from her 1887 novella Sara Crewe) about a generous, imaginative girl who loses her wealth and endures harsh mistreatment at a London boarding school.', 45, 5, '458fc0dd8876854b.png'),
(4, 'Romeo and Juliet', 'William Shakespeare', 'Romeo and Juliet is a tragic play by William Shakespeare (written in the 1590s) about two young lovers—Romeo Montague and Juliet Capulet—caught in a bitter feud between their families in Verona. Their forbidden romance, secret marriage, and tragic misunde', 24, 5, 'fa40cdb4012222fe.png'),
(5, 'The Boys of Paul Street', 'Ferenc Molnar', 'The Paul Street Boys (Hungarian: A Pál utcai fiúk) is a classic 1906 novel by Ferenc Molnár about schoolboys in Budapest defending their favorite vacant lot, the \"grund,\" from a rival gang.', 57, 5, '503bcde19020c675.png'),
(6, 'The Perfect Spiral', 'Ashley Constantine', 'The Perfect Spiral by Ashley Constantine is a viral sports romance following Alex Thompson, a woman with three overprotective older brothers who gets pulled into complicated romantic tension with Knox Carter, her brother\'s best friend and a famous footbal', 40, 5, '0f44798b05cbc619.png'),
(7, 'Diary of a Wimpy Kid', 'Jeff Kinney', 'Diary of a Wimpy Kid is a popular illustrated novel series and media franchise created by Jeff Kinney that follows scheming middle schooler Greg Heffley as he records his everyday misadventures in a journal.', 15, 5, 'acd004e22e1ab64a.png'),
(8, 'Diary of a Wimpy Kid 2', 'Jeff Kinney', 'Diary of a Wimpy Kid is a popular illustrated novel series and media franchise created by Jeff Kinney that follows scheming middle schooler Greg Heffley as he records his everyday misadventures in a journal.', 15, 5, 'cd8d48dcd0491504.png'),
(9, 'Diary of a Wimpy Kid 3', 'Jeff Kinney', 'Diary of a Wimpy Kid is a popular illustrated novel series and media franchise created by Jeff Kinney that follows scheming middle schooler Greg Heffley as he records his everyday misadventures in a journal.', 15, 5, '649388a8f38b332a.png'),
(10, 'Diary of a Wimpy Kid 4', 'Jeff Kinney', 'Diary of a Wimpy Kid is a popular illustrated novel series and media franchise created by Jeff Kinney that follows scheming middle schooler Greg Heffley as he records his everyday misadventures in a journal.', 15, 5, 'd8668b649ddd562c.png'),
(11, 'Diary of a Wimpy Kid 5', 'Jeff Kinney', 'Diary of a Wimpy Kid is a popular illustrated novel series and media franchise created by Jeff Kinney that follows scheming middle schooler Greg Heffley as he records his everyday misadventures in a journal.', 15, 5, 'e9f1c49b5c55d8b0.png'),
(12, 'Harry Potter', 'J.K. Row;ing', 'The seven main Harry Potter books by J.K. Rowling follow an orphaned boy who discovers he is a wizard at age 11 and attends Hogwarts School of Witchcraft and Wizardry alongside his best friends, Ron Weasley and Hermione Granger, as they face the return of', 12, 5, 'd7282c1ca623db5f.png'),
(13, 'Harry Potter 2', 'J.K. Rowling', 'The seven main Harry Potter books by J.K. Rowling follow an orphaned boy who discovers he is a wizard at age 11 and attends Hogwarts School of Witchcraft and Wizardry alongside his best friends, Ron Weasley and Hermione Granger, as they face the return of', 12, 5, 'c917f80b0e530f6c.png');

-- --------------------------------------------------------

--
-- Table structure for table `borrowings`
--

CREATE TABLE `borrowings` (
  `id` int(255) NOT NULL,
  `user_id` int(255) NOT NULL,
  `book_id` int(255) NOT NULL,
  `nr_borrowings` int(255) NOT NULL,
  `date` varchar(255) NOT NULL,
  `time` varchar(255) NOT NULL,
  `is_approved` tinyint(1) NOT NULL DEFAULT 1
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(255) NOT NULL,
  `name` text NOT NULL,
  `surname` text NOT NULL,
  `username` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `password` varchar(255) NOT NULL,
  `is_admin` tinyint(1) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `name`, `surname`, `username`, `email`, `password`, `is_admin`) VALUES
(1, 'diella', '', 'diella', 'diella@gmail.com', '$2y$10$M958/P6GdCqBXFeWDCuNJuRphsaEVfq5gWme3hC.xWeXBN4KGyYQG', 1),
(2, 'alexandra', '', 'alexandra', 'alexandra@gmail.com', '$2y$10$Tt2n..4xj2V4CHg0mlhgteYu04c//RN6jHNqGyTkNkwa./GTIiRzC', 0),
(3, 'benjamin', '', 'benjamin', 'benjamin@gmail.com', '$2y$10$A9acsMATTN4.1spvdZyAbusus4NPVpExlifBRSuzWSvfT.VoD46dW', 0);

--
-- Indexes for dumped tables
--

--
-- Indexes for table `books`
--
ALTER TABLE `books`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `borrowings`
--
ALTER TABLE `borrowings`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `books`
--
ALTER TABLE `books`
  MODIFY `id` int(255) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=14;

--
-- AUTO_INCREMENT for table `borrowings`
--
ALTER TABLE `borrowings`
  MODIFY `id` int(255) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(255) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
