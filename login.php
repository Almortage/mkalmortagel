<?php
require_once __DIR__.'/includes/bootstrap.php';
if(current_user()) redirect('dashboard.php');
if($_SERVER['REQUEST_METHOD']==='POST'){verify_csrf();$email=strtolower(trim($_POST['email']??''));$pass=$_POST['password']??'';$st=db()->prepare("SELECT id,name,email,phone,password_hash,role FROM users WHERE email=? LIMIT 1");$st->execute([$email]);$u=$st->fetch();if($u&&password_verify($pass,$u['password_hash'])){session_regenerate_id(true);unset($u['password_hash']);$_SESSION['user']=$u;redirect($u['role']==='admin'?'admin/index.php':'dashboard.php');}flash('بيانات الدخول غير صحيحة.','error');}
$page_title='تسجيل الدخول';require __DIR__.'/includes/header.php';?>
<h1 class="section-title">تسجيل الدخول</h1><form class="form" method="post"><input type="hidden" name="csrf" value="<?= e(csrf_token()) ?>"><div class="field"><label>البريد الإلكتروني</label><input type="email" name="email" required></div><div class="field" style="margin-top:12px"><label>كلمة المرور</label><input type="password" name="password" required></div><p><button>دخول</button></p><p class="muted">ليس لديك حساب؟ <a href="register.php">إنشاء حساب</a></p></form>
<?php require __DIR__.'/includes/footer.php'; ?>
