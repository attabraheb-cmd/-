<?php
require_once 'db_connect.php';
require_once 'helpers/text.php';

$tips = $conn->query("
    SELECT t.*, c.name AS category_name
    FROM care_tips t
    LEFT JOIN categories c ON t.category_id = c.id
    ORDER BY t.created_at DESC
")->fetch_all(MYSQLI_ASSOC);
$categories = $conn->query("SELECT * FROM categories ORDER BY name")->fetch_all(MYSQLI_ASSOC);
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>نصائح العناية — كنوز الملكة</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <link rel="stylesheet" href="css/site.css">
</head>
<body>
<?php include 'partials/navbar.php'; ?>

<main>
    <section class="section">
        <div class="container">
            <div class="section-header text-center">
                <h1 class="section-title">نصائح العناية</h1>
                <p class="section-description">مجموعة هادئة من المحتوى العلمي الموثوق لتطبيق روتين طبيعي.</p>
            </div>
            <div class="category-grid mb-4">
                <?php foreach ($categories as $category): ?>
                    <div class="category-card" onclick="filterSelection('<?php echo slugify($category['name']); ?>')">
                        <h3><?php echo htmlspecialchars($category['name'], ENT_QUOTES); ?></h3>
                        <p>تركيبات دقيقة مع شروحات سهلة.</p>
                    </div>
                <?php endforeach; ?>
            </div>
            <div class="care-grid">
                <?php if (empty($tips)): ?>
                    <p class="text-center">سيتم إضافة النصائح قريباً.</p>
                <?php else: ?>
                    <?php foreach ($tips as $tip): ?>
                        <?php $catSlug = slugify($tip['category_name'] ?? 'عام'); ?>
                        <div class="care-card filter-item" data-category="<?php echo $catSlug; ?>">
                            <h3><?php echo htmlspecialchars($tip['title'], ENT_QUOTES); ?></h3>
                            <p class="text-muted"><?php echo htmlspecialchars($tip['category_name'] ?? 'عام', ENT_QUOTES); ?></p>
                            <p><?php echo nl2br(htmlspecialchars($tip['body'], ENT_QUOTES)); ?></p>
                            <small class="text-muted">نُشرت في <?php echo date('Y-m-d', strtotime($tip['created_at'])); ?></small>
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
