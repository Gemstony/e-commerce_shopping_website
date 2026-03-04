-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: localhost
-- Generation Time: Jan 21, 2026 at 10:57 PM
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
-- Database: `shopping`
--

-- --------------------------------------------------------

--
-- Table structure for table `cart`
--

CREATE TABLE `cart` (
  `id` int(11) NOT NULL,
  `user_id` int(11) DEFAULT NULL,
  `product_id` int(11) DEFAULT NULL,
  `product_name` varchar(100) DEFAULT NULL,
  `product_price` int(11) DEFAULT NULL,
  `product_image` varchar(100) DEFAULT NULL,
  `quantity` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `cart`
--

INSERT INTO `cart` (`id`, `user_id`, `product_id`, `product_name`, `product_price`, `product_image`, `quantity`) VALUES
(21, 1, 2, 'Speakers   ', 50000, 'uploads/product_696e8326492e75.81106546.jpg', 3),
(24, 6, 3, 'Samsung phone ', 30000, 'uploads/product_696e84381e7768.86354236.jpg', 3),
(25, 6, 2, 'Speakers   ', 50000, 'uploads/product_696e8326492e75.81106546.jpg', 1);

-- --------------------------------------------------------

--
-- Table structure for table `orders`
--

CREATE TABLE `orders` (
  `id` int(11) NOT NULL,
  `user_id` int(11) DEFAULT NULL,
  `total_amount` decimal(10,2) DEFAULT NULL,
  `shipping_address` varchar(250) DEFAULT NULL,
  `city` varchar(200) DEFAULT NULL,
  `postal_code` varchar(100) DEFAULT NULL,
  `notes` varchar(250) DEFAULT NULL,
  `status` enum('pending','paid','cancelled') DEFAULT 'pending',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `orders`
--

INSERT INTO `orders` (`id`, `user_id`, `total_amount`, `shipping_address`, `city`, `postal_code`, `notes`, `status`, `created_at`) VALUES
(1, 1, 1330000.00, 'Mabibo , sokoni', 'Dar-es-salaam', '234', 'first order', 'paid', '2026-01-20 06:33:33'),
(2, 1, 800000.00, 'Sit eu veniam volup', 'Ex est asperiores su', '6556', 'Aut ut qui ex est as', 'paid', '2026-01-20 06:46:39'),
(3, 1, 80000.00, 'Rerum id dolorum ips', 'Aliquid alias volupt', 'Do blanditiis maxime', 'Lorem quo iusto et c', 'paid', '2026-01-20 07:36:03'),
(4, 1, 140000.00, 'At ab facilis anim v', 'Quia rerum earum cum', '777', 'Nam adipisci distinc', 'paid', '2026-01-20 16:05:43'),
(5, 1, 680000.00, 'Culpa harum voluptat', 'Earum quia at magna ', 'Dolorum dolorem quas', 'Esse nulla voluptati', 'paid', '2026-01-20 16:14:27'),
(10, 1, 80000.00, 'Officiis quam aspern', 'Velit sequi et velit', 'Dolor quia cumque et', 'Nostrum quo et asper', 'paid', '2026-01-21 13:21:33'),
(11, 6, 150000.00, 'Dolores sint illo al', 'Omnis amet magna ap', 'Culpa molestiae rat', 'Aspernatur quas proi', 'paid', '2026-01-21 13:41:24');

-- --------------------------------------------------------

--
-- Table structure for table `order_items`
--

CREATE TABLE `order_items` (
  `id` int(11) NOT NULL,
  `order_id` int(11) DEFAULT NULL,
  `product_id` int(11) DEFAULT NULL,
  `quantity` int(11) DEFAULT NULL,
  `price` decimal(10,2) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `order_items`
--

INSERT INTO `order_items` (`id`, `order_id`, `product_id`, `quantity`, `price`) VALUES
(2, 1, 3, 1, 30000.00),
(3, 2, 3, 5, 30000.00),
(6, 3, 3, 1, 30000.00),
(7, 4, 3, 3, 30000.00),
(9, 5, 3, 1, 30000.00),
(15, 10, 3, 1, 30000.00);

-- --------------------------------------------------------

--
-- Table structure for table `payments`
--

CREATE TABLE `payments` (
  `id` int(11) NOT NULL,
  `order_id` int(11) DEFAULT NULL,
  `method` enum('mobile_money','card') DEFAULT NULL,
  `transaction_ref` varchar(100) DEFAULT NULL,
  `status` enum('success','failed','pending') DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `payments`
--

INSERT INTO `payments` (`id`, `order_id`, `method`, `transaction_ref`, `status`, `created_at`) VALUES
(1, 2, 'mobile_money', 'fgg5644', 'success', '2026-01-20 06:47:44'),
(2, 1, 'card', 'CARD_5543', 'success', '2026-01-20 07:32:08'),
(3, 3, 'mobile_money', 'rghrthy6', 'success', '2026-01-20 07:36:15'),
(4, 4, 'card', 'CARD_7878', 'success', '2026-01-20 16:07:54'),
(5, 5, 'mobile_money', 'Consectetur dolor pe', 'success', '2026-01-20 16:14:46'),
(6, 10, 'mobile_money', 'bgbtr453', 'success', '2026-01-21 13:21:49'),
(7, 11, 'card', 'CARD_5353', 'success', '2026-01-21 13:41:49');

-- --------------------------------------------------------

--
-- Table structure for table `products`
--

CREATE TABLE `products` (
  `id` int(11) NOT NULL,
  `product_name` varchar(100) DEFAULT NULL,
  `price` int(11) DEFAULT NULL,
  `stock` int(11) DEFAULT NULL,
  `category` varchar(100) DEFAULT NULL,
  `description` varchar(100) DEFAULT NULL,
  `product_image` varchar(100) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `products`
--

INSERT INTO `products` (`id`, `product_name`, `price`, `stock`, `category`, `description`, `product_image`) VALUES
(3, 'Samsung phone  ', 30000, 20, 'clothes', 'ukyi', 'uploads/product_696e84381e7768.86354236.jpg'),
(5, 'Jeans', 20000, 50, 'clothes', 'new jeans ', 'uploads/product_6970d81491fda3.18675919.jpg'),
(6, 'Cap', 10000, 45, 'clothes', 'new caps in towm', 'uploads/product_6970d8e812bdc5.39871975.jpg');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `user_name` varchar(100) DEFAULT NULL,
  `email` varchar(100) DEFAULT NULL,
  `password` varchar(100) DEFAULT NULL,
  `role` varchar(20) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `user_name`, `email`, `password`, `role`, `created_at`) VALUES
(1, 'scar', 'scar@gmail.com', 'scar234', 'customer', '2026-01-20 17:59:18'),
(2, 'mwita', 'mwita@gmail.com', 'mwita234', 'admin', '2026-01-20 17:59:18'),
(4, 'me', 'me@gmail.com', 'me234', 'customer', '2026-01-21 13:35:14'),
(5, 'you', 'you@gmail.com', 'you234', 'customer', '2026-01-21 13:36:04'),
(6, 'we', 'we@gmail.com', 'we234', 'customer', '2026-01-21 13:40:15'),
(7, 'us', 'us@gmail.com', '$2y$10$MOwrG1Dqb2BqZEp6bhWUxu9Nn2/ySjpFkxJv.6Y/rW4CTCfj.2eGu', 'admin', '2026-01-21 13:49:13');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `cart`
--
ALTER TABLE `cart`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `orders`
--
ALTER TABLE `orders`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_id` (`user_id`);

--
-- Indexes for table `order_items`
--
ALTER TABLE `order_items`
  ADD PRIMARY KEY (`id`),
  ADD KEY `order_id` (`order_id`),
  ADD KEY `product_id` (`product_id`);

--
-- Indexes for table `payments`
--
ALTER TABLE `payments`
  ADD PRIMARY KEY (`id`),
  ADD KEY `order_id` (`order_id`);

--
-- Indexes for table `products`
--
ALTER TABLE `products`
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
-- AUTO_INCREMENT for table `cart`
--
ALTER TABLE `cart`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=26;

--
-- AUTO_INCREMENT for table `orders`
--
ALTER TABLE `orders`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;

--
-- AUTO_INCREMENT for table `order_items`
--
ALTER TABLE `order_items`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=17;

--
-- AUTO_INCREMENT for table `payments`
--
ALTER TABLE `payments`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `products`
--
ALTER TABLE `products`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `orders`
--
ALTER TABLE `orders`
  ADD CONSTRAINT `orders_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`);

--
-- Constraints for table `order_items`
--
ALTER TABLE `order_items`
  ADD CONSTRAINT `order_items_ibfk_1` FOREIGN KEY (`order_id`) REFERENCES `orders` (`id`),
  ADD CONSTRAINT `order_items_ibfk_2` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`);

--
-- Constraints for table `payments`
--
ALTER TABLE `payments`
  ADD CONSTRAINT `payments_ibfk_1` FOREIGN KEY (`order_id`) REFERENCES `orders` (`id`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
