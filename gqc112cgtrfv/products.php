<?php include __DIR__ . '/includes/header.php';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verifyCsrf();
    $action = $_POST['action'] ?? '';

    if ($action === 'add') {
        $name = sanitizeText($_POST['name'] ?? '');
        $price = (float)($_POST['price'] ?? 0);
        $desc = sanitizeText($_POST['description'] ?? '');
        $stock = (int)($_POST['stock_qty'] ?? 0);
        $cat = (int)($_POST['category_id'] ?? 0);
        if ($name !== '' && $cat > 0 && $price > 0) {
            try {
                $img = uploadImage($_FILES['image'], UPLOAD_PRODUCTS_DIR);
                $st = db()->prepare('INSERT INTO products (name,image,price,description,stock_qty,category_id) VALUES (?,?,?,?,?,?)');
                $st->execute([$name, $img, $price, $desc, $stock, $cat]);
            } catch (Throwable $e) {}
        }
    }

    if ($action === 'edit') {
        $id = (int)($_POST['id'] ?? 0);
        $name = sanitizeText($_POST['name'] ?? '');
        $price = (float)($_POST['price'] ?? 0);
        $desc = sanitizeText($_POST['description'] ?? '');
        $stock = (int)($_POST['stock_qty'] ?? 0);
        $cat = (int)($_POST['category_id'] ?? 0);
        if ($id > 0 && $name !== '' && $cat > 0 && $price > 0) {
            $image = $_POST['existing_image'] ?? '';
            if (isset($_FILES['image']) && ($_FILES['image']['error'] ?? UPLOAD_ERR_NO_FILE) === UPLOAD_ERR_OK) {
                try { $image = uploadImage($_FILES['image'], UPLOAD_PRODUCTS_DIR); } catch (Throwable $e) {}
            }
            $st = db()->prepare('UPDATE products SET name=?, image=?, price=?, description=?, stock_qty=?, category_id=? WHERE id=?');
            $st->execute([$name, $image, $price, $desc, $stock, $cat, $id]);
        }
    }

    if ($action === 'delete') {
        $id = (int)($_POST['id'] ?? 0);
        if ($id > 0) {
            $st = db()->prepare('DELETE FROM products WHERE id=?');
            $st->execute([$id]);
        }
    }

    header('Location: ' . basePath(ADMIN_PATH . '/products.php'));
    exit;
}

$products = db()->query('SELECT p.*, c.name category_name FROM products p JOIN categories c ON c.id=p.category_id ORDER BY p.id DESC')->fetchAll();
$cats = db()->query('SELECT id,name FROM categories ORDER BY id DESC')->fetchAll();
?>
<section class="card"><h2>إضافة منتج</h2>
<form method="post" enctype="multipart/form-data">
  <input type="hidden" name="<?= CSRF_KEY ?>" value="<?= e(csrfToken()) ?>">
  <input type="hidden" name="action" value="add">
  <label>الاسم</label><input class="input" name="name" required>
  <label>السعر USD</label><input class="input" step="0.01" type="number" name="price" required>
  <label>الوصف</label><textarea class="input" name="description" required></textarea>
  <label>الكمية</label><input class="input" type="number" name="stock_qty" required>
  <label>التصنيف</label><select name="category_id"><?php foreach($cats as $c):?><option value="<?= (int)$c['id'] ?>"><?= e($c['name']) ?></option><?php endforeach;?></select>
  <label>الصورة</label><input class="input" type="file" name="image" accept="image/*" required>
  <button class="btn">حفظ المنتج</button>
</form></section>

<section class="card"><h2>تعديل/حذف المنتجات</h2>
<?php foreach($products as $p): ?>
<form method="post" enctype="multipart/form-data" class="card" style="margin-bottom:12px">
  <input type="hidden" name="<?= CSRF_KEY ?>" value="<?= e(csrfToken()) ?>">
  <input type="hidden" name="action" value="edit">
  <input type="hidden" name="id" value="<?= (int)$p['id'] ?>">
  <input type="hidden" name="existing_image" value="<?= e($p['image']) ?>">
  <img src="<?= basePath(PUBLIC_PRODUCTS_PATH . e($p['image'])) ?>" style="width:70px;height:70px;object-fit:cover">
  <label>الاسم</label><input class="input" name="name" value="<?= e($p['name']) ?>">
  <label>السعر</label><input class="input" type="number" step="0.01" name="price" value="<?= e((string)$p['price']) ?>">
  <label>الوصف</label><textarea class="input" name="description"><?= e($p['description']) ?></textarea>
  <label>الكمية</label><input class="input" type="number" name="stock_qty" value="<?= (int)$p['stock_qty'] ?>">
  <label>التصنيف</label><select name="category_id"><?php foreach($cats as $c):?><option value="<?= (int)$c['id'] ?>" <?= (int)$p['category_id']===(int)$c['id']?'selected':'' ?>><?= e($c['name']) ?></option><?php endforeach;?></select>
  <label>تغيير الصورة (اختياري)</label><input class="input" type="file" name="image" accept="image/*">
  <button class="btn" type="submit">تحديث</button>
</form>
<form method="post" onsubmit="return confirm('حذف المنتج؟')">
  <input type="hidden" name="<?= CSRF_KEY ?>" value="<?= e(csrfToken()) ?>">
  <input type="hidden" name="action" value="delete">
  <input type="hidden" name="id" value="<?= (int)$p['id'] ?>">
  <button class="btn">حذف المنتج</button>
</form>
<?php endforeach; ?>
</section>
<?php include __DIR__ . '/includes/footer.php'; ?>
