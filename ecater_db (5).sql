-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Nov 05, 2025 at 01:36 PM
-- Server version: 10.4.28-MariaDB
-- PHP Version: 8.0.28

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `ecater_db`
--

-- --------------------------------------------------------

--
-- Table structure for table `booking_tbl`
--

CREATE TABLE `booking_tbl` (
  `booking_id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `event_id` int(11) NOT NULL,
  `package_details_id` int(11) NOT NULL,
  `location_id` int(11) NOT NULL,
  `event_date` date NOT NULL,
  `status` enum('Pending','Confirmed','Cancelled') DEFAULT 'Pending',
  `payment_id` int(11) DEFAULT NULL,
  `created_at` datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `booking_tbl`
--

INSERT INTO `booking_tbl` (`booking_id`, `user_id`, `event_id`, `package_details_id`, `location_id`, `event_date`, `status`, `payment_id`, `created_at`) VALUES
(13, 1, 2, 6, 4, '2025-11-15', 'Cancelled', NULL, '2025-10-26 09:30:00'),
(14, 1, 1, 6, 6, '2025-12-05', 'Confirmed', 5, '2025-10-20 10:15:00'),
(15, 1, 3, 6, 1, '2025-11-20', 'Cancelled', NULL, '2025-10-22 08:50:00'),
(16, 1, 4, 6, 8, '2025-12-25', 'Confirmed', NULL, '2025-10-26 11:00:00'),
(17, 1, 2, 6, 9, '2025-11-30', 'Confirmed', 8, '2025-10-24 14:45:00'),
(18, 1, 5, 6, 10, '2025-12-10', 'Pending', NULL, '2025-10-25 12:10:00'),
(19, 3, 1, 5, 9, '2025-10-28', 'Pending', NULL, '2025-10-28 20:49:00'),
(20, 3, 5, 5, 8, '2025-10-29', 'Pending', NULL, '2025-10-28 20:57:17'),
(21, 3, 5, 5, 8, '2025-10-30', 'Pending', NULL, '2025-10-28 21:03:43'),
(22, 3, 11, 3, 1, '2025-10-29', 'Pending', NULL, '2025-10-28 21:06:36'),
(24, 3, 5, 4, 3, '2025-10-31', 'Pending', NULL, '2025-10-28 22:04:59'),
(32, 3, 5, 4, 8, '2025-10-25', 'Pending', NULL, '2025-10-28 22:24:48'),
(33, 3, 5, 3, 1, '2025-11-01', 'Pending', NULL, '2025-10-28 22:40:46'),
(40, 3, 1, 2, 7, '2025-11-08', 'Confirmed', NULL, '2025-10-28 22:53:13'),
(41, 3, 3, 6, 9, '2025-11-08', 'Confirmed', NULL, '2025-10-28 22:56:15'),
(42, 3, 1, 4, 6, '2025-10-10', 'Confirmed', NULL, '2025-10-28 22:59:06'),
(43, 12, 1, 6, 9, '2025-10-09', 'Confirmed', NULL, '2025-10-29 08:36:28'),
(44, 3, 1, 6, 1, '2025-10-30', 'Pending', NULL, '2025-10-29 20:44:50'),
(45, 13, 1, 6, 7, '2025-10-30', 'Confirmed', NULL, '2025-10-30 12:06:55'),
(46, 13, 5, 3, 3, '2025-11-02', 'Pending', NULL, '2025-11-02 17:30:42');

-- --------------------------------------------------------

--
-- Table structure for table `catering_items_tbl`
--

CREATE TABLE `catering_items_tbl` (
  `item_id` int(11) NOT NULL,
  `item_name` varchar(100) NOT NULL,
  `item_category` varchar(50) NOT NULL,
  `item_description` text DEFAULT NULL,
  `quantity` int(11) NOT NULL DEFAULT 0,
  `unit` varchar(50) DEFAULT 'pcs',
  `item_status` enum('Available','In Use','Damaged','Out of Stock') DEFAULT 'Available',
  `date_added` timestamp NOT NULL DEFAULT current_timestamp(),
  `date_updated` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `catering_items_tbl`
--

INSERT INTO `catering_items_tbl` (`item_id`, `item_name`, `item_category`, `item_description`, `quantity`, `unit`, `item_status`, `date_added`, `date_updated`) VALUES
(1, 'Round Table', 'Furniture', '8-seater round table for catering setup', 15, 'pcs', 'Available', '2025-10-25 10:44:39', '2025-10-25 14:04:09'),
(2, 'Monoblock Chair', 'Furniture', 'White plastic chair for guests', 100, 'pcs', 'Available', '2025-10-25 10:44:39', '2025-10-25 10:44:39'),
(3, 'Serving Spoon', 'Utensils', 'Stainless steel serving spoon', 50, 'pcs', 'Available', '2025-10-25 10:44:39', '2025-10-25 10:44:39'),
(4, 'Food Warmer Tray', 'Food Equipment', 'Keeps food warm during events', 15, 'sets', 'In Use', '2025-10-25 10:44:39', '2025-10-25 10:44:39'),
(5, 'Table Centerpiece', 'Decoration', 'Floral centerpiece for table arrangement', 12, 'pcs', 'Available', '2025-10-25 10:44:39', '2025-10-25 10:44:39'),
(6, 'Sofa', 'Decoration', '2-seater', 2, 'pcs', 'Available', '2025-10-25 11:04:03', '2025-10-25 11:04:03'),
(7, 'bangko', 'Decoration', 'kasha lima', 100, 'pcs', 'Available', '2025-10-30 04:10:05', '2025-10-30 04:11:11');

-- --------------------------------------------------------

--
-- Table structure for table `employee_tbl`
--

CREATE TABLE `employee_tbl` (
  `employee_id` int(11) NOT NULL,
  `firstName` varchar(100) NOT NULL,
  `middleName` varchar(100) DEFAULT NULL,
  `lastName` varchar(100) NOT NULL,
  `role` varchar(100) NOT NULL,
  `contact_number` varchar(20) DEFAULT NULL,
  `status` varchar(50) DEFAULT 'Available',
  `email_address` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `employee_tbl`
--

INSERT INTO `employee_tbl` (`employee_id`, `firstName`, `middleName`, `lastName`, `role`, `contact_number`, `status`, `email_address`) VALUES
(1, 'Maria', 'Luna', 'Reyes', 'Event Manager', '09171234567', 'Available', 'maria.reyes@ecater.com'),
(2, 'John', 'Cruz', 'Santos', 'Head Chef', '09182345678', 'Available', 'john.santos@ecater.com'),
(3, 'Angela', 'Dela', 'Cruz', 'Waitress', '09203456789', 'Unavailable', 'angela.delacruz@ecater.com'),
(4, 'Michael', 'T.', 'Garcia', 'Sous Chef', '09314567890', 'Available', 'michael.garcia@ecater.com'),
(5, 'Patricia', 'M.', 'Velasco', 'Cashier', '09425678901', 'Available', 'patricia.velasco@ecater.com'),
(6, 'Robert', 'A.', 'Domingo', 'Waiter', '09536789012', 'Unavailable', 'robert.domingo@ecater.com'),
(7, 'Ella', 'Mae', 'Villanueva', 'Coordinator', '09647890123', 'Available', 'ella.villanueva@ecater.com'),
(8, 'Kevin', 'P.', 'Lopez', 'Cleaner', '09758901234', 'Available', 'kevin.lopez@ecater.com'),
(9, 'Grace', 'Ann', 'Rivera', 'Bartender', '09869012345', 'Available', 'grace.rivera@ecater.com'),
(10, 'Christian', 'E.', 'Torres', 'Assistant Cook', '09970123456', 'Unavailable', 'christian.torres@ecater.com'),
(11, 'kyle', 'm', 'mizon', 'tagaluto', '09075011266', 'Available', 'kyle@gmail.com'),
(12, 'poorman', 'poorman', 'poorman', 'alagan', '09075011266', 'Available', 'carlsantos@gymfit.com');

-- --------------------------------------------------------

--
-- Table structure for table `event_assignment_tbl`
--

CREATE TABLE `event_assignment_tbl` (
  `assignment_id` int(11) NOT NULL,
  `booking_id` int(11) NOT NULL,
  `employee_id` int(11) NOT NULL,
  `role_assigned` varchar(100) DEFAULT NULL,
  `date_assigned` datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `event_assignment_tbl`
--

INSERT INTO `event_assignment_tbl` (`assignment_id`, `booking_id`, `employee_id`, `role_assigned`, `date_assigned`) VALUES
(8, 14, 2, 'Waiter', '2025-10-20 09:10:00'),
(9, 15, 3, 'Event Coordinator', '2025-10-25 14:00:00'),
(10, 16, 4, 'Assistant Chef', '2025-10-26 11:00:00'),
(11, 17, 2, 'Waiter', '2025-10-26 13:00:00'),
(12, 18, 1, 'Chef', '2025-10-26 15:00:00'),
(13, 14, 6, 'Waiter', '2025-10-26 08:12:36');

-- --------------------------------------------------------

--
-- Table structure for table `event_items_tbl`
--

CREATE TABLE `event_items_tbl` (
  `id` int(11) NOT NULL,
  `event_id` int(11) NOT NULL,
  `item_id` int(11) NOT NULL,
  `quantity_used` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `event_location_tbl`
--

CREATE TABLE `event_location_tbl` (
  `location_id` int(11) NOT NULL,
  `location_name` varchar(100) NOT NULL,
  `address_line` varchar(255) NOT NULL,
  `barangay` varchar(100) DEFAULT NULL,
  `city` varchar(100) DEFAULT NULL,
  `province` varchar(100) DEFAULT NULL,
  `postal_code` varchar(10) DEFAULT NULL,
  `status` enum('Available','Unavailable') DEFAULT 'Available'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `event_location_tbl`
--

INSERT INTO `event_location_tbl` (`location_id`, `location_name`, `address_line`, `barangay`, `city`, `province`, `postal_code`, `status`) VALUES
(1, 'El Pueblo Rhizort', '123 Rizal Street', 'Brgy. Uno', 'Calapan City', 'Oriental Mindoro', '5200', 'Available'),
(2, 'Tamaraw Hall', '88 Tamaraw Avenue', 'Brgy. Lalud', 'Calapan City', 'Oriental Mindoro', '5200', 'Available'),
(3, 'Event Central Pavilion', '45 Mabini Street', 'Brgy. San Vicente', 'Calapan City', 'Oriental Mindoro', '5200', 'Available'),
(4, 'Casa de Calapan', 'Purok 3, JP Rizal Street', 'Brgy. Bayanan I', 'Calapan City', 'Oriental Mindoro', '5200', 'Available'),
(5, 'Villa Feliza Resort', 'Sitio Lantuyan', 'Brgy. Guinobatan', 'Calapan City', 'Oriental Mindoro', '5200', 'Available'),
(6, 'Dreamscape Events Place', 'Dama de Noche St.', 'Brgy. Camansihan', 'Calapan City', 'Oriental Mindoro', '5200', 'Available'),
(7, 'Oriental Hall Convention Center', 'Gov. Leuterio Ave.', 'Brgy. Tawiran', 'Calapan City', 'Oriental Mindoro', '5200', 'Available'),
(8, 'Starlight Function Hall', '67 Lopez Jaena Street', 'Brgy. Salong', 'Calapan City', 'Oriental Mindoro', '5200', 'Available'),
(9, 'San Rafael Garden', 'Corner Rizal & Roxas Streets', 'Brgy. San Rafael', 'Calapan City', 'Oriental Mindoro', '5200', 'Available'),
(10, 'Blue Horizon Beach Venue', 'Coastal Road', 'Brgy. Wawa', 'Calapan City', 'Oriental Mindoro', '5200', 'Unavailable');

-- --------------------------------------------------------

--
-- Table structure for table `event_tbl`
--

CREATE TABLE `event_tbl` (
  `event_id` int(11) NOT NULL,
  `event_name` varchar(100) NOT NULL,
  `event_description` text DEFAULT NULL,
  `max_guests` int(11) DEFAULT NULL,
  `event_image` varchar(255) DEFAULT NULL,
  `status` enum('Available','Unavailable') DEFAULT 'Available'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `event_tbl`
--

INSERT INTO `event_tbl` (`event_id`, `event_name`, `event_description`, `max_guests`, `event_image`, `status`) VALUES
(1, 'Birthday Party', 'Fun birthday catering service with custom setup and 3-course menu.', 50, 'menu-10.jpg', 'Available'),
(2, 'Wedding Reception', 'Elegant catering setup for newlyweds, includes floral design and buffet.', 150, 'event-3.jpg', 'Available'),
(3, 'Corporate Event', 'Professional catering setup for meetings, conferences, or seminars.', 120, 'menu-02.jpg', 'Available'),
(4, 'Christening', 'Catering service for baptism events with family-style meals.', 70, 'event-1.jpg', 'Available'),
(5, 'Anniversary Celebration', 'Romantic setup for couple or family anniversary gatherings.', 60, 'background-site.jpg', 'Available'),
(6, 'Graduation Party', 'Joyful catering setup for graduates with flexible menu options.', 80, 'menu-08.jpg', 'Available'),
(7, 'Holiday Party', 'Catering for Christmas, New Year, or company celebrations.', 204, 'images/events/holiday.jpg', 'Unavailable'),
(8, 'Funeral Service', 'Simple, respectful catering service for memorial events.', 100, 'menu-02.jpg', 'Available'),
(11, 'Burtday', 'masaya dito', 50, 'about.jpg', 'Available'),
(12, 'Corporate Event', 'pangit', 20, 'background-site.jpg', ''),
(13, 'Corporate Event', 'pangit', 20, 'background-site.jpg', ''),
(14, 'Corporate Event', 'pangit', 20, 'background-site.jpg', ''),
(15, 'Holiday Party', 'Wag ka dito', 50, 'blog-1.jpg', ''),
(16, 'Wedding Reception', 'mas masaya dito', 50, 'blog-1.jpg', '');

-- --------------------------------------------------------

--
-- Table structure for table `feedback_tbl`
--

CREATE TABLE `feedback_tbl` (
  `feedback_id` int(11) NOT NULL,
  `booking_id` int(11) NOT NULL,
  `rating` int(11) DEFAULT NULL CHECK (`rating` between 1 and 5),
  `comments` text DEFAULT NULL,
  `date_submitted` datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `feedback_tbl`
--

INSERT INTO `feedback_tbl` (`feedback_id`, `booking_id`, `rating`, `comments`, `date_submitted`) VALUES
(22, 13, 5, 'The catering service was excellent! Food was delicious and the staff were very professional.', '2025-10-28 01:44:14'),
(23, 14, 4, 'Good experience overall. Setup was neat, but the food arrived slightly late.', '2025-10-28 01:44:14'),
(24, 15, 3, 'Average service. Some dishes were cold when served.', '2025-10-28 01:44:14'),
(25, 16, 5, 'Amazing! The decorations, food, and service were all perfect. Highly recommended!', '2025-10-28 01:44:14'),
(26, 18, 2, 'Not satisfied with the food taste. Could be improved.', '2025-10-28 01:44:14'),
(27, 13, 4, 'Nice presentation and friendly staff. Would hire again.', '2025-10-28 01:44:14'),
(28, 17, 5, 'Excellent coordination and great customer service. Everything went smoothly.', '2025-10-28 01:44:14'),
(30, 41, 2, 'bilis naman oh', '2025-10-28 23:26:15'),
(31, 43, 4, 'solid', '2025-10-29 08:39:08'),
(32, 44, 5, 'sobrang saya HUHUHU', '2025-10-29 20:47:58'),
(34, 19, 4, 'ang saya', '2025-10-30 18:37:49'),
(35, 46, 5, 'ang tagal naman bilis', '2025-11-02 17:31:10'),
(36, 45, 2, 'ang saya', '2025-11-03 14:57:49');

-- --------------------------------------------------------

--
-- Table structure for table `menu_tbl`
--

CREATE TABLE `menu_tbl` (
  `menu_id` int(11) NOT NULL,
  `menu_name` varchar(100) NOT NULL,
  `menu_description` text DEFAULT NULL,
  `category` enum('Main Dish','Dessert','Drink','Appetizer') NOT NULL,
  `price` decimal(10,2) DEFAULT NULL,
  `image_path` varchar(255) DEFAULT NULL,
  `status` enum('Available','Unavailable') DEFAULT 'Available'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `menu_tbl`
--

INSERT INTO `menu_tbl` (`menu_id`, `menu_name`, `menu_description`, `category`, `price`, `image_path`, `status`) VALUES
(1, 'Spaghetti', 'Filipino-style sweet spaghetti with hotdogs and cheese topping.', 'Main Dish', 120.00, 'images/menu/event-2.jpg', 'Unavailable'),
(2, 'Chicken Adobo', 'Classic Filipino chicken adobo simmered in soy sauce and vinegar.', 'Main Dish', 150.00, 'images/menu/event-2.jpg', 'Available'),
(3, 'Beef Caldereta', 'Beef stew in tomato sauce with potatoes, carrots, and bell peppers.', 'Main Dish', 180.00, 'images/menu/menu-01.jpg', 'Available'),
(4, 'Pork Barbecue', 'Grilled marinated pork skewers served with special sauce.', 'Main Dish', 130.00, 'images/menu/event-1.jpg', 'Available'),
(5, 'Sweet and Sour Fish Fillet', 'Crispy fish fillet with tangy sweet and sour sauce.', 'Main Dish', 160.00, 'images/menu/fish_fillet.jpg', 'Available'),
(6, 'Crispy Pata', 'Deep-fried pork knuckles served with soy-vinegar dip.', 'Main Dish', 250.00, 'images/menu/crispy_pata.jpg', 'Available'),
(7, 'Kare-Kare', 'Peanut-based stew with oxtail and vegetables, served with bagoong.', 'Main Dish', 220.00, 'images/menu/kare_kare.jpg', 'Available'),
(8, 'Chicken Cordon Bleu', 'Breaded chicken breast stuffed with ham and cheese.', 'Main Dish', 200.00, 'images/menu/cordon_bleu.jpg', 'Available'),
(9, 'Lumpiang Shanghai', 'Golden fried spring rolls filled with seasoned ground pork.', 'Appetizer', 100.00, 'images/menu/lumpiang_shanghai.jpg', 'Available'),
(10, 'Cheese Sticks', 'Crispy fried cheese sticks served with mayo-ketchup dip.', 'Appetizer', 80.00, 'images/menu/cheese_sticks.jpg', 'Available'),
(11, 'Fried Siomai', 'Crispy fried pork and shrimp dumplings.', 'Appetizer', 90.00, '../images/menu/event-2.jpg', 'Available'),
(12, 'Leche Flan', 'Creamy caramel custard dessert.', 'Dessert', 80.00, 'images/menu/leche_flan.jpg', 'Available'),
(13, 'Buko Pandan', 'Creamy pandan-flavored dessert with coconut strips.', 'Dessert', 90.00, 'images/menu/buko_pandan.jpg', 'Available'),
(14, 'Fruit Salad', 'Mixed fruits in cream with condensed milk.', 'Dessert', 85.00, 'images/menu/fruit_salad.jpg', 'Available'),
(15, 'Chocolate Cake', 'Moist chocolate cake with fudge icing.', 'Dessert', 110.00, 'images/menu/choco_cake.jpg', 'Available'),
(16, 'Iced Tea', 'Cold refreshing iced tea drink.', 'Drink', 50.00, 'images/menu/iced_tea.jpg', 'Available'),
(17, 'Soft Drinks', 'Assorted sodas (Coke, Sprite, Royal).', 'Drink', 50.00, 'images/menu/soft_drinks.jpg', 'Available'),
(18, 'Bottled Water', 'Purified bottled water.', 'Drink', 30.00, 'images/menu/water.jpg', 'Available'),
(19, 'Orange Juice', 'Fresh orange juice served cold.', 'Drink', 60.00, 'images/menu/orange_juice.jpg', 'Available'),
(20, 'sabaw', 'Tubig at asin lamang', 'Appetizer', 200.00, '../images/menu/menu-03.jpg', 'Unavailable');

-- --------------------------------------------------------

--
-- Table structure for table `package_details_tbl`
--

CREATE TABLE `package_details_tbl` (
  `package_id` int(11) NOT NULL,
  `package_name` varchar(100) NOT NULL,
  `package_description` text DEFAULT NULL,
  `min_persons` int(11) NOT NULL,
  `max_persons` int(11) NOT NULL,
  `price` decimal(10,2) NOT NULL,
  `status` enum('Available','Unavailable') DEFAULT 'Available'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `package_details_tbl`
--

INSERT INTO `package_details_tbl` (`package_id`, `package_name`, `package_description`, `min_persons`, `max_persons`, `price`, `status`) VALUES
(1, 'Standard Buffet', 'Affordable buffet for small celebrations.', 50, 70, 5000.00, 'Available'),
(2, 'Premium Buffet', 'Elegant buffet setup for weddings or large events.', 80, 100, 10000.00, 'Available'),
(3, 'Corporate Lunch', 'Ideal for business meetings or seminars.', 50, 80, 8000.00, 'Available'),
(4, 'Kids Party Set', 'Colorful catering for children’s birthdays.', 50, 70, 4000.00, 'Available'),
(5, 'Deluxe Package', 'Full-service package for large-scale events.', 90, 100, 15000.00, 'Available'),
(6, 'Simple Package', 'Minimal catering for private or home gatherings.', 50, 60, 3000.00, 'Available'),
(7, 'super delax', 'lahat', 100, 200, 2000.00, 'Available');

-- --------------------------------------------------------

--
-- Table structure for table `package_offered_tbl`
--

CREATE TABLE `package_offered_tbl` (
  `package_offered_id` int(11) NOT NULL,
  `package_id` int(11) NOT NULL,
  `menu_id` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `package_offered_tbl`
--

INSERT INTO `package_offered_tbl` (`package_offered_id`, `package_id`, `menu_id`) VALUES
(6, 6, 3),
(7, 6, 18),
(8, 6, 13),
(9, 3, 3),
(10, 3, 18),
(11, 3, 13),
(12, 3, 10),
(13, 3, 17),
(14, 3, 5);

-- --------------------------------------------------------

--
-- Table structure for table `payment_tbl`
--

CREATE TABLE `payment_tbl` (
  `payment_id` int(11) NOT NULL,
  `booking_id` int(11) DEFAULT NULL,
  `payment_date` datetime DEFAULT current_timestamp(),
  `amount_paid` decimal(10,2) DEFAULT NULL,
  `payment_status` enum('Completed','Refunded','Cancelled') DEFAULT 'Completed'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `payment_tbl`
--

INSERT INTO `payment_tbl` (`payment_id`, `booking_id`, `payment_date`, `amount_paid`, `payment_status`) VALUES
(1, 33, '2025-10-28 22:40:46', 8380.00, 'Completed'),
(2, 40, '2025-10-28 22:53:13', 10380.00, 'Completed'),
(3, 41, '2025-10-28 22:56:15', 3380.00, 'Completed'),
(4, 42, '2025-10-28 22:59:06', 4000.00, 'Completed'),
(5, 43, '2025-10-29 08:36:28', 3380.00, 'Completed'),
(6, 44, '2025-10-29 20:44:50', 3000.00, 'Completed'),
(7, 45, '2025-10-30 12:06:55', 3000.00, 'Completed'),
(8, 46, '2025-11-02 17:30:42', 8950.00, 'Completed');

-- --------------------------------------------------------

--
-- Table structure for table `user_tbl`
--

CREATE TABLE `user_tbl` (
  `user_id` int(11) NOT NULL,
  `firstName` varchar(100) NOT NULL,
  `lastName` varchar(100) NOT NULL,
  `email_address` varchar(255) NOT NULL,
  `mobile_number` varchar(20) NOT NULL,
  `username` varchar(100) NOT NULL,
  `password` varchar(255) NOT NULL,
  `date_registered` datetime DEFAULT current_timestamp(),
  `role` varchar(255) DEFAULT 'user'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `user_tbl`
--

INSERT INTO `user_tbl` (`user_id`, `firstName`, `lastName`, `email_address`, `mobile_number`, `username`, `password`, `date_registered`, `role`) VALUES
(1, 'kyle ', 'mizon', 'k.mizon15@gmail.com', '09075022666', 'kyle', '$2y$10$/4LN2J/qEBDR.qDmJOA8mezNBu18s04hRYB9gexcdhH7.vL3j38J2', '2025-10-24 15:05:07', 'user'),
(2, 'admin', 'admin', 'admin1@gym.com', '09075022666', 'admin', '$2y$10$i4k5ztunpG4cCnkd2N.zveIuooK1s72ttURiWs/iYsMHw0kZMcJQW', '2025-10-24 15:06:06', 'admin'),
(3, 'kyle', 'mizon', 'kyle@gmail.com', '09075022667', 'kyle123', '$2y$10$1fXDl.AEqF85Jh92cdvSNuF6KoTX4epGNkfoSD8CCU1w98McuaACi', '2025-10-25 08:25:45', 'user'),
(4, 'joy', 'caro', 'irish@gmail.cpm', '09075022667', '', '', '2025-10-28 02:29:04', 'user'),
(10, 'renier', 'bahala', 'bahalana#gmail.com', '09075022667', 'renierbahala', '$2y$10$xqnWVLOC.ETH7zuLAO3i3.5FX8acqihiB5SgYNl1He/j0MDKnnCLe', '2025-10-28 02:47:36', 'user'),
(11, 'marie', 'marie', 'marie@gmail.com', '09075022667', 'mariemarie', '$2y$10$1eylEMS/V/wsSsJjWiZ55uzdWCkq2HHoCbWN6.jayjsWhfHzkFwTm', '2025-10-28 02:51:22', 'user'),
(12, 'por', 'porman', 'porman@gmail.com', '09075011266', 'porman', '$2y$10$FjiHyOy2Jqz/Pz2Fq/krgOfzHce.5eWk7ZTtkZOH3lfTSUUBVuyyG', '2025-10-28 23:59:22', 'user'),
(13, '123', '123', '123@gmail.com', '123', '123', '$2y$10$piCAMp.cIRyeLtlNS8YDweFAEHtbi3BxhGT1nQJxoF0VAW6EazuE.', '2025-10-30 12:04:09', 'user');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `booking_tbl`
--
ALTER TABLE `booking_tbl`
  ADD PRIMARY KEY (`booking_id`),
  ADD KEY `booking_tbl_ibfk_1` (`user_id`),
  ADD KEY `booking_tbl_ibfk_2` (`event_id`),
  ADD KEY `booking_tbl_ibfk_3` (`package_details_id`),
  ADD KEY `booking_tbl_ibfk_4` (`location_id`);

--
-- Indexes for table `catering_items_tbl`
--
ALTER TABLE `catering_items_tbl`
  ADD PRIMARY KEY (`item_id`);

--
-- Indexes for table `employee_tbl`
--
ALTER TABLE `employee_tbl`
  ADD PRIMARY KEY (`employee_id`);

--
-- Indexes for table `event_assignment_tbl`
--
ALTER TABLE `event_assignment_tbl`
  ADD PRIMARY KEY (`assignment_id`),
  ADD KEY `booking_id` (`booking_id`),
  ADD KEY `employee_id` (`employee_id`);

--
-- Indexes for table `event_items_tbl`
--
ALTER TABLE `event_items_tbl`
  ADD PRIMARY KEY (`id`),
  ADD KEY `event_id` (`event_id`),
  ADD KEY `item_id` (`item_id`);

--
-- Indexes for table `event_location_tbl`
--
ALTER TABLE `event_location_tbl`
  ADD PRIMARY KEY (`location_id`);

--
-- Indexes for table `event_tbl`
--
ALTER TABLE `event_tbl`
  ADD PRIMARY KEY (`event_id`);

--
-- Indexes for table `feedback_tbl`
--
ALTER TABLE `feedback_tbl`
  ADD PRIMARY KEY (`feedback_id`),
  ADD KEY `booking_id` (`booking_id`);

--
-- Indexes for table `menu_tbl`
--
ALTER TABLE `menu_tbl`
  ADD PRIMARY KEY (`menu_id`);

--
-- Indexes for table `package_details_tbl`
--
ALTER TABLE `package_details_tbl`
  ADD PRIMARY KEY (`package_id`);

--
-- Indexes for table `package_offered_tbl`
--
ALTER TABLE `package_offered_tbl`
  ADD PRIMARY KEY (`package_offered_id`),
  ADD KEY `fk_package_menu_package` (`package_id`),
  ADD KEY `fk_package_menu_menu` (`menu_id`);

--
-- Indexes for table `payment_tbl`
--
ALTER TABLE `payment_tbl`
  ADD PRIMARY KEY (`payment_id`),
  ADD KEY `booking_id` (`booking_id`);

--
-- Indexes for table `user_tbl`
--
ALTER TABLE `user_tbl`
  ADD PRIMARY KEY (`user_id`),
  ADD UNIQUE KEY `email_address` (`email_address`),
  ADD UNIQUE KEY `username` (`username`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `booking_tbl`
--
ALTER TABLE `booking_tbl`
  MODIFY `booking_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=47;

--
-- AUTO_INCREMENT for table `catering_items_tbl`
--
ALTER TABLE `catering_items_tbl`
  MODIFY `item_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `employee_tbl`
--
ALTER TABLE `employee_tbl`
  MODIFY `employee_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;

--
-- AUTO_INCREMENT for table `event_assignment_tbl`
--
ALTER TABLE `event_assignment_tbl`
  MODIFY `assignment_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=14;

--
-- AUTO_INCREMENT for table `event_items_tbl`
--
ALTER TABLE `event_items_tbl`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `event_location_tbl`
--
ALTER TABLE `event_location_tbl`
  MODIFY `location_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=23;

--
-- AUTO_INCREMENT for table `event_tbl`
--
ALTER TABLE `event_tbl`
  MODIFY `event_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=17;

--
-- AUTO_INCREMENT for table `feedback_tbl`
--
ALTER TABLE `feedback_tbl`
  MODIFY `feedback_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=37;

--
-- AUTO_INCREMENT for table `menu_tbl`
--
ALTER TABLE `menu_tbl`
  MODIFY `menu_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=21;

--
-- AUTO_INCREMENT for table `package_details_tbl`
--
ALTER TABLE `package_details_tbl`
  MODIFY `package_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `package_offered_tbl`
--
ALTER TABLE `package_offered_tbl`
  MODIFY `package_offered_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=15;

--
-- AUTO_INCREMENT for table `payment_tbl`
--
ALTER TABLE `payment_tbl`
  MODIFY `payment_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT for table `user_tbl`
--
ALTER TABLE `user_tbl`
  MODIFY `user_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=14;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `booking_tbl`
--
ALTER TABLE `booking_tbl`
  ADD CONSTRAINT `booking_tbl_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `user_tbl` (`user_id`),
  ADD CONSTRAINT `booking_tbl_ibfk_2` FOREIGN KEY (`event_id`) REFERENCES `event_tbl` (`event_id`),
  ADD CONSTRAINT `booking_tbl_ibfk_3` FOREIGN KEY (`package_details_id`) REFERENCES `package_details_tbl` (`package_id`),
  ADD CONSTRAINT `booking_tbl_ibfk_4` FOREIGN KEY (`location_id`) REFERENCES `event_location_tbl` (`location_id`);

--
-- Constraints for table `event_assignment_tbl`
--
ALTER TABLE `event_assignment_tbl`
  ADD CONSTRAINT `event_assignment_tbl_ibfk_1` FOREIGN KEY (`booking_id`) REFERENCES `booking_tbl` (`booking_id`) ON DELETE CASCADE,
  ADD CONSTRAINT `event_assignment_tbl_ibfk_2` FOREIGN KEY (`employee_id`) REFERENCES `employee_tbl` (`employee_id`) ON DELETE CASCADE;

--
-- Constraints for table `event_items_tbl`
--
ALTER TABLE `event_items_tbl`
  ADD CONSTRAINT `event_items_tbl_ibfk_1` FOREIGN KEY (`event_id`) REFERENCES `event_tbl` (`event_id`) ON DELETE CASCADE,
  ADD CONSTRAINT `event_items_tbl_ibfk_2` FOREIGN KEY (`item_id`) REFERENCES `catering_items_tbl` (`item_id`) ON DELETE CASCADE;

--
-- Constraints for table `feedback_tbl`
--
ALTER TABLE `feedback_tbl`
  ADD CONSTRAINT `feedback_tbl_ibfk_1` FOREIGN KEY (`booking_id`) REFERENCES `booking_tbl` (`booking_id`) ON DELETE CASCADE;

--
-- Constraints for table `package_offered_tbl`
--
ALTER TABLE `package_offered_tbl`
  ADD CONSTRAINT `fk_package_menu_menu` FOREIGN KEY (`menu_id`) REFERENCES `menu_tbl` (`menu_id`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_package_menu_package` FOREIGN KEY (`package_id`) REFERENCES `package_details_tbl` (`package_id`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Constraints for table `payment_tbl`
--
ALTER TABLE `payment_tbl`
  ADD CONSTRAINT `payment_tbl_ibfk_1` FOREIGN KEY (`booking_id`) REFERENCES `booking_tbl` (`booking_id`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
