<?php
require_once 'auth.php';
require_once 'db_connect.php';

$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';

    if ($email === '' || $password === '') {
        $errors[] = 'يرجى إدخال البريد وكلمة المرور.';
    } else {
        $stmt = $conn->prepare("SELECT * FROM users WHERE email = ?");
        $stmt->bind_param("s", $email);
        $stmt->execute();
        $user = $stmt->get_result()->fetch_assoc();
        $stmt->close();

        if ($user && password_verify($password, $user['password'])) {
            loginUser($user);
            header('Location: index.php');
            exit;
        }
        $errors[] = 'البريد الإلكتروني أو كلمة المرور غير صحيحة.';
    }
}
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>تسجيل دخول المستخدم</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <link rel="stylesheet" href="css/site.css">
</head>
<body>
<?php include 'partials/navbar.php'; ?>

<main>
    <section class="auth-section">
        <div class="container">
            <div class="section-header text-center">
                <h2 class="section-title">تسجيل دخول المستخدم</h2>
                <p class="section-description">الوصول إلى الطلبات والمشاركة في تطوير العناية الطبيعية.</p>
            </div>
            <div class="auth-grid">
                <div class="auth-card">
                    <h3>أهلاً بك مجدداً</h3>
                    <p>استخدم البريد الإلكتروني وكلمة المرور للاستمرار.</p>
                    <?php foreach ($errors as $error): ?>
                        <div class="alert notification warning"><?php echo htmlspecialchars($error, ENT_QUOTES); ?></div>
                    <?php endforeach; ?>
                    <form method="post" class="site-form">
                        <input type="email" name="email" placeholder="البريد الإلكتروني" required>
                        <input type="password" name="password" placeholder="كلمة المرور" required>
                        <button type="submit">دخول</button>
                    </form>
                    <p class="text-muted mt-2">ليس لديك حساب؟ <a href="user_register.php">سجل الآن</a></p>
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
