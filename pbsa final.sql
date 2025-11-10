-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: May 29, 2025 at 03:44 PM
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
-- Database: `pbsa`
--

-- --------------------------------------------------------

--
-- Table structure for table `admins`
--

CREATE TABLE `admins` (
  `id` int(11) NOT NULL,
  `username` varchar(50) NOT NULL,
  `email` varchar(100) NOT NULL,
  `password` varchar(255) NOT NULL,
  `role` enum('admin') NOT NULL DEFAULT 'admin'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `admins`
--

INSERT INTO `admins` (`id`, `username`, `email`, `password`, `role`) VALUES
(1, 'swetha', 'dswetha3107@gmail.com', '$2y$10$pltkvA2hevkSnEULeBMaHOdkJ9uW7/HwadW1MQY1d3X64ffhvQTEi', 'admin');

-- --------------------------------------------------------

--
-- Table structure for table `cart`
--

CREATE TABLE `cart` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `product_id` int(11) NOT NULL,
  `quantity` int(11) DEFAULT 1,
  `added_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `cart`
--

INSERT INTO `cart` (`id`, `user_id`, `product_id`, `quantity`, `added_at`) VALUES
(13, 7, 12, 1, '2025-05-08 10:58:15'),
(15, 6, 20, 1, '2025-05-28 14:15:54');

-- --------------------------------------------------------

--
-- Table structure for table `chatbot_faqs`
--

CREATE TABLE `chatbot_faqs` (
  `id` int(11) NOT NULL,
  `question` text NOT NULL,
  `answer` text NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `chatbot_faqs`
--

INSERT INTO `chatbot_faqs` (`id`, `question`, `answer`) VALUES
(1, 'what is your return policy', 'Our return policy allows returns within 30 days of purchase.'),
(2, 'do you offer free shipping', 'Yes, we offer free shipping on orders over ₹500.'),
(3, 'how can I track my order', 'You can track your order by logging into your account in our site\r\n                                              .'),
(4, 'can I order without creating an account', 'No, an account is required to place an order to ensure secure tracking and support.'),
(5, 'how can I apply for a refund', 'Go to your order history, select the item, and click on \"Request Refund\".'),
(6, 'what are your customer support hours', 'Our support team is available from 9 AM to 7 PM, Monday to Saturday.'),
(7, 'do you provide invoice with orders', 'Yes, every order is shipped with a detailed invoice.'),
(8, 'how do I apply a discount code', 'You can enter your discount code during the checkout process before payment.'),
(9, 'can I schedule delivery for a specific date', 'Yes, scheduled delivery is available for select locations. Please choose the option during checkout.'),
(10, 'what should I do if I receive a damaged product', 'Please contact us within 48 hours of delivery with photos of the damaged product for a quick resolution.'),
(11, 'do you ship internationally', 'Currently, we ship only within India.'),
(12, 'is there a warranty on your products', 'Yes, many of our products come with a manufacturer warranty. Please check the product page for details.'),
(13, 'how do I update my account details', 'Login to your account and go to Profile Settings to update your details.'),
(14, 'can I reorder a previously purchased item', 'Yes, go to your order history and click \"Reorder\" for any past order.'),
(15, 'what happens if I miss the delivery', 'The courier will attempt delivery again. You can also contact them to reschedule.'),
(16, 'can I cancel my order after placing it', 'Yes, you can cancel your order within 1 hour of placing it from your account dashboard.'),
(17, 'how do I change my delivery address', 'You can change your delivery address before the order is shipped by visiting your order details page.'),
(18, 'do you have a mobile app', 'Yes, our mobile app is available for both Android and iOS devices.'),
(19, 'are cash on delivery options available', 'Yes, Cash on Delivery (COD) is available for most products.'),
(20, 'how can I contact your customer care', 'You can reach us at support@pbsa.com or call our helpline at 1800-123-4567.'),
(21, 'how long does delivery usually take', 'Delivery typically takes 3-5 business days depending on your location.'),
(22, 'can I add multiple items to my cart', 'Yes, you can add as many items as you want to your cart before checking out.'),
(23, 'do you offer gift wrapping', 'Yes, we offer gift wrapping at checkout for a small additional fee.'),
(24, 'will I receive a confirmation after placing an order', 'Yes, a confirmation email and SMS will be sent to you immediately after placing your order.'),
(25, 'how do I know if a product is in stock', 'Product availability is shown on the product page next to the “Add to Cart” button.'),
(26, 'how do I return an item', 'Log in to your account, go to Orders, and select the item to initiate a return.'),
(27, 'can I exchange a product', 'Yes, exchanges are allowed within 7 days for eligible items.'),
(28, 'how can I check product reviews', 'Product reviews are available on each product page under the \"Reviews\" tab.'),
(29, 'how do I track my refund status', 'Refund statuses are visible in your account under the \"Returns & Refunds\" section.'),
(30, 'can I change the payment method after ordering', 'Unfortunately, you cannot change the payment method once the order is placed.'),
(31, 'do you have physical stores', 'No, we operate exclusively online at the moment.'),
(32, 'how do I delete my account', 'Please contact customer support to request account deletion.'),
(33, 'are your products authentic', 'Yes, we only sell 100% genuine and verified products.'),
(34, 'how do I write a product review', 'Log in, go to your order history, and select \"Write a Review\" for the product.'),
(35, 'can I use multiple discount codes', 'No, only one discount code can be applied per order.'),
(36, 'how can I become a vendor', 'You can apply through our \"Become a Vendor\" page linked in the footer.'),
(37, 'what payment methods do you accept', 'We accept credit/debit cards, net banking, UPI, and Cash on Delivery.'),
(38, 'do you offer EMI options', 'Yes, EMI options are available for orders over ₹3000.'),
(39, 'how do I reset my password', 'Click \"Forgot Password\" on the login page and follow the instructions.'),
(40, 'can I save items for later', 'Yes, use the \"Wishlist\" feature to save products for future purchase.');

-- --------------------------------------------------------

--
-- Table structure for table `mytable`
--

CREATE TABLE `mytable` (
  `id` int(11) NOT NULL,
  `title` text DEFAULT NULL,
  `price` double DEFAULT NULL,
  `description` text DEFAULT NULL,
  `category` text DEFAULT NULL,
  `image` text DEFAULT NULL,
  `rating_rate` double DEFAULT NULL,
  `rating_count` bigint(20) DEFAULT NULL,
  `name` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `mytable`
--

INSERT INTO `mytable` (`id`, `title`, `price`, `description`, `category`, `image`, `rating_rate`, `rating_count`, `name`) VALUES
(1, 'Fjallraven - Foldsack No. 1 Backpack, Fits 15 Laptops', 109.95, 'Your perfect pack for everyday use and walks in the forest. Stash your laptop (up to 15 inches) in the padded sleeve, your everyday', 'men\'s clothing', 'https://fakestoreapi.com/img/81fPKd-2AYL._AC_SL1500_.jpg', 3.9, 120, 'Product Name'),
(2, 'Mens Casual Premium Slim Fit T-Shirts ', 22.3, 'Slim-fitting style, contrast raglan long sleeve, three-button henley placket, light weight & soft fabric for breathable and comfortable wearing. And Solid stitched shirts with round neck made for durability and a great fit for casual fashion wear and diehard baseball fans. The Henley style round neckline includes a three-button placket.', 'men\'s clothing', 'https://fakestoreapi.com/img/71-3HjGNDUL._AC_SY879._SX._UX._SY._UY_.jpg', 4.1, 259, NULL),
(3, 'Mens Cotton Jacket', 55.99, 'great outerwear jackets for Spring/Autumn/Winter, suitable for many occasions, such as working, hiking, camping, mountain/rock climbing, cycling, traveling or other outdoors. Good gift choice for you or your family member. A warm hearted love to Father, husband or son in this thanksgiving or Christmas Day.', 'men\'s clothing', 'https://fakestoreapi.com/img/71li-ujtlUL._AC_UX679_.jpg', 4.7, 500, NULL),
(4, 'Mens Casual Slim Fit', 15.99, 'The color could be slightly different between on the screen and in practice. / Please note that body builds vary by person, therefore, detailed size information should be reviewed below on the product description.', 'men\'s clothing', 'https://fakestoreapi.com/img/71YXzeOuslL._AC_UY879_.jpg', 2.1, 430, NULL),
(5, 'John Hardy Women\'s Legends Naga Gold & Silver Dragon Station Chain Bracelet', 695, 'From our Legends Collection, the Naga was inspired by the mythical water dragon that protects the ocean\'s pearl. Wear facing inward to be bestowed with love and abundance, or outward for protection.', 'jewelery', 'https://fakestoreapi.com/img/71pWzhdJNwL._AC_UL640_QL65_ML3_.jpg', 4.6, 400, NULL),
(6, 'Solid Gold Petite Micropave ', 168, 'Satisfaction Guaranteed. Return or exchange any order within 30 days.Designed and sold by Hafeez Center in the United States. Satisfaction Guaranteed. Return or exchange any order within 30 days.', 'jewelery', 'https://fakestoreapi.com/img/61sbMiUnoGL._AC_UL640_QL65_ML3_.jpg', 3.9, 70, NULL),
(7, 'White Gold Plated Princess', 9.99, 'Classic Created Wedding Engagement Solitaire Diamond Promise Ring for Her. Gifts to spoil your love more for Engagement, Wedding, Anniversary, Valentine\'s Day...', 'jewelery', 'https://fakestoreapi.com/img/71YAIFU48IL._AC_UL640_QL65_ML3_.jpg', 3, 400, NULL),
(8, 'Pierced Owl Rose Gold Plated Stainless Steel Double', 10.99, 'Rose Gold Plated Double Flared Tunnel Plug Earrings. Made of 316L Stainless Steel', 'jewelery', 'https://fakestoreapi.com/img/51UDEzMJVpL._AC_UL640_QL65_ML3_.jpg', 1.9, 100, NULL),
(9, 'WD 2TB Elements Portable External Hard Drive - USB 3.0 ', 64, 'USB 3.0 and USB 2.0 Compatibility Fast data transfers Improve PC Performance High Capacity; Compatibility Formatted NTFS for Windows 10, Windows 8.1, Windows 7; Reformatting may be required for other operating systems; Compatibility may vary depending on user’s hardware configuration and operating system', 'electronics', 'https://fakestoreapi.com/img/61IBBVJvSDL._AC_SY879_.jpg', 3.3, 203, NULL),
(10, 'SanDisk SSD PLUS 1TB Internal SSD - SATA III 6 Gb/s', 109, 'Easy upgrade for faster boot up, shutdown, application load and response (As compared to 5400 RPM SATA 2.5” hard drive; Based on published specifications and internal benchmarking tests using PCMark vantage scores) Boosts burst write performance, making it ideal for typical PC workloads The perfect balance of performance and reliability Read/write speeds of up to 535MB/s/450MB/s (Based on internal testing; Performance may vary depending upon drive capacity, host device, OS and application.)', 'electronics', 'https://fakestoreapi.com/img/61U7T1koQqL._AC_SX679_.jpg', 2.9, 470, NULL),
(11, 'Silicon Power 256GB SSD 3D NAND A55 SLC Cache Performance Boost SATA III 2.5', 109, '3D NAND flash are applied to deliver high transfer speeds Remarkable transfer speeds that enable faster bootup and improved overall system performance. The advanced SLC Cache Technology allows performance boost and longer lifespan 7mm slim design suitable for Ultrabooks and Ultra-slim notebooks. Supports TRIM command, Garbage Collection technology, RAID, and ECC (Error Checking & Correction) to provide the optimized performance and enhanced reliability.', 'electronics', 'https://fakestoreapi.com/img/71kWymZ+c+L._AC_SX679_.jpg', 4.8, 319, NULL),
(12, 'WD 4TB Gaming Drive Works with Playstation 4 Portable External Hard Drive', 114, 'Expand your PS4 gaming experience, Play anywhere Fast and easy, setup Sleek design with high capacity, 3-year manufacturer\'s limited warranty', 'electronics', 'https://fakestoreapi.com/img/61mtL65D4cL._AC_SX679_.jpg', 4.8, 400, NULL),
(13, 'Acer SB220Q bi 21.5 inches Full HD (1920 x 1080) IPS Ultra-Thin', 599, '21. 5 inches Full HD (1920 x 1080) widescreen IPS display And Radeon free Sync technology. No compatibility for VESA Mount Refresh Rate: 75Hz - Using HDMI port Zero-frame design | ultra-thin | 4ms response time | IPS panel Aspect ratio - 16: 9. Color Supported - 16. 7 million colors. Brightness - 250 nit Tilt angle -5 degree to 15 degree. Horizontal viewing angle-178 degree. Vertical viewing angle-178 degree 75 hertz', 'electronics', 'https://fakestoreapi.com/img/81QpkIctqPL._AC_SX679_.jpg', 2.9, 250, NULL),
(14, 'Samsung 49-Inch CHG90 144Hz Curved Gaming Monitor (LC49HG90DMNXZA) – Super Ultrawide Screen QLED ', 999.99, '49 INCH SUPER ULTRAWIDE 32:9 CURVED GAMING MONITOR with dual 27 inch screen side by side QUANTUM DOT (QLED) TECHNOLOGY, HDR support and factory calibration provides stunningly realistic and accurate color and contrast 144HZ HIGH REFRESH RATE and 1ms ultra fast response time work to eliminate motion blur, ghosting, and reduce input lag', 'electronics', 'https://fakestoreapi.com/img/81Zt42ioCgL._AC_SX679_.jpg', 2.2, 140, NULL),
(15, 'BIYLACLESEN Women\'s 3-in-1 Snowboard Jacket Winter Coats', 56.99, 'Note:The Jackets is US standard size, Please choose size as your usual wear Material: 100% Polyester; Detachable Liner Fabric: Warm Fleece. Detachable Functional Liner: Skin Friendly, Lightweigt and Warm.Stand Collar Liner jacket, keep you warm in cold weather. Zippered Pockets: 2 Zippered Hand Pockets, 2 Zippered Pockets on Chest (enough to keep cards or keys)and 1 Hidden Pocket Inside.Zippered Hand Pockets and Hidden Pocket keep your things secure. Humanized Design: Adjustable and Detachable Hood and Adjustable cuff to prevent the wind and water,for a comfortable fit. 3 in 1 Detachable Design provide more convenience, you can separate the coat and inner as needed, or wear it together. It is suitable for different season and help you adapt to different climates', 'women\'s clothing', 'https://fakestoreapi.com/img/51Y5NI-I5jL._AC_UX679_.jpg', 2.6, 235, NULL),
(16, 'Lock and Love Women\'s Removable Hooded Faux Leather Moto Biker Jacket', 29.95, '100% POLYURETHANE(shell) 100% POLYESTER(lining) 75% POLYESTER 25% COTTON (SWEATER), Faux leather material for style and comfort / 2 pockets of front, 2-For-One Hooded denim style faux leather jacket, Button detail on waist / Detail stitching at sides, HAND WASH ONLY / DO NOT BLEACH / LINE DRY / DO NOT IRON', 'women\'s clothing', 'https://fakestoreapi.com/img/81XH0e8fefL._AC_UY879_.jpg', 2.9, 340, NULL),
(17, 'Rain Jacket Women Windbreaker Striped Climbing Raincoats', 39.99, 'Lightweight perfet for trip or casual wear---Long sleeve with hooded, adjustable drawstring waist design. Button and zipper front closure raincoat, fully stripes Lined and The Raincoat has 2 side pockets are a good size to hold all kinds of things, it covers the hips, and the hood is generous but doesn\'t overdo it.Attached Cotton Lined Hood with Adjustable Drawstrings give it a real styled look.', 'women\'s clothing', 'https://fakestoreapi.com/img/71HblAHs5xL._AC_UY879_-2.jpg', 3.8, 679, NULL),
(18, 'MBJ Women\'s Solid Short Sleeve Boat Neck V ', 9.85, '95% RAYON 5% SPANDEX, Made in USA or Imported, Do Not Bleach, Lightweight fabric with great stretch for comfort, Ribbed on sleeves and neckline / Double stitching on bottom hem', 'women\'s clothing', 'https://fakestoreapi.com/img/71z3kpMAYsL._AC_UY879_.jpg', 4.7, 130, NULL),
(19, 'Opna Women\'s Short Sleeve Moisture', 7.95, '100% Polyester, Machine wash, 100% cationic polyester interlock, Machine Wash & Pre Shrunk for a Great Fit, Lightweight, roomy and highly breathable with moisture wicking fabric which helps to keep moisture away, Soft Lightweight Fabric with comfortable V-neck collar and a slimmer fit, delivers a sleek, more feminine silhouette and Added Comfort', 'women\'s clothing', 'https://fakestoreapi.com/img/51eg55uWmdL._AC_UX679_.jpg', 4.5, 146, NULL),
(20, 'DANVOUY Womens T Shirt Casual Cotton Short', 12.99, '95%Cotton,5%Spandex, Features: Casual, Short Sleeve, Letter Print,V-Neck,Fashion Tees, The fabric is soft and has some stretch., Occasion: Casual/Office/Beach/School/Home/Street. Season: Spring,Summer,Autumn,Winter.', 'women\'s clothing', 'https://fakestoreapi.com/img/61pHAEJ4NML._AC_UX679_.jpg', 3.6, 145, NULL);

-- --------------------------------------------------------

--
-- Table structure for table `orders`
--

CREATE TABLE `orders` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `total_amount` decimal(10,2) NOT NULL,
  `status` enum('pending','confirmed','shipped','delivered','cancelled') DEFAULT 'pending',
  `order_date` datetime DEFAULT current_timestamp(),
  `created_at` datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `orders`
--

INSERT INTO `orders` (`id`, `user_id`, `total_amount`, `status`, `order_date`, `created_at`) VALUES
(1, 1, 1499.99, 'confirmed', '2025-04-20 14:35:00', '2025-05-02 14:19:55'),
(2, 2, 2599.50, 'shipped', '2025-04-21 09:20:00', '2025-05-02 14:19:55'),
(3, 3, 999.00, 'pending', '2025-04-22 11:10:00', '2025-05-02 14:19:55'),
(4, 1, 3200.00, 'delivered', '2025-04-23 16:45:00', '2025-05-02 14:19:55'),
(5, 4, 450.75, 'cancelled', '2025-04-24 10:05:00', '2025-05-02 14:19:55'),
(6, 2, 780.60, 'pending', '2025-04-25 13:30:00', '2025-05-02 14:19:55'),
(7, 6, 0.00, 'pending', '2025-05-02 14:21:19', '2025-05-02 14:21:19'),
(8, 6, 0.00, 'pending', '2025-05-08 16:25:32', '2025-05-08 16:25:32'),
(9, 7, 0.00, 'pending', '2025-05-08 16:28:05', '2025-05-08 16:28:05');

-- --------------------------------------------------------

--
-- Table structure for table `order_items`
--

CREATE TABLE `order_items` (
  `id` int(11) NOT NULL,
  `order_id` int(11) NOT NULL,
  `product_id` int(11) NOT NULL,
  `quantity` int(11) NOT NULL,
  `price` decimal(10,2) NOT NULL,
  `total_price` float(10,2) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `order_items`
--

INSERT INTO `order_items` (`id`, `order_id`, `product_id`, `quantity`, `price`, `total_price`) VALUES
(7, 1, 1, 2, 29.99, 0.00),
(8, 1, 2, 1, 49.99, 0.00),
(9, 2, 3, 3, 15.50, 0.00),
(10, 2, 4, 1, 99.00, 0.00),
(11, 3, 5, 1, 19.99, 0.00),
(12, 3, 6, 2, 9.99, 0.00),
(13, 7, 15, 1, 2051.64, 0.00),
(14, 7, 1, 1, 3958.20, 0.00),
(15, 7, 17, 1, 1439.64, 0.00),
(16, 8, 15, 1, 2051.64, 0.00),
(17, 8, 20, 1, 467.64, 0.00),
(18, 9, 7, 2, 359.64, 0.00);

-- --------------------------------------------------------

--
-- Table structure for table `password_resets`
--

CREATE TABLE `password_resets` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `token` varchar(255) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `purchases`
--

CREATE TABLE `purchases` (
  `id` int(11) NOT NULL,
  `vendor_id` int(11) NOT NULL,
  `product_id` bigint(20) NOT NULL,
  `quantity` int(11) NOT NULL,
  `purchase_price` float(10,2) NOT NULL,
  `total_amount` float(10,2) NOT NULL,
  `purchase_date` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `purchases`
--

INSERT INTO `purchases` (`id`, `vendor_id`, `product_id`, `quantity`, `purchase_price`, `total_amount`, `purchase_date`) VALUES
(41, 1, 1, 5, 100.00, 500.00, '2025-04-10 04:30:00'),
(42, 2, 2, 8, 150.50, 1204.00, '2025-04-11 06:00:00'),
(43, 3, 3, 10, 200.75, 2007.50, '2025-04-12 03:45:00'),
(44, 1, 4, 4, 250.00, 1000.00, '2025-04-13 08:30:00'),
(45, 2, 5, 6, 300.25, 1801.50, '2025-04-14 11:15:00'),
(46, 3, 6, 3, 400.00, 1200.00, '2025-04-15 02:50:00'),
(47, 1, 7, 7, 120.75, 845.25, '2025-04-16 12:20:00'),
(48, 2, 8, 9, 99.99, 899.91, '2025-04-17 06:40:00'),
(49, 3, 9, 2, 180.00, 360.00, '2025-04-18 09:30:00'),
(50, 1, 10, 5, 220.20, 1101.00, '2025-04-19 04:10:00');

-- --------------------------------------------------------

--
-- Table structure for table `recommendations`
--

CREATE TABLE `recommendations` (
  `id` int(11) NOT NULL,
  `product_id` int(11) DEFAULT NULL,
  `recommended_products` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `reviews`
--

CREATE TABLE `reviews` (
  `id` int(11) NOT NULL,
  `product_id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `rating_rate` int(11) NOT NULL,
  `comment` text NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `sentiment` varchar(255) DEFAULT NULL,
  `polarity` float DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `reviews`
--

INSERT INTO `reviews` (`id`, `product_id`, `user_id`, `rating_rate`, `comment`, `created_at`, `sentiment`, `polarity`) VALUES
(21, 1, 1, 5, 'Excellent product, highly recommended!', '2025-04-20 04:30:00', NULL, 0),
(22, 2, 2, 4, 'Good quality, but delivery was slow.', '2025-04-21 06:00:00', NULL, 0),
(23, 3, 3, 3, 'Average item, okay for the price.', '2025-04-22 03:45:00', NULL, 0),
(24, 4, 1, 5, 'Loved it! Will buy again.', '2025-04-23 08:30:00', NULL, 0),
(25, 5, 2, 2, 'Not satisfied, product was damaged.', '2025-04-24 11:15:00', NULL, 0),
(26, 6, 3, 4, 'Pretty decent overall.', '2025-04-25 02:50:00', NULL, 0),
(27, 7, 1, 5, 'Best product I have bought this year!', '2025-04-26 12:20:00', NULL, 0),
(28, 8, 2, 3, 'It works fine but expected better quality.', '2025-04-27 06:40:00', NULL, 0),
(29, 10, 1, 5, 'Amazing value for money!', '2025-04-29 04:10:00', NULL, 0),
(30, 1, 6, 4, 'good product', '2025-04-28 17:00:32', NULL, 0),
(31, 1, 6, 4, 'good', '2025-05-08 11:11:58', 'Positive', 0),
(32, 6, 7, 4, 'Elegant and good looking', '2025-05-26 10:17:01', 'Positive', 0.1),
(33, 8, 7, 2, 'Bad quality', '2025-05-26 10:19:58', 'Negative', -0.1),
(34, 8, 6, 1, 'Disappointed due to the quality', '2025-05-26 10:21:52', 'Negative', -0.1),
(35, 8, 8, 2, 'worst product', '2025-05-26 10:23:39', 'Negative', -0.1),
(37, 8, 9, 1, 'Product was broken during delivery', '2025-05-26 10:38:43', 'Negative', -0.1);

-- --------------------------------------------------------

--
-- Table structure for table `sentiment_analytics`
--

CREATE TABLE `sentiment_analytics` (
  `id` int(11) NOT NULL,
  `product_id` int(11) NOT NULL,
  `positive_count` int(11) DEFAULT 0,
  `neutral_count` int(11) DEFAULT 0,
  `negative_count` int(11) DEFAULT 0,
  `total_reviews` int(11) DEFAULT 0,
  `average_rating` float DEFAULT 0,
  `last_updated` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `sentiment_label` varchar(255) NOT NULL,
  `sentiment_score` float NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `sentiment_analytics`
--

INSERT INTO `sentiment_analytics` (`id`, `product_id`, `positive_count`, `neutral_count`, `negative_count`, `total_reviews`, `average_rating`, `last_updated`, `sentiment_label`, `sentiment_score`, `created_at`) VALUES
(32, 1, 0, 0, 0, 0, 0, '2025-04-29 06:15:19', 'Positive', 0.85, '2025-04-29 06:19:58'),
(33, 2, 0, 0, 0, 0, 0, '2025-04-29 06:15:19', 'Negative', 0.1, '2025-04-29 06:19:58'),
(34, 3, 0, 0, 0, 0, 0, '2025-04-29 06:15:19', 'Neutral', 0.5, '2025-04-29 06:19:58'),
(35, 4, 0, 0, 0, 0, 0, '2025-04-29 06:15:19', 'Positive', 0.75, '2025-04-29 06:19:58'),
(36, 5, 0, 0, 0, 0, 0, '2025-04-29 06:15:19', 'Negative', 0.2, '2025-04-29 06:19:58'),
(37, 6, 0, 0, 0, 0, 0, '2025-04-29 06:15:19', 'Positive', 0.9, '2025-04-29 06:19:58'),
(38, 7, 0, 0, 0, 0, 0, '2025-04-29 06:15:19', 'Neutral', 0.4, '2025-04-29 06:19:58'),
(39, 8, 0, 0, 0, 0, 0, '2025-04-29 06:15:19', 'Negative', -0.3, '2025-04-29 06:19:58'),
(40, 9, 0, 0, 0, 0, 0, '2025-04-29 06:15:19', 'Positive', 0.8, '2025-04-29 06:19:58'),
(41, 10, 0, 0, 0, 0, 0, '2025-04-29 06:15:19', 'Neutral', 0.55, '2025-04-29 06:19:58'),
(42, 11, 0, 0, 0, 0, 0, '2025-04-29 06:15:19', 'Negative', -0.6, '2025-04-29 06:19:58'),
(43, 12, 0, 0, 0, 0, 0, '2025-04-29 06:15:19', 'Positive', 0.7, '2025-04-29 06:19:58'),
(44, 13, 0, 0, 0, 0, 0, '2025-04-29 06:15:19', 'Neutral', 0.3, '2025-04-29 06:19:58'),
(45, 14, 0, 0, 0, 0, 0, '2025-04-29 06:15:19', 'Positive', 0.95, '2025-04-29 06:19:58'),
(46, 15, 0, 0, 0, 0, 0, '2025-04-29 06:15:19', 'Negative', -0.2, '2025-04-29 06:19:58'),
(47, 16, 0, 0, 0, 0, 0, '2025-04-29 06:15:19', 'Neutral', 0.6, '2025-04-29 06:19:58'),
(48, 17, 0, 0, 0, 0, 0, '2025-04-29 06:15:19', 'Positive', 0.85, '2025-04-29 06:19:58'),
(49, 18, 0, 0, 0, 0, 0, '2025-04-29 06:15:19', 'Negative', -0.4, '2025-04-29 06:19:58'),
(50, 19, 0, 0, 0, 0, 0, '2025-04-29 06:15:19', 'Neutral', 0.5, '2025-04-29 06:19:58'),
(51, 20, 0, 0, 0, 0, 0, '2025-04-29 06:15:19', 'Positive', 0.9, '2025-04-29 06:19:58'),
(52, 21, 0, 0, 0, 0, 0, '2025-05-20 04:30:00', 'Positive', 0.88, '2025-05-20 04:35:00'),
(53, 22, 0, 0, 0, 0, 0, '2025-05-21 05:45:30', 'Neutral', 0.52, '2025-05-21 05:50:30'),
(54, 23, 0, 0, 0, 0, 0, '2025-05-22 04:15:12', 'Negative', 0.25, '2025-05-22 04:20:12'),
(55, 24, 0, 0, 0, 0, 0, '2025-05-23 09:00:45', 'Positive', 0.8, '2025-05-23 09:05:45'),
(56, 25, 0, 0, 0, 0, 0, '2025-05-24 10:52:33', 'Neutral', 0.47, '2025-05-24 10:57:33'),
(57, 26, 0, 0, 0, 0, 0, '2025-05-25 02:40:10', 'Negative', 0.18, '2025-05-25 02:45:10'),
(58, 27, 0, 0, 0, 0, 0, '2025-05-26 06:35:50', 'Positive', 0.92, '2025-05-26 06:40:50'),
(59, 28, 0, 0, 0, 0, 0, '2025-05-27 02:15:00', 'Neutral', 0.39, '2025-05-27 02:20:00'),
(60, 29, 0, 0, 0, 0, 0, '2025-05-28 10:25:20', 'Negative', 0.3, '2025-05-28 10:30:20'),
(61, 30, 0, 0, 0, 0, 0, '2025-05-29 08:00:00', 'Positive', 0.85, '2025-05-29 08:05:00');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `username` varchar(50) NOT NULL,
  `password` varchar(255) NOT NULL,
  `email` varchar(100) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `username`, `password`, `email`, `created_at`) VALUES
(1, 'john_doe', 'john_doe', 'john@example.com', '2025-04-26 09:25:29'),
(2, 'jane_smith', 'jane_smith', 'jane@example.com', '2025-04-26 09:25:29'),
(3, 'bob_johnson', 'bob_johnson', 'bob@example.com', '2025-04-26 09:25:29'),
(4, 'susan_wilson', 'susan_wilson', 'susan@example.com', '2025-04-26 09:25:29'),
(5, 'mike_anderson', 'mike_anderson', 'mike@example.com', '2025-04-26 09:25:29'),
(6, 'swetha', '$2y$10$NIKEAvWzmJVbfTRLkwuBQeh.1xH5VpMNzHR3.o2NfZubLxlLsVXqS', 'dswetha3107@gmail.com', '2025-04-28 15:46:56'),
(7, 'mona', '$2y$10$ZyneU0cuogRiz76CGWa8huecAfeQSvaTz.bmE/OUufvuEmL/SkB.6', 'mona@gmail.com', '2025-05-08 10:56:22'),
(8, 'hannah', '$2y$10$9AtdnP0dg8O/7WeOp6w4QOUYSb8jyevXhmrbXP.LJF4JDhcwzmcsm', 'hannah@gmail.com', '2025-05-26 10:22:39'),
(9, 'raja', '$2y$10$3PdKb8.59ZjIIqcikfOKgOPjiMlQkp7S.nm8wc2Gnl9SV/V99g2xa', 'raja@gmail.com', '2025-05-26 10:37:05');

-- --------------------------------------------------------

--
-- Table structure for table `user_activity`
--

CREATE TABLE `user_activity` (
  `id` int(11) NOT NULL,
  `user_id` int(11) DEFAULT NULL,
  `product_id` int(11) DEFAULT NULL,
  `viewed_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `vendors`
--

CREATE TABLE `vendors` (
  `id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `phone` varchar(20) DEFAULT NULL,
  `address` text DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `vendors`
--

INSERT INTO `vendors` (`id`, `name`, `email`, `phone`, `address`, `created_at`, `updated_at`) VALUES
(1, 'Tech Supplies Inc.', 'techsupplies@example.com', '1234567890', '123 Tech Street, Silicon Valley', '2025-04-26 09:32:22', '2025-04-26 09:32:22'),
(2, 'Gadget World', 'gadgetworld@example.com', '9876543210', '456 Gadget Lane, New York', '2025-04-26 09:32:22', '2025-04-26 09:32:22'),
(3, 'Smart Buy', 'smartbuy@example.com', '5555555555', '789 Smart Ave, Los Angeles', '2025-04-26 09:32:22', '2025-04-26 09:32:22');

-- --------------------------------------------------------

--
-- Table structure for table `wishlist`
--

CREATE TABLE `wishlist` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `product_id` int(11) NOT NULL,
  `added_at` datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `wishlist`
--

INSERT INTO `wishlist` (`id`, `user_id`, `product_id`, `added_at`) VALUES
(1, 6, 1, '2025-05-02 11:33:23');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `admins`
--
ALTER TABLE `admins`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `username` (`username`),
  ADD UNIQUE KEY `email` (`email`);

--
-- Indexes for table `cart`
--
ALTER TABLE `cart`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_id` (`user_id`),
  ADD KEY `product_id` (`product_id`);

--
-- Indexes for table `chatbot_faqs`
--
ALTER TABLE `chatbot_faqs`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `mytable`
--
ALTER TABLE `mytable`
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
-- Indexes for table `password_resets`
--
ALTER TABLE `password_resets`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_id` (`user_id`);

--
-- Indexes for table `purchases`
--
ALTER TABLE `purchases`
  ADD PRIMARY KEY (`id`),
  ADD KEY `vendor_id` (`vendor_id`),
  ADD KEY `product_id` (`product_id`);

--
-- Indexes for table `recommendations`
--
ALTER TABLE `recommendations`
  ADD PRIMARY KEY (`id`),
  ADD KEY `product_id` (`product_id`);

--
-- Indexes for table `reviews`
--
ALTER TABLE `reviews`
  ADD PRIMARY KEY (`id`),
  ADD KEY `product_id` (`product_id`),
  ADD KEY `user_id` (`user_id`);

--
-- Indexes for table `sentiment_analytics`
--
ALTER TABLE `sentiment_analytics`
  ADD PRIMARY KEY (`id`),
  ADD KEY `product_id` (`product_id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `username` (`username`);

--
-- Indexes for table `user_activity`
--
ALTER TABLE `user_activity`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_id` (`user_id`),
  ADD KEY `product_id` (`product_id`);

--
-- Indexes for table `vendors`
--
ALTER TABLE `vendors`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `email` (`email`);

--
-- Indexes for table `wishlist`
--
ALTER TABLE `wishlist`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_id` (`user_id`),
  ADD KEY `product_id` (`product_id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `admins`
--
ALTER TABLE `admins`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `cart`
--
ALTER TABLE `cart`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=16;

--
-- AUTO_INCREMENT for table `chatbot_faqs`
--
ALTER TABLE `chatbot_faqs`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=41;

--
-- AUTO_INCREMENT for table `orders`
--
ALTER TABLE `orders`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT for table `order_items`
--
ALTER TABLE `order_items`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=19;

--
-- AUTO_INCREMENT for table `password_resets`
--
ALTER TABLE `password_resets`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `purchases`
--
ALTER TABLE `purchases`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=51;

--
-- AUTO_INCREMENT for table `recommendations`
--
ALTER TABLE `recommendations`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `reviews`
--
ALTER TABLE `reviews`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=38;

--
-- AUTO_INCREMENT for table `sentiment_analytics`
--
ALTER TABLE `sentiment_analytics`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=62;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT for table `user_activity`
--
ALTER TABLE `user_activity`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `vendors`
--
ALTER TABLE `vendors`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `wishlist`
--
ALTER TABLE `wishlist`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `cart`
--
ALTER TABLE `cart`
  ADD CONSTRAINT `cart_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`),
  ADD CONSTRAINT `cart_ibfk_2` FOREIGN KEY (`product_id`) REFERENCES `mytable` (`id`);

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
  ADD CONSTRAINT `order_items_ibfk_2` FOREIGN KEY (`product_id`) REFERENCES `mytable` (`id`);

--
-- Constraints for table `password_resets`
--
ALTER TABLE `password_resets`
  ADD CONSTRAINT `password_resets_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`);

--
-- Constraints for table `purchases`
--
ALTER TABLE `purchases`
  ADD CONSTRAINT `purchases_ibfk_1` FOREIGN KEY (`vendor_id`) REFERENCES `vendors` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `recommendations`
--
ALTER TABLE `recommendations`
  ADD CONSTRAINT `recommendations_ibfk_1` FOREIGN KEY (`product_id`) REFERENCES `mytable` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `reviews`
--
ALTER TABLE `reviews`
  ADD CONSTRAINT `reviews_ibfk_1` FOREIGN KEY (`product_id`) REFERENCES `mytable` (`id`),
  ADD CONSTRAINT `reviews_ibfk_2` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`);

--
-- Constraints for table `user_activity`
--
ALTER TABLE `user_activity`
  ADD CONSTRAINT `user_activity_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `user_activity_ibfk_2` FOREIGN KEY (`product_id`) REFERENCES `mytable` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `wishlist`
--
ALTER TABLE `wishlist`
  ADD CONSTRAINT `wishlist_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`),
  ADD CONSTRAINT `wishlist_ibfk_2` FOREIGN KEY (`product_id`) REFERENCES `mytable` (`id`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
