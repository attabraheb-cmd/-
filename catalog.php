<?php
require_once 'db_connect.php';
require_once 'helpers/text.php';

$categories = $conn->query("SELECT * FROM categories ORDER BY name")->fetch_all(MYSQLI_ASSOC);
$products = $conn->query("
    SELECT p.*, c.name AS category_name
    FROM products p
    JOIN categories c ON p.category_id = c.id
    ORDER BY p.created_at DESC
")->fetch_all(MYSQLI_ASSOC);
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>المعارض — كنوز الملكة</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <link rel="stylesheet" href="css/site.css">
</head>
<body>
<?php include 'partials/navbar.php'; ?>

<main>
    <section class="section">
        <div class="container">
            <div class="section-header text-center">
                <h1 class="section-title">المعرض المتكامل</h1>
                <p class="section-description">منصة تجمع المنتجات الطبيعية المختارة مع تجربة عرض بصرية هادئة.</p>
            </div>
            <div class="category-grid mb-4">
                <?php foreach ($categories as $category): ?>
                    <div class="category-card" onclick="filterSelection('<?php echo slugify($category['name']); ?>')">
                        <h3><?php echo htmlspecialchars($category['name'], ENT_QUOTES); ?></h3>
                        <p>تضم <?php echo rand(3, 9); ?> منتجًا مُصممًا خصيصًا لعنايتك</p>
                    </div>
                <?php endforeach; ?>
            </div>
            <?php if (empty($products)): ?>
                <p class="text-center">لا توجد منتجات حالياً.</p>
            <?php else: ?>
                <div class="product-grid">
                    <?php foreach ($products as $product): ?>
                        <?php $catSlug = slugify($product['category_name']); ?>
                        <div class="product-card filter-item" data-category="<?php echo $catSlug; ?>">
                            <img src="<?php echo $product['image'] ?: 'img/unnamed.jpg'; ?>" alt="<?php echo htmlspecialchars($product['name'], ENT_QUOTES); ?>">
                            <div class="product-card-body">
                                <h3><?php echo htmlspecialchars($product['name'], ENT_QUOTES); ?></h3>
                                <p><?php echo htmlspecialchars($product['category_name'], ENT_QUOTES); ?></p>
                                <p><?php echo nl2br(htmlspecialchars($product['description'], ENT_QUOTES)); ?></p>
                            </div>
                            <div class="product-card-footer">
                                <span>أضيف من قبل المدير</span>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </div>
    </section>
</main>

<?php include 'partials/footer.php'; ?>

<script src="https://cdnjs.cloudflare.com/ajax/libs/gsap/3.13.0/gsap.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/gsap/3.13.0/ScrollTrigger.min.js"></script>
<script src="js/main.js"></script>
</body>
</html>
