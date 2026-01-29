-- phpMyAdmin SQL Dump
-- version 5.2.3
-- https://www.phpmyadmin.net/
--
-- Host: mysql
-- Generation Time: Jan 29, 2026 at 05:21 PM
-- Server version: 8.0.45
-- PHP Version: 8.3.30

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `app`
--

-- --------------------------------------------------------

--
-- Table structure for table `expenses`
--

CREATE TABLE `expenses` (
  `id` int NOT NULL,
  `summary` varchar(255) NOT NULL,
  `category_id` int NOT NULL,
  `user_id` int NOT NULL,
  `amount` double(10,0) NOT NULL,
  `currency` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci NOT NULL,
  `date` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `expenses`
--

INSERT INTO `expenses` (`id`, `summary`, `category_id`, `user_id`, `amount`, `currency`, `date`) VALUES
(3, 'Travel to work', 3, 1, 50, 'GBP', '2026-01-29 13:54:25');

-- --------------------------------------------------------

--
-- Table structure for table `expense_categories`
--

CREATE TABLE `expense_categories` (
  `id` int NOT NULL,
  `name` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `expense_categories`
--

INSERT INTO `expense_categories` (`id`, `name`) VALUES
(1, 'Maintenance'),
(2, 'Food'),
(3, 'Travel'),
(5, 'Clothes'),
(6, 'Equipment');

-- --------------------------------------------------------

--
-- Table structure for table `sessions`
--

CREATE TABLE `sessions` (
  `id` int NOT NULL,
  `user_id` int NOT NULL,
  `token` varchar(255) NOT NULL,
  `session_expiry` int NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `sessions`
--

INSERT INTO `sessions` (`id`, `user_id`, `token`, `session_expiry`) VALUES
(1, 1, '86b92d928c9b6e6fdba2307b3f4079ef', 1769630424),
(3, 1, 'd40d53aab79c82229ffea2cb208da8ac', 1769636507),
(4, 1, 'db4e7893f0b76a71ef407287be71ac5c', 1769636701),
(5, 1, 'b0c5e2212e92b67543f8a8c7836c4377', 1769636816),
(6, 1, 'aad21b95c9908125b28b39b162db47c0', 1769636836),
(7, 1, 'af273fdd5e31990355d030d71eca9462', 1769636879),
(8, 1, '701de716a34259bad16ae272536e8875', 1769636920),
(9, 1, '6a36a3d41917585429d31f84f234b649', 1769636970),
(10, 1, '3fa7e3f800fc5ac2510b6ea280eb6bf3', 1769637000),
(11, 1, '52de079aa2773c64c147978c19d512fe', 1769637045),
(12, 1, '0b4a407a0c8d3af3731774575b3feeb4', 1769640357),
(13, 1, '6aa48c15d6eac12c8c971e097bf2816e', 1769640369),
(14, 1, '8f273ec56125f1cbf23c92fcb27b809e', 1769640855),
(15, 1, 'c06351eeb8246b95fcd66a02e15d29a7', 1769641049),
(16, 1, '22510a11661f0d8ebbf2cefd85b9f3f1c8c18bfec948ccfb4b848295a5e37c04', 1769641677),
(17, 1, '7e41b2ec69fc1b043cbb1b159587d5c5e9325d47332060e60c609fa0ce29ff45', 1769641787),
(18, 1, '0825ab9b23587befdc58f31b092559568d88aadb9f0e905521f63ca446519b55', 1769673028),
(19, 1, 'b59d78b7cfaeed5273342ff6bd40adf816ad4dd2114705af593f40f200baf462', 1769673092),
(20, 1, '2ec43dd071c725ac1b08d15e270e6df3525f7f0c210b7e8ec4ab48439d728af8', 1769673917),
(21, 1, 'd24139df1a40ca2c2249c19bed5a815f054543b0e6c998e0d527cfb84b2f5fa6', 1769675399),
(22, 1, '5983e255088f00b6e6b6383c7bb31eadf5213149600252e693a8d966bed2fea2', 1769679238),
(23, 1, '6714e09543b9ab1482ee8386d3b2c95fe5dc7b420619e8633ed2174c9279e6fd', 1769683284),
(24, 1, '2ae80c552378f01e80ea32e97dfa20e735a5d6e7e5d60ddefc08557437723bc9', 1769683285),
(25, 1, '8feb1899819ee56fda1612a4ec3f814d2a2def8a266dfb993ebd4cbe63455450', 1769688757),
(26, 1, '83985eb1de623aabae0152e7a4401d04d15905c3492bee39e649435a555aae7a', 1769688759),
(27, 1, 'c75d9345c168e8552fb5ff9b4268695d9b37bb96563c744dcdbcd32cb860a724', 1769688807),
(28, 1, '629a1dceb5eeb43b55dcc1c094839ef90a45712e8928503b49366cc9467e7ed2', 1769688808),
(29, 1, 'c8b664dced356ba763378a08d707b66614423d5b901566a63573db1e668f7a51', 1769688811),
(30, 1, '5645f7b18e064937e0dd704ffecc6d2a6cb6546e9efa13abe239c7b93fb19ca9', 1769688812),
(31, 1, 'eb843be65b548e2782404351028ada172e8d35edba7ad8ddcc6af28db5f4db1e', 1769689027),
(32, 1, 'ab7006d90e1971bbfd431d52faaa29a2c615a7d296ddbd80b67351a0692e4d6b', 1769689098),
(33, 1, '60015f84d2f376a829f407b57492e39bdc6eef7d5a41c2b7beb9e641520066b4', 1769689099),
(34, 1, '0528c18ec9ea450c91560831305baf68b18c255135ab3a965ae118d4dbc66f84', 1769689165),
(35, 1, '7e4b0ac3ad2dcf1a3937d3a41ae2bc43954040273f3cd758ae4e395976da59a0', 1769689173),
(36, 1, '6d665f1b47731c7021e6948e09e768ea1b4da977eadcc81264c3a567199e9fbf', 1769689174),
(37, 1, '2581205833d77d64188d4df4b33862922903b1e8d6bd1706d7a9c3d743ee4852', 1769689187),
(38, 1, '2c389ea665c06943401725784654e66afc52f3b6244977e4e3cc2073b1f28bbc', 1769689299),
(39, 1, 'dc89e694e14f4a8f738bbc27c6892e26bc05253a00a25f9a8f0862a0a8311dba', 1769689358),
(40, 1, '3514e41b97e569d46559bdf62e29586ef2bab46e47086110597edd0d2a81122d', 1769689469),
(41, 1, '21032d64124dbfe02ed0afb1524260f535291a89e61ed465c5886029ef9256e9', 1769694202),
(42, 1, 'a5eb670ab4262e202c0b3555810000835c265e78f68cf802d9b8dcad4afaaa09', 1769698178),
(43, 1, 'a9eac7cb11ef17d5202735c08d3c94fb44ef3e9064ac57a27a760a8931e1e60c', 1769698403),
(44, 1, '1f21a3b80913ffa4e2f9b0cd1327b3b3e3c030c894feb8ad59c5a3bab6a8db37', 1769702779);

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int NOT NULL,
  `name` varchar(255) NOT NULL,
  `username` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `password` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `name`, `username`, `email`, `password`) VALUES
(1, 'User 1', 'user1', 'user1@example.com', '$2y$10$1GHcVWPvEyh5.f2AZTFh..KrSm3RkLt6a2NH0YMaJMDFubNKbXmTW'),
(2, 'User 2', 'user2', 'user2@example.com', '$2y$10$AVoL/AJvb3lqbBTbbpuxv.Dpo4G8I1/OQzk2HT/MpDW7pv3Y0jyN2'),
(3, 'User 3', 'user3', 'user3@example.com', '$2y$10$NgyUlDPQeaxuJswLqHkhue/i0nQYA7ac7duScXaQjqB2yCh3BwvQu');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `expenses`
--
ALTER TABLE `expenses`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `expense_categories`
--
ALTER TABLE `expense_categories`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `sessions`
--
ALTER TABLE `sessions`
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
-- AUTO_INCREMENT for table `expenses`
--
ALTER TABLE `expenses`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `expense_categories`
--
ALTER TABLE `expense_categories`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT for table `sessions`
--
ALTER TABLE `sessions`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=45;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
