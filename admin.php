<?php
require_once 'auth.php';
require_once 'db_connect.php';
require_once 'helpers/upload.php';
requireAdmin();

function emailExists(mysqli $conn, string $table, string $email, int $excludeId = 0): bool
{
    $query = sprintf("SELECT COUNT(*) AS cnt FROM %s WHERE email = ?%s", $table, $excludeId ? " AND id != ?" : '');
    $stmt = $conn->prepare($query);
    if ($excludeId) {
        $stmt->bind_param("si", $email, $excludeId);
    } else {
        $stmt->bind_param("s", $email);
    }
    $stmt->execute();
    $count = $stmt->get_result()->fetch_assoc()['cnt'];
    $stmt->close();
    return (int)$count > 0;
}

$messages = [];
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';
    if ($action === 'add_product' || $action === 'update_product') {
        $name = trim($_POST['name'] ?? '');
        $categoryId = (int)($_POST['category_id'] ?? 0);
        $description = trim($_POST['description'] ?? '');
        $imagePath = saveUploadedImage('image');
        $existingImage = trim($_POST['existing_image'] ?? '');
        if ($name && $categoryId) {
            if ($action === 'add_product') {
                $stmt = $conn->prepare("INSERT INTO products (name, category_id, description, image, created_by_admin) VALUES (?, ?, ?, ?, ?)");
                $stmt->bind_param("sissi", $name, $categoryId, $description, $imagePath, $_SESSION['admin_id']);
            } else {
                $id = (int)($_POST['id'] ?? 0);
                $imagePath = $imagePath ?: $existingImage;
                $stmt = $conn->prepare("UPDATE products SET name = ?, category_id = ?, description = ?, image = ? WHERE id = ?");
                $stmt->bind_param("sissi", $name, $categoryId, $description, $imagePath, $id);
            }
            if ($stmt->execute()) {
                $messages[] = $action === 'add_product' ? 'تمت إضافة المنتج.' : 'تم تحديث المنتج.';
            }
            $stmt->close();
        }
    } elseif ($action === 'add_tip' || $action === 'update_tip') {
        $title = trim($_POST['title'] ?? '');
        $categoryId = (int)($_POST['category_id'] ?? 0);
        $body = trim($_POST['body'] ?? '');
        $tipId = (int)($_POST['id'] ?? 0);
        if ($title && $categoryId && $body) {
            if ($action === 'add_tip') {
                $stmt = $conn->prepare("INSERT INTO care_tips (title, category_id, body) VALUES (?, ?, ?)");
                $stmt->bind_param("sis", $title, $categoryId, $body);
            } else {
                $stmt = $conn->prepare("UPDATE care_tips SET title = ?, category_id = ?, body = ? WHERE id = ?");
                $stmt->bind_param("sisi", $title, $categoryId, $body, $tipId);
            }
            if ($stmt->execute()) {
                $messages[] = $action === 'add_tip' ? 'تمت إضافة النصيحة.' : 'تم تحديث النصيحة.';
            }
            $stmt->close();
        }
    } elseif ($action === 'delete_product') {
        $id = (int)($_POST['id'] ?? 0);
        if ($id) {
            $stmt = $conn->prepare("DELETE FROM products WHERE id = ?");
            $stmt->bind_param("i", $id);
            $stmt->execute();
            $stmt->close();
            $messages[] = 'تم حذف المنتج.';
        }
    } elseif ($action === 'delete_tip') {
        $id = (int)($_POST['id'] ?? 0);
        if ($id) {
            $stmt = $conn->prepare("DELETE FROM care_tips WHERE id = ?");
            $stmt->bind_param("i", $id);
            $stmt->execute();
            $stmt->close();
            $messages[] = 'تم حذف النصيحة.';
        }
    } elseif ($action === 'add_category') {
        $name = trim($_POST['name'] ?? '');
        if ($name) {
            $stmt = $conn->prepare("INSERT INTO categories (name) VALUES (?)");
            $stmt->bind_param("s", $name);
            if ($stmt->execute()) {
                $messages[] = 'تمت إضافة القسم.';
            }
            $stmt->close();
        }
    } elseif ($action === 'delete_category') {
        $id = (int)($_POST['id'] ?? 0);
        if ($id) {
            $check = $conn->prepare("SELECT COUNT(*) AS cnt FROM products WHERE category_id = ?");
            $check->bind_param("i", $id);
            $check->execute();
            $count = $check->get_result()->fetch_assoc()['cnt'];
            $check->close();
            if ($count === 0) {
                $stmt = $conn->prepare("DELETE FROM categories WHERE id = ?");
                $stmt->bind_param("i", $id);
                $stmt->execute();
                $stmt->close();
                $messages[] = 'تم حذف القسم.';
            } else {
                $messages[] = 'لا يمكن حذف القسم؛ هناك منتجات مرتبطة.';
            }
        }
    } elseif ($action === 'add_testimonial' || $action === 'update_testimonial') {
        $author = trim($_POST['author'] ?? '');
        $role = trim($_POST['role'] ?? '');
        $messageText = trim($_POST['message'] ?? '');
        $testimonialId = (int)($_POST['id'] ?? 0);
        if ($author && $messageText) {
            if ($action === 'add_testimonial') {
                $stmt = $conn->prepare("INSERT INTO testimonials (author, role, message) VALUES (?, ?, ?)");
                $stmt->bind_param("sss", $author, $role, $messageText);
            } else {
                $stmt = $conn->prepare("UPDATE testimonials SET author = ?, role = ?, message = ? WHERE id = ?");
                $stmt->bind_param("sssi", $author, $role, $messageText, $testimonialId);
            }
            if ($stmt->execute()) {
                $messages[] = $action === 'add_testimonial' ? 'تمت إضافة الرأي.' : 'تم تحديث الرأي.';
            }
            $stmt->close();
        }
    } elseif ($action === 'add_admin' || $action === 'update_admin') {
        $name = trim($_POST['name'] ?? '');
        $email = trim($_POST['email'] ?? '');
        $password = trim($_POST['password'] ?? '');
        $adminId = (int)($_POST['id'] ?? 0);
        if ($name && $email && ($action === 'add_admin' ? $password : true)) {
            if (emailExists($conn, 'admins', $email, $action === 'update_admin' ? $adminId : 0)) {
                $messages[] = 'البريد مُستخدم بالفعل.';
            } else {
            $hash = $password ? password_hash($password, PASSWORD_DEFAULT) : null;
            if ($action === 'add_admin') {
                $stmt = $conn->prepare("INSERT INTO admins (name, email, password) VALUES (?, ?, ?)");
                $stmt->bind_param("sss", $name, $email, $hash);
            } else {
                if ($hash) {
                    $stmt = $conn->prepare("UPDATE admins SET name = ?, email = ?, password = ? WHERE id = ?");
                    $stmt->bind_param("sssi", $name, $email, $hash, $adminId);
                } else {
                    $stmt = $conn->prepare("UPDATE admins SET name = ?, email = ? WHERE id = ?");
                    $stmt->bind_param("ssi", $name, $email, $adminId);
                }
            }
            if ($stmt->execute()) {
                $messages[] = $action === 'add_admin' ? 'تم إضافة مدير جديد.' : 'تم تحديث بيانات المدير.';
            }
            $stmt->close();
            }
        }
    } elseif ($action === 'delete_admin') {
        $id = (int)($_POST['id'] ?? 0);
        if ($id && $id !== $_SESSION['admin_id']) {
            $stmt = $conn->prepare("DELETE FROM admins WHERE id = ?");
            $stmt->bind_param("i", $id);
            $stmt->execute();
            $stmt->close();
            $messages[] = 'تم حذف المدير.';
        }
    } elseif ($action === 'add_user' || $action === 'update_user') {
        $name = trim($_POST['name'] ?? '');
        $email = trim($_POST['email'] ?? '');
        $password = trim($_POST['password'] ?? '');
        $userId = (int)($_POST['id'] ?? 0);
        if ($name && $email && ($action === 'add_user' ? $password : true)) {
            if (emailExists($conn, 'users', $email, $action === 'update_user' ? $userId : 0)) {
                $messages[] = 'البريد مُستخدم بالفعل.';
            } else {
            $hash = $password ? password_hash($password, PASSWORD_DEFAULT) : null;
            if ($action === 'add_user') {
                $stmt = $conn->prepare("INSERT INTO users (name, email, password) VALUES (?, ?, ?)");
                $stmt->bind_param("sss", $name, $email, $hash);
            } else {
                if ($hash) {
                    $stmt = $conn->prepare("UPDATE users SET name = ?, email = ?, password = ? WHERE id = ?");
                    $stmt->bind_param("sssi", $name, $email, $hash, $userId);
                } else {
                    $stmt = $conn->prepare("UPDATE users SET name = ?, email = ? WHERE id = ?");
                    $stmt->bind_param("ssi", $name, $email, $userId);
                }
            }
            if ($stmt->execute()) {
                $messages[] = $action === 'add_user' ? 'تم إضافة مستخدم جديد.' : 'تم تحديث بيانات المستخدم.';
            }
            $stmt->close();
            }
        }
    } elseif ($action === 'delete_user') {
        $id = (int)($_POST['id'] ?? 0);
        if ($id) {
            $stmt = $conn->prepare("DELETE FROM users WHERE id = ?");
            $stmt->bind_param("i", $id);
            $stmt->execute();
            $stmt->close();
            $messages[] = 'تم حذف المستخدم.';
        }
    } elseif ($action === 'delete_testimonial') {
        $id = (int)($_POST['id'] ?? 0);
        if ($id) {
            $stmt = $conn->prepare("DELETE FROM testimonials WHERE id = ?");
            $stmt->bind_param("i", $id);
            $stmt->execute();
            $stmt->close();
            $messages[] = 'تم حذف الرأي.';
        }
    } elseif ($action === 'delete_inquiry') {
        $id = (int)($_POST['id'] ?? 0);
        if ($id) {
            $stmt = $conn->prepare("DELETE FROM inquiries WHERE id = ?");
            $stmt->bind_param("i", $id);
            $stmt->execute();
            $stmt->close();
            $messages[] = 'تم حذف الاستفسار.';
        }
    } elseif ($action === 'approve_request' || $action === 'reject_request') {
        $requestId = (int)($_POST['id'] ?? 0);
        $status = $action === 'approve_request' ? 'approved' : 'rejected';
        if ($status === 'approved') {
            $reqStmt = $conn->prepare("SELECT * FROM product_requests WHERE id = ?");
            $reqStmt->bind_param("i", $requestId);
            $reqStmt->execute();
            $request = $reqStmt->get_result()->fetch_assoc();
            $reqStmt->close();
            if ($request) {
                $insert = $conn->prepare("INSERT INTO products (name, category_id, description, image, created_by_admin) VALUES (?, ?, ?, ?, ?)");
                $insert->bind_param("sissi", $request['name'], $request['category_id'], $request['description'], $request['image'], $_SESSION['admin_id']);
                $insert->execute();
                $insert->close();
            }
        }
        $update = $conn->prepare("UPDATE product_requests SET status = ? WHERE id = ?");
        $update->bind_param("si", $status, $requestId);
        $update->execute();
        $update->close();
        $messages[] = $status === 'approved' ? 'تمت الموافقة على الطلب.' : 'تم رفض الطلب.';
    }
}

