CREATE DATABASE IF NOT EXISTS `natural_care_db`
  CHARACTER SET utf8mb4
  COLLATE utf8mb4_general_ci;

USE `natural_care_db`;

CREATE TABLE IF NOT EXISTS `categories` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `name` VARCHAR(120) NOT NULL UNIQUE,
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

CREATE TABLE IF NOT EXISTS `products` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `name` VARCHAR(255) NOT NULL,
  `category_id` INT UNSIGNED NOT NULL,
  `description` TEXT,
  `image` VARCHAR(255),
  `created_by_admin` INT UNSIGNED,
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

CREATE TABLE IF NOT EXISTS `care_tips` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `title` VARCHAR(255) NOT NULL,
  `body` TEXT NOT NULL,
  `category_id` INT UNSIGNED NOT NULL,
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

CREATE TABLE IF NOT EXISTS `testimonials` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `author` VARCHAR(120) NOT NULL,
  `role` VARCHAR(120),
  `message` TEXT NOT NULL,
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

CREATE TABLE IF NOT EXISTS `inquiries` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `name` VARCHAR(120) NOT NULL,
  `email` VARCHAR(200) NOT NULL,
  `message` TEXT NOT NULL,
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

CREATE TABLE IF NOT EXISTS `users` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `name` VARCHAR(120) NOT NULL,
  `email` VARCHAR(200) NOT NULL UNIQUE,
  `password` VARCHAR(255) NOT NULL,
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

CREATE TABLE IF NOT EXISTS `product_requests` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `user_id` INT UNSIGNED NOT NULL,
  `name` VARCHAR(255) NOT NULL,
  `category_id` INT UNSIGNED NOT NULL,
  `description` TEXT,
  `image` VARCHAR(255),
  `status` ENUM('pending','approved','rejected') NOT NULL DEFAULT 'pending',
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

CREATE TABLE IF NOT EXISTS `admins` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `name` VARCHAR(120) NOT NULL,
  `email` VARCHAR(200) NOT NULL UNIQUE,
  `password` VARCHAR(255) NOT NULL,
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

INSERT INTO `categories` (`id`, `name`) VALUES
  (1, 'قسم الزيوت'),
  (2, 'قسم الكريمات'),
  (3, 'قسم الأعشاب'),
  (4, 'قسم الصابون');

INSERT INTO `products` (`name`, `category_id`, `description`)
VALUES
  ('زيت الريحان العطري', 1, 'خالي من الإضافات الصناعية، مثالي للتدليك قبل النوم.'),
  ('كريم الرشا المهدئ', 3, 'تركيبة غنية بالألوة فيرا وفيتامين E لترطيب عميق.'),
  ('خلطة الأعشاب الخضراء', 3, 'مزيج من الأعشاب المنتقاة لتعزيز المناعة اليومية.');

INSERT INTO `care_tips` (`title`, `body`, `category_id`) VALUES
  ('تنشيط الدورة الدموية بالزيوت', 'دلكي فروة الرأس بزيت اللافندر مرتين أسبوعيًا لتحسين الدورة الدموية والشعور بالتحسن الفوري.', 1),
  ('بيئة نظيفة للوجه', 'استخدمي رذاذ مهدئ يعتمد على ماء الورد بعد التنظيف لتقليص المسام وإعداد البشرة للترطيب.', 2);

INSERT INTO `testimonials` (`author`, `role`, `message`) VALUES
  ('ليلى الحاج', 'مدونة جمال طبيعية', 'منتجات كنوز الملكة أعادت الصفاء لبشرتي، أحب تفاصيل التغليف والعناية في كل عبوة.'),
  ('منى فوزي', 'خبيرة عناية', 'مزيج الأعشاب الذي أطلقتموه يتناسب مع البشرة الحساسة ويمنح إحساسًا مهدئًا فوريًا.');

INSERT INTO `admins` (`name`, `email`, `password`) VALUES
  ('أميرة كنوز', 'admin@kwonwaz.local', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi'),
  ('صافية بدر', 'supervisor@kwonwaz.local', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi');

INSERT INTO `users` (`name`, `email`, `password`) VALUES
  ('رائدة القيسي', 'raeda@example.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi'),
  ('ميساء الحربي', 'maysaa@example.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi');

INSERT INTO `products` (`name`, `category_id`, `description`, `image`, `created_by_admin`) VALUES
  ('زيت الملوك المعطر', 1, 'خليط مرطب بنفحات الحبحب والورد ينعش البشرة بعد الاستحمام.', 'img/ff.jpg', 1),
  ('كريم القمر الناعم', 2, 'تركيبة كريمية بتركيز عالٍ من الزبدة الطبيعية، يعمل على نعومة فائقة.', 'img/c.jfif', 2),
  ('روزماري العناية مع العسل', 3, 'زيت مركّز يحافظ على الصحة الجلدية ومليء بمضادات الأكسدة.', 'img/a.jfif', 1);

INSERT INTO `product_requests` (`user_id`, `name`, `category_id`, `description`, `status`) VALUES
  (1, 'مصل لمسة الحرير', 2, 'تركيبة مصل خفيفة تمتصها البشرة بسرعة وتمنح توهجاً حريريًا.', 'pending'),
  (2, 'زيت توت البرية', 1, 'مزيج من زيوت التوت يوفر حماية طبيعية ويعدّل لون البشرة.', 'approved');

INSERT INTO `inquiries` (`name`, `email`, `message`) VALUES
  ('نسمات الكرماني', 'nsmat@example.com', 'ما هي أسرع طريقة لتنسيق مجموعة الروتين اليومي؟'),
  ('صفاء الرفاعي', 'safa@example.com', 'هل يمكنني طلب تركيبة مخصصة للجلد الجاف؟');
