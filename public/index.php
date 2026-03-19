<?php
require_once __DIR__ . '/../core/functions.php';
$category = isset($_GET['category']) ? (int)$_GET['category'] : 0;
$categories = db()->query('SELECT id, name FROM categories ORDER BY id DESC')->fetchAll();

if ($category > 0) {
    $stmt = db()->prepare('SELECT p.*, c.name category_name FROM products p JOIN categories c ON c.id=p.category_id WHERE p.category_id=? ORDER BY p.id DESC');
    $stmt->execute([$category]);
    $products = $stmt->fetchAll();
} else {
    $products = db()->query('SELECT p.*, c.name category_name FROM products p JOIN categories c ON c.id=p.category_id ORDER BY p.id DESC')->fetchAll();
}
include __DIR__ . '/includes/header.php';
?>
<section class="section">
  <form method="get">
    <select name="category" onchange="this.form.submit()">
      <option value="0">كل التصنيفات</option>
      <?php foreach ($categories as $cat): ?>
        <option value="<?= (int)$cat['id'] ?>" <?= $category === (int)$cat['id'] ? 'selected' : '' ?>><?= e($cat['name']) ?></option>
      <?php endforeach; ?>
    </select>
  </form>
</section>
<section class="grid">
  <?php foreach ($products as $product): ?>
    <article class="card">
      <img src="<?= basePath(PUBLIC_PRODUCTS_PATH . e($product['image'])) ?>" alt="<?= e($product['name']) ?>">
      <h3><?= e($product['name']) ?></h3>
      <p>السعر: $<?= number_format((float)$product['price'], 2) ?></p>
      <p><span class="badge"><?= e($product['category_name']) ?></span></p>
      <a class="btn" href="<?= basePath('/public/product.php?id=' . (int)$product['id']) ?>">عرض المنتج</a>
    </article>
  <?php endforeach; ?>
</section>
<?php include __DIR__ . '/includes/footer.php'; ?>
