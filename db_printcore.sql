-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Sep 28, 2025 at 04:26 AM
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
-- Database: `db_printcore`
--

-- --------------------------------------------------------

--
-- Table structure for table `categories`
--

CREATE TABLE `categories` (
  `category_id` int(11) NOT NULL,
  `name` varchar(100) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `customers`
--

CREATE TABLE `customers` (
  `customer_id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `email` varchar(255) DEFAULT NULL,
  `phone` varchar(20) DEFAULT NULL,
  `address` text DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `loyalty_txn_earned`
--

CREATE TABLE `loyalty_txn_earned` (
  `loyalty_txn_id` int(11) NOT NULL,
  `customer_id` int(11) DEFAULT NULL,
  `points_earned` int(11) DEFAULT NULL,
  `earned_date` datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `loyalty_txn_redeemed`
--

CREATE TABLE `loyalty_txn_redeemed` (
  `loyalty_txn_id` int(11) NOT NULL,
  `customer_id` int(11) DEFAULT NULL,
  `points_redeemed` int(11) DEFAULT NULL,
  `redeem_date` datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `orders`
--

CREATE TABLE `orders` (
  `order_id` int(11) NOT NULL,
  `customer_id` int(11) NOT NULL,
  `order_date` timestamp NOT NULL DEFAULT current_timestamp(),
  `status` enum('pending','processing','completed','cancelled') DEFAULT 'pending'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `order_items`
--

CREATE TABLE `order_items` (
  `order_item_id` int(11) NOT NULL,
  `order_id` int(11) NOT NULL,
  `product_id` int(11) NOT NULL,
  `quantity` int(11) NOT NULL,
  `price` decimal(10,2) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `products`
--

CREATE TABLE `products` (
  `product_id` int(11) NOT NULL,
  `name` varchar(100) DEFAULT NULL,
  `sku` varchar(50) DEFAULT NULL,
  `description` text DEFAULT NULL,
  `price` decimal(10,2) DEFAULT NULL,
  `stock_price` decimal(10,2) DEFAULT NULL,
  `category_id` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `sales`
--

CREATE TABLE `sales` (
  `order_id` int(11) NOT NULL,
  `customer_id` int(11) DEFAULT NULL,
  `user_id` int(11) DEFAULT NULL,
  `total_amount` decimal(10,2) DEFAULT NULL,
  `payment_method` varchar(50) DEFAULT NULL,
  `status` varchar(50) DEFAULT NULL,
  `order_date` datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `stock_in`
--

CREATE TABLE `stock_in` (
  `movement_id` int(11) NOT NULL,
  `product_id` int(11) DEFAULT NULL,
  `qty_in` int(11) DEFAULT NULL,
  `date` datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `stock_out`
--

CREATE TABLE `stock_out` (
  `movement_id` int(11) NOT NULL,
  `product_id` int(11) DEFAULT NULL,
  `qty_out` int(11) DEFAULT NULL,
  `date` datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `user_id` int(11) NOT NULL,
  `username` varchar(50) NOT NULL,
  `password_hash` varchar(255) NOT NULL,
  `role` varchar(50) DEFAULT NULL,
  `email` varchar(100) DEFAULT NULL,
  `created_at` datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`user_id`, `username`, `password_hash`, `role`, `email`, `created_at`) VALUES
(1, 'olid', '$2y$10$vU/jhnoimZlT4t/qiMUJC.RsOVxfN4A57yV3PrN2k5KD1SLbgEICi', 'admin', NULL, '2025-09-03 23:02:05');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `categories`
--
ALTER TABLE `categories`
  ADD PRIMARY KEY (`category_id`);

--
-- Indexes for table `customers`
--
ALTER TABLE `customers`
  ADD PRIMARY KEY (`customer_id`),
  ADD KEY `user_id` (`user_id`);

--
-- Indexes for table `loyalty_txn_earned`
--
ALTER TABLE `loyalty_txn_earned`
  ADD PRIMARY KEY (`loyalty_txn_id`),
  ADD KEY `customer_id` (`customer_id`);

--
-- Indexes for table `loyalty_txn_redeemed`
--
ALTER TABLE `loyalty_txn_redeemed`
  ADD PRIMARY KEY (`loyalty_txn_id`),
  ADD KEY `customer_id` (`customer_id`);

--
-- Indexes for table `orders`
--
ALTER TABLE `orders`
  ADD PRIMARY KEY (`order_id`),
  ADD KEY `customer_id` (`customer_id`);

--
-- Indexes for table `order_items`
--
ALTER TABLE `order_items`
  ADD PRIMARY KEY (`order_item_id`),
  ADD KEY `order_id` (`order_id`);

--
-- Indexes for table `products`
--
ALTER TABLE `products`
  ADD PRIMARY KEY (`product_id`),
  ADD UNIQUE KEY `sku` (`sku`),
  ADD KEY `category_id` (`category_id`);

--
-- Indexes for table `sales`
--
ALTER TABLE `sales`
  ADD PRIMARY KEY (`order_id`),
  ADD KEY `customer_id` (`customer_id`),
  ADD KEY `user_id` (`user_id`);

--
-- Indexes for table `stock_in`
--
ALTER TABLE `stock_in`
  ADD PRIMARY KEY (`movement_id`),
  ADD KEY `product_id` (`product_id`);

--
-- Indexes for table `stock_out`
--
ALTER TABLE `stock_out`
  ADD PRIMARY KEY (`movement_id`),
  ADD KEY `product_id` (`product_id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`user_id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `categories`
--
ALTER TABLE `categories`
  MODIFY `category_id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `customers`
--
ALTER TABLE `customers`
  MODIFY `customer_id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `loyalty_txn_earned`
--
ALTER TABLE `loyalty_txn_earned`
  MODIFY `loyalty_txn_id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `loyalty_txn_redeemed`
--
ALTER TABLE `loyalty_txn_redeemed`
  MODIFY `loyalty_txn_id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `orders`
--
ALTER TABLE `orders`
  MODIFY `order_id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `order_items`
--
ALTER TABLE `order_items`
  MODIFY `order_item_id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `products`
--
ALTER TABLE `products`
  MODIFY `product_id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `sales`
--
ALTER TABLE `sales`
  MODIFY `order_id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `stock_in`
--
ALTER TABLE `stock_in`
  MODIFY `movement_id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `stock_out`
--
ALTER TABLE `stock_out`
  MODIFY `movement_id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `user_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `customers`
--
ALTER TABLE `customers`
  ADD CONSTRAINT `customers_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`user_id`);

--
-- Constraints for table `loyalty_txn_earned`
--
ALTER TABLE `loyalty_txn_earned`
  ADD CONSTRAINT `loyalty_txn_earned_ibfk_1` FOREIGN KEY (`customer_id`) REFERENCES `customers` (`customer_id`);

--
-- Constraints for table `loyalty_txn_redeemed`
--
ALTER TABLE `loyalty_txn_redeemed`
  ADD CONSTRAINT `loyalty_txn_redeemed_ibfk_1` FOREIGN KEY (`customer_id`) REFERENCES `customers` (`customer_id`);

--
-- Constraints for table `orders`
--
ALTER TABLE `orders`
  ADD CONSTRAINT `orders_ibfk_1` FOREIGN KEY (`customer_id`) REFERENCES `users` (`user_id`);

--
-- Constraints for table `order_items`
--
ALTER TABLE `order_items`
  ADD CONSTRAINT `order_items_ibfk_1` FOREIGN KEY (`order_id`) REFERENCES `orders` (`order_id`);

--
-- Constraints for table `products`
--
ALTER TABLE `products`
  ADD CONSTRAINT `products_ibfk_1` FOREIGN KEY (`category_id`) REFERENCES `categories` (`category_id`);

--
-- Constraints for table `sales`
--
ALTER TABLE `sales`
  ADD CONSTRAINT `sales_ibfk_1` FOREIGN KEY (`customer_id`) REFERENCES `customers` (`customer_id`),
  ADD CONSTRAINT `sales_ibfk_2` FOREIGN KEY (`user_id`) REFERENCES `users` (`user_id`);

--
-- Constraints for table `stock_in`
--
ALTER TABLE `stock_in`
  ADD CONSTRAINT `stock_in_ibfk_1` FOREIGN KEY (`product_id`) REFERENCES `products` (`product_id`);

--
-- Constraints for table `stock_out`
--
ALTER TABLE `stock_out`
  ADD CONSTRAINT `stock_out_ibfk_1` FOREIGN KEY (`product_id`) REFERENCES `products` (`product_id`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;



-- PrintCore 360 - Sample Data for Testing
-- Run this after importing the main database structure
-- This will populate your system with sample data

-- Insert Categories
INSERT INTO `categories` (`category_id`, `name`) VALUES
(1, 'Business Cards'),
(2, 'Flyers'),
(3, 'Brochures'),
(4, 'Posters'),
(5, 'Banners'),
(6, 'Stickers'),
(7, 'Letterheads'),
(8, 'Envelopes');

-- Insert Sample Products
INSERT INTO `products` (`product_id`, `name`, `sku`, `description`, `price`, `stock_price`, `category_id`) VALUES
(1, 'Business Cards (500pcs)', 'BC500', 'Premium quality business cards, 500 pieces', 25.00, 12.00, 1),
(2, 'Business Cards (1000pcs)', 'BC1000', 'Premium quality business cards, 1000 pieces', 40.00, 20.00, 1),
(3, 'Flyers A4 (100pcs)', 'FLA4-100', 'Full color A4 flyers, 100 pieces', 15.00, 8.00, 2),
(4, 'Flyers A4 (500pcs)', 'FLA4-500', 'Full color A4 flyers, 500 pieces', 60.00, 30.00, 2),
(5, 'Flyers A5 (100pcs)', 'FLA5-100', 'Full color A5 flyers, 100 pieces', 10.00, 5.00, 2),
(6, 'Tri-fold Brochure', 'BRO-TRI', 'Tri-fold brochure, glossy finish', 35.00, 18.00, 3),
(7, 'Bi-fold Brochure', 'BRO-BI', 'Bi-fold brochure, glossy finish', 30.00, 15.00, 3),
(8, 'Poster A3', 'POS-A3', 'Full color A3 poster', 8.50, 4.00, 4),
(9, 'Poster A2', 'POS-A2', 'Full color A2 poster', 12.00, 6.00, 4),
(10, 'Poster A1', 'POS-A1', 'Full color A1 poster', 18.00, 9.00, 4),
(11, 'Banner 3x6 ft', 'BAN-3X6', 'Vinyl banner 3x6 feet', 45.00, 22.00, 5),
(12, 'Banner 4x8 ft', 'BAN-4X8', 'Vinyl banner 4x8 feet', 75.00, 38.00, 5),
(13, 'Stickers (100pcs)', 'STK-100', 'Custom die-cut stickers, 100 pieces', 20.00, 10.00, 6),
(14, 'Stickers (500pcs)', 'STK-500', 'Custom die-cut stickers, 500 pieces', 80.00, 40.00, 6),
(15, 'Letterhead (100pcs)', 'LH-100', 'Professional letterhead, 100 sheets', 22.00, 11.00, 7),
(16, 'Letterhead (500pcs)', 'LH-500', 'Professional letterhead, 500 sheets', 90.00, 45.00, 7),
(17, 'Envelopes #10 (100pcs)', 'ENV-10-100', 'Standard #10 envelopes, 100 pieces', 15.00, 7.50, 8),
(18, 'Envelopes #10 (500pcs)', 'ENV-10-500', 'Standard #10 envelopes, 500 pieces', 65.00, 32.50, 8);

-- Insert Sample Users (Additional staff members)
-- Password for all: admin123
INSERT INTO `users` (`user_id`, `username`, `password_hash`, `role`, `email`, `created_at`) VALUES
(2, 'cashier1', '$2y$10$vU/jhnoimZlT4t/qiMUJC.RsOVxfN4A57yV3PrN2k5KD1SLbgEICi', 'cashier', 'cashier1@printcore.com', NOW()),
(3, 'manager1', '$2y$10$vU/jhnoimZlT4t/qiMUJC.RsOVxfN4A57yV3PrN2k5KD1SLbgEICi', 'manager', 'manager1@printcore.com', NOW()),
(4, 'customer_john', '$2y$10$vU/jhnoimZlT4t/qiMUJC.RsOVxfN4A57yV3PrN2k5KD1SLbgEICi', 'customer', 'john@example.com', NOW()),
(5, 'customer_sarah', '$2y$10$vU/jhnoimZlT4t/qiMUJC.RsOVxfN4A57yV3PrN2k5KD1SLbgEICi', 'customer', 'sarah@example.com', NOW()),
(6, 'customer_mike', '$2y$10$vU/jhnoimZlT4t/qiMUJC.RsOVxfN4A57yV3PrN2k5KD1SLbgEICi', 'customer', 'mike@example.com', NOW());

-- Insert Sample Customers
INSERT INTO `customers` (`customer_id`, `user_id`, `email`, `phone`, `address`, `created_at`) VALUES
(1, 4, 'john@example.com', '555-0101', '123 Main Street, Iloilo City', NOW()),
(2, 5, 'sarah@example.com', '555-0102', '456 Business Ave, Iloilo City', NOW()),
(3, 6, 'mike@example.com', '555-0103', '789 Commerce Blvd, Iloilo City', NOW());

-- Add Initial Stock for Products
INSERT INTO `stock_in` (`movement_id`, `product_id`, `qty_in`, `date`) VALUES
(1, 1, 150, NOW()),
(2, 2, 100, NOW()),
(3, 3, 200, NOW()),
(4, 4, 80, NOW()),
(5, 5, 250, NOW()),
(6, 6, 80, NOW()),
(7, 7, 90, NOW()),
(8, 8, 120, NOW()),
(9, 9, 100, NOW()),
(10, 10, 80, NOW()),
(11, 11, 50, NOW()),
(12, 12, 30, NOW()),
(13, 13, 150, NOW()),
(14, 14, 80, NOW()),
(15, 15, 100, NOW()),
(16, 16, 50, NOW()),
(17, 17, 200, NOW()),
(18, 18, 80, NOW());

-- Insert Sample Sales
INSERT INTO `sales` (`order_id`, `customer_id`, `user_id`, `total_amount`, `payment_method`, `status`, `order_date`) VALUES
(1, 1, 1, 75.00, 'cash', 'completed', DATE_SUB(NOW(), INTERVAL 5 DAY)),
(2, 2, 1, 43.50, 'cash', 'completed', DATE_SUB(NOW(), INTERVAL 4 DAY)),
(3, 1, 2, 120.00, 'card', 'completed', DATE_SUB(NOW(), INTERVAL 3 DAY)),
(4, 3, 2, 85.00, 'cash', 'completed', DATE_SUB(NOW(), INTERVAL 2 DAY)),
(5, 2, 1, 150.00, 'card', 'completed', DATE_SUB(NOW(), INTERVAL 1 DAY)),
(6, 1, 1, 95.00, 'cash', 'completed', NOW());

-- Insert Sample Orders (corresponding to sales)
INSERT INTO `orders` (`order_id`, `customer_id`, `order_date`, `status`) VALUES
(1, 1, DATE_SUB(NOW(), INTERVAL 5 DAY), 'completed'),
(2, 2, DATE_SUB(NOW(), INTERVAL 4 DAY), 'completed'),
(3, 1, DATE_SUB(NOW(), INTERVAL 3 DAY), 'completed'),
(4, 3, DATE_SUB(NOW(), INTERVAL 2 DAY), 'completed'),
(5, 2, DATE_SUB(NOW(), INTERVAL 1 DAY), 'completed'),
(6, 1, NOW(), 'completed');

-- Insert Sample Order Items
INSERT INTO `order_items` (`order_item_id`, `order_id`, `product_id`, `quantity`, `price`) VALUES
-- Order 1 Items
(1, 1, 1, 2, 25.00),
(2, 1, 3, 1, 15.00),
(3, 1, 8, 1, 8.50),
-- Order 2 Items
(4, 2, 5, 3, 10.00),
(5, 2, 13, 1, 20.00),
-- Order 3 Items
(6, 3, 2, 2, 40.00),
(7, 3, 6, 1, 35.00),
-- Order 4 Items
(8, 4, 11, 1, 45.00),
(9, 4, 8, 2, 8.50),
(10, 4, 5, 2, 10.00),
-- Order 5 Items
(11, 5, 12, 2, 75.00),
-- Order 6 Items
(12, 6, 1, 1, 25.00),
(13, 6, 4, 1, 60.00),
(14, 6, 8, 1, 8.50);

-- Record stock out for the sales
INSERT INTO `stock_out` (`movement_id`, `product_id`, `qty_out`, `date`) VALUES
(1, 1, 2, DATE_SUB(NOW(), INTERVAL 5 DAY)),
(2, 3, 1, DATE_SUB(NOW(), INTERVAL 5 DAY)),
(3, 8, 1, DATE_SUB(NOW(), INTERVAL 5 DAY)),
(4, 5, 3, DATE_SUB(NOW(), INTERVAL 4 DAY)),
(5, 13, 1, DATE_SUB(NOW(), INTERVAL 4 DAY)),
(6, 2, 2, DATE_SUB(NOW(), INTERVAL 3 DAY)),
(7, 6, 1, DATE_SUB(NOW(), INTERVAL 3 DAY)),
(8, 11, 1, DATE_SUB(NOW(), INTERVAL 2 DAY)),
(9, 8, 2, DATE_SUB(NOW(), INTERVAL 2 DAY)),
(10, 5, 2, DATE_SUB(NOW(), INTERVAL 2 DAY)),
(11, 12, 2, DATE_SUB(NOW(), INTERVAL 1 DAY)),
(12, 1, 1, NOW()),
(13, 4, 1, NOW()),
(14, 8, 1, NOW());

-- Insert Sample Loyalty Points Earned
INSERT INTO `loyalty_txn_earned` (`loyalty_txn_id`, `customer_id`, `points_earned`, `earned_date`) VALUES
(1, 1, 75, DATE_SUB(NOW(), INTERVAL 5 DAY)),
(2, 2, 43, DATE_SUB(NOW(), INTERVAL 4 DAY)),
(3, 1, 120, DATE_SUB(NOW(), INTERVAL 3 DAY)),
(4, 3, 85, DATE_SUB(NOW(), INTERVAL 2 DAY)),
(5, 2, 150, DATE_SUB(NOW(), INTERVAL 1 DAY)),
(6, 1, 95, NOW());

-- Insert Sample Loyalty Points Redeemed
INSERT INTO `loyalty_txn_redeemed` (`loyalty_txn_id`, `customer_id`, `points_redeemed`, `redeem_date`) VALUES
(1, 1, 50, DATE_SUB(NOW(), INTERVAL 3 DAY)),
(2, 2, 30, DATE_SUB(NOW(), INTERVAL 2 DAY));

-- Summary Query to Verify Data
SELECT 'Database Summary' as Info;

SELECT 'Total Categories:' as Metric, COUNT(*) as Count FROM categories
UNION ALL
SELECT 'Total Products:', COUNT(*) FROM products
UNION ALL
SELECT 'Total Users:', COUNT(*) FROM users
UNION ALL
SELECT 'Total Customers:', COUNT(*) FROM customers
UNION ALL
SELECT 'Total Sales:', COUNT(*) FROM sales
UNION ALL
SELECT 'Total Stock In:', SUM(qty_in) FROM stock_in
UNION ALL
SELECT 'Total Stock Out:', SUM(qty_out) FROM stock_out
UNION ALL
SELECT 'Current Stock:', (SELECT SUM(qty_in) FROM stock_in) - (SELECT SUM(qty_out) FROM stock_out)
UNION ALL
SELECT 'Total Points Earned:', SUM(points_earned) FROM loyalty_txn_earned
UNION ALL
SELECT 'Total Points Redeemed:', SUM(points_redeemed) FROM loyalty_txn_redeemed;

-- Display Current Stock Levels
SELECT 
    p.product_id,
    p.name as 'Product Name',
    p.sku as 'SKU',
    COALESCE(SUM(si.qty_in), 0) as 'Stock In',
    COALESCE(SUM(so.qty_out), 0) as 'Stock Out',
    (COALESCE(SUM(si.qty_in), 0) - COALESCE(SUM(so.qty_out), 0)) as 'Current Stock'
FROM products p
LEFT JOIN stock_in si ON p.product_id = si.product_id
LEFT JOIN stock_out so ON p.product_id = so.product_id
GROUP BY p.product_id, p.name, p.sku
ORDER BY p.name;

-- Display Customer Loyalty Balances
SELECT 
    c.customer_id,
    c.email as 'Customer Email',
    COALESCE(SUM(e.points_earned), 0) as 'Points Earned',
    COALESCE(SUM(r.points_redeemed), 0) as 'Points Redeemed',
    (COALESCE(SUM(e.points_earned), 0) - COALESCE(SUM(r.points_redeemed), 0)) as 'Points Balance'
FROM customers c
LEFT JOIN loyalty_txn_earned e ON c.customer_id = e.customer_id
LEFT JOIN loyalty_txn_redeemed r ON c.customer_id = r.customer_id
GROUP BY c.customer_id, c.email
ORDER BY c.customer_id;

-- Display Recent Sales Summary
SELECT 
    s.order_id as 'Order ID',
    c.email as 'Customer',
    u.username as 'Cashier',
    s.total_amount as 'Total',
    s.payment_method as 'Payment',
    s.status as 'Status',
    s.order_date as 'Date'
FROM sales s
LEFT JOIN customers c ON s.customer_id = c.customer_id
LEFT JOIN users u ON s.user_id = u.user_id
ORDER BY s.order_date DESC;

-- Success Message
SELECT '✅ Sample data imported successfully!' as Status;
SELECT '📊 Your PrintCore 360 system is ready to use!' as Message;
SELECT '🔑 Default login: username=olid, password=admin123' as Credentials;