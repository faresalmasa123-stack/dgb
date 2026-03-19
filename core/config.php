<?php

declare(strict_types=1);

const DB_HOST = 'sql113.infinityfree.com';
const DB_NAME = 'if0_41426156_syria';
const DB_USER = 'if0_41426156';
const DB_PASS = '6aiAnbEwbm';

const APP_NAME = 'متجر سوريا';
const BASE_URL = '';
const ADMIN_PATH = '/gqc112cgtrfv';

const SESSION_NAME = 'syria_shop_session';
const CSRF_KEY = 'csrf_token';

const UPLOAD_PRODUCTS_DIR = __DIR__ . '/../storage/uploads/products/';
const UPLOAD_QR_DIR = __DIR__ . '/../storage/uploads/qrcodes/';
const PUBLIC_PRODUCTS_PATH = '/storage/uploads/products/';
const PUBLIC_QR_PATH = '/storage/uploads/qrcodes/';

ini_set('session.cookie_httponly', '1');
ini_set('session.use_strict_mode', '1');
ini_set('session.cookie_samesite', 'Lax');
if (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') {
    ini_set('session.cookie_secure', '1');
}

session_name(SESSION_NAME);
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
