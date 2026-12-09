CREATE TABLE IF NOT EXISTS `products` (
  `id` int NOT NULL AUTO_INCREMENT,
  `name` tinytext CHARACTER SET utf8mb4 COLLATE utf8mb4_turkish_ci NOT NULL,
  `price` decimal(10,2) NOT NULL,
  `stock` int NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=0 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_turkish_ci;

INSERT INTO `products` (`id`, `name`, `price`, `stock`) VALUES
(1, 'RGB Mechanical Keyboard', 89.99, 25),
(2, 'Wireless Gaming Mouse', 59.50, 40),
(3, '27-inch 144Hz Monitor', 249.00, 12),
(4, 'USB-C Multiport Hub', 34.99, 60),
(5, 'Noise-Canceling Headphones', 149.00, 18),
(6, '1TB NVMe M.2 SSD', 79.99, 30),
(7, 'Laptop Cooling Pad', 29.50, 45),
(8, '1080p HD Webcam', 49.00, 22),
(9, 'USB Condenser Microphone', 69.99, 15),
(10, 'XL Gaming Mousepad', 19.99, 80);

CREATE TABLE IF NOT EXISTS `orders` (
  `id` int NOT NULL AUTO_INCREMENT,
  `product_id` int NOT NULL,
  `quantity` int NOT NULL,
  `total_price` decimal(10,2) NOT NULL,
  `created_at` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  FOREIGN KEY (`product_id`) REFERENCES `products` (`id`) ON DELETE RESTRICT
) ENGINE=InnoDB AUTO_INCREMENT=0 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_turkish_ci;

INSERT INTO `orders` (`product_id`, `quantity`, `total_price`, `created_at`) VALUES
(1, 2, 179.98, '2026-12-01 10:15:00'),
(2, 1, 59.50, '2026-12-02 14:30:22'),
(3, 1, 249.00, '2026-12-03 09:45:10'),
(4, 3, 104.97, '2026-12-04 16:20:05'),
(5, 2, 298.00, '2026-12-05 11:05:44'),
(6, 1, 79.99, '2026-12-06 18:50:12'),
(7, 2, 59.00, '2026-12-07 13:12:30'),
(8, 1, 49.00, '2026-12-07 20:40:00'),
(9, 1, 69.99, '2026-12-08 09:00:15'),
(10, 4, 79.96, '2026-12-08 15:25:50');