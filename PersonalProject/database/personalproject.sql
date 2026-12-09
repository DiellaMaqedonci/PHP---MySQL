-- phpMyAdmin SQL Dump
-- version 5.2.3
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Dec 09, 2026 at 09:41 PM
-- Server version: 10.11.16-MariaDB
-- PHP Version: 8.3.36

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
(1, 'Anne Frank', 'Anne Frank', 'The Diary of a Young Girl (also known as The Diary of Anne Frank) is a first-person diary written by Jewish teenager Anne Frank between June 1942 and August 1944 while hiding from Nazi persecution in Amsterdam during World War II.', 25, 5, 'https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcR-a_sf_rJJoeGXGuyhxwc9FLy-W3PIXjc1_XLC2jnzEQ&s=10'),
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
(13, 'Harry Potter 2', 'J.K. Rowling', 'The seven main Harry Potter books by J.K. Rowling follow an orphaned boy who discovers he is a wizard at age 11 and attends Hogwarts School of Witchcraft and Wizardry alongside his best friends, Ron Weasley and Hermione Granger, as they face the return of', 12, 5, 'c917f80b0e530f6c.png'),
(14, 'Harry Potter 3', 'J.K. Rowling', 'Harry Potter is a seven-book fantasy series by J.K. Rowling about a young wizard who discovers his magical heritage at age eleven and attends Hogwarts School of Witchcraft and Wizardry.', 12, 5, 'aae19f2afebd300e.png'),
(15, 'Harry Potter 4', 'J.K. Rowling', 'Harry Potter is a seven-book fantasy series by J.K. Rowling about a young wizard who discovers his magical heritage at age eleven and attends Hogwarts School of Witchcraft and Wizardry.', 12, 5, 'e687b5fe5b53ce96.png'),
(16, 'Harry Potter 5', 'J.K. Rowling', 'Harry Potter is a seven-book fantasy series by J.K. Rowling about a young wizard who discovers his magical heritage at age eleven and attends Hogwarts School of Witchcraft and Wizardry.', 12, 5, '5295bbb99479ea33.png'),
(17, 'Icebreaker', 'Hannah Grace', 'Icebreaker by Hannah Grace is a bestselling college sports romance about competitive figure skater Anastasia Allen and hockey team captain Nate Hawkins, who clash when a facilities issue forces their teams to share a rink.', 10, 5, 'e87f6c402e1c91f4.png'),
(18, 'Daydream', 'Hannah Grace', 'Daydream (2024) by Hannah Grace is a low-angst college sports romance about two burned-out juniors trading favors—and accidentally building the safest relationship either has had.', 10, 5, 'f104604f944220b8.png'),
(19, 'Wildfire', 'Hannah Grace', 'Wildfire (2023) by Hannah Grace trades the ice rink for summer camp: a one-night stand turns awkward fast when both leads show up as counselors under a strict no-dating rule.', 10, 5, 'd2c212509c94029c.png'),
(20, 'Athena the Brain', 'Johan Holub and Suzanne Williams', 'Athena the Brain follows a brainy 12-year-old who thinks she\'s just an awkward mortal until Zeus summons her to Mount Olympus Academy, where being smart is suddenly a superpower—and a target.', 25, 5, '0de13915489b0274.png'),
(21, 'Persephone the Phony', 'Johan Holub and Suzanne Williams', 'Persephone the Phony (Book 2, 2010) casts Mount Olympus Academy\'s sweetest people-pleaser as a nature goddess who hates feeling fake—until Underworld loner Hades actually listens.', 25, 5, 'dce8e4e09ef2eeb2.png'),
(22, 'Aphrodite the Beauty', 'Johan Holub and Suzanne Williams', 'Aphrodite the Beauty (Book 3, 2010) casts Mount Olympus Academy\'s resident matchmaker as a popular tween who loves helping mortals fall in love—until a makeover backfires on her own ego.', 23, 5, '595186ee0f543e70.png'),
(23, 'Artemis the Brave', 'Johan Holub and Suzanne Williams', 'Artemis the Brave (Book 4, 2010) casts Mount Olympus Academy\'s top archer as the fearless athlete everyone counts on—even when monsters and a first crush rattle her.', 25, 5, '3219edc08230eb72.png'),
(25, 'The Wonderful Wizard of Oz', 'L. Frank Baum', 'The Wonderful Wizard of Oz (1900) by L. Frank Baum (illustrated by W. W. Denslow) is an American children\'s fantasy about a Kansas farm girl swept into a strange land where the \"great\" ruler is just a bluff.', 14, 5, '6aa4666d0f629a33.png'),
(26, 'The Great Gatsby', 'F. Scott Fitzgerald', 'The Great Gatsby (1925) by F. Scott Fitzgerald follows a mysterious Jazz Age millionaire who buys a mansion across the bay from his lost love, hoping enough money can redo the past.', 21, 5, '8b8a193395b14fe8.png');

