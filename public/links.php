<?php require_once __DIR__ . '/../core/functions.php'; include __DIR__ . '/includes/header.php'; ?>
<section class="card">
<h2>روابط البائع</h2>
<ul>
  <li><a href="<?= e(getSetting('instagram_link')) ?>" target="_blank">Instagram</a></li>
  <li><a href="<?= e(getSetting('telegram_link')) ?>" target="_blank">Telegram</a></li>
  <li><a href="<?= e(getSetting('whatsapp_link')) ?>" target="_blank">WhatsApp</a></li>
  <li><a href="<?= e(getSetting('tiktok_link')) ?>" target="_blank">TikTok</a></li>
  <li><a href="<?= e(getSetting('custom_link')) ?>" target="_blank">رابط مخصص</a></li>
</ul>
</section>
<?php include __DIR__ . '/includes/footer.php'; ?>