$products = $conn->query("SELECT p.*, c.name AS category_name FROM products p LEFT JOIN categories c ON p.category_id = c.id ORDER BY p.created_at DESC")->fetch_all(MYSQLI_ASSOC);
$tips = $conn->query("SELECT t.*, c.name AS category_name FROM care_tips t LEFT JOIN categories c ON t.category_id = c.id ORDER BY t.created_at DESC")->fetch_all(MYSQLI_ASSOC);
$testimonials = $conn->query("SELECT * FROM testimonials ORDER BY created_at DESC")->fetch_all(MYSQLI_ASSOC);
$inquiries = $conn->query("SELECT * FROM inquiries ORDER BY created_at DESC")->fetch_all(MYSQLI_ASSOC);
$requests = $conn->query("SELECT pr.*, u.name AS user_name, c.name AS category_name FROM product_requests pr JOIN users u ON pr.user_id = u.id JOIN categories c ON pr.category_id = c.id ORDER BY pr.created_at DESC")->fetch_all(MYSQLI_ASSOC);
$admins = $conn->query("SELECT id, name, email, created_at FROM admins ORDER BY id")->fetch_all(MYSQLI_ASSOC);
$users = $conn->query("SELECT id, name, email, created_at FROM users ORDER BY id")->fetch_all(MYSQLI_ASSOC);
$categories = $conn->query("SELECT * FROM categories ORDER BY name")->fetch_all(MYSQLI_ASSOC);
    $counts = [
    'categories' => count($categories),
    'products' => count($products),
    'tips' => count($tips),
    'pending_requests' => (int)$conn->query("SELECT COUNT(*) AS c FROM product_requests WHERE status = 'pending'")->fetch_assoc()['c'],
    'inquiries' => count($inquiries),
    'users' => count($users),
];

