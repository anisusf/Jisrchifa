<?php require_once __DIR__ . '/helpers.php';
$user = current_user(); ?>
<!doctype html><html lang="ar" dir="rtl">
<head><meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1"><meta name="theme-color" content="#173f32">
<title><?= e($pageTitle ?? SITE_NAME) ?> | جسر الشفا</title><link rel="preconnect" href="https://fonts.googleapis.com"><link href="https://fonts.googleapis.com/css2?family=Cairo:wght@400;500;600;700;800&display=swap" rel="stylesheet"><link rel="stylesheet" href="<?= url('assets/css/style.css') ?>"></head>
<body>
<header class="site-header"><div class="container nav-wrap"><a class="brand" href="<?= url('index.php') ?>"><span class="brand-mark">✿</span><span>جسر الشفا<small>JISRCHIFA</small></span></a><button class="nav-toggle" aria-label="فتح القائمة">☰</button><nav class="main-nav"><a href="<?= url('index.php') ?>">الرئيسية</a><a href="<?= url('plants.php') ?>">سوق النباتات</a><a href="<?= url('about.php') ?>">عن المنصة</a><?php if ($user): ?><a href="<?= url('dashboard.php') ?>">لوحة التحكم</a><?php endif; ?></nav><div class="nav-actions"><?php if ($user): ?><span class="nav-user">مرحباً، <?= e($user['name']) ?></span><a class="btn btn-outline btn-sm" href="<?= url('logout.php') ?>">خروج</a><?php else: ?><a class="login-link" href="<?= url('login.php') ?>">تسجيل الدخول</a><a class="btn btn-primary btn-sm" href="<?= url('register.php') ?>">انضم إلينا</a><?php endif; ?></div></div></header>
<main>
<?php if ($msg = flash('success')): ?><div class="container"><div class="alert success"><?= e($msg) ?></div></div><?php endif; ?><?php if ($msg = flash('error')): ?><div class="container"><div class="alert error"><?= e($msg) ?></div></div><?php endif; ?>
