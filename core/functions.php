<?php

declare(strict_types=1);

require_once __DIR__ . '/db.php';

function e(string $value): string
{
    return htmlspecialchars($value, ENT_QUOTES, 'UTF-8');
}

function getSetting(string $key, string $default = ''): string
{
    $stmt = db()->prepare('SELECT setting_value FROM settings WHERE setting_key = ?');
    $stmt->execute([$key]);
    $val = $stmt->fetchColumn();
    return $val === false ? $default : (string)$val;
}

function setSetting(string $key, string $value): void
{
    $stmt = db()->prepare('UPDATE settings SET setting_value = ? WHERE setting_key = ?');
    $stmt->execute([$value, $key]);
}

function csrfToken(): string
{
    if (empty($_SESSION[CSRF_KEY])) {
        $_SESSION[CSRF_KEY] = bin2hex(random_bytes(32));
    }
    return $_SESSION[CSRF_KEY];
}

function verifyCsrf(): void
{
    $token = $_POST[CSRF_KEY] ?? '';
    if (!is_string($token) || empty($_SESSION[CSRF_KEY]) || !hash_equals($_SESSION[CSRF_KEY], $token)) {
        http_response_code(403);
        exit('طلب غير صالح');
    }
}

function sanitizeText(?string $value): string
{
    return trim(strip_tags((string)$value));
}

function generateShamCode(int $length = 15): string
{
    $chars = 'ABCDEFGHIJKLMNOPQRSTUVWXYZabcdefghijklmnopqrstuvwxyz0123456789!@#$%^&*';
    $max = strlen($chars) - 1;
    $result = '';
    for ($i = 0; $i < $length; $i++) {
        $result .= $chars[random_int(0, $max)];
    }
    return $result;
}

function uploadImage(array $file, string $targetDir): string
{
    if (($file['error'] ?? UPLOAD_ERR_NO_FILE) !== UPLOAD_ERR_OK) {
        throw new RuntimeException('فشل رفع الصورة.');
    }

    $finfo = new finfo(FILEINFO_MIME_TYPE);
    $mime = $finfo->file($file['tmp_name']);
    $allowed = [
        'image/jpeg' => 'jpg',
        'image/png' => 'png',
        'image/webp' => 'webp',
        'image/gif' => 'gif',
    ];

    if (!isset($allowed[$mime])) {
        throw new RuntimeException('يسمح فقط بملفات الصور.');
    }

    if (($file['size'] ?? 0) > 5 * 1024 * 1024) {
        throw new RuntimeException('حجم الصورة كبير جداً.');
    }

    if (!is_dir($targetDir)) {
        mkdir($targetDir, 0755, true);
    }

    $fileName = bin2hex(random_bytes(16)) . '.' . $allowed[$mime];
    $dest = rtrim($targetDir, '/') . '/' . $fileName;
    if (!move_uploaded_file($file['tmp_name'], $dest)) {
        throw new RuntimeException('تعذر حفظ الصورة.');
    }

    return $fileName;
}

function telegramNotify(string $message): void
{
    $token = getSetting('telegram_bot_token');
    $chatId = getSetting('telegram_chat_id');
    if ($token === '' || $chatId === '') {
        return;
    }

    $url = "https://api.telegram.org/bot{$token}/sendMessage";
    $payload = http_build_query([
        'chat_id' => $chatId,
        'text' => $message,
        'parse_mode' => 'HTML',
    ]);

    $opts = [
        'http' => [
            'method' => 'POST',
            'header' => "Content-type: application/x-www-form-urlencoded\r\n",
            'content' => $payload,
            'timeout' => 10,
        ],
    ];

    @file_get_contents($url, false, stream_context_create($opts));
}

function basePath(string $path): string
{
    return BASE_URL . $path;
}
