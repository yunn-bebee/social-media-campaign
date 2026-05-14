-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1:3307
-- Generation Time: Feb 04, 2024 at 05:08 PM
-- Server version: 10.4.28-MariaDB
-- PHP Version: 8.2.4

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `social_media_campaigns`
--

-- --------------------------------------------------------

--
-- Table structure for table `content`
--

CREATE TABLE `content` (
  `content_id` int(11) NOT NULL,
  `title` varchar(255) NOT NULL,
  `img_path` varchar(300) NOT NULL,
  `content_text` text NOT NULL,
  `author_name` varchar(50) NOT NULL,
  `type` varchar(300) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `content`
--

INSERT INTO `content` (`content_id`, `title`, `img_path`, `content_text`, `author_name`, `type`, `created_at`) VALUES
(1, 'Facebook Safety Guidelines', 'pexels-anton-4132606.jpg', 'Facebook is widely used among teenagers. It is essential for users, especially young ones, to understand the potential risks associated with social media usage. Safety guidelines for Facebook focus on privacy settings, limiting personal information sharing, and recognizing suspicious activities. Educating teenagers about responsible usage, cyberbullying, and interacting with strangers online is crucial. Parents and guardians play a pivotal role in monitoring and guiding teenagers to ensure a safer online experience. This article covers essential Facebook safety measures to safeguard young users.', 'Emily Johnson', 'popular social media', '2024-01-09 11:36:52'),
(2, 'Instagram Safety Tips', 'pexels-tofroscom-389734.jpg', 'Instagram, being a visually-oriented social platform, attracts a large teenage audience. Safety measures for Instagram revolve around managing privacy settings, controlling followers, and avoiding location sharing. Encouraging teenagers to post responsibly, avoid oversharing, and recognize fake accounts or online predators is essential. Parents\" active involvement in understanding Instagram\"s features and guiding teenagers is crucial to fostering a safer digital environment for young users.', 'Michael Davis', 'popular social media', '2024-01-09 11:39:32'),
(3, 'Snapchat Safety Measures', 'pexels-sanket-mishra-17888111.jpg', 'Snapchat is a popular app known for its disappearing messages and quick photo-sharing features. Safety measures for Snapchat include managing privacy settings, controlling friend requests, and reporting any suspicious behavior. It\"s crucial for teenagers to be cautious about sharing personal information, location tagging, and accepting friend requests from strangers. Parents should engage in conversations about online safety and the importance of responsible sharing while using Snapchat.', 'Sophia Carter', 'popular social media', '2024-01-09 11:56:58'),
(4, 'Pinterest Safety Tips for Teens', 'pexels-pixabay-267367.jpg', 'Pinterest is a platform where users can discover and save ideas on various topics. Safety tips for using Pinterest include setting a strong password, adjusting privacy settings, avoiding sharing personal information, and reporting inappropriate content. Parents can guide their teens on navigating Pinterest safely, encouraging them to follow trusted accounts and practice responsible pinning habits. Teaching the importance of digital citizenship and online etiquette is crucial for a positive experience on the platform.', 'Sophie Johnson', 'popular social media', '2024-01-09 12:01:51'),
(5, 'Snapchat: The Ultimate Guide for Parents', 'pexels-thought-catalog-2228569.jpg', 'Snapchat is a widely used social media app that allows users to share images, videos, and messages. This guide is designed for parents to understand Snapchat, its features, and potential risks for teenagers. It covers topics such as Snap Map, privacy settings, disappearing messages, and tips for monitoring your child’s activity while respecting their privacy.', 'David Smith', 'parents', '2024-01-10 16:11:35'),
(6, 'Understanding Twitch: A Comprehensive Overview', 'pexels-tima-miroshnichenko-7047302.jpg', 'Twitch is a popular live streaming platform primarily used by gamers but expanding to various content creators. It allows users to broadcast, watch, and chat with other users. This overview delves into Twitch\"s features, live streaming basics, channel moderation, emotes, and ways to engage with the community.', 'Emily Johnson', 'popular social media', '2024-01-10 16:11:35'),
(7, 'Exploring Discord: An Ultimate Guide to Communication', 'pexels-florenz-mendoza-5489395.jpg', 'Discord is a popular communication platform primarily used by gaming communities. It offers features like voice channels, text chats, server moderation, roles, and bots. This guide explores the diverse functionalities of Discord, including server creation, channel management, and customization options for users and administrators.', 'Michael Adams', 'popular social media', '2024-01-10 16:11:35'),
(8, 'Parental Guide: Ensuring Safe Social Media Use for Teens', 'pexels-ron-lach-9786307.jpg', 'As a parent, staying informed and involved in your teen’s social media activities is crucial. Establish open communication, set clear guidelines, and encourage responsible usage. Monitor their online interactions, educate them about privacy settings, and discuss the dangers of oversharing personal information. Additionally, consider using parental control tools to limit screen time and monitor app usage.', 'Sophia Carter', 'parents', '2024-01-10 16:35:21'),
(9, 'Internet Safety for Parents: A Comprehensive Guide', 'pexels-karolina-grabowska-4467986.jpg', 'In the digital age, parents play a vital role in guiding their teens through the complexities of social media. Encourage open dialogue and establish trust with your child. Teach them about online privacy, cyberbullying, and the permanence of online content. Stay informed about the latest social media platforms and trends. Implement family rules regarding screen time and encourage offline activities.', 'Emily Johnson', 'parents', '2024-01-10 16:35:21'),
(10, 'Positive Parental Engagement in Social Media', 'pexels-tatiana-syrikova-3975674.jpg', 'Engaging positively with your teens on social media platforms helps build trust and understanding. Encourage open discussions about online activities and interests. Offer guidance without judgment and show interest in their online experiences. Emphasize the importance of privacy settings and encourage critical thinking skills. Lead by example in responsible social media use.', 'David Miller', 'parents', '2024-01-10 16:35:21'),
(11, 'Cyberbullying Awareness and Prevention', 'pexels-keira-burton-6147134.jpg', 'Cyberbullying is a growing concern among teenagers. Parents can help by educating their teens about recognizing and responding to cyberbullying. Encourage them to report any incidents, keep evidence, and block or unfriend aggressors. Emphasize the importance of kindness and empathy online. Foster an environment where teens feel safe discussing their online experiences.', 'Emily Johnson', 'parents', '2024-01-10 16:35:21'),
(12, 'Protecting Personal Information Online', 'pexels-nicola-barts-7943486.jpg', 'Parents should educate their teens about safeguarding personal information online. Advise them to use privacy settings on social media, avoid sharing sensitive details like addresses or phone numbers, and be cautious when interacting with strangers. Discuss the importance of strong passwords and avoiding suspicious links or downloads.', 'Sarah Thompson', 'parents', '2024-01-10 16:35:21'),
(13, 'Managing Screen Time for Teens', 'pexels-ron-lach-9786314.jpg', 'Excessive screen time can affect teenagers\' health and wellbeing. Parents can set boundaries by establishing screen time limits, encouraging physical activities, and creating tech-free zones at home. It is vital to foster open communication and balance digital activities with other interests and responsibilities.', 'John Richards', 'parents', '2024-01-10 16:35:21'),
(14, 'Maximizing Privacy Settings on Instagram', 'pexels-tofroscom-389734.jpg', 'Explore the advanced privacy settings in Instagram to safeguard your personal information from unauthorized access.', 'Sarah Johnson', 'Popular Social Media', '2024-01-19 17:19:54'),
(15, 'Effective Strategies Against Cyberbullying on Twitter', 'pexels-tima-miroshnichenko-7047302.jpg', 'Learn powerful tactics to prevent and respond to cyberbullying incidents on Twitter, creating a safer online space for everyone.', 'Michael Lee', 'Popular Social Media', '2024-01-19 17:19:54'),
(16, 'Utilizing AI for Content Moderation on Facebook', 'pexels-anton-4132606.jpg', 'Discover how Facebook employs artificial intelligence to moderate content, ensuring a secure and positive user experience.', 'Emily White', 'Popular Social Media', '2024-01-19 17:19:54'),
(17, 'Secure Livestreaming on YouTube', 'pexels-florenz-mendoza-5489395.jpg', 'Understand the latest security measures for conducting safe livestreaming sessions on YouTube, protecting both creators and viewers.', 'David Miller', 'Popular Social Media', '2024-01-19 17:19:54'),
(18, 'Parental Control Apps for Snapchat', 'pexels-ron-lach-9786307.jpg', 'Review top parental control apps designed specifically for monitoring and managing teenagers\" Snapchat usage responsibly.', 'Jessica Wong', 'Popular Social Media', '2024-01-19 17:19:54'),
(19, 'Avoiding Scams on LinkedIn', 'pexels-keira-burton-6147134.jpg', 'Gain insights into recognizing and avoiding common online scams on LinkedIn, empowering users to stay vigilant on the professional networking platform.', 'Alex Davis', 'Popular Social Media', '2024-01-19 17:19:54');

-- --------------------------------------------------------

--
-- Table structure for table `feedback`
--

CREATE TABLE `feedback` (
  `id` int(11) NOT NULL,
  `name` varchar(255) DEFAULT NULL,
  `email` varchar(255) DEFAULT NULL,
  `feedback_text` text DEFAULT NULL,
  `send_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `feedback`
--

INSERT INTO `feedback` (`id`, `name`, `email`, `feedback_text`, `send_at`) VALUES
(1, 'Robo bee', 'robobee3110@outlook.com', '111', '2024-01-07 17:23:38'),
(2, 'Robo bee', 'robobee3110@outlook.com', '111', '2024-01-07 17:24:09'),
(3, 'Robo bee', 'robobee3110@outlook.com', '123466gfdfgfgfgf', '2024-01-09 08:48:00'),
(4, 'Robo bee', 'robobee3110@outlook.com', 'hi i m bee', '2024-01-09 11:37:47'),
(5, 'Robo bee', 'robobee3110@outlook.com', 'segdfgfhgfhgf', '2024-01-12 09:29:06'),
(6, 'Robo bee', 'robobee3110@outlook.com', '123ttdkgdfhgdjk', '2024-01-15 09:09:14'),
(7, 'Robo bee', 'yunn.beebee@olook.com', '12', '2024-01-15 09:13:29'),
(8, 'Robo bee', 'robobee3110@outlook.com', 'gyguygy u deserve better', '2024-01-16 08:19:59'),
(9, 'Robo bee', 'robobee3110@outlook.com', 'hi hello bye bye', '2024-01-16 08:36:14'),
(10, 'Cherry Aye', 'cherryaye@gmail.com', 'Hello Nice To Meet You I have a problem with my social media issues but when I read this website gain lots of knowledge and have more experience in this filed . Thank You For Making This Useful Website.', '2024-01-18 07:57:52');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `user_id` int(11) NOT NULL,
  `username` varchar(100) NOT NULL,
  `first_name` varchar(50) NOT NULL,
  `surname` varchar(50) NOT NULL,
  `email` varchar(100) NOT NULL,
  `password` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`user_id`, `username`, `first_name`, `surname`, `email`, `password`) VALUES
(5, 'Robo ', 'Robo', 'Can', 'robobee3110@outlook.com', 'Passwordd'),
(6, 'Yunn ', 'Yunn', 'bira', 'yunn.bira@gmail.com', '126564'),
(7, 'Yunn ', 'Yunn', 'Yunn', 'robobeedd3110@outlook.com', 'brb'),
(8, 'Robo bee', 'Robo', 'bee', 'robobee31dsds10@outlook.com', '123'),
(9, 'Robo bee', 'Robo', 'bee', 'robobee@gmail.com', 'Password1w'),
(11, 'Robo Tin', 'Robo', 'Tin', 'robo.tin@mail.com', '12345678'),
(12, 'WAYNE MARCUZ', 'WAYNE', 'MARCUZ', 'wayne123@gmail.com', '5102007.'),
(13, 'Cherry Aye', 'Cherry', 'Aye', 'cherryaye@gmail.com', 'ertert'),
(14, 'Robo bee', 'Robo', 'bee', 'yunn.beebee@outlook.com', '12345678');

-- --------------------------------------------------------

--
-- Table structure for table `user_posts`
--

CREATE TABLE `user_posts` (
  `post_id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `content_id` int(11) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `user_posts`
--

INSERT INTO `user_posts` (`post_id`, `user_id`, `content_id`, `created_at`) VALUES
(44, 11, 16, '2024-02-02 04:55:25'),
(45, 11, 15, '2024-02-02 04:55:32');

-- --------------------------------------------------------

--
-- Table structure for table `user_searches`
--

CREATE TABLE `user_searches` (
  `search_id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `type` varchar(255) NOT NULL,
  `search_query` varchar(255) NOT NULL,
  `search_timestamp` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `user_searches`
--

INSERT INTO `user_searches` (`search_id`, `user_id`, `type`, `search_query`, `search_timestamp`) VALUES
(14, 8, ' ', 'wa', '2024-01-21 17:58:46'),
(20, 11, 'popular social media', 'discord', '2024-02-02 04:28:39'),
(21, 11, ' ', 'Hi', '2024-02-02 04:29:02'),
(22, 14, ' ', 'd', '2024-02-03 18:28:30'),
(23, 14, 'parents', 'discord', '2024-02-03 18:28:37'),
(24, 14, 'parents', 'd', '2024-02-03 18:28:46'),
(25, 14, 'parents', 'd', '2024-02-03 18:30:44'),
(26, 14, 'parents', 'discord', '2024-02-03 18:30:47'),
(27, 14, 'parents', 'discord', '2024-02-03 18:30:52'),
(28, 14, 'parents', 's', '2024-02-03 18:31:00'),
(29, 14, 'parents', 's', '2024-02-03 18:31:36');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `content`
--
ALTER TABLE `content`
  ADD PRIMARY KEY (`content_id`);

--
-- Indexes for table `feedback`
--
ALTER TABLE `feedback`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`user_id`),
  ADD UNIQUE KEY `email` (`email`);

--
-- Indexes for table `user_posts`
--
ALTER TABLE `user_posts`
  ADD PRIMARY KEY (`post_id`),
  ADD KEY `user_posts_ibfk_1` (`user_id`),
  ADD KEY `user_posts_ibfk_2` (`content_id`);

--
-- Indexes for table `user_searches`
--
ALTER TABLE `user_searches`
  ADD PRIMARY KEY (`search_id`),
  ADD KEY `user_searches_ibfk_1` (`user_id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `content`
--
ALTER TABLE `content`
  MODIFY `content_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=20;

--
-- AUTO_INCREMENT for table `feedback`
--
ALTER TABLE `feedback`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `user_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=15;

--
-- AUTO_INCREMENT for table `user_posts`
--
ALTER TABLE `user_posts`
  MODIFY `post_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=46;

--
-- AUTO_INCREMENT for table `user_searches`
--
ALTER TABLE `user_searches`
  MODIFY `search_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=30;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `user_posts`
--
ALTER TABLE `user_posts`
  ADD CONSTRAINT `user_posts_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`user_id`) ON DELETE CASCADE,
  ADD CONSTRAINT `user_posts_ibfk_2` FOREIGN KEY (`content_id`) REFERENCES `content` (`content_id`) ON DELETE CASCADE;

--
-- Constraints for table `user_searches`
--
ALTER TABLE `user_searches`
  ADD CONSTRAINT `user_searches_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`user_id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
