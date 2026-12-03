<?php
require_once __DIR__.'/includes/bootstrap.php';
$page_title=APP_NAME;
$services=db()->query("SELECT * FROM services WHERE is_active=1 ORDER BY sort_order,id")->fetchAll();
require __DIR__.'/includes/header.php';
?>
<section class="hero"><div class="muted" style="color:#f1d394;font-weight:800">IDEAS • DESIGN • IMPACT</div><h1>نحوّل أفكارك إلى<br><span>علامة لا تُنسى</span></h1><p>حلول إبداعية في التصميم والطباعة وصناعة المحتوى والتغطية الإعلامية. اطلب خدمتك وتابع تنفيذها من حسابك.</p><a class="btn" href="order.php">اطلب خدمتك الآن</a> <a class="btn dark" href="#services">اكتشف خدماتنا</a></section>
<h2 class="section-title" id="services">خدماتنا</h2><div class="grid"><?php foreach($services as $s): ?><article class="card"><div style="font-size:2rem"><?= e($s['icon'] ?: '✦') ?></div><h3><?= e($s['name']) ?></h3><p class="muted"><?= e($s['description']) ?></p><?php if($s['price']!==null): ?><b>يبدأ من <?= number_format((float)$s['price'],2) ?> ج.م</b><?php else: ?><span class="muted small">السعر حسب تفاصيل الطلب</span><?php endif; ?></article><?php endforeach; ?></div>
<div class="panel" style="margin-top:25px"><h2>ابدأ مشروعك الإعلاني</h2><p class="muted">أنشئ حسابًا لطلب الخدمات ورفع الملفات ومتابعة حالة التنفيذ.</p><a class="btn" href="<?= current_user()?'order.php':'register.php' ?>">ابدأ الآن</a> <a class="btn dark" href="<?= e(wa_link()) ?>" target="_blank" rel="noopener">واتساب 01557303088</a></div>
<?php require __DIR__.'/includes/footer.php'; ?>
