<?php
require_once __DIR__ . '/../core/functions.php';
$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$stmt = db()->prepare('SELECT * FROM products WHERE id = ? LIMIT 1');
$stmt->execute([$id]);
$product = $stmt->fetch();
if (!$product) {
    http_response_code(404);
    exit('المنتج غير موجود');
}
$codEnabled = getSetting('cod_enabled', '1') === '1';
$shamEnabled = getSetting('shamcash_enabled', '1') === '1';
$shamAcc = getSetting('shamcash_account_id');
$qr = getSetting('shamcash_qr');
$generatedCode = generateShamCode();
include __DIR__ . '/includes/header.php';
?>
<section class="card">
  <h2>إتمام الطلب: <?= e($product['name']) ?></h2>
  <p>السعر الثابت: $<?= number_format((float)$product['price'], 2) ?></p>
  <form method="post" action="<?= basePath('/public/place_order.php') ?>">
    <input type="hidden" name="<?= CSRF_KEY ?>" value="<?= e(csrfToken()) ?>">
    <input type="hidden" name="product_id" value="<?= (int)$product['id'] ?>">
    <label>الاسم الكامل</label><input class="input" name="customer_name" required>
    <label>رقم الهاتف</label><input class="input" name="customer_phone" required>
    <label>طريقة الدفع</label>
    <select name="payment_method" id="payment_method" required>
      <?php if ($codEnabled): ?><option value="cod">الدفع عند الاستلام</option><?php endif; ?>
      <?php if ($shamEnabled): ?><option value="shamcash">ShamCash</option><?php endif; ?>
    </select>
    <div id="shamcash-box" style="display:none;margin-top:10px">
      <p>رمز الدفع الفريد: <strong><?= e($generatedCode) ?></strong></p>
      <p>حساب ShamCash: <?= e($shamAcc) ?></p>
      <?php if ($qr): ?><img src="<?= basePath(PUBLIC_QR_PATH . e($qr)) ?>" style="max-width:220px" alt="QR"><?php endif; ?>
      <label>أدخل رمز ShamCash</label>
      <input class="input" name="shamcash_code" maxlength="30">
      <input type="hidden" name="generated_code" value="<?= e($generatedCode) ?>">
    </div>
    <button class="btn" type="submit">تأكيد الطلب</button>
  </form>
</section>
<script>
const payment = document.getElementById('payment_method');
const box = document.getElementById('shamcash-box');
function toggle(){ box.style.display = payment.value === 'shamcash' ? 'block' : 'none'; }
payment.addEventListener('change', toggle); toggle();
</script>
<?php include __DIR__ . '/includes/footer.php'; ?>
