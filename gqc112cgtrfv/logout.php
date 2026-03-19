<?php require_once __DIR__ . '/../core/auth.php'; adminLogout(); header('Location: ' . basePath(ADMIN_PATH . '/login.php')); ?>
