<?php
include 'db_connect.php';
$submissionFeedback = '';
$submissionErrors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['send_inquiry'])) {
    $name = trim($_POST['name']);
    $email = trim($_POST['email']);
    $message = trim($_POST['message']);

    if ($name === '') {
        $submissionErrors[] = 'الاسم مطلوب.';
    }
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $submissionErrors[] = 'يرجى إدخال بريد إلكتروني صالح.';
    }
    if ($message === '') {
        $submissionErrors[] = 'أضف رسالتك حتى نستطيع مساعدتك.';
    }

    if (empty($submissionErrors)) {
        $stmt = $conn->prepare("INSERT INTO inquiries (name, email, message) VALUES (?, ?, ?)");
        $stmt->bind_param("sss", $name, $email, $message);
        if ($stmt->execute()) {
            $submissionFeedback = 'تم استلام رسالتك. سنعود إليك خلال 24 ساعة.';
        } else {
            $submissionErrors[] = 'فشل الإرسال، حاول لاحقاً.';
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
    <title>تواصل معنا — كنوز الملكة</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <link rel="stylesheet" href="css/site.css">
</head>
<body>
<?php include 'partials/navbar.php'; ?>

<main>
    <section class="hero">
        <div class="container">
            <div class="hero-grid">
                <div class="hero-content">
                    <span class="hero-pill">تواصل بشفافية</span>
                    <h1>نحن هنا لنسمعك</h1>
                    <p>شاركنا استفسارك وسنعود إليك خلال 24 ساعة.</p>
                </div>
                <div class="hero-media">
                    <div class="hero-slider">
                        <div class="hero-slide" style="background-image: url('img/d.jfif');"></div>
                        <div class="hero-slide" style="background-image: url('img/e.jfif'); animation-delay: 4s;"></div>
                        <div class="hero-slide" style="background-image: url('img/f.jfif'); animation-delay: 8s;"></div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="contact-section">
        <div class="container">
            <div class="contact-grid">
                <div class="contact-card">
                    <strong>مكتب خدمة العملاء</strong>
                    <a href="mailto:info@kwonwazlocal.com">info@kwonwazlocal.com</a>
                    <p>العنوان: شارع النخيل، جدة</p>
                    <p>الهاتف: +966 59 123 4567</p>
                    <p>ساعات التواصل: الأحد - الخميس، 9 صباحاً - 8 مساءً</p>
                </div>
                <div class="contact-card">
                    <strong>ارسل رسالة</strong>
                    <?php if ($submissionFeedback): ?>
                        <div class="alert notification success"><?php echo htmlspecialchars($submissionFeedback, ENT_QUOTES); ?></div>
                    <?php endif; ?>
                    <?php if (!empty($submissionErrors)): ?>
                        <?php foreach ($submissionErrors as $error): ?>
                            <div class="alert notification warning"><?php echo htmlspecialchars($error, ENT_QUOTES); ?></div>
                        <?php endforeach; ?>
                    <?php endif; ?>
                    <form class="site-form" method="post">
                        <input name="name" placeholder="الاسم" required>
                        <input name="email" type="email" placeholder="البريد الإلكتروني" required>
                        <textarea name="message" rows="4" placeholder="رسالتك" required></textarea>
                        <button type="submit" name="send_inquiry">إرسال</button>
                    </form>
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
