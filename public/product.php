<?php
require_once __DIR__ . '/../core/functions.php';
$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$stmt = db()->prepare('SELECT p.*, c.name category_name FROM products p JOIN categories c ON c.id=p.category_id WHERE p.id=? LIMIT 1');
$stmt->execute([$id]);
$product = $stmt->fetch();
if (!$product) {
    http_response_code(404);
    exit('المنتج غير موجود');
}
include __DIR__ . '/includes/header.php';
?>
<section class="card">
  <img src="<?= basePath(PUBLIC_PRODUCTS_PATH . e($product['image'])) ?>" alt="<?= e($product['name']) ?>">
  <h2><?= e($product['name']) ?></h2>
  <p><?= nl2br(e($product['description'])) ?></p>
  <p>السعر: $<?= number_format((float)$product['price'], 2) ?></p>
  <p>المتوفر: <?= (int)$product['stock_qty'] ?></p>
  <p>التصنيف: <?= e($product['category_name']) ?></p>
  <?php if ((int)$product['stock_qty'] > 0): ?>
    <a class="btn" href="<?= basePath('/public/checkout.php?id=' . (int)$product['id']) ?>">طلب الآن</a>
  <?php else: ?>
    <p class="alert error">نفذت الكمية</p>
  <?php endif; ?>
</section>
<?php include __DIR__ . '/includes/footer.php'; ?>
