<?php
require_once __DIR__ . '/../core/auth.php';
if (isAdminLoggedIn()) { header('Location: ' . basePath(ADMIN_PATH . '/index.php')); exit; }
$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verifyCsrf();
    $user = sanitizeText($_POST['username'] ?? '');
    $pass = (string)($_POST['password'] ?? '');
    if (!adminLogin($user, $pass)) $error = 'بيانات الدخول غير صحيحة';
    else { header('Location: ' . basePath(ADMIN_PATH . '/index.php')); exit; }
}
?>
<!doctype html><html lang="ar" dir="rtl"><head><meta charset="UTF-8"><meta name="viewport" content="width=device-width,initial-scale=1"><link rel="stylesheet" href="<?= basePath('/assets/css/style.css') ?>"><title>دخول الإدارة</title></head><body><div class="container"><section class="card" style="max-width:450px;margin:80px auto"><h2>تسجيل دخول الإدارة</h2><?php if($error):?><div class="alert error"><?= e($error) ?></div><?php endif;?><form method="post"><input type="hidden" name="<?= CSRF_KEY ?>" value="<?= e(csrfToken()) ?>"><label>اسم المستخدم</label><input class="input" name="username" required><label>كلمة المرور</label><input class="input" type="password" name="password" required><button class="btn" type="submit">دخول</button></form></section></div></body></html>
