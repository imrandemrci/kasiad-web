<?php
/**
 * KASİAD - Kahramanmaraş Sanayici ve İşinsanları Derneği
 * Temel Yapılandırma Dosyası (cPanel MySQL & SQLite Uyumlu)
 */

declare(strict_types=1);

if (session_status() === PHP_SESSION_NONE) {
    session_start([
        'cookie_httponly' => true,
        'cookie_samesite' => 'Lax',
    ]);
}

date_default_timezone_set('Europe/Istanbul');

// -----------------------------------------------------------------------------
// VERİTABANI AYARLARI
// -----------------------------------------------------------------------------
// Varsayılan olarak 'sqlite' seçilidir; hiçbir veritabanı ayarı yapmadan cPanel'de
// veya yerel sunucuda anında çalışır (storage/kasiad.sqlite).
// cPanel'de MySQL kullanmak isterseniz DB_DRIVER değerini 'mysql' yapıp
// aşağıdaki MySQL bilgilerini doldurmanız yeterlidir (tablolar otomatik kurulur).
define('DB_DRIVER', getenv('KASIAD_DB_DRIVER') ?: 'sqlite'); // 'sqlite' veya 'mysql'

define('DB_HOST', getenv('KASIAD_DB_HOST') ?: 'localhost');
define('DB_PORT', getenv('KASIAD_DB_PORT') ?: '3306');
define('DB_NAME', getenv('KASIAD_DB_NAME') ?: 'kasiad_db');
define('DB_USER', getenv('KASIAD_DB_USER') ?: 'kasiad_user');
define('DB_PASS', getenv('KASIAD_DB_PASS') ?: '');
define('DB_SQLITE_PATH', __DIR__ . '/storage/kasiad.sqlite');

// -----------------------------------------------------------------------------
// SİTE TEMEL YOL VE URL AYARLARI
// -----------------------------------------------------------------------------
define('ROOT_PATH', __DIR__);
define('UPLOAD_PATH', __DIR__ . '/assets/uploads');

// Otomatik site URL tespiti (HTTPS ve alt klasör uyumlu)
$isHttps = (
    (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') ||
    (isset($_SERVER['SERVER_PORT']) && (int)$_SERVER['SERVER_PORT'] === 443) ||
    (!empty($_SERVER['HTTP_X_FORWARDED_PROTO']) && $_SERVER['HTTP_X_FORWARDED_PROTO'] === 'https')
);
$scheme = $isHttps ? 'https' : 'http';
$host = $_SERVER['HTTP_HOST'] ?? 'www.kasiad.org.tr';
$scriptDir = str_replace('\\', '/', dirname($_SERVER['SCRIPT_NAME'] ?? '/index.php'));
// Eğer /admin altındaysak üst dizini baz al
$basePath = preg_replace('#/admin$#', '', rtrim($scriptDir, '/'));
define('SITE_URL', rtrim($scheme . '://' . $host . $basePath, '/'));
