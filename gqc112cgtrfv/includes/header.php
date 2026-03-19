<?php require_once __DIR__ . '/../../core/auth.php'; requireAdmin(); ?>
<!doctype html><html lang="ar" dir="rtl"><head>
<meta charset="UTF-8"><meta name="viewport" content="width=device-width,initial-scale=1">
<title>لوحة التحكم</title>
<link rel="stylesheet" href="<?= basePath('/assets/css/style.css') ?>">
</head><body><div class="container"><nav class="nav"><strong>لوحة التحكم</strong><div class="menu">
<a href="<?= basePath(ADMIN_PATH . '/index.php') ?>">الرئيسية</a>
<a href="<?= basePath(ADMIN_PATH . '/products.php') ?>">المنتجات</a>
<a href="<?= basePath(ADMIN_PATH . '/categories.php') ?>">التصنيفات</a>
<a href="<?= basePath(ADMIN_PATH . '/orders.php') ?>">الطلبات</a>
<a href="<?= basePath(ADMIN_PATH . '/settings.php') ?>">الإعدادات</a>
<a href="<?= basePath(ADMIN_PATH . '/pages.php') ?>">الصفحات</a>
<a href="<?= basePath(ADMIN_PATH . '/logout.php') ?>">خروج</a>
</div></nav>