-- --------------------------------------------------------

--
-- Table structure for table `book_returns`
--

CREATE TABLE `book_returns` (
  `id` int(11) NOT NULL,
  `borrowing_id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `book_id` int(11) NOT NULL,
  `qty` int(11) NOT NULL,
  `book_condition` varchar(20) NOT NULL DEFAULT 'Good',
  `note` varchar(500) DEFAULT NULL,
  `returned_at` datetime NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `book_returns`
--

INSERT INTO `book_returns` (`id`, `borrowing_id`, `user_id`, `book_id`, `qty`, `book_condition`, `note`, `returned_at`) VALUES
(1, 1, 4, 7, 2, 'Good', 'I finished reading them', '2026-12-09 21:25:13'),
(2, 3, 4, 12, 1, 'Good', 'i read it', '2026-12-09 21:30:43'),
(3, 5, 5, 22, 1, 'Good', 'i read the book', '2026-12-09 21:37:10');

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
  `is_approved` tinyint(1) NOT NULL DEFAULT 1,
  `status` varchar(20) NOT NULL DEFAULT 'pending',
  `returned_qty` int(11) NOT NULL DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `borrowings`
--

INSERT INTO `borrowings` (`id`, `user_id`, `book_id`, `nr_borrowings`, `date`, `time`, `is_approved`, `status`, `returned_qty`) VALUES
(1, 4, 7, 2, '2026-12-12', '12:13', 0, 'approved', 2),
(2, 4, 1, 5, '2026-12-09', '23:25', 0, 'approved', 0),
(3, 4, 12, 1, '2026-12-10', '13:26', 0, 'approved', 1),
(4, 4, 25, 3, '2026-12-11', '13:26', 0, 'approved', 0),
(5, 5, 22, 3, '2026-12-11', '10:30', 0, 'approved', 1);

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
(3, 'benjamin', '', 'benjamin', 'benjamin@gmail.com', '$2y$10$A9acsMATTN4.1spvdZyAbusus4NPVpExlifBRSuzWSvfT.VoD46dW', 0),
(4, 'mohammad', '', 'mohammad', 'mohammad@gmail.com', '$2y$10$2.10cN/Wh.rm3kBmhxl/QuHtR6ui7zLJxVFtlsIKeJklHt.DqbyNW', 0),
(5, 'egzona', '', 'egzona', 'egzona@gmail.com', '$2y$10$eb4mVsVl.sTXxCiVWGwdn.9CFbIub3jH9d39hBOORjCu9Pu1pZlKe', 0);

--
-- Indexes for dumped tables
--

--
-- Indexes for table `books`
--
ALTER TABLE `books`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `book_returns`
--
ALTER TABLE `book_returns`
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
  MODIFY `id` int(255) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=27;

--
-- AUTO_INCREMENT for table `book_returns`
--
ALTER TABLE `book_returns`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `borrowings`
--
ALTER TABLE `borrowings`
  MODIFY `id` int(255) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(255) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
