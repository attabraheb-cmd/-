<?php
include 'db_connect.php';
$testimonials = [];
$result = $conn->query("SELECT * FROM testimonials ORDER BY created_at DESC");
while ($row = $result->fetch_assoc()) {
    $testimonials[] = $row;
}
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>عن المشروع — كنوز الملكة</title>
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
                    <span class="hero-pill">رؤية طبيعية</span>
                    <h1>عن كنوز الملكة</h1>
                    <p>جمعنا الإرث العربي في تركيبات طبيعية مدروسة تليق بإطلالة يومية متجددة.</p>
                </div>
                <div class="hero-media">
                    <div class="hero-slider">
                        <div class="hero-slide" style="background-image: url('img/images.jfif');"></div>
                        <div class="hero-slide" style="background-image: url('img/images (2).jfif'); animation-delay: 4s;"></div>
                        <div class="hero-slide" style="background-image: url('img/images (1).jfif'); animation-delay: 8s;"></div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="section">
        <div class="container">
            <div class="section-header">
                <h2 class="section-title">رحلتنا</h2>
                <p class="section-description">فريق من محبات العناية الطبيعية ومختصين في التركيبات الجلدة يلتزمون بالشفافية والجودة.</p>
            </div>
            <div class="feature-grid">
                <div class="feature-card">
                    <i class="bi bi-droplet text-success fs-3"></i>
                    <h3>مكونات نقية</h3>
                    <p>نختار الزيوت والأعشاب بعناية مع توثيق كل مصدر.</p>
                </div>
                <div class="feature-card">
                    <i class="bi bi-mic text-success fs-3"></i>
                    <h3>دعم ثقافي</h3>
                    <p>محتوى كامل بالعربية مع تركيز على سياق السرد المحلي.</p>
                </div>
                <div class="feature-card">
                    <i class="bi bi-heart text-success fs-3"></i>
                    <h3>تجربة إنسانية</h3>
                    <p>فريق الدعم متاح لتوجيهك خلال رحلتك مع المنتجات.</p>
                </div>
            </div>
        </div>
    </section>

    <section class="testimonial-section">
        <div class="container">
            <div class="section-header">
                <h2 class="section-title">آراء عملائنا</h2>
                <p class="section-description">صوت المستخدمين يثبت جودة التجربة والمنتجات.</p>
            </div>
            <div class="testimonial-grid">
                <?php if (empty($testimonials)): ?>
                    <p class="text-center">لم يتم توفير شهادات بعد.</p>
                <?php else: ?>
                    <?php foreach ($testimonials as $testimony): ?>
                        <div class="testimonial-card">
                            <p>"<?php echo nl2br(htmlspecialchars($testimony['message'], ENT_QUOTES)); ?>"</p>
                            <span class="testimonial-author"><?php echo htmlspecialchars($testimony['author'], ENT_QUOTES); ?></span>
                            <?php if (!empty($testimony['role'])): ?>
                                <small class="text-muted"><?php echo htmlspecialchars($testimony['role'], ENT_QUOTES); ?></small>
                            <?php endif; ?>
                        </div>
                    <?php endforeach; ?>
                <?php endif; ?>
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
