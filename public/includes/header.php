<?php
require_once __DIR__ . '/../../core/functions.php';
?>
<!doctype html>
<html lang="ar" dir="rtl">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title><?= e(APP_NAME) ?></title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Tajawal:wght@400;500;700&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="<?= basePath('/assets/css/style.css') ?>">
</head>
<body>
<div class="container">
  <nav class="nav">
    <strong><?= e(APP_NAME) ?></strong>
    <div class="menu">
      <a href="<?= basePath('/public/index.php') ?>">الرئيسية</a>
      <a href="<?= basePath('/public/about.php') ?>">من نحن</a>
      <a href="<?= basePath('/public/links.php') ?>">روابط البائع</a>
      <a href="<?= basePath('/public/privacy.php') ?>">الخصوصية</a>
      <a href="<?= basePath('/public/developer.php') ?>">المطور</a>
    </div>
  </nav>
