<?php
require_once __DIR__.'/includes/bootstrap.php';
if(current_user()) redirect('dashboard.php');
if($_SERVER['REQUEST_METHOD']==='POST'){verify_csrf();$name=trim($_POST['name']??'');$email=strtolower(trim($_POST['email']??''));$phone=trim($_POST['phone']??'');$pass=$_POST['password']??'';
if($name===''||!filter_var($email,FILTER_VALIDATE_EMAIL)||strlen($pass)<8){flash('تحقق من البيانات. كلمة المرور يجب ألا تقل عن 8 أحرف.','error');}
else{try{$st=db()->prepare("INSERT INTO users(name,email,phone,password_hash,role) VALUES(?,?,?,?, 'customer')");$st->execute([$name,$email,$phone,password_hash($pass,PASSWORD_DEFAULT)]);flash('تم إنشاء الحساب. يمكنك تسجيل الدخول الآن.');redirect('login.php');}catch(PDOException $e){flash('البريد الإلكتروني مستخدم بالفعل أو حدث خطأ.','error');}}
}
$page_title='إنشاء حساب';require __DIR__.'/includes/header.php';?>
<h1 class="section-title">إنشاء حساب عميل</h1><form class="form" method="post"><input type="hidden" name="csrf" value="<?= e(csrf_token()) ?>"><div class="fields"><div class="field full"><label>الاسم بالكامل</label><input name="name" required></div><div class="field"><label>البريد الإلكتروني</label><input type="email" name="email" required></div><div class="field"><label>رقم الهاتف</label><input name="phone"></div><div class="field full"><label>كلمة المرور (8 أحرف على الأقل)</label><input type="password" name="password" minlength="8" required></div></div><p><button>إنشاء الحساب</button></p><p class="muted">لديك حساب؟ <a href="login.php">تسجيل الدخول</a></p></form>
<?php require __DIR__.'/includes/footer.php'; ?>
