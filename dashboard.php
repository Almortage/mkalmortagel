<?php
require_once __DIR__.'/includes/bootstrap.php';require_login();
$st=db()->prepare("SELECT o.*,s.name service_name FROM orders o JOIN services s ON s.id=o.service_id WHERE o.user_id=? ORDER BY o.created_at DESC");$st->execute([current_user()['id']]);$orders=$st->fetchAll();
$page_title='لوحة حسابي';require __DIR__.'/includes/header.php';?>
<h1 class="section-title">مرحبًا <?= e(current_user()['name']) ?></h1><p class="muted">من هنا يمكنك متابعة طلباتك وخدماتك.</p><p><a class="btn" href="order.php">+ طلب خدمة جديدة</a></p>
<?php if(!empty($_SESSION['last_order_wa'])): ?><div class="panel"><b>تم تسجيل طلبك بنجاح.</b><p><a class="btn" target="_blank" rel="noopener" href="<?= e($_SESSION['last_order_wa']) ?>">إرسال تفاصيل الطلب إلى واتساب</a></p></div><?php unset($_SESSION['last_order_wa']);endif; ?>
<h2 class="section-title">طلباتي</h2><div class="table-wrap"><table><thead><tr><th>رقم</th><th>الخدمة</th><th>الحالة</th><th>التاريخ</th><th>المرفق</th></tr></thead><tbody><?php foreach($orders as $o): ?><tr><td>#<?= (int)$o['id'] ?></td><td><?= e($o['service_name']) ?></td><td><span class="badge"><?= e(status_label($o['status'])) ?></span></td><td><?= e($o['created_at']) ?></td><td><?php if($o['attachment']): ?><span class="muted">مرفق محفوظ</span><?php else: ?>—<?php endif; ?></td></tr><?php endforeach; ?><?php if(!$orders): ?><tr><td colspan="5" class="empty">لا توجد طلبات حتى الآن.</td></tr><?php endif; ?></tbody></table></div>
<?php require __DIR__.'/includes/footer.php'; ?>
