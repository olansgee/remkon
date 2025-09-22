-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Sep 09, 2025 at 03:17 PM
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
-- Database: `remkon_final`
--

-- --------------------------------------------------------

--
-- Table structure for table `balance_payments`
--

CREATE TABLE `balance_payments` (
  `id` int(11) NOT NULL,
  `original_sale_id` int(11) NOT NULL,
  `amount` decimal(10,2) NOT NULL,
  `payment_date` datetime NOT NULL DEFAULT current_timestamp(),
  `cashier_id` int(11) NOT NULL,
  `receipt_reference` varchar(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `customers`
--

CREATE TABLE `customers` (
  `id` int(11) NOT NULL,
  `name` varchar(255) NOT NULL,
  `phone` varchar(50) DEFAULT NULL,
  `email` varchar(255) DEFAULT NULL,
  `address` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `customers`
--

INSERT INTO `customers` (`id`, `name`, `phone`, `email`, `address`) VALUES
(1, 'Walk-in Customer', '', NULL, NULL);

-- --------------------------------------------------------

--
-- Table structure for table `products`
--

CREATE TABLE `products` (
  `id` int(11) NOT NULL,
  `product_name` varchar(255) NOT NULL,
  `product_description` text DEFAULT NULL,
  `category` varchar(100) DEFAULT NULL,
  `cost_price` decimal(10,2) NOT NULL DEFAULT 0.00,
  `price` decimal(10,2) NOT NULL,
  `stock_quantity` int(11) NOT NULL DEFAULT 0,
  `barcode` varchar(255) DEFAULT NULL,
  `pieces_per_carton` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `products`
--

INSERT INTO `products` (`id`, `product_name`, `product_description`, `category`, `cost_price`, `price`, `stock_quantity`, `barcode`, `pieces_per_carton`) VALUES
(1, '33 BOTTLE', NULL, NULL, 0.00, 0.00, 0, NULL, NULL),
(2, '33 CAN', NULL, NULL, 0.00, 0.00, 0, NULL, NULL),
(3, '4ROUND BITTE', NULL, NULL, 0.00, 0.00, 0, NULL, NULL),
(4, '4TH STREET', NULL, NULL, 0.00, 0.00, 0, NULL, NULL),
(5, '501 BRANDY', NULL, NULL, 0.00, 0.00, 0, NULL, NULL),
(6, '5ALIVE BS', NULL, NULL, 0.00, 0.00, 0, NULL, NULL),
(7, '5ALIVE SS', NULL, NULL, 0.00, 0.00, 0, NULL, NULL),
(8, '7UP', NULL, NULL, 5800.00, 6960.00, -46, NULL, NULL),
(9, '8 PM BIG', NULL, NULL, 4000.00, 4500.00, 411, NULL, NULL),
(10, '9JA SACHET', NULL, NULL, 0.00, 0.00, 0, NULL, NULL),
(11, 'ACTION 10CL PET', NULL, NULL, 15000.00, 18000.00, -1, NULL, NULL),
(12, 'ACTION 20CL PET', NULL, NULL, 0.00, 0.00, 0, NULL, NULL),
(13, 'ACTION BS', NULL, NULL, 0.00, 0.00, 0, NULL, NULL),
(14, 'ACTION SACHET', NULL, NULL, 0.00, 0.00, 0, NULL, NULL),
(15, 'ACTION SS', NULL, NULL, 0.00, 0.00, 0, NULL, NULL),
(16, 'ACTIVE 1LTR', NULL, NULL, 0.00, 0.00, 0, NULL, NULL),
(17, 'ACTIVE CAN', NULL, NULL, 0.00, 0.00, 0, NULL, NULL),
(18, 'AKTIV MILK', NULL, NULL, 0.00, 0.00, 0, NULL, NULL),
(19, 'AMBER', NULL, NULL, 9000.00, 9500.00, -13, NULL, NULL),
(20, 'AMERI COLA BS', NULL, NULL, 0.00, 0.00, 0, NULL, NULL),
(21, 'AMERI COLA SS', NULL, NULL, 0.00, 0.00, 0, NULL, NULL),
(22, 'ANDRE ROSE', NULL, NULL, 0.00, 0.00, 0, NULL, NULL),
(23, 'APPERITO 37.5CL', NULL, NULL, 0.00, 0.00, 0, NULL, NULL),
(24, 'AQUAVIE WATER', NULL, NULL, 0.00, 0.00, 0, NULL, NULL),
(25, 'ASHANTI BITTER', NULL, NULL, 0.00, 0.00, 0, NULL, NULL),
(26, 'ASSIGNMENT', NULL, NULL, 0.00, 0.00, 0, NULL, NULL),
(27, 'AZZAMAN BITTER', NULL, NULL, 0.00, 0.00, 0, NULL, NULL),
(28, 'B', NULL, NULL, 0.00, 0.00, 0, NULL, NULL),
(29, 'BABY OKU', NULL, NULL, 0.00, 0.00, 0, NULL, NULL),
(30, 'BABYOKU SACH', NULL, NULL, 0.00, 0.00, 0, NULL, NULL),
(31, 'BACCHUS BS', NULL, NULL, 0.00, 0.00, 0, NULL, NULL),
(32, 'BACCHUS SS', NULL, NULL, 0.00, 0.00, 0, NULL, NULL),
(33, 'BAILEYS', NULL, NULL, 0.00, 0.00, 0, NULL, NULL),
(34, 'BAJINOTU', NULL, NULL, 0.00, 0.00, 0, NULL, NULL),
(35, 'BALLAMO PET', NULL, NULL, 0.00, 0.00, 0, NULL, NULL),
(36, 'BALLAMOUR SACH', NULL, NULL, 0.00, 0.00, 0, NULL, NULL),
(37, 'BARON', NULL, NULL, 0.00, 0.00, 0, NULL, NULL),
(38, 'BARON DE LION', NULL, NULL, 0.00, 0.00, 0, NULL, NULL),
(39, 'BEST CRM BS', NULL, NULL, 0.00, 0.00, 0, NULL, NULL),
(40, 'BEST CRM PET', NULL, NULL, 0.00, 0.00, 0, NULL, NULL),
(41, 'BEST CRM SACH', NULL, NULL, 0.00, 0.00, 0, NULL, NULL),
(42, 'BEST CRM SS', NULL, NULL, 0.00, 0.00, 0, NULL, NULL),
(43, 'BEST GIN BS', NULL, NULL, 0.00, 0.00, 0, NULL, NULL),
(44, 'BEST GIN SACH', NULL, NULL, 0.00, 0.00, 0, NULL, NULL),
(45, 'BEST GIN SS', NULL, NULL, 0.00, 0.00, 0, NULL, NULL),
(46, 'BEST VARIETY', NULL, NULL, 0.00, 0.00, 0, NULL, NULL),
(47, 'BEST WHISK BS', NULL, NULL, 0.00, 0.00, 0, NULL, NULL),
(48, 'BEST WHISK SS', NULL, NULL, 0.00, 0.00, 0, NULL, NULL),
(49, 'BEST WHSK PET', NULL, NULL, 0.00, 0.00, 0, NULL, NULL),
(50, 'BETA GIN BOTTLE', NULL, NULL, 0.00, 0.00, 0, NULL, NULL),
(51, 'BETA GIN PET 75CL', NULL, NULL, 0.00, 0.00, 0, NULL, NULL),
(52, 'BIG BEN BS', NULL, NULL, 0.00, 0.00, 0, NULL, NULL),
(53, 'BIG BEN SACHET', NULL, NULL, 0.00, 0.00, 0, NULL, NULL),
(54, 'BIG BEN SS', NULL, NULL, 0.00, 0.00, 0, NULL, NULL),
(55, 'BIG EVA', NULL, NULL, 0.00, 0.00, 0, NULL, NULL),
(56, 'BIGI BS', NULL, NULL, 0.00, 0.00, 0, NULL, NULL),
(57, 'BIGI SS', NULL, NULL, 0.00, 0.00, 0, NULL, NULL),
(58, 'BIGI WATER', NULL, NULL, 0.00, 0.00, 0, NULL, NULL),
(59, 'BLACK BULLET', NULL, NULL, 0.00, 0.00, 0, NULL, NULL),
(60, 'BLACK IMPERIAL', NULL, NULL, 0.00, 0.00, 0, NULL, NULL),
(61, 'BLACK ISLAND 10CL PET', NULL, NULL, 0.00, 0.00, 0, NULL, NULL),
(62, 'BLACK ISLAND 20CL', NULL, NULL, 0.00, 0.00, 0, NULL, NULL),
(63, 'BLACK ISLAND BS', NULL, NULL, 0.00, 0.00, 0, NULL, NULL),
(64, 'BLACKWOOD', NULL, NULL, 0.00, 0.00, 0, NULL, NULL),
(65, 'BLACKWOOD PET', NULL, NULL, 0.00, 0.00, 0, NULL, NULL),
(66, 'BLUE BULLET', NULL, NULL, 0.00, 0.00, 0, NULL, NULL),
(67, 'BLUE EVER', NULL, NULL, 0.00, 0.00, 0, NULL, NULL),
(68, 'BLUE EVER GIN', NULL, NULL, 0.00, 0.00, 0, NULL, NULL),
(69, 'BOBO STAR', NULL, NULL, 0.00, 0.00, 0, NULL, NULL),
(70, 'BOOM', NULL, NULL, 0.00, 0.00, 0, NULL, NULL),
(71, 'BRAMRAJ WATER', NULL, NULL, 0.00, 0.00, 0, NULL, NULL),
(72, 'BUDWEISER BOTTLE', NULL, NULL, 0.00, 0.00, 0, NULL, NULL),
(73, 'BULL GIN 10CL PET', NULL, NULL, 0.00, 0.00, 0, NULL, NULL),
(74, 'BULL GIN 70CL', NULL, NULL, 0.00, 0.00, 0, NULL, NULL),
(75, 'BULL GIN SACHET', NULL, NULL, 0.00, 0.00, 0, NULL, NULL),
(76, 'CACHEOUT', NULL, NULL, 0.00, 0.00, 0, NULL, NULL),
(77, 'CALYPSO PASSION', NULL, NULL, 0.00, 0.00, 0, NULL, NULL),
(78, 'CAMEL BS', NULL, NULL, 0.00, 0.00, 0, NULL, NULL),
(79, 'CAMEL PET', NULL, NULL, 0.00, 0.00, 0, NULL, NULL),
(80, 'CAMPARI BS', NULL, NULL, 0.00, 0.00, 0, NULL, NULL),
(81, 'CAMPARI SS', NULL, NULL, 0.00, 0.00, 0, NULL, NULL),
(82, 'CAPT 3CL SACH', NULL, NULL, 0.00, 0.00, 0, NULL, NULL),
(83, 'CAPT 5CL SACH', NULL, NULL, 0.00, 0.00, 0, NULL, NULL),
(84, 'CAPTAIN BS', NULL, NULL, 0.00, 0.00, 0, NULL, NULL),
(85, 'CAPTAIN MORGAN BS', NULL, NULL, 0.00, 0.00, 0, NULL, NULL),
(86, 'CAPTAIN MORGAN SS', NULL, NULL, 0.00, 0.00, 0, NULL, NULL),
(87, 'CAPTAIN PET 10CL', NULL, NULL, 0.00, 0.00, 0, NULL, NULL),
(88, 'CAPTAIN PET 20CL', NULL, NULL, 0.00, 0.00, 0, NULL, NULL),
(89, 'CHAMDOR', NULL, NULL, 0.00, 0.00, 0, NULL, NULL),
(90, 'CHELLA GIN', NULL, NULL, 0.00, 0.00, 0, NULL, NULL),
(91, 'CHELSEA 10CL', NULL, NULL, 0.00, 0.00, 0, NULL, NULL),
(92, 'CHELSEA 20CL', NULL, NULL, 0.00, 0.00, 0, NULL, NULL),
(93, 'CHELSEA 75CL', NULL, NULL, 0.00, 0.00, 0, NULL, NULL),
(94, 'CHELSEA SACH', NULL, NULL, 0.00, 0.00, 0, NULL, NULL),
(95, 'CHELSEA SS', NULL, NULL, 0.00, 0.00, 0, NULL, NULL),
(96, 'CLIMAX PET', NULL, NULL, 0.00, 0.00, 0, NULL, NULL),
(97, 'COCO SAMBA', NULL, NULL, 0.00, 0.00, 0, NULL, NULL),
(98, 'COKE BOTTLE 50CL', NULL, NULL, 0.00, 0.00, 0, NULL, NULL),
(99, 'COKE CAN', NULL, NULL, 0.00, 0.00, 0, NULL, NULL),
(100, 'COKE PET', NULL, NULL, 0.00, 0.00, 0, NULL, NULL),
(101, 'COKE SS', NULL, NULL, 0.00, 0.00, 0, NULL, NULL),
(102, 'COMMODORE BS', NULL, NULL, 0.00, 0.00, 0, NULL, NULL),
(103, 'COMMODORE SS', NULL, NULL, 0.00, 0.00, 0, NULL, NULL),
(104, 'CONFAM  10CL PET', NULL, NULL, 0.00, 0.00, 0, NULL, NULL),
(105, 'CONFAM  SACHET', NULL, NULL, 0.00, 0.00, 0, NULL, NULL),
(106, 'CONFAM BITTERS 20CL', NULL, NULL, 0.00, 0.00, 0, NULL, NULL),
(107, 'CONFAM BS', NULL, NULL, 0.00, 0.00, 0, NULL, NULL),
(108, 'CREMICA SACH', NULL, NULL, 0.00, 0.00, 0, NULL, NULL),
(109, 'D RIDER', NULL, NULL, 0.00, 0.00, 0, NULL, NULL),
(110, 'DAGRIN SACH', NULL, NULL, 0.00, 0.00, 0, NULL, NULL),
(111, 'DAY BREAK SAC', NULL, NULL, 0.00, 0.00, 0, NULL, NULL),
(112, 'DAYBREAK PET', NULL, NULL, 0.00, 0.00, 0, NULL, NULL),
(113, 'DELUX  REGAL 75CL', NULL, NULL, 0.00, 0.00, 0, NULL, NULL),
(114, 'DELUX REGAL FREE', NULL, NULL, 0.00, 0.00, 0, NULL, NULL),
(115, 'DELUX REGAL PET X 40', NULL, NULL, 0.00, 0.00, 0, NULL, NULL),
(116, 'DELUXE REGAL SACHET', NULL, NULL, 0.00, 0.00, 0, NULL, NULL),
(117, 'DEROK  SACHET', NULL, NULL, 0.00, 0.00, 0, NULL, NULL),
(118, 'DEROK 10CL', NULL, NULL, 0.00, 0.00, 0, NULL, NULL),
(119, 'DEROK 20CL', NULL, NULL, 0.00, 0.00, 0, NULL, NULL),
(120, 'DEROK 37.5CL', NULL, NULL, 0.00, 0.00, 0, NULL, NULL),
(121, 'DEROK BS', NULL, NULL, 0.00, 0.00, 0, NULL, NULL),
(122, 'DEROK CHOCO', NULL, NULL, 0.00, 0.00, 0, NULL, NULL),
(123, 'DESPIRADO 44CL CAN', NULL, NULL, 0.00, 0.00, 0, NULL, NULL),
(124, 'DESPRADO 33CLCAN', NULL, NULL, 0.00, 0.00, 0, NULL, NULL),
(125, 'DEVANA', NULL, NULL, 0.00, 0.00, 0, NULL, NULL),
(126, 'DEVANA BS', NULL, NULL, 0.00, 0.00, 0, NULL, NULL),
(127, 'DINO', NULL, NULL, 0.00, 0.00, 0, NULL, NULL),
(128, 'DOODADA BITTER', NULL, NULL, 0.00, 0.00, 0, NULL, NULL),
(129, 'DUBIC MALT', NULL, NULL, 0.00, 0.00, 0, NULL, NULL),
(130, 'DUDU YOUGH', NULL, NULL, 0.00, 0.00, 0, NULL, NULL),
(131, 'EAGLE CUP', NULL, NULL, 0.00, 0.00, 0, NULL, NULL),
(132, 'EAGLE ORD', NULL, NULL, 0.00, 0.00, 0, NULL, NULL),
(133, 'EAGLE SACHET', NULL, NULL, 0.00, 0.00, 0, NULL, NULL),
(134, 'ELDERS BS', NULL, NULL, 0.00, 0.00, 0, NULL, NULL),
(135, 'ELDERS SACHET', NULL, NULL, 0.00, 0.00, 0, NULL, NULL),
(136, 'ELDERS SS', NULL, NULL, 0.00, 0.00, 0, NULL, NULL),
(137, 'EMA\'S DRINK', NULL, NULL, 0.00, 0.00, 0, NULL, NULL),
(138, 'ERUJEJE', NULL, NULL, 0.00, 0.00, 0, NULL, NULL),
(139, 'EXOTIC CAN', NULL, NULL, 0.00, 0.00, 0, NULL, NULL),
(140, 'FAAJI BITTER', NULL, NULL, 0.00, 0.00, 0, NULL, NULL),
(141, 'FANTA', NULL, NULL, 0.00, 0.00, 0, NULL, NULL),
(142, 'FAROUS CAN', NULL, NULL, 0.00, 0.00, 0, NULL, NULL),
(143, 'FEARLESS', NULL, NULL, 0.00, 0.00, 0, NULL, NULL),
(144, 'FEKOMI BITTERS', NULL, NULL, 0.00, 0.00, 0, NULL, NULL),
(145, 'FENZA BITTER', NULL, NULL, 0.00, 0.00, 0, NULL, NULL),
(146, 'FENZA BS', NULL, NULL, 0.00, 0.00, 0, NULL, NULL),
(147, 'FENZA GIN PET', NULL, NULL, 0.00, 0.00, 0, NULL, NULL),
(148, 'FENZA GIN SS', NULL, NULL, 0.00, 0.00, 0, NULL, NULL),
(149, 'FIREMORE BRANDY', NULL, NULL, 0.00, 0.00, 0, NULL, NULL),
(150, 'FOUR COUS FLV', NULL, NULL, 0.00, 0.00, 0, NULL, NULL),
(151, 'FOUR COUSIN RED', NULL, NULL, 0.00, 0.00, 0, NULL, NULL),
(152, 'FRESHYO PET', NULL, NULL, 0.00, 0.00, 0, NULL, NULL),
(153, 'FRESYO 115ML', NULL, NULL, 0.00, 0.00, 0, NULL, NULL),
(154, 'FRUTA PET', NULL, NULL, 0.00, 0.00, 0, NULL, NULL),
(155, 'GANUSI', NULL, NULL, 0.00, 0.00, 0, NULL, NULL),
(156, 'GBE BODYE', NULL, NULL, 0.00, 0.00, 0, NULL, NULL),
(157, 'GBEFUN BITT', NULL, NULL, 0.00, 0.00, 0, NULL, NULL),
(158, 'GBOINGBOIN', NULL, NULL, 0.00, 0.00, 0, NULL, NULL),
(159, 'GEAR ONE', NULL, NULL, 0.00, 0.00, 0, NULL, NULL),
(160, 'GEAR ONE PLUS', NULL, NULL, 0.00, 0.00, 0, NULL, NULL),
(161, 'GHAN PET', NULL, NULL, 0.00, 0.00, 0, NULL, NULL),
(162, 'GOLDBERG BOTT', NULL, NULL, 0.00, 0.00, 0, NULL, NULL),
(163, 'GOLDBERG CAN', NULL, NULL, 0.00, 0.00, 0, NULL, NULL),
(164, 'GOODFATHER', NULL, NULL, 0.00, 0.00, 0, NULL, NULL),
(165, 'GORDON BS FLA', NULL, NULL, 0.00, 0.00, 0, NULL, NULL),
(166, 'GORDONS BS', NULL, NULL, 0.00, 0.00, 0, NULL, NULL),
(167, 'GORDONS MED', NULL, NULL, 0.00, 0.00, 0, NULL, NULL),
(168, 'GORDS MED FLA', NULL, NULL, 0.00, 0.00, 0, NULL, NULL),
(169, 'GROSS WINE', NULL, NULL, 0.00, 0.00, 0, NULL, NULL),
(170, 'GUINNESS STOUT CAN', NULL, NULL, 0.00, 0.00, 0, NULL, NULL),
(171, 'GULDER BOTTLE', NULL, NULL, 0.00, 0.00, 0, NULL, NULL),
(172, 'GULDER CAN', NULL, NULL, 0.00, 0.00, 0, NULL, NULL),
(173, 'HAVILAH YOUGHURT', NULL, NULL, 0.00, 0.00, 0, NULL, NULL),
(174, 'HEINEKEN BOT', NULL, NULL, 0.00, 0.00, 0, NULL, NULL),
(175, 'HEINEKEN CAN', NULL, NULL, 0.00, 0.00, 0, NULL, NULL),
(176, 'HEINEKEN CAN 50CL', NULL, NULL, 0.00, 0.00, 0, NULL, NULL),
(177, 'HOLLADIA 315', NULL, NULL, 0.00, 0.00, 0, NULL, NULL),
(178, 'HOLLAND 500ML', NULL, NULL, 0.00, 0.00, 0, NULL, NULL),
(179, 'HOLLANDIA 1LTR', NULL, NULL, 0.00, 0.00, 0, NULL, NULL),
(180, 'IGBOYA BITTER', NULL, NULL, 0.00, 0.00, 0, NULL, NULL),
(181, 'IMPERIAL  BS', NULL, NULL, 0.00, 0.00, 0, NULL, NULL),
(182, 'IMPERIAL SS', NULL, NULL, 0.00, 0.00, 0, NULL, NULL),
(183, 'IVORY CREAM 20CL PET', NULL, NULL, 0.00, 0.00, 0, NULL, NULL),
(184, 'IVORY CRM SACHET', NULL, NULL, 0.00, 0.00, 0, NULL, NULL),
(185, 'JACK DANIELS', NULL, NULL, 0.00, 0.00, 0, NULL, NULL),
(186, 'JACK WILLAIM', NULL, NULL, 0.00, 0.00, 0, NULL, NULL),
(187, 'JAGUNLABI BITTERS', NULL, NULL, 0.00, 0.00, 0, NULL, NULL),
(188, 'JAMESON', NULL, NULL, 0.00, 0.00, 0, NULL, NULL),
(189, 'JAPATA', NULL, NULL, 0.00, 0.00, 0, NULL, NULL),
(190, 'JEKOMO', NULL, NULL, 0.00, 0.00, 0, NULL, NULL),
(191, 'JOVEN BS', NULL, NULL, 0.00, 0.00, 0, NULL, NULL),
(192, 'K1 FLUSH PET', NULL, NULL, 0.00, 0.00, 0, NULL, NULL),
(193, 'K1 FLUSHER SS', NULL, NULL, 0.00, 0.00, 0, NULL, NULL),
(194, 'K1 GIN PET', NULL, NULL, 0.00, 0.00, 0, NULL, NULL),
(195, 'K1 GIN SOLO', NULL, NULL, 0.00, 0.00, 0, NULL, NULL),
(196, 'K1 SACH', NULL, NULL, 0.00, 0.00, 0, NULL, NULL),
(197, 'KAGOR', NULL, NULL, 0.00, 0.00, 0, NULL, NULL),
(198, 'KAKARAKA PET', NULL, NULL, 0.00, 0.00, 0, NULL, NULL),
(199, 'KAKARAKA SACH', NULL, NULL, 0.00, 0.00, 0, NULL, NULL),
(200, 'KIBOROKI', NULL, NULL, 0.00, 0.00, 0, NULL, NULL),
(201, 'KING GIN', NULL, NULL, 0.00, 0.00, 0, NULL, NULL),
(202, 'KINGS KESTREL', NULL, NULL, 0.00, 0.00, 0, NULL, NULL),
(203, 'KOMANDO BS', NULL, NULL, 0.00, 0.00, 0, NULL, NULL),
(204, 'KOMANDO SS', NULL, NULL, 0.00, 0.00, 0, NULL, NULL),
(205, 'KONDO OGA', NULL, NULL, 0.00, 0.00, 0, NULL, NULL),
(206, 'KONTRYMAN', NULL, NULL, 0.00, 0.00, 0, NULL, NULL),
(207, 'KORECT 20CL', NULL, NULL, 0.00, 0.00, 0, NULL, NULL),
(208, 'KORECT BITT BS', NULL, NULL, 0.00, 0.00, 0, NULL, NULL),
(209, 'KORECT FREE', NULL, NULL, 0.00, 0.00, 0, NULL, NULL),
(210, 'KORECT SACHET', NULL, NULL, 0.00, 0.00, 0, NULL, NULL),
(211, 'KRUSH', NULL, NULL, 0.00, 0.00, 0, NULL, NULL),
(212, 'LACASERA BS', NULL, NULL, 0.00, 0.00, 0, NULL, NULL),
(213, 'LACASERA SS', NULL, NULL, 0.00, 0.00, 0, NULL, NULL),
(214, 'LACOCO PPLE', NULL, NULL, 0.00, 0.00, 0, NULL, NULL),
(215, 'LACOCO WISKY', NULL, NULL, 0.00, 0.00, 0, NULL, NULL),
(216, 'LONG JACK BS', NULL, NULL, 0.00, 0.00, 0, NULL, NULL),
(217, 'LONG JACK PET', NULL, NULL, 0.00, 0.00, 0, NULL, NULL),
(218, 'LONG JACK SACH', NULL, NULL, 0.00, 0.00, 0, NULL, NULL),
(219, 'LONG RIDER 20CL', NULL, NULL, 0.00, 0.00, 0, NULL, NULL),
(220, 'LONG RIDER BS', NULL, NULL, 0.00, 0.00, 0, NULL, NULL),
(221, 'LONG RIDER SACH', NULL, NULL, 0.00, 0.00, 0, NULL, NULL),
(222, 'LORD COCKTAIL', NULL, NULL, 0.00, 0.00, 0, NULL, NULL),
(223, 'LORDS BS', NULL, NULL, 0.00, 0.00, 0, NULL, NULL),
(224, 'LORDS CHOCOLATE BIG', NULL, NULL, 0.00, 0.00, 0, NULL, NULL),
(225, 'LORDS SS', NULL, NULL, 0.00, 0.00, 0, NULL, NULL),
(226, 'LOUD WHISKY', NULL, NULL, 0.00, 0.00, 0, NULL, NULL),
(227, 'LOUDS BS', NULL, NULL, 0.00, 0.00, 0, NULL, NULL),
(228, 'LOUDS PET', NULL, NULL, 0.00, 0.00, 0, NULL, NULL),
(229, 'LOUDS SS', NULL, NULL, 0.00, 0.00, 0, NULL, NULL),
(230, 'MAFIA', NULL, NULL, 0.00, 0.00, 0, NULL, NULL),
(231, 'MAGIC MOMENT BS', NULL, NULL, 0.00, 0.00, 0, NULL, NULL),
(232, 'MAGO GIN BS', NULL, NULL, 0.00, 0.00, 0, NULL, NULL),
(233, 'MAGO GIN PET', NULL, NULL, 0.00, 0.00, 0, NULL, NULL),
(234, 'MAGO GIN SS', NULL, NULL, 0.00, 0.00, 0, NULL, NULL),
(235, 'MAKOSSA', NULL, NULL, 0.00, 0.00, 0, NULL, NULL),
(236, 'MAKOSSA SACH', NULL, NULL, 0.00, 0.00, 0, NULL, NULL),
(237, 'MALTINA CAN', NULL, NULL, 0.00, 0.00, 0, NULL, NULL),
(238, 'MALTINA PET', NULL, NULL, 0.00, 0.00, 0, NULL, NULL),
(239, 'MAMA 90', NULL, NULL, 0.00, 0.00, 0, NULL, NULL),
(240, 'MANPOWER', NULL, NULL, 0.00, 0.00, 0, NULL, NULL),
(241, 'MARTEL VS', NULL, NULL, 0.00, 0.00, 0, NULL, NULL),
(242, 'MARVELLAB', NULL, NULL, 0.00, 0.00, 0, NULL, NULL),
(243, 'MAXIMA BS', NULL, NULL, 0.00, 0.00, 0, NULL, NULL),
(244, 'MAXIMA GIN SAC', NULL, NULL, 0.00, 0.00, 0, NULL, NULL),
(245, 'MERIDIAN CLUB', NULL, NULL, 0.00, 0.00, 0, NULL, NULL),
(246, 'MIRINDA', NULL, NULL, 0.00, 0.00, 0, NULL, NULL),
(247, 'MONSTER', NULL, NULL, 0.00, 0.00, 0, NULL, NULL),
(248, 'MR V', NULL, NULL, 0.00, 0.00, 0, NULL, NULL),
(249, 'NANPA', NULL, NULL, 0.00, 0.00, 0, NULL, NULL),
(250, 'NIGHT CHARG', NULL, NULL, 0.00, 0.00, 0, NULL, NULL),
(251, 'NIRVANA WATER', NULL, NULL, 0.00, 0.00, 0, NULL, NULL),
(252, 'NOMOPA BITTERS', NULL, NULL, 0.00, 0.00, 0, NULL, NULL),
(253, 'NUTRI CAFE', NULL, NULL, 0.00, 0.00, 0, NULL, NULL),
(254, 'NUTRI CHOCO', NULL, NULL, 0.00, 0.00, 0, NULL, NULL),
(255, 'NUTRI MILK', NULL, NULL, 0.00, 0.00, 0, NULL, NULL),
(256, 'NUTR-YO', NULL, NULL, 0.00, 0.00, 0, NULL, NULL),
(257, 'OBA IDAN', NULL, NULL, 0.00, 0.00, 0, NULL, NULL),
(258, 'ODOGWU BITTER', NULL, NULL, 0.00, 0.00, 0, NULL, NULL),
(259, 'OGORO GIN', NULL, NULL, 0.00, 0.00, 0, NULL, NULL),
(260, 'OLD GOLD', NULL, NULL, 0.00, 0.00, 0, NULL, NULL),
(261, 'OLD KENT WHISKEY', NULL, NULL, 0.00, 0.00, 0, NULL, NULL),
(262, 'OLD POT SACHET', NULL, NULL, 0.00, 0.00, 0, NULL, NULL),
(263, 'OLOJA BITTERS', NULL, NULL, 0.00, 0.00, 0, NULL, NULL),
(264, 'OMELCA TEQUILA', NULL, NULL, 0.00, 0.00, 0, NULL, NULL),
(265, 'ORIJIN BS', NULL, NULL, 0.00, 0.00, 0, NULL, NULL),
(266, 'ORIJIN PET', NULL, NULL, 0.00, 0.00, 0, NULL, NULL),
(267, 'ORIJIN SACHET', NULL, NULL, 0.00, 0.00, 0, NULL, NULL),
(268, 'OTI ISALE', NULL, NULL, 0.00, 0.00, 0, NULL, NULL),
(269, 'OTOGE', NULL, NULL, 0.00, 0.00, 0, NULL, NULL),
(270, 'PEPSI', NULL, NULL, 0.00, 0.00, 0, NULL, NULL),
(271, 'PEPSI 50CL', NULL, NULL, 0.00, 0.00, 0, NULL, NULL),
(272, 'PEPSIL40CL', NULL, NULL, 0.00, 0.00, 0, NULL, NULL),
(273, 'POPCOLA', NULL, NULL, 0.00, 0.00, 0, NULL, NULL),
(274, 'POTLUCK BS', NULL, NULL, 0.00, 0.00, 0, NULL, NULL),
(275, 'POTLUCK SACH', NULL, NULL, 0.00, 0.00, 0, NULL, NULL),
(276, 'POWER HORSE', NULL, NULL, 0.00, 0.00, 0, NULL, NULL),
(277, 'PREDATOR', NULL, NULL, 0.00, 0.00, 0, NULL, NULL),
(278, 'RAGABO BITTER', NULL, NULL, 0.00, 0.00, 0, NULL, NULL),
(279, 'RED BULL', NULL, NULL, 0.00, 0.00, 0, NULL, NULL),
(280, 'RED LABEL', NULL, NULL, 0.00, 0.00, 0, NULL, NULL),
(281, 'REGAL GIN PET', NULL, NULL, 0.00, 0.00, 0, NULL, NULL),
(282, 'REGAL GIN SACHET', NULL, NULL, 0.00, 0.00, 0, NULL, NULL),
(283, 'REGAL GINGER PET', NULL, NULL, 0.00, 0.00, 0, NULL, NULL),
(284, 'REGAL GINGER SACHET', NULL, NULL, 0.00, 0.00, 0, NULL, NULL),
(285, 'RESHDEW WATER', NULL, NULL, 0.00, 0.00, 0, NULL, NULL),
(286, 'ROCKET 20CL', NULL, NULL, 0.00, 0.00, 0, NULL, NULL),
(287, 'ROCKET 37.5CL', NULL, NULL, 0.00, 0.00, 0, NULL, NULL),
(288, 'ROCKET 75CL', NULL, NULL, 0.00, 0.00, 0, NULL, NULL),
(289, 'ROCKET SACHET', NULL, NULL, 0.00, 0.00, 0, NULL, NULL),
(290, 'ROJA BITTERS', NULL, NULL, 0.00, 0.00, 0, NULL, NULL),
(291, 'ROYAL CIRC BS', NULL, NULL, 0.00, 0.00, 0, NULL, NULL),
(292, 'ROYAL CIRC SS', NULL, NULL, 0.00, 0.00, 0, NULL, NULL),
(293, 'ROYAL STND 3CL', NULL, NULL, 0.00, 0.00, 0, NULL, NULL),
(294, 'ROYAL STND 5CL', NULL, NULL, 0.00, 0.00, 0, NULL, NULL),
(295, 'ROYAL STND BS', NULL, NULL, 0.00, 0.00, 0, NULL, NULL),
(296, 'S', NULL, NULL, 0.00, 0.00, 0, NULL, NULL),
(297, 'SAPELE', NULL, NULL, 0.00, 0.00, 0, NULL, NULL),
(298, 'SCATTER PET', NULL, NULL, 0.00, 0.00, 0, NULL, NULL),
(299, 'SCORPION SACH', NULL, NULL, 0.00, 0.00, 0, NULL, NULL),
(300, 'SEADON GIN', NULL, NULL, 0.00, 0.00, 0, NULL, NULL),
(301, 'SEAKING BS', NULL, NULL, 0.00, 0.00, 0, NULL, NULL),
(302, 'SEAKING CUP', NULL, NULL, 0.00, 0.00, 0, NULL, NULL),
(303, 'SEAKING SACHET', NULL, NULL, 0.00, 0.00, 0, NULL, NULL),
(304, 'SEAKING SS', NULL, NULL, 0.00, 0.00, 0, NULL, NULL),
(305, 'SEAMAN\'S CLASS', NULL, NULL, 0.00, 0.00, 0, NULL, NULL),
(306, 'SEAMAN\'S PRE', NULL, NULL, 0.00, 0.00, 0, NULL, NULL),
(307, 'SEAMAN\'S ROYALE', NULL, NULL, 0.00, 0.00, 0, NULL, NULL),
(308, 'SEAMAN\'S SACH', NULL, NULL, 0.00, 0.00, 0, NULL, NULL),
(309, 'SENA CREAM', NULL, NULL, 0.00, 0.00, 0, NULL, NULL),
(310, 'SENUEBO', NULL, NULL, 0.00, 0.00, 0, NULL, NULL),
(311, 'SHARP MAN', NULL, NULL, 0.00, 0.00, 0, NULL, NULL),
(312, 'SHINE GIN BS', NULL, NULL, 0.00, 0.00, 0, NULL, NULL),
(313, 'SHINE PET', NULL, NULL, 0.00, 0.00, 0, NULL, NULL),
(314, 'SHINE SS X24', NULL, NULL, 0.00, 0.00, 0, NULL, NULL),
(315, 'SIERRA TEQUILA', NULL, NULL, 0.00, 0.00, 0, NULL, NULL),
(316, 'SKIRT', NULL, NULL, 0.00, 0.00, 0, NULL, NULL),
(317, 'SMIRNO ICE CAN', NULL, NULL, 0.00, 0.00, 0, NULL, NULL),
(318, 'SMIRNOFF  BS', NULL, NULL, 0.00, 0.00, 0, NULL, NULL),
(319, 'SMIRNOFF MED', NULL, NULL, 0.00, 0.00, 0, NULL, NULL),
(320, 'SMIRNOFF SS', NULL, NULL, 0.00, 0.00, 0, NULL, NULL),
(321, 'SOSA BS', NULL, NULL, 0.00, 0.00, 0, NULL, NULL),
(322, 'SOSA SS', NULL, NULL, 0.00, 0.00, 0, NULL, NULL),
(323, 'SPENA PET', NULL, NULL, 0.00, 0.00, 0, NULL, NULL),
(324, 'SPRITE', NULL, NULL, 0.00, 0.00, 0, NULL, NULL),
(325, 'SQUADRON 10CL', NULL, NULL, 0.00, 0.00, 0, NULL, NULL),
(326, 'SQUADRON 20CL', NULL, NULL, 0.00, 0.00, 0, NULL, NULL),
(327, 'SQUADRON BS', NULL, NULL, 0.00, 0.00, 0, NULL, NULL),
(328, 'SQUADRON SACH', NULL, NULL, 0.00, 0.00, 0, NULL, NULL),
(329, 'SQUADRON SS', NULL, NULL, 0.00, 0.00, 0, NULL, NULL),
(330, 'ST LAUREN 75CL', NULL, NULL, 0.00, 0.00, 0, NULL, NULL),
(331, 'STALL PET BS', NULL, NULL, 0.00, 0.00, 0, NULL, NULL),
(332, 'STALLION BS', NULL, NULL, 0.00, 0.00, 0, NULL, NULL),
(333, 'STALLION SACHET', NULL, NULL, 0.00, 0.00, 0, NULL, NULL),
(334, 'STALLION SS', NULL, NULL, 0.00, 0.00, 0, NULL, NULL),
(335, 'STRIKER 20CL', NULL, NULL, 0.00, 0.00, 0, NULL, NULL),
(336, 'STRIKER FREE', NULL, NULL, 0.00, 0.00, 0, NULL, NULL),
(337, 'STRIKER SACH', NULL, NULL, 0.00, 0.00, 0, NULL, NULL),
(338, 'STRIKPET 10CL', NULL, NULL, 0.00, 0.00, 0, NULL, NULL),
(339, 'STRONGGO BS', NULL, NULL, 0.00, 0.00, 0, NULL, NULL),
(340, 'STRONGGO SACH', NULL, NULL, 0.00, 0.00, 0, NULL, NULL),
(341, 'SUCCESS', NULL, NULL, 0.00, 0.00, 0, NULL, NULL),
(342, 'SUPER HONEY', NULL, NULL, 0.00, 0.00, 0, NULL, NULL),
(343, 'TANGO ORANGE', NULL, NULL, 0.00, 0.00, 0, NULL, NULL),
(344, 'TEE KAN LE BITERS', NULL, NULL, 0.00, 0.00, 0, NULL, NULL),
(345, 'TEEM', NULL, NULL, 0.00, 0.00, 0, NULL, NULL),
(346, 'TEEZER', NULL, NULL, 0.00, 0.00, 0, NULL, NULL),
(347, 'TIGRE BOTTLE', NULL, NULL, 0.00, 0.00, 0, NULL, NULL),
(348, 'TOMBO SACHET', NULL, NULL, 0.00, 0.00, 0, NULL, NULL),
(349, 'TOP 20CL', NULL, NULL, 0.00, 0.00, 0, NULL, NULL),
(350, 'TOP GIN', NULL, NULL, 0.00, 0.00, 0, NULL, NULL),
(351, 'TOP ROYALE', NULL, NULL, 0.00, 0.00, 0, NULL, NULL),
(352, 'TOP SACH', NULL, NULL, 0.00, 0.00, 0, NULL, NULL),
(353, 'TROPHY BOTT', NULL, NULL, 0.00, 0.00, 0, NULL, NULL),
(354, 'TROPHY CAN', NULL, NULL, 0.00, 0.00, 0, NULL, NULL),
(355, 'TROPHY STOUT', NULL, NULL, 0.00, 0.00, 0, NULL, NULL),
(356, 'VCOOL', NULL, NULL, 0.00, 0.00, 0, NULL, NULL),
(357, 'VELETA BS', NULL, NULL, 0.00, 0.00, 0, NULL, NULL),
(358, 'VELETA SS', NULL, NULL, 0.00, 0.00, 0, NULL, NULL),
(359, 'VIGOR PET', NULL, NULL, 0.00, 0.00, 0, NULL, NULL),
(360, 'VIGOR SACH', NULL, NULL, 0.00, 0.00, 0, NULL, NULL),
(361, 'VIJU CHOCO', NULL, NULL, 0.00, 0.00, 0, NULL, NULL),
(362, 'VIJU WHEAT', NULL, NULL, 0.00, 0.00, 0, NULL, NULL),
(363, 'VIJU YOGHURT', NULL, NULL, 0.00, 0.00, 0, NULL, NULL),
(364, 'VIJU-MILK', NULL, NULL, 0.00, 0.00, 0, NULL, NULL),
(365, 'VITA MILK', NULL, NULL, 0.00, 0.00, 0, NULL, NULL),
(366, 'VYNCHEZZ BS', NULL, NULL, 0.00, 0.00, 0, NULL, NULL),
(367, 'VYNCHEZZ SS', NULL, NULL, 0.00, 0.00, 0, NULL, NULL),
(368, 'W & B SS', NULL, NULL, 0.00, 0.00, 0, NULL, NULL),
(369, 'W & B TIN', NULL, NULL, 0.00, 0.00, 0, NULL, NULL),
(370, 'W AND B BS', NULL, NULL, 0.00, 0.00, 0, NULL, NULL),
(371, 'WILLIAM BOTT', NULL, NULL, 0.00, 0.00, 0, NULL, NULL),
(372, 'WILLIAM LAWSON', NULL, NULL, 0.00, 0.00, 0, NULL, NULL),
(373, 'XMAN 10CL', NULL, NULL, 0.00, 0.00, 0, NULL, NULL),
(374, 'YAAHU  PET', NULL, NULL, 0.00, 0.00, 0, NULL, NULL),
(375, 'YAAHU SACHET', NULL, NULL, 0.00, 0.00, 0, NULL, NULL),
(376, 'YAGOR CRMPET', NULL, NULL, 0.00, 0.00, 0, NULL, NULL),
(377, 'YAGOR CRMSACH', NULL, NULL, 0.00, 0.00, 0, NULL, NULL),
(378, 'ZAZUU', NULL, NULL, 0.00, 0.00, 0, NULL, NULL);

-- --------------------------------------------------------

--
-- Table structure for table `product_orders`
--

CREATE TABLE `product_orders` (
  `id` int(11) NOT NULL,
  `order_id` varchar(255) DEFAULT NULL,
  `store_id` int(11) NOT NULL,
  `supplier_id` int(11) NOT NULL,
  `product_id` int(11) NOT NULL,
  `quantity` int(11) NOT NULL,
  `rate_cost_per_ctn` decimal(10,2) NOT NULL,
  `total_cost` decimal(10,2) NOT NULL,
  `order_date` date NOT NULL,
  `delivery_status` enum('pending','supplied') NOT NULL DEFAULT 'pending',
  `selling_price_per_carton` decimal(10,2) DEFAULT 0.00,
  `no_of_pieces_per_carton` int(11) DEFAULT 0,
  `cost_per_piece` decimal(10,2) DEFAULT 0.00,
  `selling_price_per_piece` decimal(10,2) DEFAULT 0.00
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `product_orders`
--

INSERT INTO `product_orders` (`id`, `order_id`, `store_id`, `supplier_id`, `product_id`, `quantity`, `rate_cost_per_ctn`, `total_cost`, `order_date`, `delivery_status`, `selling_price_per_carton`, `no_of_pieces_per_carton`, `cost_per_piece`, `selling_price_per_piece`) VALUES
(1, 'ORD-20250813-0001', 1, 1, 11, 35, 15000.00, 525000.00, '2025-08-13', 'supplied', 0.00, 0, 0.00, 0.00),
(2, 'ORD-20250813-0002', 1, 2, 8, 50, 5800.00, 290000.00, '2025-08-13', 'supplied', 0.00, 0, 0.00, 0.00),
(3, 'ORD-20250814-0001', 1, 2, 19, 50, 9000.00, 450000.00, '2025-08-14', 'supplied', 9500.00, 12, 750.00, 800.00),
(7, 'ORD-20250815-0001', 1, 1, 9, 500, 4000.00, 2000000.00, '2025-08-15', 'supplied', 4500.00, 12, 333.33, 400.00);

-- --------------------------------------------------------

--
-- Table structure for table `sales`
--

CREATE TABLE `sales` (
  `id` int(11) NOT NULL,
  `store_id` int(11) NOT NULL,
  `cashier_id` int(11) NOT NULL,
  `customer_id` int(11) DEFAULT NULL,
  `total` decimal(10,2) NOT NULL,
  `amount_paid` decimal(10,2) NOT NULL,
  `balance` decimal(10,2) NOT NULL,
  `payment_method` varchar(20) NOT NULL,
  `sale_date` datetime DEFAULT current_timestamp(),
  `status` enum('fully-paid','to balance') NOT NULL DEFAULT 'to balance'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `sales`
--

INSERT INTO `sales` (`id`, `store_id`, `cashier_id`, `customer_id`, `total`, `amount_paid`, `balance`, `payment_method`, `sale_date`, `status`) VALUES
(2, 1, 2, 1, 323000.00, 323000.00, 0.00, 'cash', '2025-08-14 22:10:14', 'to balance'),
(3, 1, 2, 1, 104400.00, 104400.00, 0.00, 'cash', '2025-08-14 22:14:35', 'to balance'),
(4, 1, 2, 1, 950000.00, 900000.00, -50000.00, 'cash', '2025-08-15 09:25:38', 'to balance'),
(5, 1, 2, 1, 670300.00, 670300.00, 0.00, 'cash', '2025-08-15 09:41:25', 'to balance'),
(6, 1, 2, 1, 457600.00, 400000.00, -57600.00, 'cash', '2025-08-15 12:55:36', 'to balance'),
(7, 1, 2, 1, 142500.00, 140000.00, -2500.00, 'cash', '2025-08-15 15:19:39', 'to balance'),
(8, 1, 2, 1, 142500.00, 140000.00, -2500.00, 'cash', '2025-08-15 15:20:22', 'to balance'),
(9, 1, 2, 1, 22500.00, 15000.00, -7500.00, 'cash', '2025-08-15 16:22:35', 'to balance'),
(10, 1, 2, 1, 48500.00, 40000.00, -8500.00, 'cash', '2025-08-15 16:43:36', 'to balance'),
(11, 1, 2, 1, 31500.00, 31500.00, 0.00, 'cash', '2025-08-15 23:19:04', 'to balance'),
(12, 1, 2, 1, 45000.00, 45000.00, 0.00, 'cash', '2025-08-15 23:44:22', 'to balance'),
(17, 1, 2, 1, 225000.00, 225000.00, 0.00, 'cash', '2025-08-16 01:14:36', 'to balance');

-- --------------------------------------------------------

--
-- Table structure for table `sale_items`
--

CREATE TABLE `sale_items` (
  `id` int(11) NOT NULL,
  `sale_id` int(11) NOT NULL,
  `product_id` int(11) NOT NULL,
  `product_name` varchar(255) NOT NULL,
  `quantity` int(11) NOT NULL,
  `price` decimal(10,2) NOT NULL,
  `unit` varchar(10) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `sale_items`
--

INSERT INTO `sale_items` (`id`, `sale_id`, `product_id`, `product_name`, `quantity`, `price`, `unit`) VALUES
(1, 2, 19, 'AMBER (Carton)', 34, 9500.00, 'ctn'),
(2, 3, 8, '7UP (Carton)', 15, 6960.00, 'ctn'),
(3, 4, 19, 'AMBER (Carton)', 100, 9500.00, 'ctn'),
(4, 5, 8, '7UP (Carton)', 5, 6960.00, 'ctn'),
(5, 5, 11, 'ACTION 10CL PET (Carton)', 20, 18000.00, 'ctn'),
(6, 5, 19, 'AMBER (Carton)', 29, 9500.00, 'ctn'),
(7, 6, 8, '7UP (Piece)', 20, 450.00, 'pcs'),
(8, 6, 8, '7UP (Carton)', 30, 6960.00, 'ctn'),
(9, 6, 11, 'ACTION 10CL PET (Carton)', 10, 18000.00, 'ctn'),
(10, 6, 19, 'AMBER (Carton)', 6, 9500.00, 'ctn'),
(11, 6, 19, 'AMBER (Piece)', 7, 400.00, 'pcs'),
(12, 7, 19, 'AMBER (Carton)', 15, 9500.00, 'ctn'),
(13, 8, 19, 'AMBER (Carton)', 15, 9500.00, 'ctn'),
(14, 9, 9, '8 PM BIG (Carton)', 5, 4500.00, 'ctn'),
(15, 10, 9, '8 PM BIG (Carton)', 10, 4500.00, 'ctn'),
(16, 10, 9, '8 PM BIG (Piece)', 7, 500.00, 'pcs'),
(17, 11, 9, '8 PM BIG (Carton)', 7, 4500.00, 'ctn'),
(18, 12, 9, '8 PM BIG (Carton)', 10, 4500.00, 'ctn'),
(19, 17, 9, '8 PM BIG (Carton)', 50, 4500.00, 'ctn');

-- --------------------------------------------------------

--
-- Table structure for table `stores`
--

CREATE TABLE `stores` (
  `id` int(11) NOT NULL,
  `store_name` varchar(255) NOT NULL,
  `store_location` text DEFAULT NULL,
  `contact_info` varchar(30) NOT NULL,
  `store_head` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `stores`
--

INSERT INTO `stores` (`id`, `store_name`, `store_location`, `contact_info`, `store_head`) VALUES
(1, 'Main Store', 'Ita Ika', '', 'Olajide'),
(2, 'Iberekodo Branch', 'Iberekodo', '', 'Adekunle');

-- --------------------------------------------------------

--
-- Table structure for table `store_inventory`
--

CREATE TABLE `store_inventory` (
  `id` int(11) NOT NULL,
  `store_id` int(11) NOT NULL,
  `product_id` int(11) NOT NULL,
  `quantity` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `store_inventory`
--

INSERT INTO `store_inventory` (`id`, `store_id`, `product_id`, `quantity`) VALUES
(1, 1, 6, 15),
(2, 1, 8, 114);

-- --------------------------------------------------------

--
-- Table structure for table `store_transfers`
--

CREATE TABLE `store_transfers` (
  `id` int(11) NOT NULL,
  `product_id` int(11) NOT NULL,
  `from_store_id` int(11) NOT NULL,
  `to_store_id` int(11) NOT NULL,
  `quantity` int(11) NOT NULL,
  `transfer_date` timestamp NOT NULL DEFAULT current_timestamp(),
  `status` varchar(50) NOT NULL DEFAULT 'completed'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `suppliers`
--

CREATE TABLE `suppliers` (
  `id` int(11) NOT NULL,
  `supplier_name` varchar(255) NOT NULL,
  `supplier_address` text DEFAULT NULL,
  `phone` varchar(50) DEFAULT NULL,
  `email` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `suppliers`
--

INSERT INTO `suppliers` (`id`, `supplier_name`, `supplier_address`, `phone`, `email`) VALUES
(1, 'ABC Company', 'FIMI MONA OLUWA HOUSE\r\nABIOLA WAY ABEOKUTA', '08036357536', 'olansgee@gmail.com'),
(2, 'Anjola Store', 'FIMI MONA OLUWA HOUSE\r\nABIOLA WAY ABEOKUTA', '08062592627', 'adunolaoyetayo@gmail.com');

-- --------------------------------------------------------

--
-- Table structure for table `supplier_products`
--

CREATE TABLE `supplier_products` (
  `id` int(11) NOT NULL,
  `supplier_id` int(11) NOT NULL,
  `product_id` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `username` varchar(50) NOT NULL,
  `password` varchar(255) NOT NULL,
  `full_name` varchar(100) NOT NULL DEFAULT '',
  `email` varchar(100) DEFAULT '',
  `store_id` int(11) DEFAULT 1,
  `role` enum('admin','cashier') NOT NULL DEFAULT 'cashier',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `username`, `password`, `full_name`, `email`, `store_id`, `role`, `created_at`) VALUES
(1, 'admin', '$2y$10$RwSQBySgxNa2/cb2qRex0e5n0tUyz0zWIXWLZLAumYh5wOygTE48K', 'Administrator', '', 1, 'admin', '2025-08-02 23:42:08'),
(2, 'cashier', '$2y$10$UVtubvD0w9Ftd9EUWl0hjeIXMNf4biuPf/43ZCb5rqHFIXmBvZgzm', 'Cashier User', '', 1, 'cashier', '2025-08-02 23:42:08'),
(3, 'Olansgee', '$2y$10$Ci2UqkYQIjbaq294vM/I/OM5S8z70h9Dgq5UoKDTwwzW/a4mYN45q', 'Soneye G. Olanrewaju', 'olansgee@gmail.com', 2, 'cashier', '2025-08-05 13:41:54'),
(8, 'Olansgee1', '$2y$10$Hq9NDGygfjV2AbIOXgEd3em.4461TYRyOk1/ZMWCug3pnTHo53ahy', 'Soneye Adekunle', 'olansgee@yahoo.com', 1, 'cashier', '2025-08-05 13:47:34');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `balance_payments`
--
ALTER TABLE `balance_payments`
  ADD PRIMARY KEY (`id`),
  ADD KEY `original_sale_id` (`original_sale_id`),
  ADD KEY `cashier_id` (`cashier_id`);

--
-- Indexes for table `customers`
--
ALTER TABLE `customers`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `products`
--
ALTER TABLE `products`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `barcode` (`barcode`);

--
-- Indexes for table `product_orders`
--
ALTER TABLE `product_orders`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `order_id` (`order_id`);

--
-- Indexes for table `sales`
--
ALTER TABLE `sales`
  ADD PRIMARY KEY (`id`),
  ADD KEY `store_id` (`store_id`),
  ADD KEY `cashier_id` (`cashier_id`),
  ADD KEY `customer_id` (`customer_id`);

--
-- Indexes for table `sale_items`
--
ALTER TABLE `sale_items`
  ADD PRIMARY KEY (`id`),
  ADD KEY `sale_id` (`sale_id`),
  ADD KEY `product_id` (`product_id`);

--
-- Indexes for table `stores`
--
ALTER TABLE `stores`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `store_inventory`
--
ALTER TABLE `store_inventory`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `store_product` (`store_id`,`product_id`);

--
-- Indexes for table `store_transfers`
--
ALTER TABLE `store_transfers`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `suppliers`
--
ALTER TABLE `suppliers`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `supplier_products`
--
ALTER TABLE `supplier_products`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `supplier_product` (`supplier_id`,`product_id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `username` (`username`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `balance_payments`
--
ALTER TABLE `balance_payments`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `customers`
--
ALTER TABLE `customers`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `products`
--
ALTER TABLE `products`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=379;

--
-- AUTO_INCREMENT for table `product_orders`
--
ALTER TABLE `product_orders`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `sales`
--
ALTER TABLE `sales`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=18;

--
-- AUTO_INCREMENT for table `sale_items`
--
ALTER TABLE `sale_items`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=20;

--
-- AUTO_INCREMENT for table `stores`
--
ALTER TABLE `stores`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `store_inventory`
--
ALTER TABLE `store_inventory`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT for table `store_transfers`
--
ALTER TABLE `store_transfers`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `suppliers`
--
ALTER TABLE `suppliers`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `supplier_products`
--
ALTER TABLE `supplier_products`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `balance_payments`
--
ALTER TABLE `balance_payments`
  ADD CONSTRAINT `balance_payments_ibfk_1` FOREIGN KEY (`original_sale_id`) REFERENCES `sales` (`id`),
  ADD CONSTRAINT `balance_payments_ibfk_2` FOREIGN KEY (`cashier_id`) REFERENCES `users` (`id`);

--
-- Constraints for table `sales`
--
ALTER TABLE `sales`
  ADD CONSTRAINT `sales_ibfk_1` FOREIGN KEY (`store_id`) REFERENCES `stores` (`id`),
  ADD CONSTRAINT `sales_ibfk_2` FOREIGN KEY (`cashier_id`) REFERENCES `users` (`id`),
  ADD CONSTRAINT `sales_ibfk_3` FOREIGN KEY (`customer_id`) REFERENCES `customers` (`id`);

--
-- Constraints for table `sale_items`
--
ALTER TABLE `sale_items`
  ADD CONSTRAINT `sale_items_ibfk_1` FOREIGN KEY (`sale_id`) REFERENCES `sales` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `sale_items_ibfk_2` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
