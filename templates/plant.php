<section class="section container detail-layout">
    <div class="detail-image">
    <?php if ($p['image']): ?>
        <img src="<?= url('uploads/' . e($p['image'])) ?>" alt="<?= e($p['name']) ?>">
    <?php else: ?>
        <div class="photo-placeholder">✿</div>
    <?php endif; ?></div>
    <div class="detail-copy"><span class="eyebrow"><?= e($p['category']) ?></span>
        <h1><?= e($p['name']) ?></h1>
        <p class="latin-name"><?= e($p['botanical_name'] ?? '') ?></p>
        <p><?= nl2br(e($p['description'])) ?></p>
        <div class="detail-facts">
            <div><small>السعر الإرشادي</small><strong><?= money($p['price']) ?> / <?= e($p['unit']) ?></strong></div>
            <div><small>الكمية المتاحة</small><strong><?= e((string)$p['quantity']) ?> <?= e($p['unit']) ?></strong></div>
            <div><small>المنشأ</small><strong><?= e($p['origin'] ?: 'غير محدد') ?></strong></div>
            <div><small>المورّد</small><strong><?= e($p['farmer_name']) ?></strong></div>
        </div>
        <?php if (current_user() && current_user()['role'] === 'manufacturer'): ?>
            <form class="request-form" method="post" action="<?= url('request.php') ?>">
                <input type="hidden" name="csrf" value="<?= csrf_token() ?>">
                <input type="hidden" name="plant_id" value="<?= (int)$p['id'] ?>">
                     <label>الكمية المطلوبة (<?= e($p['unit']) ?>)</label>
                <input type="number" name="quantity" min="1" max="<?= e((string)$p['quantity']) ?>" required>
                     <label>رسالتك للمورّد</label>
                <textarea name="message" rows="3" placeholder="اكتب تفاصيل طلبك..."></textarea>
                <button class="btn btn-primary">إرسال طلب شراء</button>
            </form>
        <?php elseif (!current_user()): ?>
            <a class="btn btn-primary" href="<?= url('login.php') ?>">سجّل الدخول لطلب المنتج</a>
        <?php else: ?>
            <p class="muted">يمكن للمصنّعين إرسال طلبات الشراء لهذا المنتج.</p>
        <?php endif; ?>

    </div>

</section>
