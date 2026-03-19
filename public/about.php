<?php require_once __DIR__ . '/../core/functions.php'; include __DIR__ . '/includes/header.php'; ?>
<section class="card"><h2>من نحن</h2><p><?= nl2br(e(getSetting('about_content'))) ?></p></section>
<?php include __DIR__ . '/includes/footer.php'; ?>
