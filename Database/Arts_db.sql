-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Sep 26, 2025 at 07:32 AM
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
-- Database: `online shopping store`
--

-- --------------------------------------------------------

--
-- Table structure for table `categories`
--

CREATE TABLE `categories` (
  `category_id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL,
  `description` text DEFAULT NULL,
  `image` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `categories`
--

INSERT INTO `categories` (`category_id`, `name`, `description`, `image`) VALUES
(1, 'Hand Bags', 'Stylish and versatile hand bags to carry your essentials with elegance.', 'Hand_Bags.jpg'),
(2, 'Greeting Cards', 'Beautifully designed greeting cards to share your heartfelt messages.', 'Greeting_Card.webp'),
(3, 'Dolls', 'Adorable dolls crafted for endless fun and cherished memories.', 'Dolls.webp'),
(4, 'Beauty Products', 'Premium beauty products to enhance your natural glow and confidence.', 'Beauty_Products.jpg'),
(5, 'Wallets', 'Durable and stylish wallets to keep your essentials organized on the go.', 'wallets.jpg'),
(6, 'Gift Articles', 'Unique and thoughtful gift articles perfect for every occasion.', 'Gift_Articles.jpg'),
(7, 'Stationary', 'High-quality stationery to inspire creativity and keep you organized.', 'Stationery.jpg'),
(8, 'Arts', 'Exquisite art pieces and supplies to spark creativity and elegance.', 'Arts.jpg'),
(9, 'Files', 'A wide range of quality files that help you manage paperwork efficiently while maintaining a professional look.', 'Files.jpg');

-- --------------------------------------------------------

--
-- Table structure for table `contact_details`
--

CREATE TABLE `contact_details` (
  `id` int(11) NOT NULL,
  `name` varchar(150) NOT NULL,
  `email` varchar(150) NOT NULL,
  `message` text NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `contact_details`
--

INSERT INTO `contact_details` (`id`, `name`, `email`, `message`, `created_at`) VALUES
(1, 'Arfa', 'arfasaeed11may2007@gmail.com', 'I need a help...', '2025-09-23 10:45:37');

-- --------------------------------------------------------

--
-- Table structure for table `faq`
--

CREATE TABLE `faq` (
  `id` int(11) NOT NULL,
  `question` text NOT NULL,
  `answer` text NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `faq`
--

INSERT INTO `faq` (`id`, `question`, `answer`, `created_at`) VALUES
(1, 'How can I place an order online?', 'Registered customers can log in, select the products they want, choose the type of delivery, and complete the payment. Orders placed through credit card or cheque will be dispatched only after payment clearance. VPP orders can be paid at the time of delivery.', '2025-09-23 11:11:45'),
(2, 'What types of payments are accepted?', 'We accept payments via credit card, VPP (payment on delivery), cheque, and demand draft (DD). Credit card and cheque payments are processed before dispatch, while VPP is paid at the time of delivery.', '2025-09-23 11:12:15'),
(3, 'Who can manage employee and product details?', 'Only the dealer (admin) can manage employee profiles, product details, stock information, and check order and feedback reports. Employees have limited access to view orders, update order status, and change their own password.', '2025-09-23 11:16:01'),
(4, 'How are products categorized on the website?', 'Products are categorized by type such as arts supplies, gift articles, greeting cards, dolls, files, handbags, wallets, and beauty products. You can use the search and filter options to find products easily.', '2025-09-23 11:17:03'),
(5, 'Can I cancel an order after placing it?', 'Yes, orders can be canceled, but only if the product has not yet been dispatched from the dealer’s premises. Once dispatched, the cancellation request cannot be processed.', '2025-09-23 11:18:57'),
(6, 'Is my personal information safe on the website?', 'Yes, all customer information, including login details, payment information, and order history, is securely stored in our database and handled according to privacy standards.', '2025-09-23 11:20:03');

-- --------------------------------------------------------

--
-- Table structure for table `feedback`
--

CREATE TABLE `feedback` (
  `feedback_id` int(10) UNSIGNED NOT NULL,
  `name` varchar(100) NOT NULL,
  `email` varchar(150) NOT NULL,
  `message` text NOT NULL,
  `created_at` date NOT NULL DEFAULT curdate()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `feedback`
--

INSERT INTO `feedback` (`feedback_id`, `name`, `email`, `message`, `created_at`) VALUES
(1, 'Arfa Saeed', 'arfasaeed11may2007@gmail.com', 'I absolutely loved the variety of gift articles available! The products were unique, beautifully packaged, and arrived on time. Shopping was easy, and I’m thrilled with the quality. I’ll definitely recommend this to my friends and family!', '2025-09-24'),
(2, 'Tooba Zeeshan', 't@gmail.com', 'The handbag I ordered exceeded my expectations! The quality of the material is excellent, the stitching is perfect, and it looks exactly like the pictures. Delivery was fast, and the packaging was neat. I’m very happy with my purchase and will shop again!', '2025-09-24');

-- --------------------------------------------------------

--
-- Table structure for table `news`
--

CREATE TABLE `news` (
  `news_id` int(11) NOT NULL,
  `title` varchar(255) NOT NULL,
  `description` text NOT NULL,
  `image` varchar(255) DEFAULT NULL,
  `created_at` date NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `news`
--

INSERT INTO `news` (`news_id`, `title`, `description`, `image`, `created_at`) VALUES
(1, 'New Collection of Greeting Cards Arrives at Arts', 'Arts has introduced a fresh range of gift articles including stylish home décor pieces, elegant showpieces, greeting cards, and personalized gifts.', 'Greeting cards.jpg', '2025-05-09'),
(2, 'Exclusive Handbags and Wallets Now Available at Arts', 'Arts presents an exclusive series of handbags, wallets, and daily essentials designed for both fashion and function with a modern, classy appeal.', 'Handbags.jpg', '2025-02-09'),
(3, 'Beautiful Paintings and Wall Art Now Featured at Arts', 'Arts has introduced an elegant range of paintings and wall art pieces, perfect for adding charm, creativity, and inspiration to modern living spaces.', 'paintings.jpg', '2025-07-09'),
(4, 'Latest Stationery and Office Supplies Unveiled at Arts', 'Arts has launched a fresh range of stationery including premium notebooks, designer pens, folders, and office supplies crafted for daily use and style.', 'Stationery.jpg', '2025-02-08');

-- --------------------------------------------------------

--
-- Table structure for table `orders`
--

CREATE TABLE `orders` (
  `order_id` int(11) NOT NULL,
  `order_number` varchar(16) DEFAULT NULL,
  `customer` varchar(100) DEFAULT NULL,
  `phone` varchar(20) DEFAULT NULL,
  `email` varchar(100) DEFAULT NULL,
  `address` text DEFAULT NULL,
  `order_date` date DEFAULT NULL,
  `delivery_type` enum('VPP','Cheque','Credit Card','DD') DEFAULT 'VPP',
  `status` enum('Pending','Paid','Dispatched','Completed','Returned') DEFAULT NULL,
  `products` text DEFAULT NULL,
  `notes` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `password_resets`
--

CREATE TABLE `password_resets` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `token` varchar(255) NOT NULL,
  `expiry` datetime NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `password_resets`
--

INSERT INTO `password_resets` (`id`, `user_id`, `token`, `expiry`) VALUES
(50, 8, '7f8442d33a1d60ebc12d0d5e3992df5d', '2025-09-25 10:33:41'),
(51, 8, '0cd4ccf0c4c6316b28e51c33620a6394', '2025-09-25 10:37:20'),
(52, 8, '4fbd974eab50bea282bbc28a9c114db6', '2025-09-25 10:37:26'),
(53, 8, '1810beac1469bb4fbb86b8a5a59deddb', '2025-09-25 10:39:44'),
(54, 8, 'ff0677672369badd0502dfa43bd623fd', '2025-09-25 02:39:50'),
(56, 8, '8dfcbb633c335acdbb33018875d6de17', '2025-09-25 13:53:42'),
(57, 8, 'b112c89f4a619d6482c01279e89a7b5d', '2025-09-25 13:56:19'),
(59, 1, '9cdac1bdf98a18e7b0868d2cbe72a5e6', '2025-09-25 14:08:38'),
(62, 8, 'c1022ade1baf757715682cf89c146c64a7417b320f9e1134edc826f68ddc1967784c5aecc13fffd434b8c97409a8e1ece0c8', '2025-09-25 19:58:07'),
(63, 8, '4a8fcdc57aaa915605b78a2698097ba74da70aff5c7c8eb3d1c24fc60a6fd9438db5525c8277a3f433196c1655a3b7c90fd5', '2025-09-25 19:59:33'),
(64, 8, 'e830e34af31c16f68d7b6cd56a4bb8d12505c4de0961430d9b8bf6da4b440be5a2ca1e10268995bc9195301c3e67010d015d', '2025-09-25 20:01:29'),
(65, 8, 'c61a214e73eaf720647b712dbe31dc8ec62ed504e7a2580f09ad5e39dabdca3e6561aec06c34fa9d67f9bb048463555f9f9d', '2025-09-25 20:01:37'),
(66, 8, '5694df307663dfb34678194e4edb23e3f63af32e8639ebf35c84697e903fb50f6dec1b18487321a7d1e34c2a1e19bf99b979', '2025-09-25 20:01:42'),
(67, 8, 'a3fbff32b3c6e39af1ec42020eb848c2c357879e5e14a8a3949492cbd181ad13c0082a941f2d977c912e72b0fb53a766f6b3', '2025-09-25 20:08:17'),
(68, 8, '7c54fc0c7c63d9ebfe7f19d168148544d27129907b08b04996017888612721f116af8c142fc3ebf0444d5e96a57900d6edca', '2025-09-25 20:10:02'),
(69, 8, 'c784e186f377bb2a091213f1595e11f4b3a84572a8e812cf0b1dc2e89a11f2d196acd711348ac88f73acdf3a9aa67ff9b930', '2025-09-25 20:11:04'),
(70, 8, '2b0fa8a2941cd37f829fe22e68bb56d15276e103629a2facfecbff0408d60ab9a235750a2cc6c00979d0181ecf1ca5b0a674', '2025-09-25 20:11:13'),
(71, 8, 'c917d5b0f50784997941a174ab77e9cbcb24ff6f90ad5aeb224743c66709fae4c8782eb755ed554b9f1f237f66588a30ef50', '2025-09-25 20:11:19'),
(72, 8, '4f00ed909c0592c3d0c1f3b5204d5adf97795c32518e9de5d3d635584d2dff565f686127c331cf100ae8713197be2272b206', '2025-09-25 20:11:27'),
(73, 8, 'a3883e7097b0470aa861b0aa12c1226ea62bbfd89fcfe9edcd0cf825688ecc2ba8f4f0e5a0592f199c1856824c4d0b76e09a', '2025-09-25 20:11:32'),
(74, 8, '071b247803e6f150a51167f47f8e14014e48d970cdd6d5bec3b9c37031f80a5d4d957bdfb12142e8b3fe7ef5a004c42327f3', '2025-09-25 20:11:46'),
(75, 8, '89141596832a0e402c9c1ab2fe0cc2f90b9f081c1bef3bb56fa4c6198d0c7c739d71673b28f8729e70d977a1e8212b05e2c8', '2025-09-25 20:13:12'),
(76, 8, 'cdadd5d43c44d54046f6e142cc1b4faf015fce352b4fc0f140cdf640acebde829e944a03ce1deddf38a2b7381ba4c117f9ac', '2025-09-25 20:13:25'),
(77, 8, '39e10981cfd20c45531bc57b233eccf2958bfd64083fd76e195ba7de204447df0a14009a11da4d4fe9f13665913b16276c6d', '2025-09-25 20:13:30'),
(78, 8, 'e2909c1364092b5d84a7070e28cd6f7f', '2025-09-25 23:19:46'),
(81, 8, '409829dd430a8f7eba24432e863b5090', '2025-09-25 23:29:30'),
(82, 1, '5e14667bb21f7b31913e89eccd7b1f0a', '2025-09-25 23:30:57'),
(83, 8, 'fd7df5080ba522a5d3061699f1f72a6f', '2025-09-26 11:13:40'),
(84, 8, 'fd0e66925c2cb0ea95d6ceec3a49276d', '2025-09-26 11:14:33');

-- --------------------------------------------------------

--
-- Table structure for table `products`
--

CREATE TABLE `products` (
  `product_id` char(7) NOT NULL,
  `category_id` int(11) NOT NULL,
  `name` varchar(255) NOT NULL,
  `description` text DEFAULT NULL,
  `price` decimal(10,2) NOT NULL,
  `stock` int(11) NOT NULL DEFAULT 0,
  `warranty` varchar(100) DEFAULT NULL,
  `image` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `products`
--

INSERT INTO `products` (`product_id`, `category_id`, `name`, `description`, `price`, `stock`, `warranty`, `image`) VALUES
('1011637', 8, 'Pop Art Portrait', 'Bright, bold, and expressive — this Pop Art Portrait brings a modern, vibrant twist to classic portraiture. With eye-catching colors and graphic style, it’s perfect for adding a creative and energetic vibe to any room or gallery wall.', 10000.00, 1, 'No warranty', 'pop portrait.jpg'),
('1017481', 8, 'Metal Art', 'Crafted with precision and creativity, this Metal Art piece adds a bold and modern statement to your space. With its sleek finish and intricate design, it blends industrial charm with artistic expression—perfect for walls that need a standout centerpiece.', 9000.00, 1, '1 Year', 'Metal Art.jpg'),
('1029561', 8, 'Sketchbook A4', 'High-quality A4 sketchbook with 100 smooth pages, perfect for pencil, charcoal, and ink sketches. Ideal for students and artists.', 350.00, 87, '1 Year', 'sketchbook.webp'),
('1042307', 8, 'Framed Seashell Wall Mosaic', 'Enhance your space with this Framed Seashell Wall Mosaic, featuring hand-arranged natural shells in a stunning artistic layout. Set in a sturdy frame, this coastal-inspired piece adds texture, charm, and a serene ocean vibe to your home decor.', 2000.00, 100, '6 Months', 'Framed Seashell wall mosaic.webp'),
('1060033', 8, 'Lion Sketch', 'A powerful and detailed Lion Sketch capturing the strength and majesty of the king of the jungle. Perfect for art lovers, wildlife enthusiasts, or as a bold decorative piece, this sketch showcases fine lines and expressive features in every stroke.', 3000.00, 244, '1 Year', 'lion sketch.jpg'),
('1061449', 8, 'Painted Sea Shells Craft', 'Bring a touch of coastal charm to your decor with Painted Sea Shells Craft. Each shell is carefully hand-painted with intricate designs and vibrant colors, making it a unique decorative piece perfect for beach lovers, art collectors, or DIY projects.', 2000.00, 40, '6 Months', 'Painted sea shells.jpg'),
('1071614', 8, 'Floral Mosaic', 'A beautifully crafted Floral Mosaic that combines delicate floral patterns with vibrant colors and textured tiles. This piece adds elegance and artistic charm to any space, making it perfect for home decor, garden walls, or as a thoughtful handmade gift.', 4000.00, 20, '1 Year', 'Floral Mosaic.jpg'),
('1078282', 8, 'Abstrat Painting 5 Piece Canvas', 'Transform your space with this 5-piece Abstract Painting Canvas Set, featuring bold colors and modern designs that add depth and style to any room. Printed on high-quality canvas, each panel is ready to hang and creates a striking visual impact when displayed together.', 9000.00, 1, '6 Months', '5 piece canvas Abstarct painting.webp'),
('1124548', 6, 'Personalized Mug', 'Personalize these high-quality mugs for birthdays, anniversaries, or special occasions. Add names, dates, or messages to create a thoughtful gift that makes every sip memorable. Perfect for loved ones or yourself.', 450.00, 30, '6 Months', 'mug gift.webp'),
('1128452', 6, 'Photo Frame Set (5 pcs)', 'Stylish frames perfect for home or office decoration.', 1200.00, 15, '1 Year', 'frames gift.webp'),
('1129440', 6, 'Mini Indoor Plant Set', 'Enjoy the beauty of low-maintenance plants thoughtfully arranged in stylish decorative pots. Perfect for adding a touch of greenery to your space without the hassle, these plants bring life and charm to any room with minimal care required.', 1000.00, 12, '1 Year', 'plant gift.jpg'),
('1145464', 6, 'Jewelry Box', 'Keep your treasured accessories organized and safe with this elegant jewelry box. Designed with multiple compartments and a stylish finish, it’s perfect for storing rings, necklaces, bracelets, and more — adding both functionality and charm to your vanity or dresser.', 2000.00, 90, '1 Year', 'jwellery box gift.jpg'),
('1146021', 6, 'Digital Camera X100', 'High-resolution digital camera with 20MP sensor, 5x optical zoom, and built-in Wi-Fi for easy sharing.', 2500.00, 15, '2 Years', 'camera gift.jpg'),
('1157002', 6, 'Gift Hamper Box', 'A beautifully curated gift hamper box filled with handpicked items, perfect for any special occasion. The ideal way to show you care and make moments memorable.', 8000.00, 45, '6 Months', 'gift box gift.webp'),
('1170480', 6, 'Decorative Candle Set', 'A beautifully curated set of decorative candles designed to add warmth and charm to any room. Perfect for home décor, gifting, or creating a calming ambiance for special occasions.', 1500.00, 20, '6 Months', 'candles gift.jpg'),
('1194569', 6, 'Handcrafted Keychain Set', 'Discover unique keychains crafted from a blend of natural wood and durable metal. Each piece combines rustic charm with modern style, creating a lightweight yet sturdy accessory that adds a personal touch to your keys or bags. Perfect as a meaningful gift or everyday essential.', 600.00, 25, '6 Months', 'keychain gift.webp'),
('1225557', 2, 'Invitation Card', 'An elegantly designed invitation card perfect for weddings, parties, and special occasions. With stylish layouts and quality prints, it sets the perfect tone for your event and makes your guests feel truly welcomed.', 1000.00, 40, '6 Months', 'invitation card.jpg'),
('1229636', 2, 'Premium Greeting Card – Birthday Special', 'High-quality birthday greeting card with vibrant colors and heartfelt message, ideal for making moments special.', 250.00, 120, 'No warranty', 'Birthday greeting card.webp'),
('1244772', 2, 'Birthday Greeting Card Set', 'A charming set of birthday cards featuring beautiful designs and heartfelt messages. Perfect for sending warm, personal wishes that make your loved ones feel truly special on their big day. Crafted with care to suit every style and personality, this set is ideal for celebrating birthdays with a thoughtful touch.', 3000.00, 100, '6 Months', 'birthday cards.jpeg'),
('1253451', 2, 'Graduation Card', 'Celebrate academic achievements with a thoughtfully designed Graduation Card. Perfect for honoring hard work and new beginnings, this card is a meaningful way to congratulate and inspire the graduate in your life.', 400.00, 24, '6 Months', 'graduation cards.webp'),
('1253759', 2, 'Anniversary Card', 'Celebrate special moments with our elegant anniversary cards. Designed with beautiful details and heartfelt messages, they’re perfect for expressing love and appreciation on your special day.', 500.00, 20, '6 Months', 'aniversery cards.webp'),
('1255637', 2, 'Eidi Cards', 'Celebrate the spirit of Eid with beautifully designed cards that convey warmth, blessings, and heartfelt wishes. Perfect for sharing joy with friends and family, these cards add a personal and thoughtful touch to your festive greetings.', 650.00, 400, '6 Months', 'eid cards.webp'),
('1258555', 2, 'Friendship Card', 'A heartfelt friendship card designed to celebrate and cherish the special bond you share. Perfect for sending warm wishes and appreciation to your closest friends.', 450.00, 85, '2 Months', 'friendship day cards.jpg'),
('1276826', 2, 'Thank You card', 'A beautifully crafted Thank You Card designed to express heartfelt gratitude. Featuring elegant design and thoughtful wording, it\'s the perfect way to show appreciation to someone special, whether for a gift, kind gesture, or support.', 480.00, 90, 'No warranty', 'thankyou vards.png'),
('1323333', 3, 'Doll House', 'A charming and detailed doll house that sparks hours of imaginative play. Designed with miniature furniture and vibrant interiors, it\'s perfect for kids who love storytelling and creative roleplay. A delightful addition to any playroom or gift list.', 5700.00, 100, '3 Year', 'doll house set.jpg'),
('1331115', 3, 'Labubu Dolls', 'Labubu Dolls are quirky, collectible figures known for their unique expressions and whimsical design. Loved by both kids and collectors, these dolls bring a playful charm to any space and are perfect for display, gifting, or imaginative play.', 8000.00, 10, '2 Years', 'Labubu dolls.webp'),
('1346704', 3, 'Frozen Flying Doll', 'Bring magic to playtime with Frozen Flying Dolls that soar through the air! Inspired by beloved characters, these lightweight dolls feature wings and easy-to-use launchers, sparking imagination and outdoor fun for kids who love adventure and fantasy.', 2300.00, 1000, '6 Months', 'Frozen flying Doll.jpg'),
('1347367', 3, 'Talking Tom', 'Bring the fun of Talking Tom to life with these interactive dolls! Featuring voice responses and playful sounds, Talking TM dolls engage kids in imaginative play, making every moment entertaining and full of laughter. Perfect for fans of the popular animated series.', 850.00, 60, '1 Year', 'Talking Tom.jpg'),
('1350031', 3, 'Bbay Rattle Dolls', 'Soft and safe baby rattle dolls designed to entertain and soothe little ones. Made with gentle materials and featuring easy-to-grip handles, these rattles promote sensory development and provide comfort during playtime. Perfect for infants and toddlers.', 1000.00, 240, '6 Months', 'baby rattle dolls.jpg'),
('1359748', 3, 'Barbie Doll', 'A timeless favorite, the Barbie Doll inspires creativity and storytelling through fashion, fun, and imagination. With stylish outfits and detailed features, she’s the perfect companion for kids who love to dream big and play with personality.', 1000.00, 50, '1 Year', 'barbie doll.webp'),
('1372624', 3, 'Artistic Wooden Doll', 'Handcrafted wooden doll, a beautiful showpiece that adds charm to your living room or as a unique gift.', 1150.00, 15, 'No warranty', 'Wooden doll.webp'),
('1377527', 3, 'Soft Plush Doll', 'Soft, cuddly, and adorable — these plush dolls are perfect for children aged 3 and up. Made from safe, high-quality materials, they’re great for imaginative play, snuggles, and everyday companionship. A sweet and thoughtful gift for any little one.', 3000.00, 20, '2 Years', 'soft plush doll.avif'),
('1419590', 9, 'Soft Cover Files', 'Keep your documents neatly organized and protected with Soft Cover Files. Lightweight yet durable, these files are perfect for everyday use by students, teachers, and office professionals. Their flexible cover makes them easy to carry while keeping papers safe and wrinkle-free.', 300.00, 1000, 'No warranty', 'soft cover files.webp'),
('1422333', 9, 'Cobra Files', 'Keep your documents organized, safe, and easy to access with this Cobra File. Designed for both professional and academic use, these files are strong, durable, and perfect for storing important papers in an orderly way.', 800.00, 200, '6 Months', 'cobra files.webp'),
('1466889', 9, 'Accordion File Folder', 'Keep your documents safe, sorted, and easy to access with this Accordion File Folder. Designed with multiple expandable sections, it’s the perfect solution for students, teachers, and professionals who need organized storage for their important papers.', 1200.00, 100, '1 Year', 'accordion file folder.jpg'),
('1470308', 9, 'PVC Bidder Cover', 'Detail-oriented PVC Bidder with experience in preparing and submitting competitive bids, analyzing client requirements, and coordinating with suppliers. Skilled in pricing, market research, and ensuring timely, accurate quotations to support business growth.', 900.00, 203, '6 Months', 'pvc bidder cover.jpg'),
('1471705', 9, 'A4 Document File (10 Pockets)', 'This A4 Size Document File comes with 10 transparent pockets, making it perfect for students, professionals, and office use. Designed to keep your papers neat, secure, and easily accessible.', 400.00, 200, '6 Months', 'a4 file.jpg'),
('1490590', 9, 'Jumbo File Folder', 'The Jumbo File Folder is designed to store a large number of documents in one place. With its extra-wide size and durable build, it is the perfect solution for students, teachers, and office professionals who need to keep bulk papers organized and protected.', 2000.00, 90, '1 Year', 'jumbo file folder.webp'),
('1492193', 9, 'Blue Spiral Transfer File', 'A durable blue spiral-bound transfer file designed for organizing and storing important documents. Features a sturdy cover, smooth spiral binding, and ample space for papers, making it ideal for office, school, or personal use.', 200.00, 20, 'No warranty', 'transfer file.webp'),
('1497235', 9, 'Metal Clip File', 'The Metal Clip File is a durable and practical choice for keeping your important documents neatly organized. With its strong metal clip mechanism, it securely holds papers without the need for punching holes, making it perfect for students, professionals, and office use.', 890.00, 20, '6 Months', 'metal clip file.avif'),
('1512074', 1, 'Quilted Chain Bag4', 'Elevate your style with this elegant Quilted Chain Bag, featuring a classic quilted pattern and a chic chain strap. Perfect for both casual and formal occasions, it offers a compact yet spacious design to carry your essentials with a touch of sophistication.', 5000.00, 20, '1 Year', 'chain bag.jpeg'),
('1516202', 1, 'Sequins Clutch', 'Add sparkle to your outfit with this Sequins Clutch, adorned with shimmering sequins for a glamorous look. Perfect for evening events and parties, it offers a compact design to carry your essentials in style and make a dazzling statement.', 4000.00, 45, '2 Months', 'sequin clutch bag.webp'),
('1519038', 1, 'Handcrafted Boho Bag', 'Embrace bohemian charm with this Handcrafted Boho Bag, featuring intricate designs and natural materials. Perfect for adding a unique, artistic touch to your outfit, it’s spacious enough for your essentials while reflecting timeless craftsmanship and style.', 4000.00, 70, '2 Year', 'boho bags.webp'),
('1530304', 1, 'Laptop Tote Bag', 'Carry your laptop and essentials in style with this spacious Laptop Tote Bag. Designed with durable materials and multiple compartments, it offers excellent protection and organization for your tech gear, perfect for work, school, or travel.', 4500.00, 43, '6 Months', 'Laptop tote bag.jpg'),
('1546397', 1, 'Scorpio Black Sling Bag', 'The Scorpio Black Sling Bag combines style and functionality with its sleek design and spacious compartments. Made from durable materials, it’s perfect for everyday use, offering comfortable wear and easy access to your essentials. A versatile accessory for work, travel, or casual outings.', 2500.00, 100, '1 Year', 'scorpio black sling bag.webp'),
('1563051', 1, 'Bucket Bag', 'Stylish and versatile, this Bucket Bag features a spacious interior and a unique rounded design. Perfect for everyday use, it combines fashion with functionality, offering plenty of room for your essentials while adding a chic touch to any outfit.', 1800.00, 10, '1 Year', 'bucket bag.jpg'),
('1564652', 1, 'Elegant Leather Handbag', 'Stylish and spacious leather handbag with premium finish, perfect for daily use and gifting.', 2450.00, 25, '6 Months', 'Leather bag.avif'),
('1581608', 1, 'Mini Backpack', 'Compact yet spacious, this Mini Backpack is perfect for carrying your essentials on the go. Featuring adjustable straps and multiple compartments, it combines convenience with style, ideal for casual outings, travel, or everyday use.', 1000.00, 120, 'No warranty', 'backpack bag.avif'),
('1621328', 5, 'Unisex Gheri Wallets', 'These Unisex Gheri Wallets blend traditional craftsmanship with modern functionality. Made from colorful woven Gheri fabric, they offer multiple compartments for cash, cards, and coins—perfect for those who appreciate unique, handmade accessories with cultural flair.', 3500.00, 25, '1 Year', 'Gheri wallets.webp'),
('1640680', 5, 'Arts Zipper Wallet', 'Express your creativity with the Arts Zipper Wallet, featuring vibrant, artistic designs and secure zip closure. Crafted for both style and practicality, it offers organized compartments for your essentials—perfect for everyday use or as a unique gift.', 240.00, 1233, '1 Years', 'zipper wallet.webp'),
('1640726', 5, 'Long Leather Wallet', 'Sleek and functional, this Long Leather Wallet is crafted from high-quality leather for a timeless, durable finish. With ample space for cards, cash, and IDs, it’s perfect for those who prefer a classic, organized, and elegant accessory.', 4500.00, 67, '2 Years', 'Log leather Wallet.webp'),
('1643497', 5, 'Personalized Wallets', 'Carry your essentials in style with our Personalized Wallets, customizable with your name and image. Crafted from quality materials, these wallets make for a unique, thoughtful gift or a personal keepsake that reflects your individuality. Perfect for everyday use with a personal touch.', 2000.00, 132, '1.5 Year', 'personalized wallets.jpg'),
('1648701', 5, 'Designer Wallet (Unisex)', 'Sleek, stylish wallet with multiple compartments to organize cash, cards, and IDs easily.', 1050.00, 40, '1 Year', 'wallet.jpg'),
('1649734', 5, 'Blue Wallet for men', 'Stylish and practical, this Blue Wallet for Men is crafted from quality material with a sleek finish. Featuring multiple card slots and a spacious bill compartment, it offers everyday functionality wrapped in a modern, masculine design.', 2000.00, 65, 'No warranty', 'blue wallet.jpg'),
('1661648', 5, 'Alligator Themed Bi-fold Leather Wallet', 'Make a bold statement with this Alligator Themed Bi-fold Leather Wallet. Crafted from premium leather and embossed with a distinctive alligator pattern, it combines rugged elegance with practical design—offering ample storage for cards and cash in a sleek bi-fold style.', 4500.00, 900, '2 Years', 'aligator wallet.webp'),
('1684453', 5, 'Luxury Check Wallet', 'Elevate your everyday style with the Luxury Check Wallet, featuring a sophisticated checkered pattern and premium finish. Designed for both elegance and utility, it includes multiple compartments for cards, cash, and coins—perfect for those who value refined accessories.', 1500.00, 29, '6 Months', 'Luxury Check wallet.webp'),
('1717918', 4, 'Makeup Kit', 'A complete Makeup Kit featuring essential products for a flawless look. Includes foundation, eyeshadows, lip colors, and brushes, designed to help you create versatile styles for day and night with ease and confidence.', 5000.00, 70, '4 Years', 'Makep kit.jpg'),
('1722529', 4, 'Arts Foundation', 'Arts Foundation offers a rich, blendable formula that provides medium to full coverage with a natural matte finish. Designed to enhance your complexion while allowing your skin to breathe, it’s perfect for achieving a flawless look that lasts throughout the day.', 989.00, 1000, '6 Months', 'foundation.jpg'),
('1739157', 4, 'Premium Mac lipstics', 'Indulge in rich, vibrant color with this Premium Lipstick Set. Featuring a range of luxurious shades and creamy, long-lasting formulas, it delivers smooth application and intense pigmentation for a flawless look that lasts all day.', 1700.00, 34, '1.5 Year', 'lipstiks.webp'),
('1768464', 4, 'Brushes Kit', 'A complete Makeup Brush Kit designed to provide precision and ease in applying your favorite cosmetics. Includes a variety of soft, high-quality brushes perfect for foundation, eyeshadow, blush, and more—ideal for both beginners and professionals.', 2000.00, 60, '6 Months', 'Brushes kit.jpg'),
('1773932', 4, 'Facial Skincare Kit', 'This Facial Skincare Kit includes essential products carefully curated to cleanse, nourish, and rejuvenate your skin. Suitable for all skin types, it helps achieve a healthy, glowing complexion with regular use, making it perfect for your daily skincare routine.', 2300.00, 10, '1 Year', 'facial kit.webp'),
('1781138', 4, 'Hair Mask Treatment', 'Revitalize your hair with this nourishing Hair Mask Treatment. Enriched with natural ingredients, it deeply moisturizes, repairs damage, and restores shine, leaving your hair soft, smooth, and healthy after each use. Perfect for all hair types.', 3680.00, 15, '1 Year', 'hair treatment.avif'),
('1781570', 4, '12Piece Nail Polish Collection', 'Discover elegance with the Nail Polish Collection Nude 12, featuring a range of 12 sophisticated nude shades. Perfect for every skin tone, this set offers long-lasting, chip-resistant formula for a polished and natural look suitable for any occasion.', 2000.00, 98, '1 Year', 'nail polishes.webp'),
('1796092', 4, 'Crystal Perfume Set (3 in 1)', 'An elegant 3-in-1 crystal perfume set featuring luxurious fragrances, beautifully packaged for gifting or personal indulgence.', 3200.00, 10, '1 Year', 'perfume set.jpg'),
('9931071', 7, 'Icecream Erassers', 'Fun and colorful Ice Cream Erasers that add a playful touch to your stationery. Soft and effective at removing pencil marks without tearing paper, these erasers are perfect for kids and anyone who loves cute, whimsical school supplies.', 210.00, 130, '6 Months', 'icecream errassers.jpg'),
('9934353', 7, 'Board Markers Set', 'This Board Markers Set includes vibrant, quick-drying markers ideal for whiteboards and other non-porous surfaces. Perfect for classrooms, offices, or home use, they offer smooth writing and easy erasing without leaving stains.', 450.00, 120, '6 Months', 'Board Markers.jpg'),
('9950892', 7, 'Blue Ink Pot', 'Classic Blue Ink Pot containing high-quality ink for smooth, consistent writing. Perfect for fountain pens, calligraphy, or art projects, it offers rich color and easy flow to enhance your creativity and everyday writing needs.', 100.00, 50, 'No warranty', 'ink.webp'),
('9959574', 7, 'Stylish Rhinestone Stapler', 'Add a touch of sparkle to your desk with this Stylish Rhinestone Stapler. Combining functionality with glam, it staples papers securely while its dazzling rhinestone design brings elegance and fun to your workspace. Perfect for home or office use.', 1230.00, 150, '1 Year', 'stapler.jpg'),
('9969431', 7, 'Wooden Pencils', 'Classic Wooden Pencils made from high-quality wood for a smooth and consistent writing experience. Ideal for school, office, or sketching, they offer reliable performance with a comfortable grip and easy-to-sharpen design.', 430.00, 200, '6 Months', 'wooden Pencils.jpg'),
('9978076', 7, 'Spiral Notebook', 'A practical Spiral Notebook featuring durable binding and high-quality paper, perfect for note-taking, journaling, or sketching. Its convenient spiral design allows pages to lay flat for easy writing, making it ideal for students, professionals, and creatives alike.', 500.00, 200, '6 Months', 'Spiral notebook.jpg'),
('9989104', 7, 'Geometry Set', 'Complete your math toolkit with this Geometry Set, featuring essential tools like a compass, protractor, ruler, and set squares. Designed for precision and durability, it’s perfect for students and professionals to tackle geometric tasks with ease.', 700.00, 43, '6 Months', 'Geometry set.jpg'),
('9996939', 7, 'Marble Fountain Pen', 'Elegant Marble Fountain Pen combining classic design with smooth writing performance. Featuring a durable nib and a beautifully crafted marble-patterned body, it offers a luxurious writing experience ideal for professionals and pen enthusiasts alike.', 350.00, 97, '1 Year', 'marble fountain pen.jpg');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `User_id` int(11) NOT NULL,
  `Username` varchar(30) NOT NULL,
  `Email` varchar(30) NOT NULL,
  `User_password` varchar(255) NOT NULL,
  `user_role` enum('Admin','Customer','Employee') NOT NULL,
  `Employee_Designation` varchar(100) DEFAULT NULL,
  `Employee_Img` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`User_id`, `Username`, `Email`, `User_password`, `user_role`, `Employee_Designation`, `Employee_Img`) VALUES
(1, 'Admin', 'artsadmin@gmail.com', '$2y$10$NzOqLGovG85tFxMKGZzZpOoamdosJE..xdJOLH18ZELKT9rhlgn4u', 'Admin', NULL, NULL),
(2, 'Ali Khan', 'ali@gmail.com', '$2y$10$2UwwkS9ZnS41T2mM7Im.ge7h4PE763nTay1ND6i8adLUZtPLVKTry', 'Employee', 'Handles order processing and confirms payments.', 'Ali Khan.jpg'),
(3, 'Fatima Noor', 'fatima@gmail.com', '$2y$10$pdsYgalQb66wk.iahc0YVuZCymsB3e0tQit4iTVx0Vi.mH.SChjIO', 'Employee', 'Handles order returns and exchange requests.', 'Fatima Noor.jpg'),
(4, 'Bilal Hussain', 'bilal@gmail.com', '$2y$10$wbmjEavZfDSvKBwCgbmi4ef6YTnvUZRMnS4BtmGwlV/54x.xpMacG', 'Employee', 'Updates stock levels and manages product inventory.', 'Bilal Hussain.jpeg'),
(5, 'Sara Ahmed', 'sara@gmail.com', '$2y$10$.7oFPCJoGsgd5R035RE1mu/xsFhQohM2LxFAAgRaHMSP7Pi/HOmZK', 'Employee', 'Prepares packaging and ensures delivery.', 'Sarah Ahmed.jpg'),
(6, 'Omar Raza', 'omar@gmail.com', '$2y$10$SQ5ABbWfPN8rgh6Z5J2uxeMD5A1c8XKE5fXeL16GMvxF5yROVzCvq', 'Employee', 'Tracks orders and prepares sales reports.', 'Omar Raza.jpg'),
(7, 'Zainab Akram', 'zainab@gmail.com', '$2y$10$b1c7Rvi49zw3STBZWAcFe.lvK6EfCToyEu0J2MrtTxueRhW/odDoe', 'Employee', 'Ensures product quality check before shipping.', 'Zainab Akram.jpg'),
(8, 'Arfa Saeed', 'arfasaeed11may2007@gmail.com', '$2y$10$9geJBsZxyz.FDvsAPngLg.ZrUDF.vnUHb82JDWH51XzyoDufiomVu', 'Customer', NULL, NULL);

--
-- Indexes for dumped tables
--

--
-- Indexes for table `categories`
--
ALTER TABLE `categories`
  ADD PRIMARY KEY (`category_id`);

--
-- Indexes for table `contact_details`
--
ALTER TABLE `contact_details`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `faq`
--
ALTER TABLE `faq`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `feedback`
--
ALTER TABLE `feedback`
  ADD PRIMARY KEY (`feedback_id`);

--
-- Indexes for table `news`
--
ALTER TABLE `news`
  ADD PRIMARY KEY (`news_id`);

--
-- Indexes for table `orders`
--
ALTER TABLE `orders`
  ADD PRIMARY KEY (`order_id`),
  ADD UNIQUE KEY `order_number` (`order_number`);

--
-- Indexes for table `password_resets`
--
ALTER TABLE `password_resets`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_id` (`user_id`);

--
-- Indexes for table `products`
--
ALTER TABLE `products`
  ADD PRIMARY KEY (`product_id`),
  ADD KEY `fk_products_category` (`category_id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`User_id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `categories`
--
ALTER TABLE `categories`
  MODIFY `category_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT for table `contact_details`
--
ALTER TABLE `contact_details`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `faq`
--
ALTER TABLE `faq`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `feedback`
--
ALTER TABLE `feedback`
  MODIFY `feedback_id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `news`
--
ALTER TABLE `news`
  MODIFY `news_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `orders`
--
ALTER TABLE `orders`
  MODIFY `order_id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `password_resets`
--
ALTER TABLE `password_resets`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=85;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `User_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `password_resets`
--
ALTER TABLE `password_resets`
  ADD CONSTRAINT `password_resets_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`User_id`) ON DELETE CASCADE;

--
-- Constraints for table `products`
--
ALTER TABLE `products`
  ADD CONSTRAINT `fk_products_category` FOREIGN KEY (`category_id`) REFERENCES `categories` (`category_id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
