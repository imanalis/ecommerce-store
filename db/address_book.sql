-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Oct 03, 2025 at 01:47 PM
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
-- Database: `address_book`
--

-- --------------------------------------------------------

--
-- Table structure for table `categories`
--

CREATE TABLE `categories` (
  `id` int(11) NOT NULL,
  `name` varchar(100) DEFAULT NULL,
  `status` enum('active','inactive') DEFAULT 'active'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `categories`
--

INSERT INTO `categories` (`id`, `name`, `status`) VALUES
(1, 'Cosmetics', 'active'),
(2, 'Jewelry', 'active');

-- --------------------------------------------------------

--
-- Table structure for table `contact_messages`
--

CREATE TABLE `contact_messages` (
  `id` int(11) NOT NULL,
  `name` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `subject` varchar(255) NOT NULL,
  `message` text NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `contact_messages`
--

INSERT INTO `contact_messages` (`id`, `name`, `email`, `subject`, `message`, `created_at`) VALUES
(1, 'iman ali', 'imana@gmail.com', 'cart', 'cart is not working', '2025-07-27 20:16:06'),
(2, 'iman ali', 'imana@gmail.com', 'cart', 'cart is not working', '2025-07-27 20:18:28');

-- --------------------------------------------------------

--
-- Table structure for table `orders`
--

CREATE TABLE `orders` (
  `id` int(11) NOT NULL,
  `user_id` int(11) DEFAULT NULL,
  `total` decimal(10,2) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `payment_method` varchar(20) DEFAULT 'cod',
  `payment_status` enum('paid','unpaid') DEFAULT 'unpaid',
  `order_status` enum('pending','completed','cancelled') DEFAULT 'pending',
  `name` varchar(255) DEFAULT NULL,
  `email` varchar(255) DEFAULT NULL,
  `cell_no` varchar(20) DEFAULT NULL,
  `address` text DEFAULT NULL,
  `city` varchar(100) DEFAULT NULL,
  `postal_code` varchar(20) DEFAULT NULL,
  `work_phone` varchar(50) DEFAULT NULL,
  `dob` date DEFAULT NULL,
  `category` varchar(100) DEFAULT NULL,
  `remarks` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `orders`
--

INSERT INTO `orders` (`id`, `user_id`, `total`, `created_at`, `payment_method`, `payment_status`, `order_status`, `name`, `email`, `cell_no`, `address`, `city`, `postal_code`, `work_phone`, `dob`, `category`, `remarks`) VALUES
(12, 3, 9000.00, '2025-07-26 17:51:31', 'cod', 'unpaid', 'pending', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL),
(13, 3, 5000.00, '2025-07-26 18:22:24', 'cod', 'unpaid', 'pending', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL),
(14, 3, 2000.00, '2025-07-27 22:17:05', 'cod', 'unpaid', 'pending', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL),
(15, 3, 4499.99, '2025-07-27 22:51:22', 'cod', 'unpaid', 'pending', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL),
(16, 3, 1900.00, '2025-07-27 23:07:22', 'cod', 'unpaid', 'pending', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL),
(17, 3, 1900.00, '2025-07-27 23:26:19', 'cod', 'unpaid', 'completed', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL),
(18, 3, 2000.00, '2025-07-27 23:36:59', 'cod', 'unpaid', 'cancelled', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL),
(19, 23, 3900.00, '2025-07-28 00:01:15', 'cod', 'unpaid', 'pending', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL),
(20, 23, 1900.00, '2025-07-28 00:05:05', 'cod', 'unpaid', 'pending', 'aliza', 'aliza@gmail.com', 't56667', 'frggh', 'Karachi', '57', NULL, NULL, NULL, NULL),
(21, 3, 2000.00, '2025-07-28 12:51:42', 'cod', 'unpaid', 'pending', 'kazim', 'kazim@email.com', '56677787887888', '1234', 'Karachi', '3345665', NULL, NULL, NULL, NULL),
(22, 3, 1900.00, '2025-07-28 13:10:33', 'card', 'paid', 'pending', 'kazim', 'kazim@email.com', 'fgrtyh', '1234', 'Karachi', 'hnuy', NULL, NULL, NULL, NULL),
(23, 3, 2000.00, '2025-07-28 13:11:05', 'cod', 'unpaid', 'pending', 'kazim', 'kazim@email.com', 'bnn', '1234', 'Karachi', 'bnn', NULL, NULL, NULL, NULL),
(24, 3, 1900.00, '2025-07-28 13:28:16', 'cod', 'unpaid', 'pending', 'kazim', 'kazim@email.com', '5788', '1234', 'Faisalabad', 'ty6788', NULL, NULL, NULL, NULL);

-- --------------------------------------------------------

--
-- Table structure for table `order_details`
--

CREATE TABLE `order_details` (
  `id` int(11) NOT NULL,
  `order_id` int(11) DEFAULT NULL,
  `product_id` int(11) DEFAULT NULL,
  `shade_id` int(11) DEFAULT NULL,
  `quantity` int(11) DEFAULT NULL,
  `price` decimal(10,2) DEFAULT NULL,
  `size_id` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `order_details`
--

INSERT INTO `order_details` (`id`, `order_id`, `product_id`, `shade_id`, `quantity`, `price`, `size_id`) VALUES
(14, 12, 31, 42, 1, 5000.00, NULL),
(15, 12, 35, NULL, 1, 4000.00, 12),
(16, 13, 31, 42, 1, 5000.00, NULL),
(17, 14, 49, NULL, 1, 2000.00, 31),
(18, 15, 30, 40, 1, 4499.99, NULL),
(19, 16, 50, NULL, 1, 1900.00, 32),
(20, 17, 50, NULL, 1, 1900.00, 33),
(21, 18, 49, NULL, 1, 2000.00, 31),
(22, 19, 50, NULL, 1, 1900.00, 32),
(23, 19, 49, NULL, 1, 2000.00, 31),
(24, 20, 50, NULL, 1, 1900.00, 32),
(25, 21, 49, NULL, 1, 2000.00, 31),
(26, 22, 50, NULL, 1, 1900.00, 32),
(27, 23, 49, NULL, 1, 2000.00, 31),
(28, 24, 50, NULL, 1, 1900.00, 32);

-- --------------------------------------------------------

--
-- Table structure for table `products`
--

CREATE TABLE `products` (
  `id` int(11) NOT NULL,
  `name` varchar(100) DEFAULT NULL,
  `description` text DEFAULT NULL,
  `price` decimal(10,2) DEFAULT NULL,
  `category_id` int(11) DEFAULT NULL,
  `image` varchar(255) DEFAULT NULL,
  `subcategory_id` int(11) DEFAULT NULL,
  `status` enum('active','inactive') DEFAULT 'active'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `products`
--

INSERT INTO `products` (`id`, `name`, `description`, `price`, `category_id`, `image`, `subcategory_id`, `status`) VALUES
(11, 'Super Stay Matte Ink® Liquid Lipstick', 'Saturated matte finish long lasting liquid lipstick', 3110.00, 1, 'SuperStayMatteInk_Ecomm_DMI_Packshot_510_CHARMER_4_1500x1500_BrandWebsite.jpg', 1, 'active'),
(12, 'Super Stay Teddy Tint™ LIQUID LIP TINT', 'Blurred matte color for up to 12 hour wear, with no transfer.', 3679.99, 1, 'Maybelline-SUPERSTAY-TEDDY-TINT-50-Wild-at-Heart-041554089066-primary_760x1138.jpg', 1, 'active'),
(13, 'Color Sensational® Ultimatte Slim Lipstick Makeup', 'Color Sensational Ultimatte slim lipstick delivers more intense color with an extreme matte finish and a comfortable, lightweight feel.', 2830.00, 1, 'maybelline-color-sensational-ultimatte-99-more-berry-041554582314-o.jpg', 1, 'active'),
(14, 'Color Sensational® The Mattes Matte Finish Lipstick Makeup', 'Color Sensational® The Mattes, Matte Finish Lipstick Makeup delivers crisp, vibrant lip color and smooth, supple lips. Infused with a caring oil, sensational color takes on a rich and comfortable feeling with this creamy-matte lipstick formula, available in 30 ultra-flattering shades.', 2120.00, 1, 'maybelline-lipstick-color-sensational-mattes-695-divine-wine-041554429961-o (1).jpg', 1, 'active'),
(15, 'Lifter Gloss® Lip Gloss Makeup With Hyaluronic Acid $ 10.99 ', 'Introducing Lifter Gloss, a hydrating lip gloss with hyaluronic acid, now in five new Honey’d shades.', 4000.00, 1, 'Maybelline-Lifter Gloss-Shade-Extension-US-23-Sweetheart-041554085396-primary.jpg', 1, 'active'),
(16, 'LIFTER LINER™ Lip Liner Makeup with Hyaluronic Acid $ 9.99 ', 'Meet Lifter Liner, Maybelline NY’s next level lip liner for long-lasting, easy-on color. Creamy and comfortable moisture-locking formula, this lip pencil delivers a smooth glide application without tugging. Available in 10 shades to combine with your favorite Lifter Gloss.', 1500.00, 1, 'maybelline-lifter-liner-lip-liner-main-character-10-41554094268.jpg', 1, 'active'),
(17, 'Baby Lips® Glow Balm', '\\r\\nBaby Lips® Glow Balm hydrates lips for four hours and delivers a personalized pink glow.', 4500.00, 1, 'maybelline-baby-lips-my-pink-c.jpg', 1, 'active'),
(18, 'LIFTER GLAZE™ LIP BALM', 'Meet Maybelline’s Lifter Glaze Lip Balm, a hydrating lip oil balm that delivers lips so smooth and glowy - they\\\'re glazed.', 3500.00, 1, 'Maybelline-Lifter-Glaze-05-PEACH-QUENCH-US-41554088298-primary.jpg', 1, 'active'),
(19, 'Instant Age Rewind® Eraser Multi-Use Concealer', 'Instant Age Rewind Eraser is the do-it-all concealer that moisturizes too! This multi-use concealer does it all: hydrates, conceals, contours, and corrects in a click! Get up to 12 hours of moisturizing wear for crease-resistant coverage. ', 5999.99, 1, 'Maybelline-Face-Instant-Age-Rewind-Eraser-Concealer-Reno-115-041554567496-primary_760x1130.jpg', 3, 'active'),
(20, 'Super Stay® Longwear Liquid Concealer Up To 30Hr Wear', 'Super Stay Active Wear Concealer delivers up to 30H wear and full coverage matte that looks and feels like skin. For a dramatic transformation, use this long lasting concealer that resists transfer. Lightweight formula does not crease or feel cakey.', 5000.00, 1, 'maybelline-concealer-superstay-concealer-reno-01-041554071412-o.jpg', 3, 'active'),
(21, 'Fit Me® Concealer Face Makeup', 'Fit Me® Concealer makeup for flawless, natural coverage. These oil-free concealers match skin tones to deliver a more even complexion.', 3000.00, 1, 'maybelline-fit-me-concealer-15-light-041554247718-c.jpg', 3, 'active'),
(22, 'Master Camo Color Correcting Pen', 'Facestudio® Master Camo™ Color Correcting Pens deliver pure-pigment color to help fix a range of skin tone concerns. This concealer and color correcting pen features a precise blender tip for effortless application and blending.', 4500.00, 1, 'Maybelline-Concealer-Facestudio-Master-Camo-Color-Correcting-s-Green-041554501940-C.jpg', 3, 'active'),
(23, 'LIFTER STIX™ Multi-Use Face Stick', 'Blends easily, lifts flawlessly! Meet Lifter Stix, Maybelline’s Multi-Use Face Stick for an easily blendable, naturally sculpted look.', 6000.00, 1, 'maybelline-lifter-stix-face-90-upc-p.jpg', 3, 'active'),
(24, 'Super Stay® Lumi-Matte Foundation makeup', 'Delivers buildable, breathable, 30-hour wear. Weightless, amino acid-packed, this luminous matte foundation will keep you serving confidence, from AM to PM.', 4000.00, 1, 'maybelline-lumi-matte-foundation-US-332-upc-p-open.jpg', 3, 'active'),
(25, 'Fit Me® Matte + Poreless Powder Foundation Makeup', '\\r\\nFit Me® Matte + Poreless Powder face makeup. Mattifies and leaves a poreless-looking finish with long-lasting shine control.', 7000.00, 1, 'maybelline-fitme-matte-poreless-powder-220-natural-beige-041554433814-c.jpg', 3, 'active'),
(26, 'Lasting Fix® Banana Powder Loose Setting Powder Makeup', 'Lasting Fix Matte Setting Powder is now in shade brightening Banana for a soft focused effect. From blurring and smoothing to illuminating and baking, set and perfect for all day wear.', 6500.00, 1, 'maybelline-lasting-fix-banana-powder-041554586480.jpg', 3, 'active'),
(27, 'Facestudio® Master Chrome® Metallic Highlighter Makeup', 'Winner of Allure\\\'s Best of Beauty Award, Facestudio® Master Chrome™ Metallic Highlighter Makeup effortlessly envelopes the skin in a molten metal sheen.', 5500.00, 1, 'maybelline-highligher-facestudio-master-chrome-metallic-highlighter-molten-gold-041554538281-c-2.jpg', 2, 'active'),
(28, 'Facestudio® Master Holographic® Prismatic Highlighter', '\\r\\nFacestudio® Master Holographic™ Prismatic Highlighter is an ultra-concentrated powder that leaves a lustrous multi-hued sheen.', 6000.00, 1, 'maybelline-highlighter-facestudio-master-chrome-holographic-prismatic-041554547757-c.jpg', 2, 'active'),
(29, 'Facestudio® Master Strobing Stick™ Illuminating Highlighter $ 9.99 ', 'Facestudio® Master Strobing Stick™ is an illuminating highlighting stick that adds targeted dimension to the face for the ultimate strobe effect.', 4500.00, 1, 'Maybelline-Contouring-Face-Studio-Master-Strobe-Light-Iridescent-041554486155-C.jpg', 2, 'active'),
(30, 'Cheek Heat® Gel-Cream Blush, Face Makeup', 'Dubbed Best Cream Blush of 2020 in the Allure Best of Beauty Awards. Cheek Heat is a water-based gel cream Maybelline blush infused with colorful pigments that create a buildable, natural looking blush. Available in six natural looking blush shades!', 4499.99, 1, 'maybelline_cheek_heat-rose-flush-041554578195_cf_av50_760x1130.jpg', 2, 'active'),
(31, 'Facestudio® Master Blush Color & Highlight Kit', 'Facestudio® Master Blush Color & Highlight Kit delivers unlimited artistry in a beautifully curated collection of blushes and highlighter for a versatile cheek palette.', 5000.00, 1, 'Maybelline-Blush-Face-Studio-Master-Blush-Palette-041554496475-C.jpg', 2, 'active'),
(32, 'Sunkisser Multi-use Liquid Blush and Bronzer, Face Makeup', 'Sunkisser Blush delivers sunkissed cheeks that last, now in a new matte finish. Its ultra-blendable and buildable formula melts to skin for a natural glow and up to 12 hour wear. Available in 16 multi-use blush and bronze shades; mix and match to create any look from a natural flush to a dimensional lit-from-within glow.', 3500.00, 1, 'maybelline-sunkisser-matte-blush-face-spicy-red-36-upc-p.jpg', 2, 'active'),
(34, 'Dioriviera Petit CD Necklace', 'The Dioriviera Petit CD Necklace features the iconic \\\\\\\'CD\\\\\\\' initials in a delicate, sun-kissed design. Perfect for layering, it captures the effortless elegance of summer on the Riviera.', 2000.00, 2, 'Dioriviera_Petit_CD_Necklace.jpg', 6, 'active'),
(35, 'D-Ornemental Ring', 'The D-Ornemental Ring is a statement piece that blends timeless elegance with modern charm. Crafted with intricate detailing, it adds a luxurious touch to any outfit.', 4000.00, 2, 'D-Ornemental_Ring.jpg', 4, 'active'),
(36, 'CELINE Sorbet Bangle', 'The Celine Sorbet Bangle is a chic accessory infused with pastel charm and minimalist elegance. Its glossy finish and soft hue make it perfect for everyday sophistication.\\r\\n', 2000.00, 2, 'celine_sorbet_bangle', 5, 'active'),
(37, ' Triomphe Suspended Bracelet', 'Its refined silhouette adds a touch of Parisian luxury to any ensemble.', 2500.00, 2, 'triomphe_suspended_bracelet', 5, 'active'),
(38, 'Triomphe Rhinestone Necklace', 'The Triomphe Rhinestone Necklace sparkles with elegance. A dazzling piece that exudes timeless sophistication and charm.', 3000.00, 2, 'triomphe_rhinestone_necklace', 5, 'active'),
(43, 'Knot Double Ring in Brass', 'The Knot Double Ring in Brass showcases two interlocking bands, symbolizing unity and elegance. Its warm brass finish adds a touch of modern sophistication to your ensemble.', 5000.00, 2, 'knotdoubleringinbrass', 4, 'active'),
(49, 'Trinity Necklace', 'The Trinity Necklace features three interlinked circles, symbolizing love, fidelity, and friendship. Its elegant design offers timeless beauty with a meaningful touch.\\r\\n', 2000.00, 2, 'trinitynecklace', 6, 'active'),
(50, 'Stone Ring Set', 'The Stone Ring Set includes a curated trio of rings, each adorned with dazzling stones for a touch of sparkle. Perfect for stacking or wearing solo, they elevate any outfit with effortless elegance.\\r\\n', 1900.00, 2, 'stonedringset', 4, 'active');

-- --------------------------------------------------------

--
-- Table structure for table `product_shades`
--

CREATE TABLE `product_shades` (
  `id` int(11) NOT NULL,
  `product_id` int(11) NOT NULL,
  `shade` varchar(100) DEFAULT NULL,
  `shade_name` varchar(100) NOT NULL,
  `hex_code` varchar(7) DEFAULT NULL,
  `shade_image` varchar(255) DEFAULT NULL,
  `in_stock` tinyint(1) DEFAULT 1,
  `size` varchar(100) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `product_shades`
--

INSERT INTO `product_shades` (`id`, `product_id`, `shade`, `shade_name`, `hex_code`, `shade_image`, `in_stock`, `size`) VALUES
(5, 11, NULL, 'Amazonian', '#b08273', 'shade_11_6883e085c9e3b.jpg', 1, NULL),
(6, 11, NULL, 'Innovator', '#a74444', 'shade_11_6883e085cb010.jpg', 1, NULL),
(7, 11, NULL, 'Thrill Seeker', '#ff0000', 'shade_11_6883e085cd965.jpg', 1, NULL),
(8, 11, NULL, 'Artist', '#8b5577', '', 1, NULL),
(9, 11, NULL, 'Exhilarator', '#891f1f', 'shade_11_6883e085d414b.jpg', 1, NULL),
(10, 11, NULL, 'Inspirer', '#ee95d7', 'shade_11_6883e085d54cc.jpg', 1, NULL),
(11, 11, NULL, 'Charmer', '#a30f0f', 'shade_11_6883e085d6663.jpg', 1, NULL),
(12, 12, NULL, 'Mascara Tear', '#9d5c5c', 'shade_6884051042c56.jpg', 1, NULL),
(13, 12, NULL, 'Current mood', '#e68e8e', 'shade_6884051045bca.jpg', 1, NULL),
(14, 12, NULL, 'Wild at Heart', '#c20f0f', 'shade_6884051047966.jpg', 1, NULL),
(15, 13, NULL, 'More Berry', '#b82373', 'shade_13_688403d60c4c0.jpg', 1, NULL),
(16, 13, NULL, 'More Stone', '#c27070', 'shade_13_688403d6116d5.jpg', 1, NULL),
(17, 13, NULL, 'More Scarlet', '#ff0000', 'shade_13_688403d6158c8.jpg', 1, NULL),
(18, 14, NULL, 'Touch Of Spice', '#c85151', 'shade_14_68840bc1de117.jpg', 1, NULL),
(19, 15, NULL, 'Sweetheart', '#ff0000', 'shade_15_68840c4d9a674.jpg', 1, NULL),
(20, 15, NULL, 'Silk', '#f49fcc', 'shade_15_68840c4d9dd3a.jpg', 1, NULL),
(21, 16, NULL, 'Main Character', '#d00b0b', 'shade_16_68840cc673a10.jpg', 1, NULL),
(22, 17, NULL, 'My Pink', '#ff94dd', 'shade_17_68840d1aeda41.jpg', 1, NULL),
(23, 18, NULL, 'Peach Quench', '#ff5c5c', 'shade_18_68840d9d8e540.jpg', 1, NULL),
(24, 19, NULL, '095', '#ffdbdb', 'shade_19_68840ea4114e1.jpg', 1, NULL),
(25, 19, NULL, '115', '#e2afa6', 'shade_19_68840ea4140b7.jpg', 1, NULL),
(26, 19, NULL, '148', '#865050', 'shade_19_68840ea415292.jpg', 1, NULL),
(27, 20, NULL, '01', '#f7e9e9', 'shade_20_688411911ccfb.jpg', 1, NULL),
(28, 20, NULL, '18', '#f5e2c2', 'shade_20_688411911e54f.jpg', 1, NULL),
(29, 20, NULL, '42', '#b36161', 'shade_20_688411911f703.jpg', 1, NULL),
(30, 21, NULL, '02', '#f0d6a8', 'shade_21_68841210ca799.jpg', 1, NULL),
(31, 22, NULL, 'Green For Redness - all skin tones', '#9dd7b1', 'shade_22_6884127aa2e31.jpg', 1, NULL),
(32, 22, NULL, ' Apricot For Dark Circles - light to medium skin tones', '#e67979', 'shade_22_6884127aa57a2.jpg', 1, NULL),
(33, 23, NULL, '90', '#6d1212', 'shade_23_6884139beea00.jpg', 1, NULL),
(34, 24, NULL, '332', '#d1a47b', 'shade_24_688414226ba37.jpg', 1, NULL),
(35, 25, NULL, 'Java', '#f5c3a8', 'shade_25_6884147fb58e1.jpg', 1, NULL),
(36, 26, NULL, 'Banana', '#cbdc8f', 'shade_26_688414d14fdde.jpg', 1, NULL),
(37, 27, NULL, 'Molten Gold', '#ffc085', 'shade_27_6884158f254f8.jpg', 1, NULL),
(38, 28, NULL, 'Opal', '#f4e1e1', 'shade_28_688415d7849f0.jpg', 1, NULL),
(39, 29, NULL, ' Light- Iridescent', '#d8baba', 'shade_29_688417872fcc3.jpg', 1, NULL),
(40, 30, NULL, 'Rose Flush', '#f580a3', 'shade_30_688418012fa7d.jpg', 1, NULL),
(41, 30, NULL, 'Berry Flame', '#db578c', 'shade_30_6884180132cce.jpg', 1, NULL),
(42, 31, NULL, 'Master Blush', '#ec5bbe', 'shade_31_68841849cd926.jpg', 1, NULL),
(43, 32, NULL, 'Hot Pink Summer', '#fd306d', 'shade_32_688418e3f0877.jpg', 1, NULL),
(44, 32, NULL, 'Spicy Red   ', '#da1010', 'shade_32_688418e3f3c2e.jpg', 1, NULL);

-- --------------------------------------------------------

--
-- Table structure for table `product_sizes`
--

CREATE TABLE `product_sizes` (
  `id` int(11) NOT NULL,
  `product_id` int(11) NOT NULL,
  `size_label` varchar(50) NOT NULL,
  `in_stock` tinyint(1) DEFAULT 1
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `product_sizes`
--

INSERT INTO `product_sizes` (`id`, `product_id`, `size_label`, `in_stock`) VALUES
(10, 34, '', 1),
(11, 35, '16', 1),
(12, 35, '17', 1),
(13, 35, '18', 1),
(14, 36, '', 1),
(15, 37, '', 1),
(16, 38, '', 1),
(21, 43, '', 1),
(31, 49, '', 1),
(32, 50, '16', 1),
(33, 50, '17', 1),
(34, 50, '18', 1);

-- --------------------------------------------------------

--
-- Table structure for table `shopping_cart`
--

CREATE TABLE `shopping_cart` (
  `id` int(11) NOT NULL,
  `user_id` int(11) DEFAULT NULL,
  `product_id` int(11) DEFAULT NULL,
  `quantity` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `subcategories`
--

CREATE TABLE `subcategories` (
  `id` int(11) NOT NULL,
  `category_id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `subcategories`
--

INSERT INTO `subcategories` (`id`, `category_id`, `name`) VALUES
(1, 1, 'Lip Products'),
(2, 1, 'Highlighter & Blush'),
(3, 1, 'Skin Products'),
(4, 2, 'Rings'),
(5, 2, 'Bracelets'),
(6, 2, 'Necklaces');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `name` varchar(100) DEFAULT NULL,
  `email` varchar(100) DEFAULT NULL,
  `phone` varchar(20) DEFAULT NULL,
  `dob` date DEFAULT NULL,
  `address` text DEFAULT NULL,
  `remarks` text DEFAULT NULL,
  `password` varchar(255) NOT NULL,
  `is_admin` tinyint(1) DEFAULT 0,
  `work_phone` varchar(20) DEFAULT NULL,
  `cell_no` varchar(20) DEFAULT NULL,
  `category` varchar(100) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `name`, `email`, `phone`, `dob`, `address`, `remarks`, `password`, `is_admin`, `work_phone`, `cell_no`, `category`) VALUES
(3, 'kazim', 'kazim@email.com', '1234', '0002-12-02', '1234', '', '$2y$10$XsZwtRzomSsuHogNvXnSVezb7Uxi2yWjFcxed7XNrP6ums4u92922', 1, NULL, NULL, NULL),
(13, 'hasan', 'hasan@gmail.com', NULL, '2000-06-15', 'tariq road', '.............', '$2y$10$t6D1BKM03iyFSXF1x9BfMeNPOpzecWVKLXOkG4RElR2sapeWvU/gK', 0, '03754789469', '03456780628', 'Jewelry'),
(22, 'manahil', 'manahil123@gmail.com', '03784912467', '2005-05-24', 'tariq road', '12354', '$2y$10$edHM2dwlS2iDiS8si.cr5uHwX7u/SpL8y4Zykm1ts5ABblrDQFB5u', 0, NULL, NULL, NULL),
(23, 'aliza', 'aliza@gmail.com', '1234', '2025-07-09', 'frggh', 'ert', '$2y$10$cX3l18L.Jyz.X1w7QHkQq.pb15uhso8r25TBALbiB9.Gfm/t1k2YO', 0, '', '5454567', NULL);

--
-- Indexes for dumped tables
--

--
-- Indexes for table `categories`
--
ALTER TABLE `categories`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `name` (`name`);

--
-- Indexes for table `contact_messages`
--
ALTER TABLE `contact_messages`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `orders`
--
ALTER TABLE `orders`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_id` (`user_id`);

--
-- Indexes for table `order_details`
--
ALTER TABLE `order_details`
  ADD PRIMARY KEY (`id`),
  ADD KEY `order_id` (`order_id`),
  ADD KEY `product_id` (`product_id`);

--
-- Indexes for table `products`
--
ALTER TABLE `products`
  ADD PRIMARY KEY (`id`),
  ADD KEY `category_id` (`category_id`),
  ADD KEY `fk_subcategory` (`subcategory_id`);

--
-- Indexes for table `product_shades`
--
ALTER TABLE `product_shades`
  ADD PRIMARY KEY (`id`),
  ADD KEY `product_id` (`product_id`);

--
-- Indexes for table `product_sizes`
--
ALTER TABLE `product_sizes`
  ADD PRIMARY KEY (`id`),
  ADD KEY `product_id` (`product_id`);

--
-- Indexes for table `shopping_cart`
--
ALTER TABLE `shopping_cart`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_id` (`user_id`),
  ADD KEY `product_id` (`product_id`);

--
-- Indexes for table `subcategories`
--
ALTER TABLE `subcategories`
  ADD PRIMARY KEY (`id`),
  ADD KEY `category_id` (`category_id`);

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
-- AUTO_INCREMENT for table `categories`
--
ALTER TABLE `categories`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;

--
-- AUTO_INCREMENT for table `contact_messages`
--
ALTER TABLE `contact_messages`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `orders`
--
ALTER TABLE `orders`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=25;

--
-- AUTO_INCREMENT for table `order_details`
--
ALTER TABLE `order_details`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=29;

--
-- AUTO_INCREMENT for table `products`
--
ALTER TABLE `products`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=52;

--
-- AUTO_INCREMENT for table `product_shades`
--
ALTER TABLE `product_shades`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=45;

--
-- AUTO_INCREMENT for table `product_sizes`
--
ALTER TABLE `product_sizes`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=38;

--
-- AUTO_INCREMENT for table `shopping_cart`
--
ALTER TABLE `shopping_cart`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `subcategories`
--
ALTER TABLE `subcategories`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=24;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `orders`
--
ALTER TABLE `orders`
  ADD CONSTRAINT `orders_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`);

--
-- Constraints for table `order_details`
--
ALTER TABLE `order_details`
  ADD CONSTRAINT `order_details_ibfk_1` FOREIGN KEY (`order_id`) REFERENCES `orders` (`id`),
  ADD CONSTRAINT `order_details_ibfk_2` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`);

--
-- Constraints for table `products`
--
ALTER TABLE `products`
  ADD CONSTRAINT `fk_subcategory` FOREIGN KEY (`subcategory_id`) REFERENCES `subcategories` (`id`),
  ADD CONSTRAINT `products_ibfk_1` FOREIGN KEY (`category_id`) REFERENCES `categories` (`id`);

--
-- Constraints for table `product_shades`
--
ALTER TABLE `product_shades`
  ADD CONSTRAINT `product_shades_ibfk_1` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `product_sizes`
--
ALTER TABLE `product_sizes`
  ADD CONSTRAINT `product_sizes_ibfk_1` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `shopping_cart`
--
ALTER TABLE `shopping_cart`
  ADD CONSTRAINT `shopping_cart_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`),
  ADD CONSTRAINT `shopping_cart_ibfk_2` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`);

--
-- Constraints for table `subcategories`
--
ALTER TABLE `subcategories`
  ADD CONSTRAINT `subcategories_ibfk_1` FOREIGN KEY (`category_id`) REFERENCES `categories` (`id`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
