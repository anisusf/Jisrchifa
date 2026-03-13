<section class="page-banner">
    <div class="container"><span class="eyebrow">السوق المفتوح</span>
        <h1>سوق النباتات الطبية</h1>
        <p>ابحث عن النباتات والمواد الأولية الطبيعية من المنتجين.</p>
    </div>
</section>
<section class="section container">
    <form class="filter-bar" method="get"><input type="search" name="q" value="<?= e($q) ?>" placeholder="ابحث بالاسم أو الاسم العلمي..."><select name="category">
            <option value="">كل التصنيفات</option>
            <?php foreach ($categories as $c): ?><option value="<?= e($c) ?>" <?= $category === $c ? 'selected' : '' ?>><?= e($c) ?>
            </option>
            <?php endforeach; ?>
        </select><button class="btn btn-primary">بحث</button></form>
    <div class="results-line"><span><?= count($plants) ?> منتج متاح</span></div>
    <div class="plant-grid">
        <?php foreach ($plants as $p): ?>
            <article class="plant-card"><a class="plant-photo" href="<?= url('plant.php?id=' . (int)$p['id']) ?>">
                 <?php if ($p['image']): ?>
                     <img src="<?= url('uploads/' . e($p['image'])) ?>" alt="<?= e($p['name']) ?>">
                 <?php else: ?>
                     <div class="photo-placeholder">✿</div>
                 <?php endif; ?>
            <span class="photo-tag">متاح للطلب</span></a>
                <div class="plant-info"><span class="plant-category"><?= e($p['category']) ?></span>
                    <h3><a href="<?= url('plant.php?id=' . (int)$p['id']) ?>"><?= e($p['name']) ?></a></h3>
                    <p><?= e(excerpt($p['description'])) ?></p>
                    <div class="plant-meta"><span><?= e($p['farmer_name']) ?></span><strong><?= money($p['price']) ?> <small>/ <?= e($p['unit']) ?></small></strong></div>
                </div>
            </article>
        <?php endforeach; ?>
        <?php if (!$plants): ?><div class="empty-state">لم نعثر على منتجات مطابقة. جرّب كلمات بحث أخرى.</div>
        <?php endif; ?></div>
</section>
