<?php
require_once __DIR__ . '/../app/helpers.php';
if (current_user()) {
    redirect('dashboard.php');
}
$pageTitle = 'إنشاء حساب';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();
    $name = trim($_POST['name'] ?? '');
    $email = filter_var($_POST['email'] ?? '', FILTER_VALIDATE_EMAIL);
    $phone = trim($_POST['phone'] ?? '');
    $role = $_POST['role'] ?? '';
    $password = $_POST['password'] ?? '';
    if (!$name || !$email || !in_array($role, ['farmer', 'manufacturer'], true) || strlen($password) < 8) {
        flash('error', 'تحقق من البيانات. كلمة المرور يجب أن تتكون من 8 أحرف على الأقل.');
    } else {
        try {
            $s = db()->prepare('INSERT INTO users(name,email,phone,password,role) VALUES(?,?,?,?,?)');
            $s->execute([$name, $email, $phone, password_hash($password, PASSWORD_DEFAULT), $role]);
            $_SESSION['user'] = ['id' => (int)db()->lastInsertId(), 'name' => $name, 'email' => $email, 'role' => $role];
            redirect('dashboard.php');
        } catch (PDOException $e) {
            flash('error', 'البريد الإلكتروني مستخدم بالفعل أو حدث خطأ.');
        }
    }
}
require __DIR__ . '/../app/header.php'; ?>
<section class="auth-section">
    <div class="auth-card"><span class="eyebrow">انضم إلى مجتمع نبات</span>
        <h1>إنشاء حساب جديد</h1>
        <p>اختر نوع حسابك للبدء.</p>
        <form method="post"><input type="hidden" name="csrf" value="<?= csrf_token() ?>"><label>الاسم الكامل / اسم المؤسسة</label><input name="name" required value="<?= e($_POST['name'] ?? '') ?>"><label>البريد الإلكتروني</label><input type="email" name="email" required><label>رقم الهاتف</label><input name="phone"><label>نوع الحساب</label><select name="role" required>
                <option value="">اختر نوع الحساب</option>
                <option value="farmer">مزارع / فلاح</option>
                <option value="manufacturer">مصنّع أدوية</option>
            </select><label>كلمة المرور (8 أحرف على الأقل)</label><input type="password" name="password" minlength="8" required><button class="btn btn-primary btn-block">إنشاء الحساب</button></form>
        <p class="auth-bottom">لديك حساب؟ <a href="<?= url('login.php') ?>">تسجيل الدخول</a></p>
    </div>
</section><?php require __DIR__ . '/../app/footer.php'; ?>
