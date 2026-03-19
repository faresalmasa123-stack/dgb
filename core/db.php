<?php

declare(strict_types=1);

require_once __DIR__ . '/config.php';

function db(): PDO
{
    static $pdo = null;
    if ($pdo instanceof PDO) {
        return $pdo;
    }

    $dsn = 'mysql:host=' . DB_HOST . ';dbname=' . DB_NAME . ';charset=utf8mb4';
    $options = [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::ATTR_EMULATE_PREPARES => false,
    ];

    $pdo = new PDO($dsn, DB_USER, DB_PASS, $options);
    initializeSchema($pdo);
    return $pdo;
}

function initializeSchema(PDO $pdo): void
{
    static $initialized = false;
    if ($initialized) {
        return;
    }

    $schema = file_get_contents(__DIR__ . '/../sql/schema.sql');
    if ($schema !== false) {
        $pdo->exec($schema);
    }

    $count = (int)$pdo->query('SELECT COUNT(*) FROM categories')->fetchColumn();
    if ($count === 0) {
        $stmt = $pdo->prepare('INSERT INTO categories (name) VALUES (?), (?), (?), (?)');
        $stmt->execute(['عطور', 'ملابس', 'إكسسوارات', 'إلكترونيات']);
    }

    $adminCount = (int)$pdo->query('SELECT COUNT(*) FROM admins')->fetchColumn();
    if ($adminCount === 0) {
        $stmt = $pdo->prepare('INSERT INTO admins (username, password_hash) VALUES (?, ?)');
        $stmt->execute(['admin', password_hash('Admin@12345', PASSWORD_DEFAULT)]);
    }

    seedSetting($pdo, 'about_content', 'مرحباً بكم في متجر سوريا.');
    seedSetting($pdo, 'privacy_content', 'سياسة الخصوصية الخاصة بالمتجر.');
    seedSetting($pdo, 'instagram_link', '');
    seedSetting($pdo, 'telegram_link', '');
    seedSetting($pdo, 'whatsapp_link', '');
    seedSetting($pdo, 'tiktok_link', '');
    seedSetting($pdo, 'custom_link', '');
    seedSetting($pdo, 'shamcash_account_id', '');
    seedSetting($pdo, 'telegram_bot_token', '');
    seedSetting($pdo, 'telegram_chat_id', '');
    seedSetting($pdo, 'cod_enabled', '1');
    seedSetting($pdo, 'shamcash_enabled', '1');

    $initialized = true;
}

function seedSetting(PDO $pdo, string $key, string $value): void
{
    $stmt = $pdo->prepare('SELECT COUNT(*) FROM settings WHERE setting_key = ?');
    $stmt->execute([$key]);
    if ((int)$stmt->fetchColumn() === 0) {
        $insert = $pdo->prepare('INSERT INTO settings (setting_key, setting_value) VALUES (?, ?)');
        $insert->execute([$key, $value]);
    }
}
