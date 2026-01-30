<?php
/**
 * موصل قاعدة البيانات الرئيسي.
 * تمّ فصل هذا الملف لضمان إعادة الاستخدام والتعديل المركزي.
 */
$host = "localhost";
$user = "root";
$pass = "";
$dbname = "natural_care_db";

$conn = new mysqli($host, $user, $pass, $dbname);

if ($conn->connect_error) {
    error_log("[db_connect] فشل الاتصال: " . $conn->connect_error);
    die("فشل الاتصال بخادم قاعدة البيانات، حاول مرة أخرى لاحقاً.");
}

$conn->set_charset("utf8mb4");

// التأكد من وجود جدول المنتجات الأساسي
// ensure necessary tables exist
$tables = [
    "CREATE TABLE IF NOT EXISTS categories (
        id INT AUTO_INCREMENT PRIMARY KEY,
        name VARCHAR(120) NOT NULL UNIQUE,
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4",
    "CREATE TABLE IF NOT EXISTS products (
        id INT AUTO_INCREMENT PRIMARY KEY,
        name VARCHAR(255) NOT NULL,
        category_id INT NOT NULL,
        description TEXT,
        image VARCHAR(255),
        created_by_admin INT,
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4",
    "CREATE TABLE IF NOT EXISTS care_tips (
        id INT AUTO_INCREMENT PRIMARY KEY,
        title VARCHAR(255) NOT NULL,
        body TEXT NOT NULL,
        category_id INT NOT NULL,
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4",
    "CREATE TABLE IF NOT EXISTS testimonials (
        id INT AUTO_INCREMENT PRIMARY KEY,
        author VARCHAR(120) NOT NULL,
        role VARCHAR(120),
        message TEXT NOT NULL,
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4",
    "CREATE TABLE IF NOT EXISTS inquiries (
        id INT AUTO_INCREMENT PRIMARY KEY,
        name VARCHAR(120) NOT NULL,
        email VARCHAR(200) NOT NULL,
        message TEXT NOT NULL,
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4",
    "CREATE TABLE IF NOT EXISTS users (
        id INT AUTO_INCREMENT PRIMARY KEY,
        name VARCHAR(120) NOT NULL,
        email VARCHAR(200) NOT NULL UNIQUE,
        password VARCHAR(255) NOT NULL,
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4",
    "CREATE TABLE IF NOT EXISTS product_requests (
        id INT AUTO_INCREMENT PRIMARY KEY,
        user_id INT NOT NULL,
        name VARCHAR(255) NOT NULL,
        category_id INT NOT NULL,
        description TEXT,
        image VARCHAR(255),
        status ENUM('pending','approved','rejected') NOT NULL DEFAULT 'pending',
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4",
    "CREATE TABLE IF NOT EXISTS admins (
        id INT AUTO_INCREMENT PRIMARY KEY,
        name VARCHAR(120) NOT NULL,
        email VARCHAR(200) NOT NULL UNIQUE,
        password VARCHAR(255) NOT NULL,
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4"
];

foreach ($tables as $sql) {
    $conn->query($sql);
}

$defaultCategories = [
    'قسم الزيوت',
    'قسم الكريمات',
    'قسم الأعشاب',
    'قسم الصابون'
];
foreach ($defaultCategories as $catName) {
    $stmt = $conn->prepare("INSERT IGNORE INTO categories (name) VALUES (?)");
    $stmt->bind_param("s", $catName);
    $stmt->execute();
    $stmt->close();
}

$specialAdmins = [
    ['name' => 'مدير كنوز الملكة', 'email' => 'admin@kwonwaz.com', 'password' => password_hash('Admin@123', PASSWORD_DEFAULT)],
    ['name' => 'مدير الدعم', 'email' => 'support@kwonwaz.com', 'password' => password_hash('Support@123', PASSWORD_DEFAULT)],
    ['name' => 'مدير المحتوى', 'email' => 'content@kwonwaz.com', 'password' => password_hash('Content@123', PASSWORD_DEFAULT)],
];
foreach ($specialAdmins as $adminData) {
    $stmt = $conn->prepare("
        INSERT INTO admins (name, email, password)
        VALUES (?, ?, ?)
        ON DUPLICATE KEY UPDATE name = VALUES(name), password = VALUES(password)
    ");
    $stmt->bind_param("sss", $adminData['name'], $adminData['email'], $adminData['password']);
    $stmt->execute();
    $stmt->close();
}

$defaultUsers = [
    ['name' => 'مستخدم تجريبي', 'email' => 'user1@kwonwaz.com', 'password' => password_hash('User@123', PASSWORD_DEFAULT)],
    ['name' => 'صديقة الطبيعة', 'email' => 'naturelover@kwonwaz.com', 'password' => password_hash('Herbal@321', PASSWORD_DEFAULT)],
];
foreach ($defaultUsers as $userData) {
    $stmt = $conn->prepare("
        INSERT INTO users (name, email, password)
        VALUES (?, ?, ?)
        ON DUPLICATE KEY UPDATE name = VALUES(name), password = VALUES(password)
    ");
    $stmt->bind_param("sss", $userData['name'], $userData['email'], $userData['password']);
    $stmt->execute();
    $stmt->close();
}
