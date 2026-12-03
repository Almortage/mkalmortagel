<?php
require_once __DIR__.'/includes/bootstrap.php';require_login();
$id=(int)($_GET['id']??0);$st=db()->prepare("SELECT user_id,attachment FROM orders WHERE id=?");$st->execute([$id]);$o=$st->fetch();if(!$o||!$o['attachment']||(current_user()['role']!=='admin'&&(int)$o['user_id']!==(int)current_user()['id'])){http_response_code(404);exit('الملف غير موجود');}
$path=UPLOAD_DIR.'/'.$o['attachment'];if(!is_file($path)){http_response_code(404);exit('الملف غير موجود');}
header('Content-Type: application/octet-stream');header('Content-Disposition: attachment; filename="'.basename($o['attachment']).'"');header('Content-Length: '.filesize($path));readfile($path);exit;
