<?php
require_once __DIR__ . '/../core/functions.php';
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: ' . basePath('/public/index.php'));
    exit;
}
verifyCsrf();
$productId = (int)($_POST['product_id'] ?? 0);
$customerName = sanitizeText($_POST['customer_name'] ?? '');
$customerPhone = sanitizeText($_POST['customer_phone'] ?? '');
$paymentMethod = sanitizeText($_POST['payment_method'] ?? '');
$shamCode = sanitizeText($_POST['shamcash_code'] ?? '');
$generatedCode = sanitizeText($_POST['generated_code'] ?? '');

if ($customerName === '' || $customerPhone === '' || !in_array($paymentMethod, ['cod', 'shamcash'], true)) {
    exit('بيانات غير مكتملة');
}

$stmt = db()->prepare('SELECT * FROM products WHERE id = ? LIMIT 1');
$stmt->execute([$productId]);
$product = $stmt->fetch();
if (!$product || (int)$product['stock_qty'] < 1) {
    exit('المنتج غير متاح');
}

if ($paymentMethod === 'shamcash' && ($shamCode === '' || $generatedCode === '')) {
    exit('يرجى إدخال رمز ShamCash');
}

$db = db();
$db->beginTransaction();
try {
    $insert = $db->prepare('INSERT INTO orders (customer_name, customer_phone, payment_method, shamcash_code, generated_code, total_amount, status) VALUES (?, ?, ?, ?, ?, ?, ?)');
    $insert->execute([$customerName, $customerPhone, $paymentMethod, $shamCode, $generatedCode, (float)$product['price'], 'pending']);
    $orderId = (int)$db->lastInsertId();

    $item = $db->prepare('INSERT INTO order_items (order_id, product_id, product_name, unit_price, quantity) VALUES (?, ?, ?, ?, 1)');
    $item->execute([$orderId, (int)$product['id'], $product['name'], (float)$product['price']]);

    $update = $db->prepare('UPDATE products SET stock_qty = stock_qty - 1 WHERE id = ? AND stock_qty > 0');
    $update->execute([(int)$product['id']]);

    $db->commit();
} catch (Throwable $e) {
    if ($db->inTransaction()) $db->rollBack();
    exit('فشل إنشاء الطلب');
}

$msg = "<b>طلب جديد #{$orderId}</b>\nالعميل: {$customerName}\nالهاتف: {$customerPhone}\nالمنتج: {$product['name']}\nالسعر: {$product['price']}\nالدفع: {$paymentMethod}";
if ($paymentMethod === 'shamcash') {
    $msg .= "\nكود العميل: {$shamCode}\nالكود الفريد: {$generatedCode}";
}
telegramNotify($msg);

header('Location: ' . basePath('/public/thanks.php?order=' . $orderId));
