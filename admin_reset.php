<?php
require_once 'auth.php';
require_once 'db_connect.php';
requireAdmin();

$errors = [];
$success = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $oldPassword = $_POST['old_password'] ?? '';
    $newPassword = $_POST['new_password'] ?? '';
    $confirm = $_POST['confirm_password'] ?? '';

    if (!$oldPassword || !$newPassword || !$confirm) {
        $errors[] = 'يرجى ملء جميع الحقول.';
    } elseif ($newPassword !== $confirm) {
        $errors[] = 'كلمة المرور الجديدة وتأكيدها لا يتطابقان.';
    } else {
        $stmt = $conn->prepare('SELECT password FROM admins WHERE id = ?');
        $stmt->bind_param('i', $_SESSION['admin_id']);
        $stmt->execute();
        $result = $stmt->get_result();
        $admin = $result->fetch_assoc();
        $stmt->close();
        if (!$admin || !password_verify($oldPassword, $admin['password'])) {
            $errors[] = 'كلمة المرور الحالية غير صحيحة.';
        } else {
            $hash = password_hash($newPassword, PASSWORD_DEFAULT);
            $update = $conn->prepare('UPDATE admins SET password = ? WHERE id = ?');
            $update->bind_param('si', $hash, $_SESSION['admin_id']);
            if ($update->execute()) {
                $success = 'تم تغيير كلمة المرور بنجاح.';
            } else {
                $errors[] = 'فشل تحديث كلمة المرور. جرّب مرة أخرى.';
            }
            $update->close();
        }
    }
}
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.3/css/bootstrap.rtl.min.css">
    <link rel="stylesheet" href="css/style.css">
    <title>تغيير كلمة مرور المدير</title>
</head>
<body>
<?php include 'partials/navbar.php'; ?>
<main class="container my-5" style="max-width: 480px;">
    <div class="card shadow-sm">
        <div class="card-body">
            <h3 class="card-title">تغيير كلمة المرور</h3>
            <?php if ($success): ?>
                <div class="alert alert-success"><?php echo htmlspecialchars($success, ENT_QUOTES); ?></div>
            <?php endif; ?>
            <?php foreach ($errors as $error): ?>
                <div class="alert alert-danger"><?php echo htmlspecialchars($error, ENT_QUOTES); ?></div>
            <?php endforeach; ?>
            <form method="post" class="row g-3">
                <div class="col-12">
                    <label class="form-label">كلمة المرور الحالية</label>
                    <input type="password" name="old_password" class="form-control" required>
                </div>
                <div class="col-12">
                    <label class="form-label">كلمة المرور الجديدة</label>
                    <input type="password" name="new_password" class="form-control" required minlength="8">
                </div>
                <div class="col-12">
                    <label class="form-label">تأكيد كلمة المرور</label>
                    <input type="password" name="confirm_password" class="form-control" required minlength="8">
                </div>
                <div class="col-12 text-end">
                    <button class="btn btn-warning">تحديث</button>
                </div>
            </form>
            <p class="text-muted mt-3 mb-0">يمكنك الاطلاع على جداول المديرين والمستخدمين عبر phpMyAdmin أو أي عميل MySQL (جدول admins وجدول users).</p>
        </div>
    </div>
</main>
<?php include 'partials/footer.php'; ?>
<script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.3/js/bootstrap.bundle.min.js"></script>
</body>
</html>