$statMap = [
    ['label' => 'عدد الأقسام', 'value' => $counts['categories']],
    ['label' => 'عدد المنتجات', 'value' => $counts['products']],
    ['label' => 'عدد نصائح العناية', 'value' => $counts['tips']],
    ['label' => 'طلبات معلقة', 'value' => $counts['pending_requests']],
    ['label' => 'الرسائل الواردة', 'value' => $counts['inquiries']],
    ['label' => 'المستخدمون المسجلون', 'value' => $counts['users']],
];

$adminName = $_SESSION['admin_name'] ?? 'المدير';
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>لوحة تحكم المدير — كنوز الملكة</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.3/css/bootstrap.rtl.min.css">
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
<div class="admin-shell">
    <aside class="admin-sidebar">
        <div class="sidebar-brand">
            <span>كنوز الملكة</span>
            <span>لوحة الإدارة</span>
        </div>
        <ul class="sidebar-nav">
            <li><a href="#" class="active">لوحة التحكم</a></li>
            <li><a href="#products">المنتجات</a></li>
            <li><a href="#sections">الأقسام</a></li>
            <li><a href="#tips">نصائح العناية</a></li>
            <li><a href="#requests">الطلبات</a></li>
            <li><a href="#users">المستخدمون</a></li>
        </ul>
        <div class="notification warning" style="margin-top:auto;">
            <strong>نصيحة</strong>
            <p class="mb-0" style="font-size:0.8rem;">احفظ التعديلات بعد التأكد من كافة الحقول.</p>
        </div>
    </aside>

    <div class="admin-panel">
        <header class="admin-topbar">
            <div class="topbar-welcome">
                <h2>مرحباً، <?php echo htmlspecialchars($adminName, ENT_QUOTES); ?></h2>
                <p>مركز تحكم نظيف يركز على السرعة والدقة في إدارة المحتوى.</p>
            </div>
            <div class="topbar-actions">
                <span class="status-badge success">متصل</span>
                <a href="admin_logout.php" class="btn btn-outline danger">تسجيل الخروج</a>
            </div>
        </header>

        <main class="admin-content">
            <?php if (!empty($messages)): ?>
                <?php foreach ($messages as $message): ?>
                    <div class="notification success">
                        <?php echo htmlspecialchars($message, ENT_QUOTES); ?>
                    </div>
                <?php endforeach; ?>
            <?php endif; ?>

            <section class="dashboard-hero">
                <div>
                    <p class="stat-label">آخر تحديث: <?php echo date('Y-m-d H:i'); ?></p>
                    <h1>لوحة ادارة المحتوى</h1>
                    <p>تركيز واضح على المؤشرات المهمة ومتطلبات اتخاذ القرار السريع.</p>
                </div>
                <div class="hero-actions">
                    <a class="btn btn-primary-action" href="admin_register.php">إنشاء مدير</a>
                    <a class="btn btn-secondary" href="admin_reset.php">تغيير كلمة المرور</a>
                </div>
            </section>

            <section class="dashboard-stats">
                <?php foreach ($statMap as $stat): ?>
                    <div class="stat-card">
                        <p class="stat-label"><?php echo $stat['label']; ?></p>
                        <p class="stat-value"><?php echo $stat['value']; ?></p>
                    </div>
                <?php endforeach; ?>
            </section>

            <section class="content-panel" id="products">
                <div class="panel-header">
                    <h2>المنتجات</h2>
                    <div class="panel-actions">
                        <button class="btn btn-secondary" type="button" data-bs-toggle="collapse" data-bs-target="#productForm">إضافة منتج</button>
                    </div>
                </div>

                <div class="collapse mb-3" id="productForm">
                    <div class="form-card">
                        <form method="post" enctype="multipart/form-data" class="form-row">
                            <input type="hidden" name="action" value="add_product">
                            <div>
                                <label>اسم المنتج</label>
                                <input name="name" class="form-control" placeholder="اسم المنتج" required>
                            </div>
                            <div>
                                <label>القسم</label>
                                <select name="category_id" class="form-control" required>
                                    <option value="">اختر القسم</option>
                                    <?php foreach ($categories as $category): ?>
                                        <option value="<?php echo $category['id']; ?>"><?php echo htmlspecialchars($category['name'], ENT_QUOTES); ?></option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                            <div>
                                <label>الوصف</label>
                                <input name="description" class="form-control" placeholder="وصف قصير">
                            </div>
                            <div>
                                <label>صورة</label>
                                <input type="file" name="image" class="form-control" accept=".jpg,.jpeg,.png,.webp">
                            </div>
                            <div style="grid-column: 1 / -1; text-align: left;">
                                <button class="btn btn-primary-action" type="submit">حفظ المنتج</button>
                            </div>
                        </form>
                    </div>
                </div>

                <div class="collapse mb-3" id="productEditForm">
                    <div class="form-card">
                        <form method="post" enctype="multipart/form-data" class="form-row">
                            <input type="hidden" name="action" value="update_product">
                            <input type="hidden" name="id" id="editProductId">
                            <input type="hidden" name="existing_image" id="editProductImage">
                            <div>
                                <label>اسم المنتج</label>
                                <input name="name" id="editProductName" class="form-control" placeholder="اسم المنتج" required>
                            </div>
                            <div>
                                <label>القسم</label>
                                <select name="category_id" id="editProductCategory" class="form-control" required>
                                    <option value="">اختر القسم</option>
                                    <?php foreach ($categories as $category): ?>
                                        <option value="<?php echo $category['id']; ?>"><?php echo htmlspecialchars($category['name'], ENT_QUOTES); ?></option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                            <div>
                                <label>الوصف</label>
                                <input name="description" id="editProductDesc" class="form-control" placeholder="وصف المنتج">
                            </div>
                            <div>
                                <label>تغيير الصورة</label>
                                <input type="file" name="image" class="form-control" accept=".jpg,.jpeg,.png,.webp">
                            </div>
                            <div style="grid-column: 1 / -1; text-align: left;">
                                <button class="btn btn-outline success" type="submit">تحديث</button>
                            </div>
                        </form>
                    </div>
                </div>

                <div class="table-panel">
                    <table>
                        <thead>
                        <tr>
                            <th>ID</th>
                            <th>الاسم</th>
                            <th>القسم</th>
                            <th>الوصف</th>
                            <th>تاريخ الإنشاء</th>
                            <th>إجراءات</th>
                        </tr>
                        </thead>
                        <tbody>
                        <?php foreach ($products as $product): ?>
                            <tr>
                                <td><?php echo $product['id']; ?></td>
                                <td><?php echo htmlspecialchars($product['name'], ENT_QUOTES); ?></td>
                                <td><?php echo htmlspecialchars($product['category_name'] ?? 'عام', ENT_QUOTES); ?></td>
                                <td><?php echo htmlspecialchars($product['description'], ENT_QUOTES); ?></td>
                                <td><?php echo $product['created_at']; ?></td>
                                <td class="action-btns">
                                    <button class="btn btn-outline" type="button" class="edit-product" data-bs-toggle="collapse" data-bs-target="#productEditForm" data-id="<?php echo $product['id']; ?>" data-name="<?php echo htmlspecialchars($product['name'], ENT_QUOTES); ?>" data-category="<?php echo (int)$product['category_id']; ?>" data-description="<?php echo htmlspecialchars($product['description'], ENT_QUOTES); ?>" data-image="<?php echo htmlspecialchars($product['image'], ENT_QUOTES); ?>">تعديل</button>
                                    <form method="post">
                                        <input type="hidden" name="action" value="delete_product">
                                        <input type="hidden" name="id" value="<?php echo $product['id']; ?>">
                                        <button class="btn btn-outline danger" type="submit" onclick="return confirm('تأكيد الحذف؟')">حذف</button>
                                    </form>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                        <?php if (empty($products)): ?>
                            <tr><td colspan="6"><div class="state-card empty">لا توجد منتجات حالياً.</div></td></tr>
                        <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </section>

            <section class="content-panel" id="sections">
                <div class="panel-header">
                    <h2>الأقسام</h2>
                    <div class="panel-actions">
                        <button class="btn btn-secondary" type="button" data-bs-toggle="collapse" data-bs-target="#categoryForm">إضافة قسم</button>
                    </div>
                </div>
                <div class="collapse mb-3" id="categoryForm">
                    <div class="form-card">
                        <form method="post" class="form-row">
                            <input type="hidden" name="action" value="add_category">
                            <div>
                                <label>اسم القسم</label>
                                <input name="name" class="form-control" placeholder="اسم القسم" required>
                            </div>
                            <div style="grid-column: 1 / -1; text-align: left;">
                                <button class="btn btn-primary-action" type="submit">حفظ القسم</button>
                            </div>
                        </form>
                    </div>
                </div>
                <div class="table-panel">
                    <table>
                        <thead>
                        <tr>
                            <th>ID</th>
                            <th>الاسم</th>
                            <th>تاريخ الإنشاء</th>
                            <th>إجراءات</th>
                        </tr>
                        </thead>
                        <tbody>
                        <?php foreach ($categories as $category): ?>
                            <tr>
                                <td><?php echo $category['id']; ?></td>
                                <td><?php echo htmlspecialchars($category['name'], ENT_QUOTES); ?></td>
                                <td><?php echo $category['created_at']; ?></td>
                                <td class="action-btns">
                                    <form method="post">
                                        <input type="hidden" name="action" value="delete_category">
                                        <input type="hidden" name="id" value="<?php echo $category['id']; ?>">
                                        <button class="btn btn-outline danger" type="submit" onclick="return confirm('تأكيد حذف القسم؟')">حذف</button>
                                    </form>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                        <?php if (empty($categories)): ?>
                            <tr><td colspan="4"><div class="state-card empty">لا توجد أقسام.</div></td></tr>
                        <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </section>

            <section class="content-panel" id="tips">
                <div class="panel-header">
                    <h2>نصائح العناية</h2>
                    <div class="panel-actions">
                        <button class="btn btn-secondary" type="button" data-bs-toggle="collapse" data-bs-target="#tipForm">إضافة نصيحة</button>
                    </div>
                </div>
                <div class="collapse mb-3" id="tipForm">
                    <div class="form-card">
                        <form method="post" class="form-row">
                            <input type="hidden" name="action" value="add_tip">
                            <div>
                                <label>عنوان النصيحة</label>
                                <input name="title" class="form-control" placeholder="عنوان النصيحة" required>
                            </div>
                            <div>
                                <label>القسم</label>
                                <select name="category_id" class="form-control" required>
                                    <option value="">اختر القسم</option>
                                    <?php foreach ($categories as $category): ?>
                                        <option value="<?php echo $category['id']; ?>"><?php echo htmlspecialchars($category['name'], ENT_QUOTES); ?></option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                            <div>
                                <label>النص</label>
                                <input name="body" class="form-control" placeholder="محتوى النصيحة" required>
                            </div>
                            <div style="grid-column: 1 / -1; text-align: left;">
                                <button class="btn btn-primary-action" type="submit">حفظ النصيحة</button>
                            </div>
                        </form>
                    </div>
                </div>
                <div class="table-panel">
                    <table>
                        <thead>
                        <tr>
                            <th>ID</th>
                            <th>العنوان</th>
                            <th>القسم</th>
                            <th>النص</th>
                            <th>إجراءات</th>
                        </tr>
                        </thead>
                        <tbody>
                        <?php foreach ($tips as $tip): ?>
                            <tr>
                                <td><?php echo $tip['id']; ?></td>
                                <td><?php echo htmlspecialchars($tip['title'], ENT_QUOTES); ?></td>
                                <td><?php echo htmlspecialchars($tip['category_name'] ?? 'عام', ENT_QUOTES); ?></td>
                                <td><?php echo htmlspecialchars($tip['body'], ENT_QUOTES); ?></td>
                                <td class="action-btns">
                                    <form method="post">
                                        <input type="hidden" name="action" value="delete_tip">
                                        <input type="hidden" name="id" value="<?php echo $tip['id']; ?>">
                                        <button class="btn btn-outline danger" type="submit" onclick="return confirm('هل تريد حذف النصيحة؟')">حذف</button>
                                    </form>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                        <?php if (empty($tips)): ?>
                            <tr><td colspan="5"><div class="state-card empty">لا توجد نصائح.</div></td></tr>
                        <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </section>

            <section class="content-panel" id="testimonials">
                <div class="panel-header">
                    <h2>آراء العملاء</h2>
                    <div class="panel-actions">
                        <button class="btn btn-secondary" type="button" data-bs-toggle="collapse" data-bs-target="#testimonialForm">إضافة رأي</button>
                    </div>
                </div>
                <div class="collapse mb-3" id="testimonialForm">
                    <div class="form-card">
                        <form method="post" class="form-row">
                            <input type="hidden" name="action" value="add_testimonial">
                            <div>
                                <label>اسم الكاتب</label>
                                <input name="author" class="form-control" placeholder="اسم الكاتب" required>
                            </div>
                            <div>
                                <label>الدور</label>
                                <input name="role" class="form-control" placeholder="الدور (اختياري)">
                            </div>
                            <div>
                                <label>الرسالة</label>
                                <textarea name="message" class="form-control" rows="1" placeholder="رأي العميل" required></textarea>
                            </div>
                            <div style="grid-column: 1 / -1; text-align: left;">
                                <button class="btn btn-primary-action" type="submit">حفظ الرأي</button>
                            </div>
                        </form>
                    </div>
                </div>
                <div class="table-panel">
                    <table>
                        <thead>
                        <tr>
                            <th>ID</th>
                            <th>الكاتب</th>
                            <th>الدور</th>
                            <th>الرسالة</th>
                            <th>إجراءات</th>
                        </tr>
                        </thead>
                        <tbody>
                        <?php foreach ($testimonials as $testimonial): ?>
                            <tr>
                                <td><?php echo $testimonial['id']; ?></td>
                                <td><?php echo htmlspecialchars($testimonial['author'], ENT_QUOTES); ?></td>
                                <td><?php echo htmlspecialchars($testimonial['role'], ENT_QUOTES); ?></td>
                                <td><?php echo htmlspecialchars($testimonial['message'], ENT_QUOTES); ?></td>
                                <td class="action-btns">
                                    <form method="post">
                                        <input type="hidden" name="action" value="delete_testimonial">
                                        <input type="hidden" name="id" value="<?php echo $testimonial['id']; ?>">
                                        <button class="btn btn-outline danger" type="submit" onclick="return confirm('حذف الرأي؟')">حذف</button>
                                    </form>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                        <?php if (empty($testimonials)): ?>
                            <tr><td colspan="5"><div class="state-card empty">لا توجد آراء.</div></td></tr>
                        <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </section>

            <section class="content-panel" id="inquiries">
                <div class="panel-header">
                    <h2>استفسارات التواصل</h2>
                </div>
                <div class="table-panel">
                    <table>
                        <thead>
                        <tr>
                            <th>ID</th>
                            <th>الاسم</th>
                            <th>البريد</th>
                            <th>الرسالة</th>
                            <th>الوقت</th>
                            <th>إجراءات</th>
                        </tr>
                        </thead>
                        <tbody>
                        <?php foreach ($inquiries as $inquiry): ?>
                            <tr>
                                <td><?php echo $inquiry['id']; ?></td>
                                <td><?php echo htmlspecialchars($inquiry['name'], ENT_QUOTES); ?></td>
                                <td><?php echo htmlspecialchars($inquiry['email'], ENT_QUOTES); ?></td>
                                <td><?php echo htmlspecialchars($inquiry['message'], ENT_QUOTES); ?></td>
                                <td><?php echo $inquiry['created_at']; ?></td>
                                <td class="action-btns">
                                    <form method="post">
                                        <input type="hidden" name="action" value="delete_inquiry">
                                        <input type="hidden" name="id" value="<?php echo $inquiry['id']; ?>">
                                        <button class="btn btn-outline danger" type="submit" onclick="return confirm('حذف الرسالة؟')">حذف</button>
                                    </form>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                        <?php if (empty($inquiries)): ?>
                            <tr><td colspan="6"><div class="state-card empty">لا توجد استفسارات.</div></td></tr>
                        <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </section>

            <section class="content-panel" id="requests">
                <div class="panel-header">
                    <h2>طلبات المنتجات المقترحة</h2>
                </div>
                <div class="table-panel">
                    <table>
                        <thead>
                        <tr>
                            <th>ID</th>
                            <th>المنتج المقترح</th>
                            <th>القسم</th>
                            <th>المستخدم</th>
                            <th>الحالة</th>
                            <th>إجراءات</th>
                        </tr>
                        </thead>
                        <tbody>
                        <?php foreach ($requests as $request): ?>
                            <tr>
                                <td><?php echo $request['id']; ?></td>
                                <td><?php echo htmlspecialchars($request['name'], ENT_QUOTES); ?></td>
                                <td><?php echo htmlspecialchars($request['category_name'], ENT_QUOTES); ?></td>
                                <td><?php echo htmlspecialchars($request['user_name'], ENT_QUOTES); ?></td>
                                <td>
                                    <span class="status-badge <?php echo $request['status'] === 'approved' ? 'success' : ($request['status'] === 'rejected' ? 'danger' : 'warning'); ?>">
                                        <?php echo htmlspecialchars($request['status'], ENT_QUOTES); ?>
                                    </span>
                                </td>
                                <td class="action-btns">
                                    <?php if ($request['status'] === 'pending'): ?>
                                        <form method="post">
                                            <input type="hidden" name="action" value="approve_request">
                                            <input type="hidden" name="id" value="<?php echo $request['id']; ?>">
                                            <button class="btn btn-outline success" type="submit">قبول</button>
                                        </form>
                                    <?php endif; ?>
                                    <form method="post">
                                        <input type="hidden" name="action" value="reject_request">
                                        <input type="hidden" name="id" value="<?php echo $request['id']; ?>">
                                        <button class="btn btn-outline danger" type="submit" <?php echo $request['status'] === 'rejected' ? 'disabled' : ''; ?>>رفض</button>
                                    </form>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                        <?php if (empty($requests)): ?>
                            <tr><td colspan="6"><div class="state-card empty">لا توجد طلبات.</div></td></tr>
                        <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </section>

            <section class="content-panel" id="users">
                <div class="panel-header">
                    <h2>المديرون والمستخدمون</h2>
                </div>
                <div class="row g-4">
                    <div class="col-md-6">
                        <div class="form-card">
                            <form method="post" class="form-row">
                                <input type="hidden" name="action" value="add_admin">
                                <h3>إضافة مدير</h3>
                                <div>
                                    <label>الاسم</label>
                                    <input name="name" class="form-control" required placeholder="اسم المدير">
                                </div>
                                <div>
                                    <label>البريد</label>
                                    <input name="email" class="form-control" type="email" required placeholder="admin@ex.com">
                                </div>
                                <div>
                                    <label>كلمة المرور</label>
                                    <input name="password" class="form-control" type="password" required>
                                </div>
                                <div style="grid-column: 1 / -1; text-align: left;">
                                    <button class="btn btn-primary-action" type="submit">حفظ المدير</button>
                                </div>
                            </form>
                        </div>
                        <div class="form-card mt-3" id="adminEditCard">
                            <form method="post" class="form-row">
                                <input type="hidden" name="action" value="update_admin">
                                <input type="hidden" name="id" id="adminEditId">
                                <h3>تعديل مدير</h3>
                                <div>
                                    <label>الاسم</label>
                                    <input name="name" id="adminEditName" class="form-control" required>
                                </div>
                                <div>
                                    <label>البريد</label>
                                    <input name="email" id="adminEditEmail" class="form-control" type="email" required>
                                </div>
                                <div>
                                    <label>تحديث كلمة المرور (اختياري)</label>
                                    <input name="password" id="adminEditPassword" class="form-control" type="password">
                                </div>
                                <div style="grid-column: 1 / -1; text-align: left;">
                                    <button class="btn btn-outline success" type="submit">حفظ التغييرات</button>
                                </div>
                            </form>
                        </div>
                        <div class="table-panel mt-3">
                            <table>
                                <thead>
                                <tr>
                                    <th>ID</th>
                                    <th>الاسم</th>
                                    <th>البريد</th>
                                    <th>الانضمام</th>
                                    <th>إجراءات</th>
                                </tr>
                                </thead>
                                <tbody>
                                <?php foreach ($admins as $adminRow): ?>
                                    <tr>
                                        <td><?php echo $adminRow['id']; ?></td>
                                        <td><?php echo htmlspecialchars($adminRow['name'], ENT_QUOTES); ?></td>
                                        <td><?php echo htmlspecialchars($adminRow['email'], ENT_QUOTES); ?></td>
                                        <td><?php echo $adminRow['created_at']; ?></td>
                                        <td class="action-btns">
                                            <button class="btn btn-outline" type="button" data-admin-id="<?php echo $adminRow['id']; ?>" data-admin-name="<?php echo htmlspecialchars($adminRow['name'], ENT_QUOTES); ?>" data-admin-email="<?php echo htmlspecialchars($adminRow['email'], ENT_QUOTES); ?>">تعديل</button>
                                            <?php if ($adminRow['id'] !== $_SESSION['admin_id']): ?>
                                                <form method="post">
                                                    <input type="hidden" name="action" value="delete_admin">
                                                    <input type="hidden" name="id" value="<?php echo $adminRow['id']; ?>">
                                                    <button class="btn btn-outline danger" type="submit" onclick="return confirm('حذف المدير؟')">حذف</button>
                                                </form>
                                            <?php endif; ?>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                                <?php if (empty($admins)): ?>
                                    <tr><td colspan="5"><div class="state-card empty">لا توجد حسابات مدير حالياً.</div></td></tr>
                                <?php endif; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-card">
                            <form method="post" class="form-row">
                                <input type="hidden" name="action" value="add_user">
                                <h3>إضافة مستخدم</h3>
                                <div>
                                    <label>الاسم</label>
                                    <input name="name" class="form-control" required placeholder="اسم المستخدم">
                                </div>
                                <div>
                                    <label>البريد</label>
                                    <input name="email" class="form-control" type="email" required placeholder="user@example.com">
                                </div>
                                <div>
                                    <label>كلمة المرور</label>
                                    <input name="password" class="form-control" type="password" required>
                                </div>
                                <div style="grid-column: 1 / -1; text-align: left;">
                                    <button class="btn btn-primary-action" type="submit">حفظ المستخدم</button>
                                </div>
                            </form>
                        </div>
                        <div class="form-card mt-3" id="userEditCard">
                            <form method="post" class="form-row">
                                <input type="hidden" name="action" value="update_user">
                                <input type="hidden" name="id" id="userEditId">
                                <h3>تعديل مستخدم</h3>
                                <div>
                                    <label>الاسم</label>
                                    <input name="name" id="userEditName" class="form-control" required>
                                </div>
                                <div>
                                    <label>البريد</label>
                                    <input name="email" id="userEditEmail" class="form-control" type="email" required>
                                </div>
                                <div>
                                    <label>كلمة المرور (اختياري)</label>
                                    <input name="password" id="userEditPassword" class="form-control" type="password">
                                </div>
                                <div style="grid-column: 1 / -1; text-align: left;">
                                    <button class="btn btn-outline success" type="submit">حفظ التغييرات</button>
                                </div>
                            </form>
                        </div>
                        <div class="table-panel mt-3">
                            <table>
                                <thead>
                                <tr>
                                    <th>ID</th>
                                    <th>الاسم</th>
                                    <th>البريد</th>
                                    <th>التاريخ</th>
                                    <th>إجراءات</th>
                                </tr>
                                </thead>
                                <tbody>
                                <?php foreach ($users as $userRow): ?>
                                    <tr>
                                        <td><?php echo $userRow['id']; ?></td>
                                        <td><?php echo htmlspecialchars($userRow['name'], ENT_QUOTES); ?></td>
                                        <td><?php echo htmlspecialchars($userRow['email'], ENT_QUOTES); ?></td>
                                        <td><?php echo $userRow['created_at']; ?></td>
                                        <td class="action-btns">
                                            <button class="btn btn-outline" type="button" data-user-id="<?php echo $userRow['id']; ?>" data-user-name="<?php echo htmlspecialchars($userRow['name'], ENT_QUOTES); ?>" data-user-email="<?php echo htmlspecialchars($userRow['email'], ENT_QUOTES); ?>">تعديل</button>
                                            <form method="post">
                                                <input type="hidden" name="action" value="delete_user">
                                                <input type="hidden" name="id" value="<?php echo $userRow['id']; ?>">
                                                <button class="btn btn-outline danger" type="submit" onclick="return confirm('حذف المستخدم؟')">حذف</button>
                                            </form>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                                <?php if (empty($users)): ?>
                                    <tr><td colspan="5"><div class="state-card empty">لا يوجد مستخدمين مسجلين.</div></td></tr>
                                <?php endif; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </section>
        </main>
    </div>
</div>

<script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.3/js/bootstrap.bundle.min.js"></script>
<script>
    document.querySelectorAll('[data-bs-target="#productEditForm"]').forEach(button => {
        button.addEventListener('click', () => {
            const form = document.getElementById('productEditForm');
            if (!form.classList.contains('show')) {
                const bsCollapse = new bootstrap.Collapse(form, { toggle: true });
            }
            document.getElementById('editProductId').value = button.dataset.id;
            document.getElementById('editProductName').value = button.dataset.name;
            document.getElementById('editProductCategory').value = button.dataset.category;
            document.getElementById('editProductDesc').value = button.dataset.description;
            document.getElementById('editProductImage').value = button.dataset.image;
            form.scrollIntoView({ behavior: 'smooth', block: 'center' });
        });
    });
</script>
</body>
</html>
