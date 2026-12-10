-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Sep 17, 2026 at 07:11 AM
-- Server version: 10.4.32-MariaDB
-- PHP Version: 8.0.30

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `cafe_management`
--

-- --------------------------------------------------------

--
-- Table structure for table `cafe_tables`
--

CREATE TABLE `cafe_tables` (
  `id` int(11) NOT NULL,
  `table_name` varchar(50) NOT NULL,
  `seats` int(11) NOT NULL,
  `status` enum('available','occupied','reserved') DEFAULT 'available'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `cafe_tables`
--

INSERT INTO `cafe_tables` (`id`, `table_name`, `seats`, `status`) VALUES
(1, 'Table 01', 2, 'available'),
(2, 'Table 02', 2, 'occupied'),
(3, 'Table 03', 4, 'occupied'),
(4, 'Table 04', 4, 'occupied'),
(5, 'Table 05', 4, 'available'),
(6, 'VIP Booth 06', 6, 'occupied');

-- --------------------------------------------------------

--
-- Table structure for table `categories`
--

CREATE TABLE `categories` (
  `id` int(11) NOT NULL,
  `category_name` varchar(100) NOT NULL,
  `description` text DEFAULT NULL,
  `status` enum('active','inactive') DEFAULT 'active',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `show_on_home` tinyint(1) DEFAULT 0,
  `display_title` varchar(255) DEFAULT NULL,
  `image_url` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `categories`
--

INSERT INTO `categories` (`id`, `category_name`, `description`, `status`, `created_at`, `show_on_home`, `display_title`, `image_url`) VALUES
(1, 'Coffee', NULL, 'active', '2026-07-23 10:48:58', 1, 'Artisanal Coffee', 'https://images.unsplash.com/photo-1511920170033-f8396924c348?ixlib=rb-4.0.3&auto=format&fit=crop&w=600&q=80'),
(3, 'Pizza', NULL, 'active', '2026-07-23 10:48:58', 0, NULL, NULL),
(4, 'Burger', NULL, 'active', '2026-07-23 10:48:58', 0, NULL, NULL),
(5, 'Desserts', NULL, 'active', '2026-07-23 10:48:58', 1, 'Fresh Desserts', 'desserts.jpg'),
(16, 'Cold Drinks', NULL, 'active', '2026-07-24 16:26:40', 0, NULL, NULL),
(17, 'Garlic Bread', NULL, 'active', '2026-07-25 06:17:49', 0, NULL, NULL),
(18, 'Sandwiches', NULL, 'active', '2026-07-31 07:41:24', 0, NULL, NULL),
(19, 'Smoothies', '', 'active', '2026-08-28 13:14:26', 1, 'Healthy Smoothies', 'smoothies.jpg');

-- --------------------------------------------------------

--
-- Table structure for table `contact_messages`
--

CREATE TABLE `contact_messages` (
  `id` int(11) NOT NULL,
  `name` varchar(100) DEFAULT NULL,
  `email` varchar(100) DEFAULT NULL,
  `subject` varchar(255) DEFAULT NULL,
  `message` text DEFAULT NULL,
  `is_read` tinyint(1) DEFAULT 0,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `contact_messages`
--

INSERT INTO `contact_messages` (`id`, `name`, `email`, `subject`, `message`, `is_read`, `created_at`) VALUES
(1, 'Dev', 'devsoni@gmail.com', 'Items', 'very nice items', 1, '2026-08-16 10:19:02'),
(3, 'rashmika', 'lathiya@gmail.com', 'menu items', 'The best experience of this cafe, very tasty and delicious food.', 1, '2026-08-30 18:57:30'),
(7, 'joshi ramesh', 'ramesh@gmail.com', 'menu items', 'very testy', 0, '2026-09-04 08:29:41');

-- --------------------------------------------------------

--
-- Table structure for table `customer_reviews`
--

CREATE TABLE `customer_reviews` (
  `id` int(11) NOT NULL,
  `user_id` int(11) DEFAULT 0,
  `email` varchar(255) DEFAULT NULL,
  `rating` int(11) DEFAULT NULL,
  `tags` text DEFAULT NULL,
  `comment` text DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `show_on_home` tinyint(1) DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `customer_reviews`
--

INSERT INTO `customer_reviews` (`id`, `user_id`, `email`, `rating`, `tags`, `comment`, `created_at`, `show_on_home`) VALUES
(1, 14, 'aliabhatt3479@gmail.com', 2, 'Great Price', 'mona', '2026-07-31 11:54:13', 0),
(3, 22, 'siya@gmail.com', 5, 'Fast Service', 'Visiting this cafe truly lifted my spirits! The taste of the coffee and fresh pastries here is absolutely amazing. With its peaceful and clean atmosphere, it is the perfect place to spend time with friends or simply relax.', '2026-09-01 15:42:54', 1),
(4, 20, 'rajshree@gmail.com', 4, '', 'The service and food quality at Cafe Premium are truly commendable. I tried the healthy smoothie and sandwich here, and they were very fresh and tasty. The staff\'s behavior is also excellent and professional.', '2026-09-01 15:49:46', 1),
(5, 21, 'lathiya@gmail.com', 5, 'Premium Taste, Fast Service', 'Food was delicious and service was really good.', '2026-09-01 15:54:08', 1),
(6, 23, 'shruti@gmail.com', 4, 'Easy Checkout', 'best experience', '2026-09-04 16:19:19', 0);

-- --------------------------------------------------------

--
-- Table structure for table `gallery`
--

CREATE TABLE `gallery` (
  `id` int(11) NOT NULL,
  `title` varchar(255) NOT NULL,
  `image` varchar(255) NOT NULL,
  `cat` varchar(50) NOT NULL,
  `type` varchar(50) DEFAULT 'item-standard',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `gallery`
--

INSERT INTO `gallery` (`id`, `title`, `image`, `cat`, `type`, `created_at`) VALUES
(1, 'Modern Ambience', 'assets/images/gallery/img3.jpg', 'interior', 'item-tall', '2026-09-02 03:30:59'),
(2, 'Morning Rush', 'assets/images/gallery/img7.jpg', 'events', 'item-standard', '2026-09-02 03:30:59'),
(3, 'Commercial Kitchen', 'assets/images/gallery/img5.jpg', 'kitchen', 'item-wide', '2026-09-02 03:30:59'),
(4, 'Perfect Extraction', 'assets/images/gallery/img6.jpg', 'coffee', 'item-tall', '2026-09-02 03:30:59'),
(5, 'Slow Pour Filter', 'assets/images/gallery/img10.jpg', 'coffee', 'item-wide', '2026-09-02 03:30:59'),
(6, 'Minimalist Seating', 'assets/images/gallery/img11.jpg', 'coffee', 'item-standard', '2026-09-02 03:30:59'),
(7, 'Bakery Selection', 'assets/images/gallery/img12.jpg', 'food desserts', 'item-standard', '2026-09-02 03:30:59'),
(8, 'Bakery Selection', 'assets/images/gallery/desserts-1.jpg', 'desserts', 'item-standard', '2026-09-02 03:30:59'),
(9, 'Bakery Selection', 'assets/images/gallery/desserts-3.jpg', 'desserts', 'item-standard', '2026-09-02 03:30:59'),
(10, 'foods', 'assets/images/gallery/food-1.jpg', 'food desserts', 'item-standard', '2026-09-02 03:30:59'),
(11, 'foods-burger', 'assets/images/gallery/food-2.jpg', 'food', 'item-standard', '2026-09-02 03:30:59'),
(12, 'interior-1', 'assets/images/gallery/interior-1.jpg', 'interior', 'item-standard', '2026-09-02 03:30:59'),
(13, 'interior-2', 'assets/images/gallery/interior-2.jpg', 'interior', 'item-standard', '2026-09-02 03:30:59'),
(14, 'interior-3', 'assets/images/gallery/interior-3.png', 'interior', 'item-standard', '2026-09-02 03:30:59'),
(15, 'kitchen-1', 'assets/images/gallery/kitchen-1.jpg', 'kitchen', 'item-standard', '2026-09-02 03:30:59'),
(16, 'kitchen-2', 'assets/images/gallery/kitchen-2.jpg', 'kitchen', 'item-standard', '2026-09-02 03:30:59'),
(17, 'events-1', 'assets/images/gallery/event-1.png', 'events', 'item-standard', '2026-09-02 03:30:59'),
(18, 'events-2', 'assets/images/gallery/event-2.jpg', 'events', 'item-standard', '2026-09-02 03:30:59');

-- --------------------------------------------------------

--
-- Table structure for table `menu_items`
--

CREATE TABLE `menu_items` (
  `id` int(11) NOT NULL,
  `category_id` int(11) NOT NULL,
  `category` text NOT NULL,
  `sub_category` text NOT NULL,
  `title` varchar(150) NOT NULL,
  `description` text DEFAULT NULL,
  `price` decimal(10,2) NOT NULL,
  `rating` decimal(3,1) NOT NULL DEFAULT 4.5,
  `image_url` varchar(255) DEFAULT NULL,
  `availability` enum('available','unavailable') DEFAULT 'available',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `menu_items`
--

INSERT INTO `menu_items` (`id`, `category_id`, `category`, `sub_category`, `title`, `description`, `price`, `rating`, `image_url`, `availability`, `created_at`) VALUES
(1, 1, 'Coffee', 'Hot Coffee', 'Espresso', 'A very strong and pure black coffee shot.', 110.00, 4.8, 'id1.jpg', 'available', '2026-07-23 10:48:59'),
(20, 16, 'Cold Drinks', 'Soft Drinks', 'Lemon Mojito', 'Chilled Virgin Mojito', 60.00, 4.5, 'https://images.unsplash.com/photo-1513558161293-cdaf765ed2fd?w=800&q=80', 'available', '2026-07-24 16:29:29'),
(21, 1, 'Coffee', 'Hot Coffee', 'Caramel  Macchiato', 'A delicious blend of espresso, steamed milk, and rich caramel drizzle.', 180.00, 4.8, '21c.jpg', 'available', '2026-07-24 16:33:30'),
(22, 1, 'Coffee', 'Cold Coffee', 'Iced Chocolate Frappe', 'Chilled blended chocolate coffee topped with whipped cream and cocoa powder.', 210.00, 4.9, 'chocolate_coffee.jpg', 'available', '2026-07-24 16:33:30'),
(23, 5, 'Desserts', 'Cakes', 'Chocolate Lava Tart', 'Dark crust filled with premium overflowing pure chocolate lava paste.', 260.00, 4.5, 'id23.jpg', 'available', '2026-07-25 06:27:29'),
(24, 1, 'Cold Drinks', 'Soft Drinks', 'Berry Bliss Mojito', 'A refreshing blend of juicy blackberries, fresh mint, zesty lime, crushed ice, and sparkling soda for the perfect chilled drink.', 119.00, 4.7, 'berry.jpg', 'available', '2026-07-30 15:40:59'),
(31, 1, 'Coffee', 'Hot Coffee', 'Creamy Cappuccino', 'A perfect blend of espresso, hot milk and creamy foam on top.', 150.00, 4.8, 'id31.jpg', 'available', '2026-07-31 06:19:09'),
(32, 5, 'Desserts', 'Sweet Bread', 'Vanilla Honey Brioche', 'Handcrafted gourmet brioche made with premium vanilla honey blend.', 240.00, 5.0, 'https://images.unsplash.com/photo-1608039829572-78524f79c4c7?q=80&w=500&auto=format&fit=crop', 'available', '2026-07-31 06:21:37'),
(33, 17, 'Garlic Bread', 'Cheese Garlic Bread', 'Cheesy Garlic Breadsticks', 'Freshly baked bread infused with garlic butter, loaded with melting mozzarella and Italian herbs.', 140.00, 4.8, 'https://images.unsplash.com/photo-1619535860434-ba1d8fa12536?q=80&w=600&auto=format&fit=crop', 'available', '2026-07-31 06:31:59'),
(34, 17, 'Garlic Bread', 'Cheese Garlic Bread', 'Supreme Garlic Bread', 'Garlic bread topped with gooey mozzarella cheese, spicy jalapenos, sweet corn, and black olives.', 160.00, 4.8, 'id34.jpg', 'available', '2026-07-31 06:34:42'),
(35, 1, 'Pizza', 'Cheese Pizza', 'Spicy Jalapeno & Corn Pizza', 'Fiery jalapenos, sweet corn, and red paprika on a crispy crust with spicy tandoori cheese burst.', 260.00, 4.6, 'id35.jpg', 'available', '2026-07-31 06:36:27'),
(36, 5, 'Desserts', 'Pastry', 'Caramel Swirl Danish', 'Flaky pastry layered with rich caramel swirls and traditional methods.', 190.00, 4.5, 'https://images.unsplash.com/photo-1509440159596-0249088772ff?q=80&w=500&auto=format&fit=crop', 'available', '2026-07-31 06:38:01'),
(37, 1, 'Pizza', 'Mushroom pizza', 'BBQ Mushroom Delight', 'Gourmet mushrooms marinated in smoky BBQ sauce, topped with onions and extra mozzarella cheese.', 275.00, 4.5, 'https://images.unsplash.com/photo-1571407970349-bc81e7e96d47?q=80&w=600&auto=format&fit=crop', 'available', '2026-07-31 06:39:22'),
(38, 16, 'Cold Drinks', 'Soft Drinks', 'Frizz Chocolate Frappe', 'Rich ice-blended chocolate shake topped with whipped cream, cocoa powder, and dark chocolate chips.', 170.00, 4.5, 'https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcTGAElaS-Oh5foXFPZ0sDdx85jXBxWWOdM6ulNfVIYc-g&s=10', 'available', '2026-07-31 06:41:32'),
(39, 18, 'Sandwiches', 'Cheese Sandwich', 'Tandoori Paneer Grill', 'Crispy grilled sandwich stuffed with smoky tandoori paneer chunks, capsicum, and mint chutney.', 195.00, 4.9, 'id39.jpg', 'available', '2026-07-31 06:43:06'),
(40, 3, 'Pizza', 'Cheese Pizza', 'Classic Margherita Pizza', 'Authentic crust topped with premium mozzarella cheese.', 220.00, 4.5, 'https://images.unsplash.com/photo-1604382354936-07c5d9983bd3?q=80&w=600&auto=format&fit=crop', 'available', '2026-07-31 07:54:19'),
(41, 5, 'Desserts', 'Cake', 'Strawberry Truffle Cake', 'Decadent strawberry layers with a glossy ganache.', 139.00, 4.5, 'strawberry.jpg', 'available', '2026-07-31 14:51:33'),
(42, 19, 'Smoothies', 'Banana', 'Peanut Butter Banana', 'Creamy banana smoothie blended with rich peanut butter and oats for a delicious, filling drink.', 120.00, 4.5, 'banana_smoothies.jpg', 'available', '2026-08-28 13:23:51'),
(43, 19, 'Smoothies', 'Strawberry', 'Strawberry Oatmeal', 'Fresh strawberries blended with creamy yogurt, oats, and almond milk for a smooth, refreshing taste.\r\n', 150.00, 4.9, 'smoothies_strawberry.jpg', 'available', '2026-08-28 15:46:09'),
(44, 19, 'Smoothies', 'Blueberry', 'Blueberry Spinach', 'A healthy blend of juicy blueberries, fresh spinach, Greek yogurt, and almond milk.', 169.00, 4.5, 'blueberry.jpg', 'available', '2026-08-28 15:48:48'),
(45, 19, 'Smoothies', 'Mango', 'Tropical Mango', 'A refreshing tropical smoothie with sweet mango, pineapple, chia seeds, and a creamy blend.', 160.00, 4.7, 'mango.jpg', 'available', '2026-08-28 15:52:33');

-- --------------------------------------------------------

--
-- Table structure for table `offers`
--

CREATE TABLE `offers` (
  `id` int(11) NOT NULL,
  `offer_title` varchar(150) NOT NULL,
  `description` text DEFAULT NULL,
  `discount` decimal(5,2) DEFAULT NULL,
  `start_date` date DEFAULT NULL,
  `end_date` date DEFAULT NULL,
  `status` enum('active','inactive') DEFAULT 'active',
  `day_name` varchar(50) DEFAULT NULL,
  `img_url` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `offers`
--

INSERT INTO `offers` (`id`, `offer_title`, `description`, `discount`, `start_date`, `end_date`, `status`, `day_name`, `img_url`) VALUES
(14, 'Coffee & Pizza', 'Enjoy today\'s offer', 15.00, '2026-08-02', '2026-08-03', 'inactive', 'sunday', 'https://images.unsplash.com/photo-1604382354936-07c5d9983bd3?q=80&w=600&auto=format&fit=crop'),
(16, 'Strawberry truffle Cake & Tandoori Paneer Grill', 'Enjoy the best combo offer', 15.00, NULL, NULL, 'active', 'Thursday', 'uploads/strawberry.jpg');

-- --------------------------------------------------------

--
-- Table structure for table `offer_items`
--

CREATE TABLE `offer_items` (
  `id` int(11) NOT NULL,
  `offer_id` int(11) NOT NULL,
  `menu_item_id` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `offer_items`
--

INSERT INTO `offer_items` (`id`, `offer_id`, `menu_item_id`) VALUES
(1, 13, 37),
(2, 13, 24),
(5, 15, 34),
(6, 15, 38),
(7, 15, 40),
(10, 14, 37),
(11, 14, 1),
(36, 16, 41),
(37, 16, 39);

-- --------------------------------------------------------

--
-- Table structure for table `orders`
--

CREATE TABLE `orders` (
  `id` int(11) NOT NULL,
  `user_id` int(11) DEFAULT NULL,
  `customer_name` varchar(100) DEFAULT NULL,
  `order_type` varchar(50) DEFAULT NULL,
  `table_or_name` varchar(50) DEFAULT NULL,
  `payment_method` varchar(50) DEFAULT NULL,
  `total_amount` decimal(10,2) DEFAULT NULL,
  `order_status` varchar(50) DEFAULT 'Pending',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `completed_at` timestamp NULL DEFAULT NULL,
  `hidden_by_user` int(11) DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `orders`
--

INSERT INTO `orders` (`id`, `user_id`, `customer_name`, `order_type`, `table_or_name`, `payment_method`, `total_amount`, `order_status`, `created_at`, `completed_at`, `hidden_by_user`) VALUES
(20, 17, 'parth', 'Dine-In', 'Table 05', 'COD', 119.00, 'Completed', '2026-08-16 06:04:56', '2026-09-04 11:14:06', 0),
(38, 21, 'lathiya', 'Dine-In', 'Table 02', 'COD', 150.00, 'Cancelled', '2026-09-04 11:10:26', NULL, 1),
(40, 23, 'krish', 'Takeaway', 'shruti', 'COD', 119.00, 'Completed', '2026-09-04 16:19:04', '2026-09-04 16:19:38', 0),
(41, 23, 'krish', 'Dine-In', 'Table 02', 'COD', 170.00, 'Completed', '2026-09-04 16:20:32', '2026-09-04 09:56:49', 0),
(42, 23, 'krish', 'Dine-In', 'Table 03', 'ONLINE', 169.00, 'Preparing', '2026-09-04 16:24:19', NULL, 0),
(43, 21, 'lathiya', 'Takeaway', 'krisha', 'COD', 139.00, 'Pending', '2026-09-04 08:41:26', NULL, 0);

-- --------------------------------------------------------

--
-- Table structure for table `order_history`
--

CREATE TABLE `order_history` (
  `id` int(11) NOT NULL,
  `customer_name` varchar(255) NOT NULL,
  `table_or_name` varchar(100) NOT NULL,
  `order_type` varchar(50) DEFAULT 'Dine-In',
  `total_amount` decimal(10,2) NOT NULL,
  `payment_method` varchar(50) NOT NULL,
  `order_status` varchar(50) NOT NULL,
  `created_at` datetime NOT NULL,
  `completed_at` datetime DEFAULT NULL,
  `archived_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `order_history`
--

INSERT INTO `order_history` (`id`, `customer_name`, `table_or_name`, `order_type`, `total_amount`, `payment_method`, `order_status`, `created_at`, `completed_at`, `archived_at`) VALUES
(12, 'meena', 'Table 02', 'Dine-In', 60.00, 'COD', 'Cancelled_By_Staff', '2026-08-01 19:09:22', NULL, '2026-09-04 11:01:53'),
(34, 'rajshree', 'rajshree', 'Takeaway', 150.00, 'ONLINE', 'Cancelled_By_Staff', '2026-09-01 21:19:11', NULL, '2026-09-04 11:01:35');

-- --------------------------------------------------------

--
-- Table structure for table `order_items`
--

CREATE TABLE `order_items` (
  `id` int(11) NOT NULL,
  `order_id` int(11) NOT NULL,
  `menu_item_id` int(11) NOT NULL,
  `quantity` int(11) NOT NULL DEFAULT 1,
  `price` decimal(10,2) NOT NULL,
  `subtotal` decimal(10,2) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `order_items`
--

INSERT INTO `order_items` (`id`, `order_id`, `menu_item_id`, `quantity`, `price`, `subtotal`) VALUES
(1, 1, 21, 1, 180.00, 0.00),
(2, 2, 21, 1, 180.00, 0.00),
(3, 3, 21, 1, 180.00, 0.00),
(4, 4, 20, 1, 60.00, 0.00),
(5, 5, 24, 1, 119.00, 0.00),
(6, 6, 23, 1, 260.00, 0.00),
(7, 7, 22, 1, 210.00, 0.00),
(8, 8, 20, 1, 60.00, 0.00),
(9, 9, 20, 1, 60.00, 0.00),
(10, 10, 34, 1, 160.00, 0.00),
(11, 11, 38, 1, 170.00, 0.00),
(12, 12, 20, 1, 60.00, 0.00),
(13, 13, 20, 1, 60.00, 0.00),
(14, 14, 20, 1, 60.00, 0.00),
(15, 15, 40, 1, 220.00, 0.00),
(16, 15, 36, 1, 190.00, 0.00),
(17, 16, 33, 1, 140.00, 0.00),
(18, 17, 24, 1, 119.00, 0.00),
(19, 18, 20, 1, 60.00, 0.00),
(20, 19, 41, 1, 139.00, 0.00),
(21, 20, 24, 1, 119.00, 0.00),
(22, 21, 32, 1, 240.00, 0.00),
(23, 22, 20, 1, 60.00, 0.00),
(24, 23, 23, 1, 260.00, 0.00),
(25, 24, 21, 1, 180.00, 0.00),
(26, 25, 20, 1, 60.00, 0.00),
(27, 25, 41, 1, 139.00, 0.00),
(28, 26, 36, 1, 190.00, 0.00),
(29, 27, 31, 1, 150.00, 0.00),
(30, 28, 31, 1, 150.00, 0.00),
(31, 29, 34, 1, 160.00, 0.00),
(32, 30, 1, 1, 180.00, 0.00),
(33, 31, 24, 1, 119.00, 0.00),
(34, 32, 31, 1, 150.00, 0.00),
(35, 33, 33, 1, 140.00, 0.00),
(36, 34, 31, 1, 150.00, 0.00),
(37, 35, 1, 1, 110.00, 0.00),
(38, 35, 21, 1, 180.00, 0.00),
(39, 36, 24, 1, 119.00, 0.00),
(40, 37, 42, 1, 120.00, 0.00),
(41, 38, 43, 1, 150.00, 0.00),
(42, 39, 43, 1, 150.00, 0.00),
(43, 40, 24, 1, 119.00, 0.00),
(44, 41, 38, 1, 170.00, 0.00),
(45, 42, 44, 1, 169.00, 0.00),
(46, 43, 41, 1, 139.00, 0.00);

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `user_id` varchar(20) NOT NULL,
  `first_name` varchar(100) NOT NULL,
  `last_name` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `mobile` varchar(15) DEFAULT NULL,
  `password` varchar(255) NOT NULL,
  `role` enum('admin','staff','customer') NOT NULL,
  `profile_photo` varchar(255) DEFAULT NULL,
  `gender` enum('Male','Female','Other') DEFAULT NULL,
  `date_of_birth` date DEFAULT NULL,
  `address` varchar(255) DEFAULT NULL,
  `city` varchar(100) DEFAULT NULL,
  `state` varchar(100) DEFAULT NULL,
  `pincode` varchar(10) DEFAULT NULL,
  `status` enum('active','inactive') DEFAULT 'active',
  `last_login` datetime DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `reset_token` varchar(64) DEFAULT NULL,
  `reset_token_expires` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `user_id`, `first_name`, `last_name`, `email`, `mobile`, `password`, `role`, `profile_photo`, `gender`, `date_of_birth`, `address`, `city`, `state`, `pincode`, `status`, `last_login`, `created_at`, `updated_at`, `reset_token`, `reset_token_expires`) VALUES
(9, 'ADM001', 'Admin', 'User', 'admin@cafepremium.com', '8401093209', '$2y$10$3P7pviFlXf6D/yJ1agvztuoNLWbY5a5G5Vg5o2w7TOVfsyV2EaQDS', 'admin', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'active', NULL, '2026-07-23 11:02:12', '2026-09-01 07:49:26', NULL, NULL),
(11, 'STF001', 'Cafe Staff', '', 'staff@cafepremium.com', NULL, '$2y$10$v9mWwlWp7h1//8TwnB/4Bu3PzjdGfhxOAkdlMAOP9nGc9TbpcRQpy', 'staff', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'active', NULL, '2026-07-25 12:55:53', '2026-07-31 08:32:55', NULL, NULL),
(17, 'CUS3D658F', 'parth', 'desai', 'parth123@gmail.com', '9913842417', '$2y$10$p2Jvie7h9DNLAUPu4ZerdO7Dqgu07LPLPsQZArj17odnqeYJA8Cg6', 'customer', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'active', NULL, '2026-08-16 06:04:19', '2026-08-16 06:04:19', NULL, NULL),
(18, 'CUS434380', 'Dev', 'soni', 'devsoni@gmail.com', '1234567893', '$2y$10$79YoESRiZG08eOX8Ff/mB.JmBfdmdL5b2h/TZcWIjUJdwciH8hGXi', 'customer', NULL, 'Female', '2026-08-04', 'abc', 'surat', 'gujarat', '395010', 'active', NULL, '2026-08-16 10:17:56', '2026-08-25 08:11:34', NULL, NULL),
(19, 'CUSEE1B71', 'kani', 'mohan', 'kani@gmail.com', '43', '$2y$10$LCn.55XsGuNJMX.AZUiFAOAgQH2wv8fD.LziN5QujIEzTJcu4LGla', 'customer', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'active', NULL, '2026-08-25 14:05:19', '2026-08-25 14:05:19', NULL, NULL),
(20, 'CUS2D368D', 'rajshree', 'roy', 'rajshree@gmail.com', '9924278908', '$2y$10$0qn8LZWTnIgXZhVNiPk0POnxNIwbgcjBx5jBpJtpkgSYQ8DpQmNPW', 'customer', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'active', NULL, '2026-08-25 14:25:38', '2026-08-25 14:25:38', NULL, NULL),
(21, 'CUS03DB0B', 'lathiya', '', 'lathiya@gmail.com', '8423123450', '$2y$10$bPHOeKFE8SXMFaz5iPkt1OaNAxdphGRHR/PVAYJETOhtD/gnmFOGe', 'customer', 'uploads/profiles/user_21_1788110028.jpg', 'Female', '2026-08-10', 'abc', 'mumbai', 'maharashtra', '40001', 'active', NULL, '2026-08-28 06:51:44', '2026-08-30 17:13:48', NULL, NULL),
(22, 'CUS018ED9', 'siya', '', 'siya@gmail.com', '9033999929', '$2y$10$LhdHdBc24WRSedayDCX.fea3De8ZtbOYui1wQyQ1D8xQctHFUjhQy', 'customer', 'uploads/profiles/user_22_1787917695.jpg', 'Female', '1991-06-28', 'Mumbai,bandra', 'mumbai', 'maharashtra', '400001', 'active', NULL, '2026-08-28 11:44:48', '2026-09-01 15:55:31', NULL, NULL),
(23, 'CUS3A03D8', 'krish', '', 'shruti@gmail.com', '8401093876', '$2y$10$HYfSEeHvrjO47Yt3Offi1.S4jUDGwIunh13GCHc12rqRJN3qq1iS2', 'customer', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'active', NULL, '2026-09-04 16:18:27', '2026-09-04 16:18:27', NULL, NULL);

--
-- Indexes for dumped tables
--

--
-- Indexes for table `cafe_tables`
--
ALTER TABLE `cafe_tables`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `categories`
--
ALTER TABLE `categories`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `contact_messages`
--
ALTER TABLE `contact_messages`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `customer_reviews`
--
ALTER TABLE `customer_reviews`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `unique_user_review` (`user_id`);

--
-- Indexes for table `gallery`
--
ALTER TABLE `gallery`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `menu_items`
--
ALTER TABLE `menu_items`
  ADD PRIMARY KEY (`id`),
  ADD KEY `menu_items_ibfk_1` (`category_id`);

--
-- Indexes for table `offers`
--
ALTER TABLE `offers`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `offer_items`
--
ALTER TABLE `offer_items`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `orders`
--
ALTER TABLE `orders`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `order_history`
--
ALTER TABLE `order_history`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `order_items`
--
ALTER TABLE `order_items`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `order_id` (`order_id`,`menu_item_id`),
  ADD KEY `menu_item_id` (`menu_item_id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `user_id` (`user_id`),
  ADD UNIQUE KEY `email` (`email`),
  ADD UNIQUE KEY `mobile` (`mobile`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `cafe_tables`
--
ALTER TABLE `cafe_tables`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `categories`
--
ALTER TABLE `categories`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=21;

--
-- AUTO_INCREMENT for table `contact_messages`
--
ALTER TABLE `contact_messages`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `customer_reviews`
--
ALTER TABLE `customer_reviews`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `gallery`
--
ALTER TABLE `gallery`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=22;

--
-- AUTO_INCREMENT for table `menu_items`
--
ALTER TABLE `menu_items`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=47;

--
-- AUTO_INCREMENT for table `offers`
--
ALTER TABLE `offers`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=17;

--
-- AUTO_INCREMENT for table `offer_items`
--
ALTER TABLE `offer_items`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=38;

--
-- AUTO_INCREMENT for table `orders`
--
ALTER TABLE `orders`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=44;

--
-- AUTO_INCREMENT for table `order_items`
--
ALTER TABLE `order_items`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=47;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=24;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `menu_items`
--
ALTER TABLE `menu_items`
  ADD CONSTRAINT `menu_items_ibfk_1` FOREIGN KEY (`category_id`) REFERENCES `categories` (`id`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Constraints for table `order_items`
--
ALTER TABLE `order_items`
  ADD CONSTRAINT `order_items_ibfk_2` FOREIGN KEY (`menu_item_id`) REFERENCES `menu_items` (`id`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
