<?php

require_once __DIR__ . '/../app/helpers.php';

require_role('admin');
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    redirect('dashboard.php');
}
verify_csrf();

$id = (int)($_POST['plant_id'] ?? 0);
$status = ($_POST['action'] ?? '') === 'approve' ? 'approved' : 'rejected';
$s = db()->prepare("UPDATE plants SET status=? WHERE id=? AND status='pending'");
$s->execute([$status, $id]);
flash('success', $status === 'approved' ? 'تمت الموافقة على المنتج.' : 'تم رفض المنتج.');
redirect('dashboard.php');
