<?php include __DIR__ . '/includes/header.php'; $msg='';
if($_SERVER['REQUEST_METHOD']==='POST'){verifyCsrf();setSetting('about_content', sanitizeText($_POST['about_content']??''));setSetting('privacy_content', sanitizeText($_POST['privacy_content']??''));$msg='تم التحديث';}
?>
<section class="card"><h2>إدارة الصفحات</h2><?php if($msg):?><div class="alert success"><?= e($msg) ?></div><?php endif;?><form method="post"><input type="hidden" name="<?=CSRF_KEY?>" value="<?=e(csrfToken())?>"><label>من نحن</label><textarea class="input" name="about_content" rows="6"><?= e(getSetting('about_content')) ?></textarea><label>الخصوصية</label><textarea class="input" name="privacy_content" rows="6"><?= e(getSetting('privacy_content')) ?></textarea><button class="btn">حفظ</button></form></section>
<?php include __DIR__ . '/includes/footer.php'; ?>
