<?php include __DIR__ . '/includes/header.php';
if ($_SERVER['REQUEST_METHOD']==='POST') { verifyCsrf();
  $action = $_POST['action'] ?? '';
  if ($action==='add') { $name = sanitizeText($_POST['name'] ?? ''); if($name!==''){ $st=db()->prepare('INSERT INTO categories (name) VALUES (?)'); $st->execute([$name]); } }
  if ($action==='edit') { $id=(int)($_POST['id']??0); $name=sanitizeText($_POST['name']??''); if($id>0&&$name!==''){ $st=db()->prepare('UPDATE categories SET name=? WHERE id=?'); $st->execute([$name,$id]); } }
  if ($action==='delete') { $id=(int)($_POST['id']??0); if($id>0){ $st=db()->prepare('DELETE FROM categories WHERE id=?'); $st->execute([$id]); } }
  header('Location: '.basePath(ADMIN_PATH.'/categories.php')); exit;
}
$cats=db()->query('SELECT * FROM categories ORDER BY id DESC')->fetchAll(); ?>
<section class="card"><h2>إدارة التصنيفات</h2><form method="post"><input type="hidden" name="<?=CSRF_KEY?>" value="<?=e(csrfToken())?>"><input type="hidden" name="action" value="add"><input class="input" name="name" placeholder="اسم التصنيف" required><button class="btn">إضافة</button></form></section>
<section class="card"><table class="table"><tr><th>#</th><th>الاسم</th><th>تعديل</th><th>حذف</th></tr><?php foreach($cats as $cat):?><tr><td><?= (int)$cat['id'] ?></td><td><?= e($cat['name']) ?></td><td><form method="post"><input type="hidden" name="<?=CSRF_KEY?>" value="<?=e(csrfToken())?>"><input type="hidden" name="action" value="edit"><input type="hidden" name="id" value="<?= (int)$cat['id'] ?>"><input class="input" name="name" value="<?= e($cat['name']) ?>"><button class="btn">حفظ</button></form></td><td><form method="post" onsubmit="return confirm('تأكيد الحذف؟')"><input type="hidden" name="<?=CSRF_KEY?>" value="<?=e(csrfToken())?>"><input type="hidden" name="action" value="delete"><input type="hidden" name="id" value="<?= (int)$cat['id'] ?>"><button class="btn" type="submit">حذف</button></form></td></tr><?php endforeach;?></table></section>
<?php include __DIR__ . '/includes/footer.php'; ?>
