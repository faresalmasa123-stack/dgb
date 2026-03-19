<?php require_once __DIR__ . '/../core/functions.php'; include __DIR__ . '/includes/header.php'; ?>
<section class="card">
  <h2>تم استلام طلبك بنجاح</h2>
  <p>رقم الطلب: #<?= (int)($_GET['order'] ?? 0) ?></p>
  <a class="btn" href="<?= basePath('/public/index.php') ?>">العودة للرئيسية</a>
</section>
<?php include __DIR__ . '/includes/footer.php'; ?>
