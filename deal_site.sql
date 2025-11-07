-- phpMyAdmin SQL Dump
-- version 4.7.4
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Jul 15, 2018 at 09:29 AM
-- Server version: 10.1.26-MariaDB
-- PHP Version: 7.1.9

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
SET AUTOCOMMIT = 0;
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `bussiness`
--

-- --------------------------------------------------------

--
-- Table structure for table `categories`
--

CREATE TABLE `categories` (
  `id` int(11) NOT NULL,
  `name` varchar(45) COLLATE utf8mb4_unicode_ci DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `categories`
--

INSERT INTO `categories` (`id`, `name`) VALUES
(1, 'Electronics'),
(2, 'Furniture'),
(3, 'Office Supplies'),
(8, 'Gaming'),
(9, 'Education');

-- --------------------------------------------------------

--
-- Table structure for table `deals`
--

CREATE TABLE `deals` (
  `id` int(11) NOT NULL,
  `title` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `description` longblob,
  `price` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `stock` int(255) NOT NULL,
  `priceband` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `categoryId` int(11) DEFAULT NULL,
  `state` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `deals`
--

INSERT INTO `deals` (`id`, `title`, `description`, `price`, `stock`, `priceband`, `categoryId`, `state`) VALUES
(1, 'Used office Computer', 0x4f6c642062757420726566757262697368656420616e6420636f6d706c65746520776f726b696e67206f726465722e2057696e646f777320372077697468203467622052414d2e20477265617420666f72206f666669636520776f726b2e20436f6d65732077697468206d6f7573652c206b6579626f61726420616e64206d6f6e69746f7220696e636c756465642e, '300', 5, 'Buy 1 item: 300 each\r\nBuy 3 item: 250 each\r\nBuy 6 item: 200 each', 1, 'view'),
(2, 'Large Tv', 0x50726576696f75736c79207573656420666f72207369676e61676520696e207468652068616c6c77617973206f66206120627573696e6573732c203535222c2066756c6c2048442c2048444d4920636f6e6e656374696f6e2e, '99', 10, 'Buy 1 item: 99 each\r\nBuy 2 item: 95 each\r\nBuy 3 item: 92 each', 1, 'view'),
(3, 'Office Chairs', 0x566172696f7573206f6666696365206368616972732c20757365642062757420657863656c6c656e7420636f6e646974696f6e2e0d0a30313233, '50', 50, 'Buy 1 item: 50 each\r\nBuy 10 item: 45 each\r\nBuy 20 item: 40 each', 2, 'view'),
(4, 'Box of A4 Paper', 0x205765206861766520646f7a656e73206f6620626f786573206f6620413420706170657220617661696c61626c652e, '0.5', 100, 'Buy 10 item: 0.4 each\r\nBuy 25 item: 0.35 each\r\nBuy 50 item: 0.3 each', 3, 'cloak');

-- --------------------------------------------------------

--
-- Table structure for table `enquiry`
--

CREATE TABLE `enquiry` (
  `id` int(11) NOT NULL,
  `fullname` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `contact` varchar(255) NOT NULL,
  `enquiry` mediumtext NOT NULL,
  `status` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `enquiry`
--

INSERT INTO `enquiry` (`id`, `fullname`, `email`, `contact`, `enquiry`, `status`) VALUES
(1, 'samikshya bohora', 'sami@outloook.com', '9848042729', 'I am not being able to buy.', 'check by krishna'),
(2, 'raksha sharma', 'raksha.13@yahoo.com', '9813528099', 'This is best website for online shopping', 'check by sami');

-- --------------------------------------------------------

--
-- Table structure for table `login`
--

CREATE TABLE `login` (
  `id` int(11) NOT NULL,
  `username` varchar(255) NOT NULL,
  `password` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `type` varchar(55) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `login`
--

INSERT INTO `login` (`id`, `username`, `password`, `email`, `type`) VALUES
(1, 'krishna', '55655', 'karki.80.krishna@gmail.com', 'admin'),
(2, 'sami', '66566', '', 'staff'),
(3, 'prayash', '77877', 'karki.80.prayash@gmail.com', 'staff');

-- --------------------------------------------------------

--
-- Table structure for table `offers`
--

CREATE TABLE `offers` (
  `id` int(11) NOT NULL,
  `Title` varchar(255) NOT NULL,
  `Description` mediumtext NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `offers`
--

INSERT INTO `offers` (`id`, `Title`, `Description`) VALUES
(7, 'Price Drop for Galaxy S9', 'The World S9 has just been accessible for a couple of months yet costs simply continue dropping. \r\n\r\nAt the point when this lead was revealed by Samsung back in February at Portable World Congress it would have taken a toll you over Â£730 to purchase without sim and over Â£40 every month on contract. \r\n\r\nOn the off chance that that high cost was putting you off updating don\'t freeze as the World S9 is currently significantly more reasonable. \r\n\r\nTruth be told, another arrangement is putting forth the World S9 on contract at a lower cost than you can purchase the gadget without sim. \r\n\r\nMobiles.co.uk has discharged another offer which allows clients to get the S9 for just Â£23 every month. \r\n\r\nThis gives you 4GB of information in addition to boundless calls/messages on the Vodafone arrange. \r\n\r\nThere is a Â£110 forthright expense to pay, with the aggregate cost more than two years costing Â£662 - that is nearly Â£100 less expensive than purchasing the telephone coordinate from Samsung.');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `categories`
--
ALTER TABLE `categories`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `deals`
--
ALTER TABLE `deals`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `enquiry`
--
ALTER TABLE `enquiry`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `login`
--
ALTER TABLE `login`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `offers`
--
ALTER TABLE `offers`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `categories`
--
ALTER TABLE `categories`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT for table `deals`
--
ALTER TABLE `deals`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `enquiry`
--
ALTER TABLE `enquiry`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `login`
--
ALTER TABLE `login`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `offers`
--
ALTER TABLE `offers`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
