<?php

require_once __DIR__ . '/../app/helpers.php';
require_role('farmer');

$pageTitle = 'إضافة نبات';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();
    $name = trim($_POST['name'] ?? '');
    $botanical = trim($_POST['botanical_name'] ?? '');
    $category = trim($_POST['category'] ?? '');
    $description = trim($_POST['description'] ?? '');
    $origin = trim($_POST['origin'] ?? '');
    $price = (float)($_POST['price'] ?? 0);
    $quantity = (float)($_POST['quantity'] ?? 0);
    $unit = trim($_POST['unit'] ?? 'كغ');
    $image = null;
    if (!$name || !$category || $price <= 0 || $quantity <= 0) {
        flash('error', 'يرجى إدخال اسم وتصنيف وسعر وكمية صحيحة.');
    } else {
        if (!empty($_FILES['image']['name'])) {
            $f = $_FILES['image'];
            $allowed = ['image/jpeg' => 'jpg', 'image/png' => 'png', 'image/webp' => 'webp'];
            $mime = (new finfo(FILEINFO_MIME_TYPE))->file($f['tmp_name']);
            if ($f['error'] === UPLOAD_ERR_OK && isset($allowed[$mime]) && $f['size'] <= 3 * 1024 * 1024) {
                $image = bin2hex(random_bytes(16)) . '.' . $allowed[$mime];
                move_uploaded_file($f['tmp_name'], __DIR__ . '/uploads/' . $image);
            } else {
                flash('error', 'الصورة يجب أن تكون JPG أو PNG أو WEBP وأقل من 3MB.');
            }
        }
        if (!isset($_SESSION['flash']['error'])) {
            $s = db()->prepare("INSERT INTO plants(farmer_id,name,botanical_name,category,description,origin,price,quantity,unit,image,status) VALUES(?,?,?,?,?,?,?,?,?,?, 'pending')");
            $s->execute([current_user()['id'], $name, $botanical, $category, $description, $origin, $price, $quantity, $unit, $image]);
            flash('success', 'تم إرسال المنتج للمراجعة قبل نشره في السوق.');
            redirect('dashboard.php');
        }
    }
}
require __DIR__ . '/../app/header.php'; ?>
<section class="auth-section">
    <div class="auth-card wide"><span class="eyebrow">إضافة منتج جديد</span>
        <h1>بيانات النبات الطبي</h1>
        <p>ستتم مراجعة المنتج قبل ظهوره في السوق.</p>
        <form method="post" enctype="multipart/form-data"><input type="hidden" name="csrf" value="<?= csrf_token() ?>">
            <div class="form-grid">
                <div><label>اسم النبات *</label><input name="name" required></div>
                <div><label>الاسم العلمي</label><input name="botanical_name" placeholder="مثال: Mentha spicata"></div>
                <div><label>التصنيف *</label><input name="category" placeholder="أعشاب عطرية، نباتات طبية..." required></div>
                <div><label>بلد / منطقة المنشأ</label><input name="origin" placeholder="مثال: تلمسان، الجزائر"></div>
                <div><label>السعر (دج) *</label><input type="number" name="price" min="0.01" step="0.01" required></div>
                <div><label>الكمية المتاحة *</label><input type="number" name="quantity" min="0.01" step="0.01" required></div>
                <div><label>وحدة البيع</label><select name="unit">
                        <option>كغ</option>
                        <option>طن</option>
                        <option>غ</option>
                        <option>لتر</option>
                    </select></div>
                <div><label>صورة المنتج</label><input type="file" name="image" accept="image/jpeg,image/png,image/webp"></div>
            </div><label>الوصف والتفاصيل</label><textarea name="description" rows="5" placeholder="طريقة التجفيف، موسم الحصاد، معلومات الجودة..."></textarea><button class="btn btn-primary btn-block">إرسال للمراجعة</button>
        </form>
    </div>
</section><?php require __DIR__ . '/../app/footer.php'; ?>
