<?php
// شغّل هذا الملف مرة واحدة بعد تعديل بيانات الاتصال في config/config.php ثم احذفه فورًا.
require_once __DIR__.'/../includes/bootstrap.php';
$name='مدير المنصة';$email='admin@example.com';$password='ChangeThisStrongPassword!2026';
$st=db()->prepare("SELECT id FROM users WHERE email=?");$st->execute([$email]);
if($st->fetch()){exit('حساب المدير موجود بالفعل. احذف هذا الملف.');}
$st=db()->prepare("INSERT INTO users(name,email,password_hash,role) VALUES(?,?,?,'admin')");
$st->execute([$name,$email,password_hash($password,PASSWORD_DEFAULT)]);
echo 'تم إنشاء المدير. البريد: '.$email.' | كلمة المرور: '.$password.' — غيّر كلمة المرور واحذف هذا الملف فورًا.';
