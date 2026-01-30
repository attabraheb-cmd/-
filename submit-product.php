<?php
require_once 'auth.php';
require_once 'db_connect.php';
require_once 'helpers/upload.php';

requireUser();

$categories = $conn->query("SELECT * FROM categories ORDER BY name")->fetch_all(MYSQLI_ASSOC);
$messages = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name'] ?? '');
    $categoryId = (int)($_POST['category_id'] ?? 0);
    $description = trim($_POST['description'] ?? '');
    $image = saveUploadedImage('image');

    if (!$name || !$categoryId) {
        $messages[] = ['type' => 'danger', 'text' => 'الرجاء إدخال اسم القسم واختيار فئة.'];
    } else {
        $stmt = $conn->prepare("INSERT INTO product_requests (user_id, name, category_id, description, image) VALUES (?, ?, ?, ?, ?)");
        $stmt->bind_param("iisss", $_SESSION['user_id'], $name, $categoryId, $description, $image);
        if ($stmt->execute()) {
            $messages[] = ['type' => 'success', 'text' => 'تم إرسال طلبك إلى المدير للمراجعة.'];
        } else {
            $messages[] = ['type' => 'danger', 'text' => 'حدث خطأ أثناء إرسال الطلب.'];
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
    <title>إرسال منتج جديد</title>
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
                    <span class="hero-pill">شاركنا اكتشافك</span>
                    <h1>إرسال اقتراح منتج</h1>
                    <p>نقدر مبادراتك ضمن منظومة كنوز الملكة، وسيتم مراجعة كل طلب لضمان الجودة.</p>
                </div>
                <div class="hero-media">
                    <div class="hero-slider">
                        <div class="hero-slide" style="background-image: url('img/g.jfif');"></div>
                        <div class="hero-slide" style="background-image: url('img/h.jfif'); animation-delay: 4s;"></div>
                        <div class="hero-slide" style="background-image: url('img/i.jfif'); animation-delay: 8s;"></div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="section">
        <div class="container">
            <?php foreach ($messages as $message): ?>
                <div class="notification <?php echo $message['type']; ?>"><?php echo htmlspecialchars($message['text'], ENT_QUOTES); ?></div>
            <?php endforeach; ?>
            <div class="auth-grid">
                <div class="auth-card">
                    <h3>تفاصيل المنتج</h3>
                    <p>أرسل لنا البيانات الأساسية والصورة ليتم مراجعتها بدقة.</p>
                    <form method="post" enctype="multipart/form-data" class="site-form">
                        <input name="name" placeholder="اسم المنتج" required>
                        <select name="category_id" required>
                            <option value="">اختر القسم</option>
                            <?php foreach ($categories as $cat): ?>
                                <option value="<?php echo $cat['id']; ?>"><?php echo htmlspecialchars($cat['name'], ENT_QUOTES); ?></option>
                            <?php endforeach; ?>
                        </select>
                        <textarea name="description" rows="4" placeholder="وصف قصير"></textarea>
                        <input type="file" name="image" accept=".jpg,.jpeg,.png,.webp">
                        <button type="submit">أرسل الطلب</button>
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
