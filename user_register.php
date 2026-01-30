<?php
require_once 'auth.php';
require_once 'db_connect.php';

$errors = [];
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';
    $passwordConfirm = $_POST['password_confirm'] ?? '';

    if ($name === '' || $email === '' || $password === '') {
        $errors[] = 'يرجى تعبئة كل الحقول.';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = 'البريد ليس صالحاً.';
    } elseif ($password !== $passwordConfirm) {
        $errors[] = 'كلمات المرور غير متطابقة.';
    } else {
        $hash = password_hash($password, PASSWORD_DEFAULT);
        $stmt = $conn->prepare("INSERT INTO users (name, email, password) VALUES (?, ?, ?)");
        $stmt->bind_param("sss", $name, $email, $hash);
        if ($stmt->execute()) {
            $success = 'تم إنشاء حسابك، يمكنك الآن تسجيل الدخول.';
        } else {
            $errors[] = 'حدث خطأ، ربما البريد مُستخدم.';
        }
        $stmt->close();
    }
}
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>تسجيل مستخدم جديد</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <link rel="stylesheet" href="css/site.css">
</head>
<body>
<?php include 'partials/navbar.php'; ?>

<main>
    <section class="auth-section">
        <div class="container">
            <div class="section-header text-center">
                <h2 class="section-title">إنشاء حساب جديد</h2>
                <p class="section-description">انضم إلى عائلة كنوز الملكة لتصلك العروض وتسجل طلباتك بسهولة.</p>
            </div>
            <div class="auth-grid">
                <div class="auth-card">
                    <h3>خطوات بسيطة</h3>
                    <p>املأ الحقول التالية ليتم تسجيلك فورًا.</p>
                    <?php if ($success): ?>
                        <div class="alert notification success"><?php echo htmlspecialchars($success, ENT_QUOTES); ?></div>
                    <?php endif; ?>
                    <?php foreach ($errors as $error): ?>
                        <div class="alert notification warning"><?php echo htmlspecialchars($error, ENT_QUOTES); ?></div>
                    <?php endforeach; ?>
                    <form method="post" class="site-form">
                        <input name="name" placeholder="الاسم الكامل" required value="<?php echo htmlspecialchars($name ?? '', ENT_QUOTES); ?>">
                        <input name="email" type="email" placeholder="البريد الإلكتروني" required value="<?php echo htmlspecialchars($email ?? '', ENT_QUOTES); ?>">
                        <input name="password" type="password" placeholder="كلمة المرور" required>
                        <input name="password_confirm" type="password" placeholder="تأكيد كلمة المرور" required>
                        <button type="submit">أنشئ الحساب</button>
                    </form>
                    <p class="text-muted mt-2">لديك حساب؟ <a href="user_login.php">تسجيل الدخول</a></p>
                </div>
            </div>
        </div>
    </section>
</main>

<?php include 'partials/footer.php'; ?>

<script src="https://cdnjs.cloudflare.com/ajax/libs/gsap/3.13.0/gsap.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/gsap/3.13.0/ScrollTrigger.min.js"></script>
<script src="js/main.js"></script>
</body>
</html>
