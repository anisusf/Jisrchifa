<?php
require_once __DIR__ . '/../app/helpers.php';
require_login();
$u = current_user();
$pageTitle = 'لوحة التحكم';
if ($u['role'] === 'farmer') {
    $s = db()->prepare('SELECT * FROM plants WHERE farmer_id=? ORDER BY created_at DESC');
    $s->execute([$u['id']]);
    $plants = $s->fetchAll();
    $s = db()->prepare('SELECT r.*,p.name plant_name,u.name buyer_name FROM purchase_requests r JOIN plants p ON p.id=r.plant_id JOIN users u ON u.id=r.manufacturer_id WHERE p.farmer_id=? ORDER BY r.created_at DESC');
    $s->execute([$u['id']]);
    $requests = $s->fetchAll();
} elseif ($u['role'] === 'manufacturer') {
    $s = db()->prepare('SELECT r.*,p.name plant_name FROM purchase_requests r JOIN plants p ON p.id=r.plant_id WHERE r.manufacturer_id=? ORDER BY r.created_at DESC');
    $s->execute([$u['id']]);
    $requests = $s->fetchAll();
} else {
    $stats = db()->query("SELECT (SELECT COUNT(*) FROM users) users,(SELECT COUNT(*) FROM plants) plants,(SELECT COUNT(*) FROM purchase_requests) requests,(SELECT COUNT(*) FROM plants WHERE status='pending') pending")->fetch();
    $pending = db()->query("SELECT p.*,u.name farmer_name FROM plants p JOIN users u ON u.id=p.farmer_id WHERE p.status='pending' ORDER BY p.created_at")->fetchAll();
}
require __DIR__ . '/../app/header.php'; ?>
<section class="page-banner compact">
    <div class="container"><span class="eyebrow">المساحة الشخصية</span>
        <h1>مرحباً <?= e($u['name']) ?></h1>
        <p><?= $u['role'] === 'farmer' ? 'إدارة منتجاتك ومتابعة طلبات الشراء.' : ($u['role'] === 'manufacturer' ? 'اكتشف المنتجات وتابع طلبات التوريد.' : 'إدارة المنصة ومراجعة المحتوى.') ?></p>
    </div>
</section>
<section class="section container">
    <?php if ($u['role'] === 'farmer'): ?><div class="dashboard-head">
            <h2>منتجاتي</h2><a class="btn btn-primary" href="<?= url('add-plant.php') ?>">+ إضافة نبات</a>
        </div>
        <div class="table-wrap">
            <table>
                <thead>
                    <tr>
                        <th>المنتج</th>
                        <th>السعر</th>
                        <th>الكمية</th>
                        <th>الحالة</th>
                    </tr>
                </thead>
                <tbody><?php foreach ($plants as $p): ?><tr>
                            <td><?= e($p['name']) ?></td>
                            <td><?= money($p['price']) ?></td>
                            <td><?= e((string)$p['quantity']) ?> <?= e($p['unit']) ?></td>
                            <td><span class="status <?= e($p['status']) ?>"><?= $p['status'] === 'approved' ? 'منشور' : ($p['status'] === 'pending' ? 'قيد المراجعة' : 'مرفوض') ?></span></td>
                        </tr><?php endforeach;
                            if (!$plants): ?><tr>
                            <td colspan="4">لم تضف أي منتج بعد.</td>
                        </tr><?php endif; ?></tbody>
            </table>
        </div>
        <h2 class="subheading">طلبات الشراء الواردة</h2><?php require __DIR__ . '/partials/requests-table.php'; ?>
    <?php elseif ($u['role'] === 'manufacturer'): ?><div class="dashboard-head">
            <h2>طلباتي</h2><a class="btn btn-primary" href="<?= url('plants.php') ?>">تصفح السوق</a>
        </div><?php require __DIR__ . '/partials/requests-table.php'; ?>
    <?php else: ?><div class="stats-grid">
            <div class="stat-card"><span>المستخدمون</span><strong><?= (int)$stats['users'] ?></strong></div>
            <div class="stat-card"><span>النباتات</span><strong><?= (int)$stats['plants'] ?></strong></div>
            <div class="stat-card"><span>الطلبات</span><strong><?= (int)$stats['requests'] ?></strong></div>
            <div class="stat-card"><span>بانتظار المراجعة</span><strong><?= (int)$stats['pending'] ?></strong></div>
        </div>
        <h2 class="subheading">منتجات بانتظار الموافقة</h2>
        <div class="table-wrap">
            <table>
                <thead>
                    <tr>
                        <th>النبات</th>
                        <th>المزارع</th>
                        <th>التصنيف</th>
                        <th>الإجراء</th>
                    </tr>
                </thead>
                <tbody><?php foreach ($pending as $p): ?><tr>
                            <td><?= e($p['name']) ?></td>
                            <td><?= e($p['farmer_name']) ?></td>
                            <td><?= e($p['category']) ?></td>
                            <td>
                                <form class="inline-form" method="post" action="<?= url('admin-review.php') ?>"><input type="hidden" name="csrf" value="<?= csrf_token() ?>"><input type="hidden" name="plant_id" value="<?= (int)$p['id'] ?>"><button name="action" value="approve" class="btn btn-xs btn-primary">موافقة</button><button name="action" value="reject" class="btn btn-xs btn-outline">رفض</button></form>
                            </td>
                        </tr><?php endforeach;
                            if (!$pending): ?><tr>
                            <td colspan="4">لا توجد منتجات معلّقة.</td>
                        </tr><?php endif; ?></tbody>
            </table>
        </div><?php endif; ?>
</section>
<?php require __DIR__ . '/../app/footer.php'; ?>
