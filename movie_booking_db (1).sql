-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Mar 06, 2026 at 07:28 PM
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
-- Database: `movie_booking_db`
--

-- --------------------------------------------------------

--
-- Table structure for table `bookings`
--

CREATE TABLE `bookings` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `show_id` int(11) NOT NULL,
  `booking_date` timestamp NOT NULL DEFAULT current_timestamp(),
  `total_amount` decimal(10,2) NOT NULL,
  `discount` decimal(10,2) DEFAULT 0.00,
  `final_amount` decimal(10,2) NOT NULL,
  `payment_status` enum('pending','success','failed') DEFAULT 'pending',
  `payment_method` varchar(50) DEFAULT NULL,
  `transaction_id` varchar(100) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `bookings`
--

INSERT INTO `bookings` (`id`, `user_id`, `show_id`, `booking_date`, `total_amount`, `discount`, `final_amount`, `payment_status`, `payment_method`, `transaction_id`) VALUES
(4, 2, 6, '2026-03-04 18:12:42', 1499.00, 299.80, 1199.20, 'success', 'demo', 'TXNX_1772647962_6985'),
(5, 4, 18, '2026-03-05 12:12:00', 4497.00, 0.00, 4497.00, 'success', 'demo', 'TXNX_1772712720_6312'),
(6, 5, 22, '2026-03-05 18:21:52', 4497.00, 0.00, 4497.00, 'success', 'demo', 'TXNX_1772734912_1143'),
(7, 3, 6, '2026-03-05 20:09:49', 1499.00, 0.00, 1499.00, 'success', 'demo', 'TXNX_1772741389_2726');

-- --------------------------------------------------------

--
-- Table structure for table `booking_seats`
--

