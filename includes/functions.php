<?php
declare(strict_types=1);
function e(?string $v): string { return htmlspecialchars($v ?? '', ENT_QUOTES, 'UTF-8'); }
function redirect(string $to): never { header('Location: ' . $to); exit; }
function current_user(): ?array { return $_SESSION['user'] ?? null; }
function require_login(): void { if (!current_user()) redirect('login.php'); }
function require_admin(): void { require_login(); if ((current_user()['role'] ?? '') !== 'admin') { http_response_code(403); exit('غير مصرح لك بالدخول'); } }
function csrf_token(): string { if (empty($_SESSION['csrf'])) $_SESSION['csrf'] = bin2hex(random_bytes(32)); return $_SESSION['csrf']; }
function verify_csrf(): void {
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $token = $_POST['csrf'] ?? '';
        if (!$token || !hash_equals($_SESSION['csrf'] ?? '', $token)) { http_response_code(419); exit('انتهت صلاحية النموذج. أعد تحميل الصفحة.'); }
    }
}
function flash(string $msg, string $type='success'): void { $_SESSION['flash'] = ['msg'=>$msg,'type'=>$type]; }
function show_flash(): void {
    if (!empty($_SESSION['flash'])) { $f=$_SESSION['flash']; echo '<div class="alert '.e($f['type']).'">'.e($f['msg']).'</div>'; unset($_SESSION['flash']); }
}
function wa_link(string $message=''): string { return 'https://wa.me/' . WHATSAPP_NUMBER . ($message !== '' ? '?text=' . rawurlencode($message) : ''); }
function status_label(string $s): string {
    return ['new'=>'طلب جديد','review'=>'قيد المراجعة','working'=>'جارٍ التنفيذ','customer_review'=>'بانتظار مراجعة العميل','approved'=>'تم الاعتماد','delivered'=>'تم التسليم','cancelled'=>'ملغي'][$s] ?? $s;
}
