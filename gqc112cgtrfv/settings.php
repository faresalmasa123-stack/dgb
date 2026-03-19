<?php include __DIR__ . '/includes/header.php';
$msg='';
if($_SERVER['REQUEST_METHOD']==='POST'){verifyCsrf();
setSetting('instagram_link', sanitizeText($_POST['instagram_link']??''));
setSetting('telegram_link', sanitizeText($_POST['telegram_link']??''));
setSetting('whatsapp_link', sanitizeText($_POST['whatsapp_link']??''));
setSetting('tiktok_link', sanitizeText($_POST['tiktok_link']??''));
setSetting('custom_link', sanitizeText($_POST['custom_link']??''));
setSetting('telegram_bot_token', sanitizeText($_POST['telegram_bot_token']??''));
setSetting('telegram_chat_id', sanitizeText($_POST['telegram_chat_id']??''));
setSetting('shamcash_account_id', sanitizeText($_POST['shamcash_account_id']??''));
setSetting('cod_enabled', isset($_POST['cod_enabled'])?'1':'0');
setSetting('shamcash_enabled', isset($_POST['shamcash_enabled'])?'1':'0');
if(isset($_FILES['shamcash_qr'])&&($_FILES['shamcash_qr']['error']??UPLOAD_ERR_NO_FILE)===UPLOAD_ERR_OK){
 try{$img=uploadImage($_FILES['shamcash_qr'],UPLOAD_QR_DIR);setSetting('shamcash_qr',$img);}catch(Throwable $e){}
}
$msg='تم حفظ الإعدادات';}
?>
<section class="card"><h2>إعدادات الدفع والروابط</h2><?php if($msg):?><div class="alert success"><?= e($msg) ?></div><?php endif;?><form method="post" enctype="multipart/form-data"><input type="hidden" name="<?=CSRF_KEY?>" value="<?=e(csrfToken())?>">
<label>Instagram</label><input class="input" name="instagram_link" value="<?=e(getSetting('instagram_link'))?>">
<label>Telegram</label><input class="input" name="telegram_link" value="<?=e(getSetting('telegram_link'))?>">
<label>WhatsApp</label><input class="input" name="whatsapp_link" value="<?=e(getSetting('whatsapp_link'))?>">
<label>TikTok</label><input class="input" name="tiktok_link" value="<?=e(getSetting('tiktok_link'))?>">
<label>رابط مخصص</label><input class="input" name="custom_link" value="<?=e(getSetting('custom_link'))?>">
<label>Bot Token</label><input class="input" name="telegram_bot_token" value="<?=e(getSetting('telegram_bot_token'))?>">
<label>Chat ID</label><input class="input" name="telegram_chat_id" value="<?=e(getSetting('telegram_chat_id'))?>">
<label>ShamCash Account ID</label><input class="input" name="shamcash_account_id" value="<?=e(getSetting('shamcash_account_id'))?>">
<label>QR ShamCash</label><input class="input" type="file" name="shamcash_qr" accept="image/*">
<label><input type="checkbox" name="cod_enabled" <?= getSetting('cod_enabled','1')==='1'?'checked':'' ?>> تفعيل الدفع عند الاستلام</label>
<label><input type="checkbox" name="shamcash_enabled" <?= getSetting('shamcash_enabled','1')==='1'?'checked':'' ?>> تفعيل ShamCash</label>
<button class="btn">حفظ</button></form></section>
<?php include __DIR__ . '/includes/footer.php'; ?>