CREATE TABLE `booking_seats` (
  `id` int(11) NOT NULL,
  `booking_id` int(11) NOT NULL,
  `seat_id` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `booking_seats`
--

INSERT INTO `booking_seats` (`id`, `booking_id`, `seat_id`) VALUES
(5, 4, 206),
(6, 5, 301),
(7, 5, 302),
(8, 5, 303),
(9, 6, 456),
(10, 6, 457),
(11, 6, 458),
(12, 7, 210);

-- --------------------------------------------------------

--
-- Table structure for table `categories`
--

CREATE TABLE `categories` (
  `id` int(11) NOT NULL,
  `name` varchar(50) NOT NULL,
  `price` decimal(10,2) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `categories`
--

INSERT INTO `categories` (`id`, `name`, `price`) VALUES
(1, 'Nueplex, Silver', 999.00),
(2, 'Nueplex, Gold', 1499.00),
(3, 'Nueplex, Platinum', 1999.00);

-- --------------------------------------------------------

--
-- Table structure for table `movies`
--

CREATE TABLE `movies` (
  `id` int(11) NOT NULL,
  `title` varchar(200) NOT NULL,
  `description` text DEFAULT NULL,
  `poster` varchar(255) DEFAULT NULL,
  `trailer_url` varchar(255) DEFAULT NULL,
  `language` varchar(50) DEFAULT NULL,
  `genre` varchar(100) DEFAULT NULL,
  `duration` int(11) DEFAULT NULL,
  `release_date` date DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `badge` varchar(50) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `movies`
--

INSERT INTO `movies` (`id`, `title`, `description`, `poster`, `trailer_url`, `language`, `genre`, `duration`, `release_date`, `created_at`, `badge`) VALUES
(1, 'Red Notice', 'An Interpol agent successfully tracks down the world&#039;s most wanted art thief with help from a rival thief. But nothing is as it seems as a series of double-crosses ensues.', 'assets/images/uploads/poster_69a81304b3d083.75965153.jpg', 'https://youtu.be/Pj0wz7zu3Ms', 'English', 'Action', 118, '2021-11-04', '2026-03-04 11:09:56', 'Gold'),
(2, 'War', 'Kabir, a secret agent, goes rogue after a mission to catch a terrorist goes awry. However, his boss sends Khalid, another agent and his student, to track him down.', 'assets/images/uploads/poster_69a819714bf296.80977510.jpg', 'https://youtu.be/tQ0mzXRk-oM', 'Hindi', 'Action', 151, '2019-10-02', '2026-03-04 11:19:57', 'Silver'),
(3, 'Back in Action', 'Former CIA spies Emily and Matt are pulled back into espionage after their secret identities are exposed.', 'assets/images/uploads/poster_69a8186f741955.56078231.jpg', 'https://youtu.be/MV2nYw6gL_w', 'English', 'Action', 114, '2025-01-17', '2026-03-04 11:33:03', 'Gold'),
(4, 'Fall Guy', 'After leaving the business one year earlier, battle-scarred stuntman Colt Seavers springs back into action when the star of a big studio movie suddenly disappears. As the mystery surrounding the missing actor deepens, Colt soon finds himself ensnared in a sinister plot that pushes him to the edge of a fall more dangerous than any stunt.', 'assets/images/uploads/poster_69a81a90785847.92964500.jpg', 'https://youtu.be/j7jPnwVGdZ8', 'English', 'Action', 126, '2024-05-03', '2026-03-04 11:42:08', 'Gold'),
(5, 'Jurassic world rebirth', 'Zora Bennett leads a team of skilled operatives to the most dangerous place on Earth, an island research facility for the original Jurassic Park. Their mission is to secure genetic material from dinosaurs whose DNA can provide life-saving benefits to mankind. As the top-secret expedition becomes more and more risky, they soon make a sinister, shocking discovery that&#039;s been hidden from the world for decades.', 'assets/images/uploads/poster_69a81c1529bf86.42444752.jpg', 'https://youtu.be/jan5CFWs9ic', 'English', 'Sci-Fi', 134, '2025-07-02', '2026-03-04 11:48:37', 'Platinum'),
(6, 'Avengers: Infinity War', 'As Thanos sets about his quest for finding the infinity stones and carrying out his twisted scheme, the Avengers join forces with their allies to stop him from causing chaos and destruction.', 'assets/images/uploads/poster_69a81d966149f3.82934832.jpg', 'https://youtu.be/6ZfuNTqbHE8', 'English', 'Sci-Fi', 149, '2018-04-27', '2026-03-04 11:55:02', 'Gold'),
(7, 'Interstellar', 'When Earth becomes uninhabitable in the future, a farmer and ex-NASA pilot, Joseph Cooper, is tasked to pilot a spacecraft, along with a team of researchers, to find a new planet for humans.', 'assets/images/uploads/poster_69a82aec1c31f5.85002269.jpg', 'https://youtu.be/zSWdZVtXT7E', 'English', 'Sci-Fi', 169, '2014-08-26', '2026-03-04 12:51:56', 'Platinum'),
(8, 'Avatar', 'Jake, a paraplegic marine, replaces his brother on the Na&#039;vi-inhabited Pandora for a corporate mission. He is accepted by the natives as one of their own, but he must decide where his loyalties lie.', 'assets/images/uploads/poster_69a82c10e6df65.35382213.jpg', 'https://youtu.be/5PSNL1qE6VY', 'English', 'Sci-Fi', 171, '2009-12-18', '2026-03-04 12:56:48', 'Platinum'),
(9, 'It', 'Seven helpless and bullied children are forced to face their worst nightmares when Pennywise, a shape-shifting clown, reappears. The clown, an ancient evil torments children before feeding on them.', 'assets/images/uploads/poster_69a82d7a6366e9.58943508.jpg', 'https://youtu.be/xKJmEC5ieOk', 'English', 'Horror', 135, '2017-09-08', '2026-03-04 13:02:50', 'Silver'),
(10, 'The Conjuring', 'Rod and Carolyn find their pet dog dead under mysterious circumstances and experience a spirit that harms their daughter Andrea. They finally call investigators who can help them get out of the mess.', 'assets/images/uploads/poster_69a82ea8b810f3.91187071.jpg', 'https://youtu.be/k10ETZ41q5o', 'English', 'Horror', 112, '2013-07-19', '2026-03-04 13:07:52', 'Silver'),
(11, 'Annabelle Comes Home', 'Judy and her babysitter are left alone in her house after her parents leave to investigate a case. However, an unexpected guest sets Annabelle free, unleashing demonic activity in the house.', 'assets/images/uploads/poster_69a82fd575c488.14963413.jpg', 'https://youtu.be/bCxm7cTpBAs', 'English', 'Horror', 106, '2019-06-26', '2026-03-04 13:12:53', 'Gold'),
(12, 'The Nun II', 'In 1956 France, Sister Irene faces the terrifying demon Valak, racing against time to save a convent and the surrounding community from evil.', 'assets/images/uploads/poster_69a830a5967ce3.41630911.jpg', 'https://youtu.be/QF-oyCwaArU', 'English', 'Horror', 110, '2023-09-08', '2026-03-04 13:16:21', 'Platinum'),
(13, 'Despicable Me 4', 'Gru welcomes a new member to the family, Gru Jr., who&#039;s intent on tormenting his dad. However, their peaceful existence soon comes crashing down when criminal mastermind Maxime Le Mal escapes from prison and vows revenge against Gru.', 'assets/images/uploads/poster_69a8402ad76dc4.22274536.jpg', 'https://youtu.be/qQlr9-rF32A', 'English', 'Family', 94, '2024-07-03', '2026-03-04 14:22:34', 'Silver'),
(14, 'Hotel Transylvania: Transformania', 'Van Helsing&#039;s mysterious new invention transforms Drac and his pals into humans, and Johnny into a monster. With their new mismatched bodies, Drac and the pack must find a way to switch themselves back before their transformations become permanent.', 'assets/images/uploads/poster_69a840ec7bc930.57178667.jpg', 'https://youtu.be/6suJohjIvfo', 'English', 'Family', 87, '2022-01-13', '2026-03-04 14:25:48', 'Platinum'),
(15, 'Coco', 'Despite his family&#039;s generations-old ban on music, young Miguel dreams of becoming an accomplished musician like his idol Ernesto de la Cruz. Desperate to prove his talent, Miguel finds himself in the stunning and colorful Land of the Dead. After meeting a charming trickster named Héctor, the two new friends embark on an extraordinary journey to unlock the real story behind Miguel&#039;s family history.', 'assets/images/uploads/poster_69a8414ce53291.92719063.jpg', 'https://youtu.be/Rvr68u6k5sI', 'English', 'Family', 105, '2017-10-27', '2026-03-04 14:27:24', 'Platinum'),
(16, 'Cars 3', 'Lighting McQueen, a legendary racer, is overcome by new generation racers. He sets out to prove that he is the best racer in the world with the help of Cruz Ramirez.', 'assets/images/uploads/poster_69a841b6956507.41952476.jpg', 'https://youtu.be/2LeOH9AGJQM', 'English', 'Family', 109, '2017-06-16', '2026-03-04 14:29:10', 'Gold'),
(17, 'Central Intelligence', 'Accountant Calvin, who was the most popular boy at school, meets his ex-classmate, Bob, at a reunion. Little does he know that the meeting would wreak havoc in his quiet and peaceful life.', 'assets/images/uploads/poster_69a84393d81c46.83064566.jpg', 'https://youtu.be/MxEw3elSJ8M', 'English', 'Comedy', 116, '2016-06-10', '2026-03-04 14:37:07', 'Silver'),
(18, 'Zindagi Na Milegi Dobara', 'Friends Kabir, Imran and Arjun take a vacation in Spain before Kabir&#039;s marriage. The trip turns into an opportunity to mend fences, heal wounds, fall in love with life and combat their worst fears.', 'assets/images/uploads/poster_69a845fcac5322.11564380.jpg', 'https://youtu.be/FJrpcDgC3zU', 'Hindi', 'Comedy', 153, '2011-07-15', '2026-03-04 14:47:24', 'Silver'),
(19, 'Yeh Jawaani Hai Deewani', 'Naina, a studious girl, yearns for some fun. A chance meeting with an old classmate, Aditi, leads to a trip that changes her life forever. She meets and falls for Bunny, but he has no time for love.', 'assets/images/uploads/poster_69a8466b47c8f9.78474818.jpg', 'https://youtu.be/Rbp2XUSeUNE', 'Hindi', 'Comedy', 160, '2013-05-31', '2026-03-04 14:49:15', 'Silver'),
(20, 'A Family Affair', 'A surprising romance kicks off comic consequences for a young woman, her mother and her movie star boss as they face the complications of love  and identity.', 'assets/images/uploads/poster_69a846bead53d0.88668406.jpg', 'https://youtu.be/Ytc2eifpiuQ', 'English', 'Comedy', 114, '2024-06-28', '2026-03-04 14:50:38', 'Gold');

-- --------------------------------------------------------

--
-- Table structure for table `payments`
--

CREATE TABLE `payments` (
  `id` int(11) NOT NULL,
  `booking_id` int(11) NOT NULL,
  `amount` decimal(10,2) NOT NULL,
  `payment_date` timestamp NOT NULL DEFAULT current_timestamp(),
  `status` varchar(50) DEFAULT NULL,
  `gateway_response` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `payments`
--

INSERT INTO `payments` (`id`, `booking_id`, `amount`, `payment_date`, `status`, `gateway_response`) VALUES
(4, 4, 1199.20, '2026-03-04 18:12:42', 'success', 'Mock Success'),
(5, 5, 4497.00, '2026-03-05 12:12:00', 'success', 'Mock Success'),
(6, 6, 4497.00, '2026-03-05 18:21:52', 'success', 'Mock Success'),
(7, 7, 1499.00, '2026-03-05 20:09:49', 'success', 'Mock Success');

-- --------------------------------------------------------

--
-- Table structure for table `seats`
--

CREATE TABLE `seats` (
  `id` int(11) NOT NULL,
  `show_id` int(11) NOT NULL,
  `seat_number` varchar(10) NOT NULL,
  `is_booked` tinyint(1) DEFAULT 0,
  `booked_by` int(11) DEFAULT NULL,
  `booked_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `seats`
--

INSERT INTO `seats` (`id`, `show_id`, `seat_number`, `is_booked`, `booked_by`, `booked_at`) VALUES
(201, 6, 'A1', 0, NULL, NULL),
(202, 6, 'A2', 0, NULL, NULL),
(203, 6, 'A3', 0, NULL, NULL),
(204, 6, 'A4', 0, NULL, NULL),
(205, 6, 'A5', 0, NULL, NULL),
(206, 6, 'A6', 1, 2, '2026-03-04 18:12:42'),
(207, 6, 'A7', 0, NULL, NULL),
(208, 6, 'A8', 0, NULL, NULL),
(209, 6, 'A9', 0, NULL, NULL),
(210, 6, 'A10', 1, 3, '2026-03-05 20:09:49'),
(211, 6, 'B1', 0, NULL, NULL),
(212, 6, 'B2', 0, NULL, NULL),
(213, 6, 'B3', 0, NULL, NULL),
(214, 6, 'B4', 0, NULL, NULL),
(215, 6, 'B5', 0, NULL, NULL),
(216, 6, 'B6', 0, NULL, NULL),
(217, 6, 'B7', 0, NULL, NULL),
(218, 6, 'B8', 0, NULL, NULL),
(219, 6, 'B9', 0, NULL, NULL),
(220, 6, 'B10', 0, NULL, NULL),
(221, 6, 'C1', 0, NULL, NULL),
(222, 6, 'C2', 0, NULL, NULL),
(223, 6, 'C3', 0, NULL, NULL),
(224, 6, 'C4', 0, NULL, NULL),
(225, 6, 'C5', 0, NULL, NULL),
(226, 6, 'C6', 0, NULL, NULL),
(227, 6, 'C7', 0, NULL, NULL),
(228, 6, 'C8', 0, NULL, NULL),
(229, 6, 'C9', 0, NULL, NULL),
(230, 6, 'C10', 0, NULL, NULL),
(231, 6, 'D1', 0, NULL, NULL),
(232, 6, 'D2', 0, NULL, NULL),
(233, 6, 'D3', 0, NULL, NULL),
(234, 6, 'D4', 0, NULL, NULL),
(235, 6, 'D5', 0, NULL, NULL),
(236, 6, 'D6', 0, NULL, NULL),
(237, 6, 'D7', 0, NULL, NULL),
(238, 6, 'D8', 0, NULL, NULL),
(239, 6, 'D9', 0, NULL, NULL),
(240, 6, 'D10', 0, NULL, NULL),
(241, 6, 'E1', 0, NULL, NULL),
(242, 6, 'E2', 0, NULL, NULL),
(243, 6, 'E3', 0, NULL, NULL),
(244, 6, 'E4', 0, NULL, NULL),
(245, 6, 'E5', 0, NULL, NULL),
(246, 6, 'E6', 0, NULL, NULL),
(247, 6, 'E7', 0, NULL, NULL),
(248, 6, 'E8', 0, NULL, NULL),
(249, 6, 'E9', 0, NULL, NULL),
(250, 6, 'E10', 0, NULL, NULL),
(251, 6, 'F1', 0, NULL, NULL),
(252, 6, 'F2', 0, NULL, NULL),
(253, 6, 'F3', 0, NULL, NULL),
(254, 6, 'F4', 0, NULL, NULL),
(255, 6, 'F5', 0, NULL, NULL),
(256, 6, 'F6', 0, NULL, NULL),
(257, 6, 'F7', 0, NULL, NULL),
(258, 6, 'F8', 0, NULL, NULL),
(259, 6, 'F9', 0, NULL, NULL),
(260, 6, 'F10', 0, NULL, NULL),
(261, 6, 'G1', 0, NULL, NULL),
(262, 6, 'G2', 0, NULL, NULL),
(263, 6, 'G3', 0, NULL, NULL),
(264, 6, 'G4', 0, NULL, NULL),
(265, 6, 'G5', 0, NULL, NULL),
(266, 6, 'G6', 0, NULL, NULL),
(267, 6, 'G7', 0, NULL, NULL),
(268, 6, 'G8', 0, NULL, NULL),
(269, 6, 'G9', 0, NULL, NULL),
(270, 6, 'G10', 0, NULL, NULL),
(271, 6, 'H1', 0, NULL, NULL),
(272, 6, 'H2', 0, NULL, NULL),
(273, 6, 'H3', 0, NULL, NULL),
(274, 6, 'H4', 0, NULL, NULL),
(275, 6, 'H5', 0, NULL, NULL),
(276, 6, 'H6', 0, NULL, NULL),
(277, 6, 'H7', 0, NULL, NULL),
(278, 6, 'H8', 0, NULL, NULL),
(279, 6, 'H9', 0, NULL, NULL),
(280, 6, 'H10', 0, NULL, NULL),
(281, 6, 'I1', 0, NULL, NULL),
(282, 6, 'I2', 0, NULL, NULL),
(283, 6, 'I3', 0, NULL, NULL),
(284, 6, 'I4', 0, NULL, NULL),
(285, 6, 'I5', 0, NULL, NULL),
(286, 6, 'I6', 0, NULL, NULL),
(287, 6, 'I7', 0, NULL, NULL),
(288, 6, 'I8', 0, NULL, NULL),
(289, 6, 'I9', 0, NULL, NULL),
(290, 6, 'I10', 0, NULL, NULL),
(291, 6, 'J1', 0, NULL, NULL),
(292, 6, 'J2', 0, NULL, NULL),
(293, 6, 'J3', 0, NULL, NULL),
(294, 6, 'J4', 0, NULL, NULL),
(295, 6, 'J5', 0, NULL, NULL),
(296, 6, 'J6', 0, NULL, NULL),
(297, 6, 'J7', 0, NULL, NULL),
(298, 6, 'J8', 0, NULL, NULL),
(299, 6, 'J9', 0, NULL, NULL),
(300, 6, 'J10', 0, NULL, NULL),
(301, 18, 'A1', 1, 4, '2026-03-05 12:12:00'),
(302, 18, 'A2', 1, 4, '2026-03-05 12:12:00'),
(303, 18, 'A3', 1, 4, '2026-03-05 12:12:00'),
(304, 18, 'A4', 0, NULL, NULL),
(305, 18, 'A5', 0, NULL, NULL),
(306, 18, 'A6', 0, NULL, NULL),
(307, 18, 'A7', 0, NULL, NULL),
(308, 18, 'A8', 0, NULL, NULL),
(309, 18, 'A9', 0, NULL, NULL),
(310, 18, 'A10', 0, NULL, NULL),
(311, 18, 'B1', 0, NULL, NULL),
(312, 18, 'B2', 0, NULL, NULL),
(313, 18, 'B3', 0, NULL, NULL),
(314, 18, 'B4', 0, NULL, NULL),
(315, 18, 'B5', 0, NULL, NULL),
(316, 18, 'B6', 0, NULL, NULL),
(317, 18, 'B7', 0, NULL, NULL),
(318, 18, 'B8', 0, NULL, NULL),
(319, 18, 'B9', 0, NULL, NULL),
(320, 18, 'B10', 0, NULL, NULL),
(321, 18, 'C1', 0, NULL, NULL),
(322, 18, 'C2', 0, NULL, NULL),
(323, 18, 'C3', 0, NULL, NULL),
(324, 18, 'C4', 0, NULL, NULL),
(325, 18, 'C5', 0, NULL, NULL),
(326, 18, 'C6', 0, NULL, NULL),
(327, 18, 'C7', 0, NULL, NULL),
(328, 18, 'C8', 0, NULL, NULL),
(329, 18, 'C9', 0, NULL, NULL),
(330, 18, 'C10', 0, NULL, NULL),
(331, 18, 'D1', 0, NULL, NULL),
(332, 18, 'D2', 0, NULL, NULL),
(333, 18, 'D3', 0, NULL, NULL),
(334, 18, 'D4', 0, NULL, NULL),
(335, 18, 'D5', 0, NULL, NULL),
(336, 18, 'D6', 0, NULL, NULL),
(337, 18, 'D7', 0, NULL, NULL),
(338, 18, 'D8', 0, NULL, NULL),
(339, 18, 'D9', 0, NULL, NULL),
(340, 18, 'D10', 0, NULL, NULL),
(341, 18, 'E1', 0, NULL, NULL),
(342, 18, 'E2', 0, NULL, NULL),
(343, 18, 'E3', 0, NULL, NULL),
(344, 18, 'E4', 0, NULL, NULL),
(345, 18, 'E5', 0, NULL, NULL),
(346, 18, 'E6', 0, NULL, NULL),
(347, 18, 'E7', 0, NULL, NULL),
(348, 18, 'E8', 0, NULL, NULL),
(349, 18, 'E9', 0, NULL, NULL),
(350, 18, 'E10', 0, NULL, NULL),
(351, 18, 'F1', 0, NULL, NULL),
(352, 18, 'F2', 0, NULL, NULL),
(353, 18, 'F3', 0, NULL, NULL),
(354, 18, 'F4', 0, NULL, NULL),
(355, 18, 'F5', 0, NULL, NULL),
(356, 18, 'F6', 0, NULL, NULL),
(357, 18, 'F7', 0, NULL, NULL),
(358, 18, 'F8', 0, NULL, NULL),
(359, 18, 'F9', 0, NULL, NULL),
(360, 18, 'F10', 0, NULL, NULL),
(361, 18, 'G1', 0, NULL, NULL),
(362, 18, 'G2', 0, NULL, NULL),
(363, 18, 'G3', 0, NULL, NULL),
(364, 18, 'G4', 0, NULL, NULL),
(365, 18, 'G5', 0, NULL, NULL),
(366, 18, 'G6', 0, NULL, NULL),
(367, 18, 'G7', 0, NULL, NULL),
(368, 18, 'G8', 0, NULL, NULL),
(369, 18, 'G9', 0, NULL, NULL),
(370, 18, 'G10', 0, NULL, NULL),
(371, 18, 'H1', 0, NULL, NULL),
(372, 18, 'H2', 0, NULL, NULL),
(373, 18, 'H3', 0, NULL, NULL),
(374, 18, 'H4', 0, NULL, NULL),
(375, 18, 'H5', 0, NULL, NULL),
(376, 18, 'H6', 0, NULL, NULL),
(377, 18, 'H7', 0, NULL, NULL),
(378, 18, 'H8', 0, NULL, NULL),
(379, 18, 'H9', 0, NULL, NULL),
(380, 18, 'H10', 0, NULL, NULL),
(381, 18, 'I1', 0, NULL, NULL),
(382, 18, 'I2', 0, NULL, NULL),
(383, 18, 'I3', 0, NULL, NULL),
(384, 18, 'I4', 0, NULL, NULL),
(385, 18, 'I5', 0, NULL, NULL),
(386, 18, 'I6', 0, NULL, NULL),
(387, 18, 'I7', 0, NULL, NULL),
(388, 18, 'I8', 0, NULL, NULL),
(389, 18, 'I9', 0, NULL, NULL),
(390, 18, 'I10', 0, NULL, NULL),
(391, 18, 'J1', 0, NULL, NULL),
(392, 18, 'J2', 0, NULL, NULL),
(393, 18, 'J3', 0, NULL, NULL),
(394, 18, 'J4', 0, NULL, NULL),
(395, 18, 'J5', 0, NULL, NULL),
(396, 18, 'J6', 0, NULL, NULL),
(397, 18, 'J7', 0, NULL, NULL),
(398, 18, 'J8', 0, NULL, NULL),
(399, 18, 'J9', 0, NULL, NULL),
(400, 18, 'J10', 0, NULL, NULL),
(401, 22, 'A1', 0, NULL, NULL),
(402, 22, 'A2', 0, NULL, NULL),
(403, 22, 'A3', 0, NULL, NULL),
(404, 22, 'A4', 0, NULL, NULL),
(405, 22, 'A5', 0, NULL, NULL),
(406, 22, 'A6', 0, NULL, NULL),
(407, 22, 'A7', 0, NULL, NULL),
(408, 22, 'A8', 0, NULL, NULL),
(409, 22, 'A9', 0, NULL, NULL),
(410, 22, 'A10', 0, NULL, NULL),
(411, 22, 'B1', 0, NULL, NULL),
(412, 22, 'B2', 0, NULL, NULL),
(413, 22, 'B3', 0, NULL, NULL),
(414, 22, 'B4', 0, NULL, NULL),
(415, 22, 'B5', 0, NULL, NULL),
(416, 22, 'B6', 0, NULL, NULL),
(417, 22, 'B7', 0, NULL, NULL),
(418, 22, 'B8', 0, NULL, NULL),
(419, 22, 'B9', 0, NULL, NULL),
(420, 22, 'B10', 0, NULL, NULL),
(421, 22, 'C1', 0, NULL, NULL),
(422, 22, 'C2', 0, NULL, NULL),
(423, 22, 'C3', 0, NULL, NULL),
(424, 22, 'C4', 0, NULL, NULL),
(425, 22, 'C5', 0, NULL, NULL),
(426, 22, 'C6', 0, NULL, NULL),
(427, 22, 'C7', 0, NULL, NULL),
(428, 22, 'C8', 0, NULL, NULL),
(429, 22, 'C9', 0, NULL, NULL),
(430, 22, 'C10', 0, NULL, NULL),
(431, 22, 'D1', 0, NULL, NULL),
(432, 22, 'D2', 0, NULL, NULL),
(433, 22, 'D3', 0, NULL, NULL),
(434, 22, 'D4', 0, NULL, NULL),
(435, 22, 'D5', 0, NULL, NULL),
(436, 22, 'D6', 0, NULL, NULL),
(437, 22, 'D7', 0, NULL, NULL),
(438, 22, 'D8', 0, NULL, NULL),
(439, 22, 'D9', 0, NULL, NULL),
(440, 22, 'D10', 0, NULL, NULL),
(441, 22, 'E1', 0, NULL, NULL),
(442, 22, 'E2', 0, NULL, NULL),
(443, 22, 'E3', 0, NULL, NULL),
(444, 22, 'E4', 0, NULL, NULL),
(445, 22, 'E5', 0, NULL, NULL),
(446, 22, 'E6', 0, NULL, NULL),
(447, 22, 'E7', 0, NULL, NULL),
(448, 22, 'E8', 0, NULL, NULL),
(449, 22, 'E9', 0, NULL, NULL),
(450, 22, 'E10', 0, NULL, NULL),
(451, 22, 'F1', 0, NULL, NULL),
(452, 22, 'F2', 0, NULL, NULL),
(453, 22, 'F3', 0, NULL, NULL),
(454, 22, 'F4', 0, NULL, NULL),
(455, 22, 'F5', 0, NULL, NULL),
(456, 22, 'F6', 1, 5, '2026-03-05 18:21:52'),
(457, 22, 'F7', 1, 5, '2026-03-05 18:21:52'),
(458, 22, 'F8', 1, 5, '2026-03-05 18:21:52'),
(459, 22, 'F9', 0, NULL, NULL),
(460, 22, 'F10', 0, NULL, NULL),
(461, 22, 'G1', 0, NULL, NULL),
(462, 22, 'G2', 0, NULL, NULL),
(463, 22, 'G3', 0, NULL, NULL),
(464, 22, 'G4', 0, NULL, NULL),
(465, 22, 'G5', 0, NULL, NULL),
(466, 22, 'G6', 0, NULL, NULL),
(467, 22, 'G7', 0, NULL, NULL),
(468, 22, 'G8', 0, NULL, NULL),
(469, 22, 'G9', 0, NULL, NULL),
(470, 22, 'G10', 0, NULL, NULL),
(471, 22, 'H1', 0, NULL, NULL),
(472, 22, 'H2', 0, NULL, NULL),
(473, 22, 'H3', 0, NULL, NULL),
(474, 22, 'H4', 0, NULL, NULL),
(475, 22, 'H5', 0, NULL, NULL),
(476, 22, 'H6', 0, NULL, NULL),
(477, 22, 'H7', 0, NULL, NULL),
(478, 22, 'H8', 0, NULL, NULL),
(479, 22, 'H9', 0, NULL, NULL),
(480, 22, 'H10', 0, NULL, NULL),
(481, 22, 'I1', 0, NULL, NULL),
(482, 22, 'I2', 0, NULL, NULL),
(483, 22, 'I3', 0, NULL, NULL),
(484, 22, 'I4', 0, NULL, NULL),
(485, 22, 'I5', 0, NULL, NULL),
(486, 22, 'I6', 0, NULL, NULL),
(487, 22, 'I7', 0, NULL, NULL),
(488, 22, 'I8', 0, NULL, NULL),
(489, 22, 'I9', 0, NULL, NULL),
(490, 22, 'I10', 0, NULL, NULL),
(491, 22, 'J1', 0, NULL, NULL),
(492, 22, 'J2', 0, NULL, NULL),
(493, 22, 'J3', 0, NULL, NULL),
(494, 22, 'J4', 0, NULL, NULL),
(495, 22, 'J5', 0, NULL, NULL),
(496, 22, 'J6', 0, NULL, NULL),
(497, 22, 'J7', 0, NULL, NULL),
(498, 22, 'J8', 0, NULL, NULL),
(499, 22, 'J9', 0, NULL, NULL),
(500, 22, 'J10', 0, NULL, NULL);

-- --------------------------------------------------------

--
-- Table structure for table `shows`
--

CREATE TABLE `shows` (
  `id` int(11) NOT NULL,
  `movie_id` int(11) NOT NULL,
  `show_date` date NOT NULL,
  `show_time` time NOT NULL,
  `category_id` int(11) NOT NULL,
  `total_seats` int(11) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `shows`
--

INSERT INTO `shows` (`id`, `movie_id`, `show_date`, `show_time`, `category_id`, `total_seats`, `created_at`) VALUES
(3, 1, '2026-03-09', '12:00:00', 2, 100, '2026-03-04 17:50:08'),
(4, 2, '2026-03-09', '15:00:00', 1, 100, '2026-03-04 17:51:35'),
(5, 3, '2026-03-09', '21:00:00', 2, 100, '2026-03-04 17:52:41'),
(6, 4, '2026-03-09', '18:00:00', 2, 100, '2026-03-04 17:53:16'),
(7, 5, '2026-03-09', '15:30:00', 3, 100, '2026-03-04 17:53:55'),
(8, 6, '2026-03-09', '22:45:00', 2, 100, '2026-03-04 17:54:31'),
(9, 7, '2026-03-09', '16:00:00', 3, 100, '2026-03-04 17:54:51'),
(10, 8, '2026-03-09', '19:00:00', 3, 100, '2026-03-04 17:55:26'),
(11, 9, '2026-03-09', '15:30:00', 1, 100, '2026-03-04 17:55:45'),
(12, 10, '2026-03-09', '10:00:00', 1, 100, '2026-03-04 17:56:13'),
(13, 11, '2026-03-09', '17:15:00', 2, 100, '2026-03-04 17:57:22'),
(14, 12, '2026-03-09', '21:00:00', 3, 100, '2026-03-04 17:57:49'),
(15, 13, '2026-03-09', '15:45:00', 1, 100, '2026-03-04 17:58:15'),
(16, 14, '2026-03-09', '10:00:00', 3, 100, '2026-03-04 17:58:35'),
(17, 15, '2026-03-09', '11:00:00', 3, 100, '2026-03-04 17:58:51'),
(18, 16, '2026-03-09', '12:00:00', 2, 100, '2026-03-04 17:59:25'),
(19, 17, '2026-03-09', '16:15:00', 1, 100, '2026-03-04 17:59:46'),
(20, 18, '2026-03-09', '21:45:00', 1, 100, '2026-03-04 18:00:11'),
(21, 19, '2026-03-09', '16:05:00', 1, 100, '2026-03-04 18:00:28'),
(22, 20, '2026-03-09', '10:15:00', 2, 100, '2026-03-04 18:01:02');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `password` varchar(255) NOT NULL,
  `dob` date NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `profile_photo` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `name`, `email`, `password`, `dob`, `created_at`, `profile_photo`) VALUES
(2, 'admin', 'admin@moviebook.com', '$2y$10$UH6q8ZwXhTBudJoURUHmLOhIqi8jnoHn5S4x4J18dN/WovIGkKeCy', '2026-02-10', '2026-02-15 13:44:09', 'uploads/profiles/user_2_1771177109.png'),
(3, 'zaryab', 'zaryab@gmail.com', '$2y$10$cTuqmPbympALEHzEHuVDn.5lwZ7WpM9WwmlE.prYsuNlxLthXer3C', '2004-12-01', '2026-03-04 09:24:04', NULL),
(4, 'asif hussain', 'asif@gmail.com', '$2y$10$sblukIDhgQUP2wMczbPzfO9aaLj3.8f11v9wJo33fZ.AH2mp2AHou', '2004-08-08', '2026-03-05 12:07:13', NULL),
(5, 'Ali Khan', 'ali@gmail.com', '$2y$10$lrpAvW6Uyu2aEWlHjXLYKO7EhWHOvEFHAyFcxbgmmbhu4nRvgtMti', '1996-12-01', '2026-03-05 18:03:04', NULL);

--
-- Indexes for dumped tables
--

--
-- Indexes for table `bookings`
--
ALTER TABLE `bookings`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_id` (`user_id`),
  ADD KEY `show_id` (`show_id`);

--
-- Indexes for table `booking_seats`
--
ALTER TABLE `booking_seats`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `unique_booking_seat` (`booking_id`,`seat_id`),
  ADD KEY `seat_id` (`seat_id`);

--
-- Indexes for table `categories`
--
ALTER TABLE `categories`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `movies`
--
ALTER TABLE `movies`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `payments`
--
ALTER TABLE `payments`
  ADD PRIMARY KEY (`id`),
  ADD KEY `booking_id` (`booking_id`);

--
-- Indexes for table `seats`
--
ALTER TABLE `seats`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `unique_seat_show` (`show_id`,`seat_number`),
  ADD KEY `booked_by` (`booked_by`);

--
-- Indexes for table `shows`
--
ALTER TABLE `shows`
  ADD PRIMARY KEY (`id`),
  ADD KEY `movie_id` (`movie_id`),
  ADD KEY `category_id` (`category_id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `email` (`email`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `bookings`
--
ALTER TABLE `bookings`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `booking_seats`
--
ALTER TABLE `booking_seats`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;

--
-- AUTO_INCREMENT for table `categories`
--
ALTER TABLE `categories`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `movies`
--
ALTER TABLE `movies`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=21;

--
-- AUTO_INCREMENT for table `payments`
--
ALTER TABLE `payments`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `seats`
--
ALTER TABLE `seats`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=501;

--
-- AUTO_INCREMENT for table `shows`
--
ALTER TABLE `shows`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=23;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `bookings`
--
ALTER TABLE `bookings`
  ADD CONSTRAINT `bookings_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `bookings_ibfk_2` FOREIGN KEY (`show_id`) REFERENCES `shows` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `booking_seats`
--
ALTER TABLE `booking_seats`
  ADD CONSTRAINT `booking_seats_ibfk_1` FOREIGN KEY (`booking_id`) REFERENCES `bookings` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `booking_seats_ibfk_2` FOREIGN KEY (`seat_id`) REFERENCES `seats` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `payments`
--
ALTER TABLE `payments`
  ADD CONSTRAINT `payments_ibfk_1` FOREIGN KEY (`booking_id`) REFERENCES `bookings` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `seats`
--
ALTER TABLE `seats`
  ADD CONSTRAINT `seats_ibfk_1` FOREIGN KEY (`show_id`) REFERENCES `shows` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `seats_ibfk_2` FOREIGN KEY (`booked_by`) REFERENCES `users` (`id`) ON DELETE SET NULL;

--
-- Constraints for table `shows`
--
ALTER TABLE `shows`
  ADD CONSTRAINT `shows_ibfk_1` FOREIGN KEY (`movie_id`) REFERENCES `movies` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `shows_ibfk_2` FOREIGN KEY (`category_id`) REFERENCES `categories` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
