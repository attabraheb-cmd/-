-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Jan 09, 2026 at 01:41 AM
-- Server version: 10.4.32-MariaDB
-- PHP Version: 8.1.25

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `natural_care_db`
--

-- --------------------------------------------------------

--
-- Table structure for table `admins`
--

CREATE TABLE `admins` (
  `id` int(10) UNSIGNED NOT NULL,
  `name` varchar(120) NOT NULL,
  `email` varchar(200) NOT NULL,
  `password` varchar(255) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `admins`
--

INSERT INTO `admins` (`id`, `name`, `email`, `password`, `created_at`) VALUES
(1, 'مدير كنوز الملكة', 'admin@kwonwaz.com', '$2y$10$QenzRlr3H8DwWmcQePKLf.kLlZyMWaOPSylocD72r2DUM10TGmAm6', '2026-01-08 20:16:53'),
(3, 'مدير المحتوى', 'content@kwonwaz.com', '$2y$10$8OXe/Lljoz/Czc7DYthDgeZgFpVxgQ8f2lmJvWwiiSYNtirHAbtYO', '2026-01-08 20:43:17'),
(560, 'yasser', 'm@m.m', '$2y$10$QbE4cWhRPAFFNjzPTRX9I.E3m7nJ/YzodZj2Wwqizh.COGv9N9qfa', '2026-01-09 00:27:44'),
(580, 'مدير الدعم', 'support@kwonwaz.com', '$2y$10$hZRI82Dwxvcg0xY9VTnbfOGF75z9LBMSJNDDjRXbsbF/D.Y1ID5LW', '2026-01-09 00:33:50'),
(582, 'yasser', 'q@q.q', '$2y$10$TDco2Zhljt1VOM0vrQQZ6eBCpa4GdaO5NNqOqxq0qvs80l3L4AUbO', '2026-01-09 00:33:50'),
(586, 'jhad', 'j@j.j', '$2y$10$dkeq/ehtNHruC9b.aMbF6uZsxsuu.inVrVI5DEO/fUM3jHlhi5ZOa', '2026-01-09 00:34:44'),
(623, 'أميرة كنوز', 'admin@kwonwaz.local', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', '2026-01-09 00:37:07'),
(624, 'صافية بدر', 'supervisor@kwonwaz.local', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', '2026-01-09 00:37:07');

-- --------------------------------------------------------

--
-- Table structure for table `care_tips`
--

CREATE TABLE `care_tips` (
  `id` int(10) UNSIGNED NOT NULL,
  `title` varchar(255) NOT NULL,
  `body` text NOT NULL,
  `category_id` int(10) UNSIGNED NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `care_tips`
--

INSERT INTO `care_tips` (`id`, `title`, `body`, `category_id`, `created_at`) VALUES
(1, 'تنشيط الدورة الدموية بالزيوت', 'دلكي فروة الرأس بزيت اللافندر مرتين أسبوعيًا لتحسين الدورة الدموية والشعور بالتحسن الفوري.', 1, '2026-01-08 20:16:33'),
(2, 'بيئة نظيفة للوجه', 'استخدمي رذاذ مهدئ يعتمد على ماء الورد بعد التنظيف لتقليص المسام وإعداد البشرة للترطيب.', 2, '2026-01-08 20:16:33');

-- --------------------------------------------------------

--
-- Table structure for table `categories`
--

CREATE TABLE `categories` (
  `id` int(10) UNSIGNED NOT NULL,
  `name` varchar(120) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `categories`
--

INSERT INTO `categories` (`id`, `name`, `created_at`) VALUES
(1, 'قسم الزيوت', '2026-01-08 20:16:33'),
(2, 'قسم الكريمات', '2026-01-08 20:16:33'),
(3, 'قسم الأعشاب', '2026-01-08 20:16:33'),
(4, 'قسم الصابون', '2026-01-08 20:16:33');

-- --------------------------------------------------------

--
-- Table structure for table `inquiries`
--

CREATE TABLE `inquiries` (
  `id` int(10) UNSIGNED NOT NULL,
  `name` varchar(120) NOT NULL,
  `email` varchar(200) NOT NULL,
  `message` text NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `inquiries`
--

INSERT INTO `inquiries` (`id`, `name`, `email`, `message`, `created_at`) VALUES
(1, 'نسمات الكرماني', 'nsmat@example.com', 'ما هي أسرع طريقة لتنسيق مجموعة الروتين اليومي؟', '2026-01-09 00:37:07'),
(2, 'صفاء الرفاعي', 'safa@example.com', 'هل يمكنني طلب تركيبة مخصصة للجلد الجاف؟', '2026-01-09 00:37:07');

-- --------------------------------------------------------

--
-- Table structure for table `products`
--

CREATE TABLE `products` (
  `id` int(10) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `category_id` int(10) UNSIGNED NOT NULL,
  `description` text DEFAULT NULL,
  `image` varchar(255) DEFAULT NULL,
  `created_by_admin` int(10) UNSIGNED DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `products`
--

INSERT INTO `products` (`id`, `name`, `category_id`, `description`, `image`, `created_by_admin`, `created_at`) VALUES
(2, 'كريم الرشا المهدئ', 2, 'تركيبة غنيةghfihgv بالألوة فيرا وفيتامين E لترطيب عميق.', '', NULL, '2026-01-08 20:16:33'),
(3, 'خلطة الأعشاب الخضراء', 3, 'مزيج من الأعشاب المنتقاة لتعزيز المناعة اليومية.', NULL, NULL, '2026-01-08 20:16:33'),
(7, 'زيت الملوك المعطر', 1, 'خليط مرطب بنفحات الحبحب والورد ينعش البشرة بعد الاستحمام.', 'img/ff.jpg', 1, '2026-01-09 00:37:07'),
(8, 'كريم القمر الناعم', 2, 'تركيبة كريمية بتركيز عالٍ من الزبدة الطبيعية، يعمل على نعومة فائقة.', 'img/c.jfif', 2, '2026-01-09 00:37:07'),
(9, 'روزماري العناية مع العسل', 3, 'زيت مركّز يحافظ على الصحة الجلدية ومليء بمضادات الأكسدة.', 'img/a.jfif', 1, '2026-01-09 00:37:07'),
(10, 'مصل لمسة الحرير', 2, 'تركيبة مصل خفيفة تمتصها البشرة بسرعة وتمنح توهجاً حريريًا.', NULL, 1, '2026-01-09 00:37:33');

-- --------------------------------------------------------

--
-- Table structure for table `product_requests`
--

CREATE TABLE `product_requests` (
  `id` int(10) UNSIGNED NOT NULL,
  `user_id` int(10) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `category_id` int(10) UNSIGNED NOT NULL,
  `description` text DEFAULT NULL,
  `image` varchar(255) DEFAULT NULL,
  `status` enum('pending','approved','rejected') NOT NULL DEFAULT 'pending',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `product_requests`
--

INSERT INTO `product_requests` (`id`, `user_id`, `name`, `category_id`, `description`, `image`, `status`, `created_at`) VALUES
(1, 1, '0', 3, 'lgjnkrkjekjdsk v', 'uploads/img_69601369e97a80.62291657.jpg', 'approved', '2026-01-08 20:28:25'),
(2, 1, '0', 4, 'بلباتنمك', 'uploads/img_69603e80a41ea7.33364927.png', 'approved', '2026-01-08 23:32:16'),
(3, 1, 'مصل لمسة الحرير', 2, 'تركيبة مصل خفيفة تمتصها البشرة بسرعة وتمنح توهجاً حريريًا.', NULL, 'approved', '2026-01-09 00:37:07'),
(4, 2, 'زيت توت البرية', 1, 'مزيج من زيوت التوت يوفر حماية طبيعية ويعدّل لون البشرة.', NULL, 'approved', '2026-01-09 00:37:07');

-- --------------------------------------------------------

--
-- Table structure for table `testimonials`
--

CREATE TABLE `testimonials` (
  `id` int(10) UNSIGNED NOT NULL,
  `author` varchar(120) NOT NULL,
  `role` varchar(120) DEFAULT NULL,
  `message` text NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `testimonials`
--

INSERT INTO `testimonials` (`id`, `author`, `role`, `message`, `created_at`) VALUES
(1, 'ليلى الحاج', 'مدونة جمال طبيعية', 'منتجات كنوز الملكة أعادت الصفاء لبشرتي، أحب تفاصيل التغليف والعناية في كل عبوة.', '2026-01-08 20:16:33'),
(2, 'منى فوزي', 'خبيرة عناية', 'مزيج الأعشاب الذي أطلقتموه يتناسب مع البشرة الحساسة ويمنح إحساسًا مهدئًا فوريًا.', '2026-01-08 20:16:33');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(10) UNSIGNED NOT NULL,
  `name` varchar(120) NOT NULL,
  `email` varchar(200) NOT NULL,
  `password` varchar(255) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `name`, `email`, `password`, `created_at`) VALUES
(1, 'yasser', 'y@y.y', '$2y$10$1bIRQDQ94TPVLjkS8kXZBOY/XuFo7PFGmorpbY/8zBU2cHVDZLOeq', '2026-01-08 20:27:35'),
(2, 'مستخدم تجريبي', 'user1@kwonwaz.com', '$2y$10$3iPsBPlwtH/DQAaZATOMW.SdhHSuW1raIzJxppCWZega/U5f7fkPW', '2026-01-08 20:45:21'),
(3, 'صديقة الطبيعة', 'naturelover@kwonwaz.com', '$2y$10$xk/q1TP9Ns7llj029f/CluxOx66MOvPX06Uwgi1Hel.CMLd3l2hbq', '2026-01-08 20:45:21'),
(412, 'رائدة القيسي', 'raeda@example.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', '2026-01-09 00:37:07'),
(413, 'ميساء الحربي', 'maysaa@example.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', '2026-01-09 00:37:07');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `admins`
--
ALTER TABLE `admins`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `email` (`email`);

--
-- Indexes for table `care_tips`
--
ALTER TABLE `care_tips`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `categories`
--
ALTER TABLE `categories`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `name` (`name`);

--
-- Indexes for table `inquiries`
--
ALTER TABLE `inquiries`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `products`
--
ALTER TABLE `products`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `product_requests`
--
ALTER TABLE `product_requests`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `testimonials`
--
ALTER TABLE `testimonials`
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
-- AUTO_INCREMENT for table `admins`
--
ALTER TABLE `admins`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=673;

--
-- AUTO_INCREMENT for table `care_tips`
--
ALTER TABLE `care_tips`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=16;

--
-- AUTO_INCREMENT for table `categories`
--
ALTER TABLE `categories`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=1046;

--
-- AUTO_INCREMENT for table `inquiries`
--
ALTER TABLE `inquiries`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `products`
--
ALTER TABLE `products`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT for table `product_requests`
--
ALTER TABLE `product_requests`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `testimonials`
--
ALTER TABLE `testimonials`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=446;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
