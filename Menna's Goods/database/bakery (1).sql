-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: May 17, 2025 at 03:17 AM
-- Server version: 8.0.41
-- PHP Version: 8.2.12

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `bakery`
--

-- --------------------------------------------------------

--
-- Table structure for table `cart_items`
--

CREATE TABLE `cart_items` (
  `id` int NOT NULL,
  `user_id` int NOT NULL,
  `product_id` int NOT NULL,
  `quantity` int NOT NULL DEFAULT '1',
  `added_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- --------------------------------------------------------

--
-- Table structure for table `orders`
--

CREATE TABLE `orders` (
  `order_id` int NOT NULL,
  `user_id` int NOT NULL,
  `full_name` varchar(100) NOT NULL,
  `address` text NOT NULL,
  `city` varchar(100) NOT NULL,
  `postal_code` varchar(20) NOT NULL,
  `phone` varchar(20) DEFAULT NULL,
  `total_price` decimal(10,2) NOT NULL,
  `order_date` datetime DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `orders`
--

INSERT INTO `orders` (`order_id`, `user_id`, `full_name`, `address`, `city`, `postal_code`, `phone`, `total_price`, `order_date`) VALUES
(1, 1, 'laila ayman', 'mansoura', 'Mansoura', '35511', '01008103441', 1145.00, '2025-05-16 20:22:06'),
(2, 2, 'menna', 'alex', 'Alexandria', '4444', '01008400195', 825.00, '2025-05-16 20:23:33'),
(3, 2, 'habiba', 'm', 'Mansoura', '35511', '01008103441', 650.00, '2025-05-16 21:44:40');

-- --------------------------------------------------------

--
-- Table structure for table `order_items`
--

CREATE TABLE `order_items` (
  `order_item_id` int NOT NULL,
  `order_id` int NOT NULL,
  `product_id` int NOT NULL,
  `quantity` int NOT NULL,
  `price` decimal(10,2) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `order_items`
--

INSERT INTO `order_items` (`order_item_id`, `order_id`, `product_id`, `quantity`, `price`) VALUES
(1, 1, 6, 1, 65.00),
(2, 1, 2, 1, 385.00),
(3, 1, 1, 3, 200.00),
(4, 1, 11, 1, 95.00),
(5, 2, 2, 1, 385.00),
(6, 2, 4, 1, 300.00),
(7, 2, 15, 1, 140.00),
(8, 3, 4, 1, 300.00),
(9, 3, 3, 1, 350.00);

-- --------------------------------------------------------

--
-- Table structure for table `products`
--

CREATE TABLE `products` (
  `id` int NOT NULL,
  `name` varchar(255) NOT NULL,
  `description` text,
  `price` decimal(10,2) NOT NULL,
  `image_url` varchar(255) DEFAULT NULL,
  `stock` int DEFAULT '0',
  `category` varchar(50) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `products`
--

INSERT INTO `products` (`id`, `name`, `description`, `price`, `image_url`, `stock`, `category`) VALUES
(1, 'Marble Cake', 'Buttery, flaky, and perfectly golden.', 200.00, 'marble_cake.png', 7, 'cakes'),
(2, 'Lemon Cake', 'Lemon flavored english cake topped with lemon sauce.', 385.00, 'lemon-cake.png', 10, 'cakes'),
(3, 'Honey english cake', 'English cake with brown sugar, cinnamon, honey and tea, topped with almond.', 350.00, 'honey-english-cake.png', 7, 'cakes'),
(4, 'Almond Cake', 'English cake with almond and apricot jam, topped with powdered sugar and crushed almond.', 300.00, 'almond-cake.png', 11, 'cakes'),
(5, 'Plain Croissant', 'Plain croissant dough.', 55.00, 'plain-croissant.png', 7, 'bakery'),
(6, 'Smoked Turkey Croissant', 'Croissant dough stuffed with smoked turkey & cheddar cheese topped with whole grains.', 65.00, 'smoked-turkey-croissant.png', 4, 'bakery'),
(7, 'Cheddar Cheese Croissant', 'Croissant dough stuffed with cheddar and roumy cheese, topped with roumy cheese.', 65.00, 'cheddar-cheese-croissant.png', 6, 'bakery'),
(8, 'Cheese & Thyme Croissant', 'Croissant dough stuffed with Feta cheese and thyme.', 55.00, 'cheese-thyme-croissant.png', 9, 'bakery'),
(9, 'Chocolate Croissant', 'Croissant dough stuffed & topped with chocolate.', 65.00, 'chocolate-croissant.png', 11, 'bakery'),
(10, 'Cherry Danish', 'Danish dough with cherry.\r\n', 75.00, 'cherry-danish.png', 7, 'bakery'),
(11, 'Batata Crème Brulee Small', 'batata-small.png', 95.00, 'batata-small.png', 5, 'winter-items'),
(12, 'Batata Crème Brulee Large', 'A layer of potatoe puree and creme brûlée with caramelized sugar.', 575.00, 'batata-large.png', 4, 'winter-items'),
(13, 'Hazelnut Torte', 'Layers of white sponge stuffed with hazelnut cream topped with glazed hazelnut and caramelized hazelnut pieces.', 695.00, 'hazelnut-torte.png', 5, 'winter-items'),
(14, 'Hummingbird Gateau', 'Layer of carrot cake filled with cheese cream and caramelized pineapple topped with cream cheese crushed carrot cake and caramelized pineapple pieces', 95.00, 'hummingbird-gateau.png', 6, 'winter-items'),
(15, 'Santa Claus(small)', 'Santa Claus(small)', 140.00, 'santa-small.png', 7, 'christmas-items'),
(16, 'Santa Claus(medium)', 'Santa Claus(medium)', 285.00, 'santa-medium.png', 6, 'christmas-items'),
(17, 'Santa Claus(large)', 'Santa Claus(large)', 375.00, 'santa-large.png', 5, 'christmas-items'),
(18, 'Santa Claus(jumbo)', 'Santa Claus(jumbo)', 650.00, 'santa-jumbo.png', 4, 'christmas-items'),
(19, 'Gingerbread House(small)', 'Gingerbread House(small)', 850.00, 'ginger-small.png', 3, 'christmas-items'),
(20, 'Gingerbread House(large)', 'Gingerbread House(large)', 1850.00, 'ginger-large.png', 5, 'christmas-items');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int NOT NULL,
  `name` varchar(100) DEFAULT NULL,
  `email` varchar(100) DEFAULT NULL,
  `password` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `name`, `email`, `password`) VALUES
(1, 'laila', 'laila@gmail.com', '$2y$10$OvBQ3CgQW1ZipCjOiDB89upVf.HBK1WOKTcSK1Kchxh/osxH2iBg6'),
(2, 'menna', 'menna@gmail.com', '$2y$10$zdxB7DWXeBZmYPLVfwHacut...xgIs4N6el5tc6OvsqCGaffx9Enm'),
(3, 'habiba', 'habiba@gmail.com', '$2y$10$ee5iU6kHmiuJm6CA2hHBCOTVFLoy0Yll.Hj0b5CuNOf5kfpXUTMl2'),
(6, 'horia', 'horia@gmail.com', '$2y$10$xnf8gSdJRrIWNwLn.W0kB.piOGAeyr6khSyqG7pjRoLk3Am5YIRsS');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `cart_items`
--
ALTER TABLE `cart_items`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_id` (`user_id`),
  ADD KEY `product_id` (`product_id`);

--
-- Indexes for table `orders`
--
ALTER TABLE `orders`
  ADD PRIMARY KEY (`order_id`),
  ADD KEY `user_id` (`user_id`);

--
-- Indexes for table `order_items`
--
ALTER TABLE `order_items`
  ADD PRIMARY KEY (`order_item_id`),
  ADD KEY `order_id` (`order_id`),
  ADD KEY `product_id` (`product_id`);

--
-- Indexes for table `products`
--
ALTER TABLE `products`
  ADD PRIMARY KEY (`id`);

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
-- AUTO_INCREMENT for table `cart_items`
--
ALTER TABLE `cart_items`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=62;

--
-- AUTO_INCREMENT for table `orders`
--
ALTER TABLE `orders`
  MODIFY `order_id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `order_items`
--
ALTER TABLE `order_items`
  MODIFY `order_item_id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT for table `products`
--
ALTER TABLE `products`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=21;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `cart_items`
--
ALTER TABLE `cart_items`
  ADD CONSTRAINT `cart_items_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`),
  ADD CONSTRAINT `cart_items_ibfk_2` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`);

--
-- Constraints for table `orders`
--
ALTER TABLE `orders`
  ADD CONSTRAINT `orders_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `order_items`
--
ALTER TABLE `order_items`
  ADD CONSTRAINT `order_items_ibfk_1` FOREIGN KEY (`order_id`) REFERENCES `orders` (`order_id`) ON DELETE CASCADE,
  ADD CONSTRAINT `order_items_ibfk_2` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
