<?php
require_once 'auth.php';
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if (!empty($_SESSION['admin_id'])) {
    header('Location: admin.php');
    exit;
}

require_once 'db_connect.php';
$errors = [];
$feedback = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';
    $passwordConfirm = $_POST['password_confirm'] ?? '';

    if (empty($name) || empty($email) || empty($password)) {
        $errors[] = 'يرجى تعبئة جميع الحقول.';
    }
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = 'البريد الإلكتروني غير صالح.';
    }
    if ($password !== $passwordConfirm) {
        $errors[] = 'كلمتا المرور غير متطابقتين.';
    }
    if (empty($errors)) {
        $hashed = password_hash($password, PASSWORD_DEFAULT);
        $stmt = $conn->prepare("INSERT INTO admins (name, email, password) VALUES (?, ?, ?)");
        $stmt->bind_param("sss", $name, $email, $hashed);
        if ($stmt->execute()) {
            $feedback = 'تم إنشاء الحساب. يمكنك تسجيل الدخول الآن.';
        } else {
            $errors[] = 'حدث خطأ أثناء إنشاء الحساب.';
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
    <title>إنشاء حساب مدير</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.3/css/bootstrap.rtl.min.css">
</head>
<body class="bg-light">
<main class="container mt-5">
    <div class="row justify-content-center">
        <div class="col-md-5">
            <div class="card shadow-sm">
                <div class="card-body">
                    <h3 class="card-title text-center mb-3">إنشاء حساب مدير</h3>
                    <?php if ($feedback): ?>
                        <div class="alert alert-success"><?php echo htmlspecialchars($feedback, ENT_QUOTES); ?></div>
                    <?php endif; ?>
                    <?php foreach ($errors as $error): ?>
                        <div class="alert alert-danger"><?php echo htmlspecialchars($error, ENT_QUOTES); ?></div>
                    <?php endforeach; ?>
                    <form method="post" class="needs-validation" novalidate>
                        <div class="mb-3">
                            <label class="form-label">الاسم الكامل</label>
                            <input type="text" name="name" class="form-control" required value="<?php echo htmlspecialchars($name ?? '', ENT_QUOTES); ?>">
                        </div>
                        <div class="mb-3">
                            <label class="form-label">البريد الإلكتروني</label>
                            <input type="email" name="email" class="form-control" required value="<?php echo htmlspecialchars($email ?? '', ENT_QUOTES); ?>">
                        </div>
                        <div class="mb-3">
                            <label class="form-label">كلمة المرور</label>
                            <input type="password" name="password" class="form-control" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">تأكيد الكلمة</label>
                            <input type="password" name="password_confirm" class="form-control" required>
                        </div>
                        <button type="submit" class="btn btn-primary w-100">إنشاء الحساب</button>
                    </form>
                    <p class="text-center mt-3 mb-0">
                        <a href="admin_login.php">العودة لتسجيل الدخول</a>
                    </p>
                </div>
            </div>
        </div>
    </div>
</main>
</body>
</html>
