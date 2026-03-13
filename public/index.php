<?php
require_once __DIR__ . '/../app/helpers.php';
$pageTitle = 'منصة النباتات الطبية';
$featured = db()->query("SELECT p.*, u.name AS farmer_name FROM plants p JOIN users u ON u.id=p.farmer_id WHERE p.status='approved' ORDER BY p.created_at DESC LIMIT 3")->fetchAll();
require __DIR__ . '/../app/header.php';
?>
<section class="hero">
    <div class="hero-overlay"></div>
    <div class="container hero-content"><span class="eyebrow">من الطبيعة إلى الصناعة</span>
        <h1>نربط خيرات الأرض<br><em>بصناعة الدواء</em></h1>
        <p>منصة جزائرية تجمع منتجي النباتات الطبية والعطرية مع مصنّعي الأدوية، في سوق رقمي أكثر شفافية وثقة.</p>
        <div class="hero-actions"><a class="btn btn-accent" href="<?= url('plants.php') ?>">اكتشف النباتات <span>←</span></a><a class="btn btn-glass" href="<?= url('register.php') ?>">اعرض محصولك</a></div>
        <div class="hero-note"><span>✦</span> سلسلة توريد طبيعية، مباشرة وموثوقة</div>
    </div>
    <div class="hero-botanical">✿</div>
</section>
<section class="trust-strip">
    <div class="container trust-items">
        <div><strong>01</strong><span>تواصل مباشر</span></div>
        <div><strong>02</strong><span>معلومات واضحة</span></div>
        <div><strong>03</strong><span>فرص تعاون</span></div>
        <div><strong>04</strong><span>منتجات محلية</span></div>
    </div>
</section>
<section class="section container">
    <div class="section-heading">
        <div><span class="eyebrow">سوق نبات</span>
            <h2>اكتشف ثروتنا النباتية</h2>
            <p>تعرّف على المنتجات المتاحة من المزارعين.</p>
        </div><a class="text-link" href="<?= url('plants.php') ?>">عرض كل النباتات ←</a>
    </div>
    <div class="plant-grid">
        <?php if ($featured): foreach ($featured as $p): ?><article class="plant-card"><a class="plant-photo" href="<?= url('plant.php?id=' . (int)$p['id']) ?>"><?php if ($p['image']): ?><img src="<?= url('uploads/' . e($p['image'])) ?>" alt="<?= e($p['name']) ?>"><?php else: ?><div class="photo-placeholder">✿</div><?php endif; ?><span class="photo-tag">متاح للطلب</span></a>
                    <div class="plant-info"><span class="plant-category"><?= e($p['category']) ?></span>
                        <h3><a href="<?= url('plant.php?id=' . (int)$p['id']) ?>"><?= e($p['name']) ?></a></h3>
                        <p><?= e(excerpt($p['description'])) ?></p>
                        <div class="plant-meta"><span>بواسطة <?= e($p['farmer_name']) ?></span><strong><?= money($p['price']) ?> <small>/ <?= e($p['unit']) ?></small></strong></div>
                    </div>
                </article><?php endforeach;
                    else: ?><div class="empty-state">لا توجد منتجات منشورة بعد. كن أول من يعرض محصوله!</div><?php endif; ?></div>
</section>
<section class="split-section">
    <div class="container split-inner">
        <div class="split-art">
            <div class="art-circle">✿</div>
            <div class="art-label">GROWN WITH CARE<br><b>FROM ALGERIA</b></div>
        </div>
        <div class="split-copy"><span class="eyebrow">لماذا جسر الشفا؟</span>
            <h2>من الحقل إلى<br><em>مختبرات التطوير</em></h2>
            <p>نؤمن بأن النباتات الطبية مورد ثمين يستحق سلسلة توريد منظمة. نسهّل الوصول إلى الموردين، ونعرض بيانات المنتجات الأساسية، ونفتح باب التعاون بين المنتجين والمصنّعين.</p>
            <ul class="check-list">
                <li>فرصة للمزارعين للوصول إلى مشترين جدد.</li>
                <li>طريقة أسهل للمصنّعين لاكتشاف الموردين.</li>
                <li>تفاصيل واضحة حول الكمية والسعر والمنشأ.</li>
            </ul><a class="btn btn-primary" href="<?= url('about.php') ?>">تعرف على المنصة</a>
        </div>
    </div>
</section>
<section class="cta-section">
    <div class="container cta-inner">
        <div><span class="eyebrow">لننمو معاً</span>
            <h2>هل أنت مزارع أو مصنّع؟</h2>
            <p>ابدأ اليوم ببناء علاقات توريد جديدة.</p>
        </div><a class="btn btn-accent" href="<?= url('register.php') ?>">أنشئ حسابك مجاناً ←</a>
    </div>
</section>
<?php require __DIR__ . '/../app/footer.php'; ?>
