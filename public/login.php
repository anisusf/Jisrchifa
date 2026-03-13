<?php
require_once __DIR__ . '/../app/helpers.php';
if (current_user()) {
    redirect('dashboard.php');
}
$pageTitle = 'تسجيل الدخول';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';
    $s = db()->prepare('SELECT id,name,email,password,role FROM users WHERE email=? AND is_active=1');
    $s->execute([$email]);
    $u = $s->fetch();
    if ($u && password_verify($password, $u['password'])) {
        session_regenerate_id(true);
        unset($u['password']);
        $_SESSION['user'] = $u;
        redirect('dashboard.php');
    }
    flash('error', 'البريد الإلكتروني أو كلمة المرور غير صحيحة.');
}
require __DIR__ . '/../app/header.php'; ?>
<section class="auth-section">
    <div class="auth-card"><span class="eyebrow">مرحباً بعودتك</span>
        <h1>تسجيل الدخول</h1>
        <p>تابع منتجاتك وطلباتك من مكان واحد.</p>
        <form method="post"><input type="hidden" name="csrf" value="<?= csrf_token() ?>"><label>البريد الإلكتروني</label><input type="email" name="email" required><label>كلمة المرور</label><input type="password" name="password" required><button class="btn btn-primary btn-block">دخول</button></form>
        <p class="auth-bottom">ليس لديك حساب؟ <a href="<?= url('register.php') ?>">أنشئ حساباً</a></p>
    </div>
</section><?php require __DIR__ . '/../app/footer.php'; ?>
