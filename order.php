<?php
require_once __DIR__.'/includes/bootstrap.php';require_login();
$services=db()->query("SELECT id,name FROM services WHERE is_active=1 ORDER BY sort_order,id")->fetchAll();
if($_SERVER['REQUEST_METHOD']==='POST'){verify_csrf();$service=(int)($_POST['service_id']??0);$details=trim($_POST['details']??'');$deadline=trim($_POST['deadline']??'');$fileName=null;
$check=db()->prepare("SELECT id,name FROM services WHERE id=? AND is_active=1");$check->execute([$service]);$srv=$check->fetch();
if(!$srv||$details===''){flash('اختر خدمة واكتب تفاصيل الطلب.','error');}
else{
 try{
  if(!empty($_FILES['attachment']['name'])){
   $f=$_FILES['attachment'];if($f['error']!==UPLOAD_ERR_OK||$f['size']>UPLOAD_MAX_BYTES)throw new RuntimeException('حجم الملف يجب ألا يتجاوز 5 ميجابايت.');
   $allowed=['image/jpeg'=>'jpg','image/png'=>'png','image/webp'=>'webp','application/pdf'=>'pdf'];$mime=(new finfo(FILEINFO_MIME_TYPE))->file($f['tmp_name']);if(!isset($allowed[$mime]))throw new RuntimeException('الملفات المسموحة: JPG وPNG وWEBP وPDF فقط.');
   if(!is_dir(UPLOAD_DIR))mkdir(UPLOAD_DIR,0750,true);$fileName=bin2hex(random_bytes(16)).'.'.$allowed[$mime];if(!move_uploaded_file($f['tmp_name'],UPLOAD_DIR.'/'.$fileName))throw new RuntimeException('تعذر حفظ الملف.');
  }
  $st=db()->prepare("INSERT INTO orders(user_id,service_id,details,deadline,attachment,status) VALUES(?,?,?,?,?,'new')");$st->execute([current_user()['id'],$service,$details,$deadline?:null,$fileName]);$id=(int)db()->lastInsertId();
  $message="طلب جديد رقم #$id\nالعميل: ".current_user()['name']."\nالخدمة: ".$srv['name']."\nالتفاصيل: $details";
  flash('تم تسجيل طلبك. اضغط زر واتساب لإرسال إشعار الطلب لفريق المرتجل.');$_SESSION['last_order_wa']=wa_link($message);redirect('dashboard.php');
 }catch(Throwable $e){flash($e->getMessage(),'error');}
}
}
$page_title='طلب خدمة';require __DIR__.'/includes/header.php';?>
<h1 class="section-title">طلب خدمة جديدة</h1><form class="form" method="post" enctype="multipart/form-data"><input type="hidden" name="csrf" value="<?= e(csrf_token()) ?>"><div class="fields"><div class="field full"><label>الخدمة المطلوبة</label><select name="service_id" required><option value="">اختر الخدمة</option><?php foreach($services as $s): ?><option value="<?= (int)$s['id'] ?>"><?= e($s['name']) ?></option><?php endforeach; ?></select></div><div class="field full"><label>تفاصيل الطلب</label><textarea name="details" required placeholder="اكتب المقاس، الكمية، النصوص، الألوان، وأي متطلبات..."></textarea></div><div class="field"><label>الموعد المطلوب (اختياري)</label><input type="date" name="deadline" min="<?= date('Y-m-d') ?>"></div><div class="field"><label>مرفق (اختياري)</label><input type="file" name="attachment" accept=".jpg,.jpeg,.png,.webp,.pdf"><small class="muted">حتى 5 ميجابايت – صور أو PDF</small></div></div><p><button>تسجيل الطلب</button></p></form>
<?php require __DIR__.'/includes/footer.php'; ?>
