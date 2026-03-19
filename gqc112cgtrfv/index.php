<?php include __DIR__ . '/includes/header.php';
$p=(int)db()->query('SELECT COUNT(*) FROM products')->fetchColumn();
$c=(int)db()->query('SELECT COUNT(*) FROM categories')->fetchColumn();
$o=(int)db()->query('SELECT COUNT(*) FROM orders')->fetchColumn();
?>
<section class="grid"><div class="card"><h3>المنتجات</h3><p><?= $p ?></p></div><div class="card"><h3>التصنيفات</h3><p><?= $c ?></p></div><div class="card"><h3>الطلبات</h3><p><?= $o ?></p></div></section>
<?php include __DIR__ . '/includes/footer.php'; ?>
