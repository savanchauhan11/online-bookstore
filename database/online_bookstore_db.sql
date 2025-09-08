-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Sep 01, 2025 at 12:08 PM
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
-- Database: `online_bookstore_db`
--

-- --------------------------------------------------------

--
-- Table structure for table `authors`
--

CREATE TABLE `authors` (
  `id` int(11) NOT NULL,
  `name` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `authors`
--

INSERT INTO `authors` (`id`, `name`) VALUES
(4, 'Fyodor Dostoevsky'),
(5, 'Cormac McCarthy'),
(7, 'Stephen King'),
(8, 'George Orwell'),
(9, 'Bram Stoker'),
(10, 'Mahatma Gandhi'),
(11, 'Ray Bradbury'),
(12, 'Kakasaheb Kalelkar'),
(13, 'Sylvia Plath'),
(14, 'Franz Kafka'),
(15, 'Oscar Wilde'),
(16, 'Alex Michaelides'),
(17, 'Jhaverchand Meghani');

-- --------------------------------------------------------

--
-- Table structure for table `books`
--

CREATE TABLE `books` (
  `id` int(11) NOT NULL,
  `title` varchar(255) NOT NULL,
  `author_id` int(11) NOT NULL,
  `description` text NOT NULL,
  `category_id` int(11) NOT NULL,
  `cover` varchar(255) NOT NULL,
  `file` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `books`
--

INSERT INTO `books` (`id`, `title`, `author_id`, `description`, `category_id`, `cover`, `file`) VALUES
(6, 'Crime and Punishment', 4, 'Rodion Raskolnikov, a former student in St. Petersburg, who, driven by poverty and an idea that extraordinary individuals can transcend conventional morality, murders an elderly pawnbroker. ', 4, '689f1701861df1.21007101.jpg', '689f1701863d07.81004376.pdf'),
(8, '1984', 8, 'A totalitarian regime in the fictional nation of Oceania, where the Party, led by the omnipresent Big Brother, controls every aspect of citizens\' lives through surveillance, propaganda, and manipulation of truth. ', 4, '68a0100b790cc7.55492058.jpg', '68a0100b7941b4.69790033.pdf'),
(9, 'Dracula', 9, 'The story follows Jonathan Harker\'s journey to Transylvania to meet Count Dracula, his subsequent imprisonment, and Dracula\'s eventual move to England to prey on others. ', 4, '68a010658a0b70.57221700.jpg', '68a010658a2fd9.32173170.pdf'),
(10, 'Experiments on Truth', 10, 'Mahatma Gandhi\'s autobiography, recounting his life from childhood through 1921. It details his personal growth, spiritual evolution, and the development of his principles of truth and nonviolence.', 7, '68a96b3a480fe1.21216438.jpg', '68a0118188e6b4.79716791.pdf'),
(11, 'Fahrenheit 451', 11, '\"Fahrenheit 451,\" a 1953 dystopian novel by Ray Bradbury, depicts a future where books are outlawed and \"firemen\" burn any they find.', 4, '68a15c608bbd07.68033200.jpg', '68a15c608bdf90.33093761.pdf'),
(12, 'Himalayno Pravas', 12, '\"Himalayno Pravas,\" a classic Gujarati travelogue by Kakasaheb Kalelkar, recounts his journey through the Himalayas, blending personal experiences with reflections on Indian culture and spirituality. ', 8, '68a15d3ea7b077.03029497.jpg', '68a15d3ea7d453.40983583.pdf'),
(13, 'Misery', 7, '\"Misery,\" a psychological thriller by Stephen King, tells the story of Paul Sheldon, a famous author, who is held captive by his \"number one fan,\" Annie Wilkes, after a car accident.', 4, '68a15d946966f3.98859066.jpg', '68a15d946987e7.13210761.pdf'),
(14, 'The Bell Jar', 13, '\"The Bell Jar\" by Sylvia Plath is a semi-autobiographical novel that explores the protagonist Esther Greenwood\'s descent into mental illness and her struggles with identity, societal expectations, and gender roles.', 4, '68a15e12236399.34431412.jpg', '68a15e122386b1.02683476.pdf'),
(15, 'Blood Meridian', 5, '\"Blood Meridian\" by Cormac McCarthy is a brutally realistic and violent novel set during the westward expansion of the United States, specifically the Texas-Mexico border in the 1850s. ', 4, '68a15e7e49a740.96927918.jpg', '68a15e7e49ca16.83462093.pdf'),
(16, 'The Metamorphosis', 14, '\"The Metamorphosis\" by Franz Kafka tells the story of Gregor Samsa, a traveling salesman, who wakes up one morning transformed into a large insect.', 4, '68a15ef45216c7.04833821.jpg', '68a15ef45238a0.63734490.pdf'),
(17, 'The Picture of Dorian Gray', 15, '\"The Picture of Dorian Gray,\" a novel by Oscar Wilde, tells the story of a young man, Dorian Gray, who becomes obsessed with his own beauty. ', 4, '68a15f6e1efa37.40372194.jpg', '68a15f6e1f29a2.17617562.pdf'),
(18, 'The Silent Patient', 16, '\"The Silent Patient\" is a psychological thriller about Alicia Berenson, a famous painter who shoots her husband and then becomes mute.', 4, '68a16041490f86.33108700.jpg', '68a16041493026.23988179.pdf');

-- --------------------------------------------------------

--
-- Table structure for table `categories`
--

CREATE TABLE `categories` (
  `id` int(11) NOT NULL,
  `name` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `categories`
--

INSERT INTO `categories` (`id`, `name`) VALUES
(4, 'Novel'),
(5, 'Short Story'),
(7, 'Biography'),
(8, 'Travelogue');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL,
  `email` varchar(255) NOT NULL,
  `password` text NOT NULL,
  `role` enum('user','admin') DEFAULT 'user'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `name`, `email`, `password`, `role`) VALUES
(7, 'admin', 'admin@gmail.com', '$2y$10$KvYsdA4jEVhmcVrrBBbkt.Jp.b.Djdhj4PIuLY7bkMTBjrky7mmLC', 'admin'),
(8, 'user', 'user@gmail.com', '$2y$10$cGgRSkleHr9rvp/n8bXgxegvIv2tMGNv7ktq79exjPiT4.cJD70f.', 'user');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `authors`
--
ALTER TABLE `authors`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `books`
--
ALTER TABLE `books`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `categories`
--
ALTER TABLE `categories`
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
-- AUTO_INCREMENT for table `authors`
--
ALTER TABLE `authors`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=19;

--
-- AUTO_INCREMENT for table `books`
--
ALTER TABLE `books`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=21;

--
-- AUTO_INCREMENT for table `categories`
--
ALTER TABLE `categories`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
