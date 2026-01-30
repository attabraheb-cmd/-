<?php
session_start();
include 'db_connect.php';
require_once 'helpers/text.php';

$categories = $conn->query("SELECT * FROM categories ORDER BY name")->fetch_all(MYSQLI_ASSOC);
$products = $conn->query("
    SELECT p.*, c.name AS category_name
    FROM products p
    LEFT JOIN categories c ON p.category_id = c.id
    ORDER BY p.created_at DESC
")->fetch_all(MYSQLI_ASSOC);
$tips = $conn->query("
    SELECT t.*, c.name AS category_name
    FROM care_tips t
    LEFT JOIN categories c ON t.category_id = c.id
    ORDER BY t.created_at DESC
    LIMIT 6
")->fetch_all(MYSQLI_ASSOC);
$testimonials = $conn->query("SELECT * FROM testimonials ORDER BY created_at DESC LIMIT 6")->fetch_all(MYSQLI_ASSOC);
$featureList = [
    ['title' => 'وصفات طبيعية معتمدة', 'description' => 'نتعامل مع مصادر موثوقة لنقدم زيوت وأعشاب نقية تعمل بفعالية مع بشرتك.'],
    ['title' => 'تجربة شراء سلسة', 'description' => 'تصميم بسيط يربطك بالمنتجات ويقودك إلى التفاعل في أقل من نقرتين.'],
    ['title' => 'دعم ثقافي عربي', 'description' => 'محتوى كامل بالعربية مع اهتمام بالتفاصيل الثقافية والتوجيهات الواضحة.'],
];
$heroImages = ['img/a.jfif', 'img/b.jfif', 'img/unnamed.jpg'];

?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>كنوز الملكة</title>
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
                    <span class="hero-pill">منتجات طبيعية 100%</span>
                    <h1>كنوز الملكة — عناية يومية تنبض بالنقاء والطبيعة</h1>
                    <p>نسّقنا من الطبيعة كل ما يعيد للبشرة إشراقتها، مع واجهة سهلة تدفعك نحو التفاعل والثقة.</p>
                    <div class="hero-actions">
                        <a href="catalog.php" class="primary">تصفح المنتجات</a>
                        <a href="<?php echo isUserLoggedIn() ? 'submit-product.php' : 'user_login.php'; ?>" class="secondary">
                            <?php echo isUserLoggedIn() ? 'أرسل اقتراح منتج' : 'سجل دخولك لطلب منتج'; ?>
                        </a>
                    </div>
                    <div class="hero-meta">
                        <span>تحديث يومي للعروض الخاصة</span>
                        <span>دعم مباشر بالعربية</span>
                        <span>نظام دفع آمن</span>
                    </div>
                </div>
                <div class="hero-media">
                    <img src="img/ff.jpg" alt="منتجات طبيعية" class="hero-static">
                    <div class="hero-slider">
                        <div class="hero-slide" style="background-image: url('img/ff.jpg'); animation-delay: 0s;"></div>

                        <?php foreach ($heroImages as $index => $image): ?>
                            <div class="hero-slide" style="background-image: url('<?php echo $image; ?>'); animation-delay: <?php echo ($index + 1) * 4; ?>s;"></div>
                        <?php endforeach; ?>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="section">
        <div class="container">
            <div class="section-header">
                <h2 class="section-title">لماذا تختارنا؟</h2>
                <p class="section-description">تجربة واجهة تركز على الجمال البصري، البساطة، ودفعك نحو اتخاذ القرار بثقة.</p>
            </div>
            <div class="feature-grid">
                <?php foreach ($featureList as $feature): ?>
                    <div class="feature-card">
                        <i class="bi bi-leaf-fill text-success fs-3"></i>
                        <h3><?php echo $feature['title']; ?></h3>
                        <p><?php echo $feature['description']; ?></p>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
    </section>

    <section class="section">
        <div class="container">
            <div class="section-header">
                <h2 class="section-title">الأقسام</h2>
                <p class="section-description">نمط عرض يربطك بكل قسم في أقل من نقرتين.</p>
            </div>
            <div class="category-grid">
                <?php foreach ($categories as $category): ?>
                    <div class="category-card" data-cat="<?php echo slugify($category['name']); ?>" onclick="filterSelection('<?php echo slugify($category['name']); ?>')">
                        <h3><?php echo htmlspecialchars($category['name'], ENT_QUOTES); ?></h3>
                        <p>مجموعة مختبرة من خبراءنا للعناية الطبيعية.</p>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
    </section>

    <section class="section">
        <div class="container">
            <div class="section-header">
                <h2 class="section-title">منتجات مميزة</h2>
                <p class="section-description">هنا بعض المنتجات الحديثة مع تفاصيل سريعة تحفز التفاعل.</p>
            </div>
            <?php if (empty($products)): ?>
                <p class="text-center">لم يتم إضافة أي منتجات حتى الآن.</p>
            <?php else: ?>
                <div class="product-grid">
                    <?php foreach ($products as $product): ?>
                        <?php $catSlug = slugify($product['category_name'] ?? 'عام'); ?>
                        <div class="product-card filter-item" data-category="<?php echo $catSlug; ?>">
                            <img src="<?php echo $product['image'] ?: 'img/unnamed.jpg'; ?>" alt="<?php echo htmlspecialchars($product['name'], ENT_QUOTES); ?>">
                            <div class="product-card-body">
                                <h3><?php echo htmlspecialchars($product['name'], ENT_QUOTES); ?></h3>
                                <p><?php echo htmlspecialchars($product['category_name'] ?? 'عام', ENT_QUOTES); ?></p>
                                <p><?php echo nl2br(htmlspecialchars($product['description'], ENT_QUOTES)); ?></p>
                            </div>
                            <div class="product-card-footer">
                                <span>أضيف بواسطة المدير</span>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </div>
    </section>

    <section class="section">
        <div class="container">
            <div class="section-header">
                <h2 class="section-title">نصائح العناية</h2>
                <p class="section-description">محتوى تثقيفي هادئ يركز على التفاصيل.</p>
            </div>
            <div class="care-grid">
                <?php foreach ($tips as $tip): ?>
                    <div class="care-card">
                        <h3><?php echo htmlspecialchars($tip['title'], ENT_QUOTES); ?></h3>
                        <p class="text-muted"><?php echo htmlspecialchars($tip['category_name'] ?? 'عام', ENT_QUOTES); ?></p>
                        <p><?php echo nl2br(htmlspecialchars($tip['body'], ENT_QUOTES)); ?></p>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
    </section>

    <section class="testimonial-section">
        <div class="container">
            <div class="section-header">
                <h2 class="section-title">آراء العملاء</h2>
                <p class="section-description">تجارب حقيقية تعزز ثقتك بالمحتوى.</p>
            </div>
            <div class="testimonial-grid">
                <?php foreach ($testimonials as $testimonial): ?>
                    <div class="testimonial-card">
                        <p>"<?php echo htmlspecialchars($testimonial['message'], ENT_QUOTES); ?>"</p>
                        <span class="testimonial-author"><?php echo htmlspecialchars($testimonial['author'], ENT_QUOTES); ?></span>
                        <?php if (!empty($testimonial['role'])): ?>
                            <small class="text-muted"><?php echo htmlspecialchars($testimonial['role'], ENT_QUOTES); ?></small>
                        <?php endif; ?>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
    </section>

    <section class="cta">
        <div class="container">
            <h3>هل تحتاجين إلى استشارة خاصة بمنتج؟</h3>
            <p>فريق كنوز الملكة جاهز ليقدم لك المرشد الخبير في العناية الطبيعية.</p>
            <a href="contact.php">تواصل معنا الآن</a>
        </div>
    </section>

    <section class="contact-section">
        <div class="container">
            <div class="section-header">
                <h2 class="section-title">تواصل معنا</h2>
                <p class="section-description">نموذج بسيط ورسائل تأكيد بعد الإرسال.</p>
            </div>
            <div class="contact-grid">
                <div class="contact-card">
                    <strong>مكتب خدمة العملاء</strong>
                    <a href="mailto:help@naturalcare.com">help@naturalcare.com</a>
                    <p>الرد خلال ساعات العمل: 9 صباحاً - 6 مساءً.</p>
                </div>
                <div class="contact-card">
                    <strong>اتصل بنا</strong>
                    <a href="tel:+201000000000">+20 100 000 0000</a>
                    <p>خط مباشر للإجابات السريعة.</p>
                </div>
                <div class="contact-card">
                    <strong>النموذج</strong>
                    <form class="site-form" action="contact.php" method="post">
                        <input type="text" name="name" placeholder="الاسم" required>
                        <input type="email" name="email" placeholder="البريد الإلكتروني" required>
                        <textarea name="message" rows="3" placeholder="كيف يمكننا مساعدتك؟" required></textarea>
                        <button type="submit">إرسال</button>
                    </form>
                </div>
            </div>
        </div>
    </section>

    <section class="auth-section">
        <div class="container">
            <div class="section-header">
                <h2 class="section-title">الانضمام إلى عائلة كنوز الملكة</h2>
                <p class="section-description">نماذج تسجيل الدخول والتسجيل مع توجيهات واضحة ورسائل نجاح.</p>
            </div>
            <div class="auth-grid">
                <div class="auth-card">
                    <h3>تسجيل الدخول</h3>
                    <p>للمستخدمين المسجلين، سهل الوصول إلى طلبات المنتجات وتتبعها.</p>
                    <a href="user_login.php">دخول</a>
                </div>
                <div class="auth-card">
                    <h3>إنشاء حساب</h3>
                    <p>أنشئ حسابك الآن لتسجيل الطلبات والمشاركة في تطوير المنتجات.</p>
                    <a href="user_register.php">سجل الآن</a>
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