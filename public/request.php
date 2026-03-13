<?php

require_once __DIR__ . '/../app/helpers.php';
require_role('manufacturer');
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    redirect('plants.php');
}
verify_csrf();
$plant = (int)($_POST['plant_id'] ?? 0);
$qty = (float)($_POST['quantity'] ?? 0);
$message = trim($_POST['message'] ?? '');
$s = db()->prepare("SELECT id,farmer_id,quantity FROM plants WHERE id=? AND status='approved'");
$s->execute([$plant]);
$p = $s->fetch();
if (!$p || $qty <= 0 || $qty > $p['quantity'] || $p['farmer_id'] == current_user()['id']) {
    flash('error', 'تعذر إرسال الطلب. تحقق من الكمية والمنتج.');
    redirect('plants.php');
}
$s = db()->prepare('INSERT INTO purchase_requests(plant_id,manufacturer_id,quantity,message) VALUES(?,?,?,?)');
$s->execute([$plant, current_user()['id'], $qty, $message]);
flash('success', 'تم إرسال طلب الشراء إلى المزارع بنجاح.');
redirect('dashboard.php');
