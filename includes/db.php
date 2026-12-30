<?php
/**
 * Veritabanı Bağlantısı ve Otomatik Tablo Kurulumu (SQLite & MySQL PDO Uyumlu)
 */

declare(strict_types=1);

require_once dirname(__DIR__) . '/config.php';

function db(): PDO
{
    static $pdo = null;
    if ($pdo !== null) {
        return $pdo;
    }

    if (DB_DRIVER === 'mysql') {
        $dsn = sprintf('mysql:host=%s;port=%s;dbname=%s;charset=utf8mb4', DB_HOST, DB_PORT, DB_NAME);
        $pdo = new PDO($dsn, DB_USER, DB_PASS, [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES => false,
        ]);
    } else {
        $storageDir = dirname(DB_SQLITE_PATH);
        if (!is_dir($storageDir)) {
            mkdir($storageDir, 0755, true);
        }
        $pdo = new PDO('sqlite:' . DB_SQLITE_PATH, null, null, [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        ]);
        $pdo->exec('PRAGMA journal_mode = WAL;');
        $pdo->exec('PRAGMA foreign_keys = ON;');
    }

    ensure_schema_and_seed($pdo);
    ensure_v2_schema_and_data($pdo);
    return $pdo;
}

function ensure_schema_and_seed(PDO $pdo): void
{
    static $checked = false;
    if ($checked) {
        return;
    }
    $checked = true;

    try {
        $stmt = $pdo->query("SELECT setting_value FROM settings WHERE setting_key = 'site_installed'");
        if ($stmt && $stmt->fetchColumn() === '1') {
            return;
        }
    } catch (Throwable) {
        // Tablolar henüz oluşturulmamış, kuruluma geç.
    }

    $isMysql = (DB_DRIVER === 'mysql');
    $autoInc = $isMysql ? 'INT AUTO_INCREMENT PRIMARY KEY' : 'INTEGER PRIMARY KEY AUTOINCREMENT';
    $engine = $isMysql ? ' ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci' : '';

    $queries = [
        "CREATE TABLE IF NOT EXISTS settings (
            id $autoInc,
            setting_key VARCHAR(120) NOT NULL UNIQUE,
            setting_value TEXT
        )$engine",

        "CREATE TABLE IF NOT EXISTS admins (
            id $autoInc,
            username VARCHAR(80) NOT NULL UNIQUE,
            full_name VARCHAR(150) NOT NULL,
            email VARCHAR(150),
            password_hash VARCHAR(255) NOT NULL,
            created_at DATETIME DEFAULT CURRENT_TIMESTAMP
        )$engine",

        "CREATE TABLE IF NOT EXISTS pages (
            id $autoInc,
            legacy_id INT DEFAULT NULL,
            slug VARCHAR(150) NOT NULL UNIQUE,
            section VARCHAR(80) NOT NULL DEFAULT 'kurumsal',
            title VARCHAR(255) NOT NULL,
            subtitle VARCHAR(255),
            content TEXT NOT NULL,
            sort_order INT DEFAULT 0,
            updated_at DATETIME DEFAULT CURRENT_TIMESTAMP
        )$engine",

        "CREATE TABLE IF NOT EXISTS posts (
            id $autoInc,
            legacy_id INT DEFAULT NULL,
            category VARCHAR(60) NOT NULL DEFAULT 'haberler',
            title VARCHAR(255) NOT NULL,
            slug VARCHAR(200) NOT NULL UNIQUE,
            summary TEXT,
            content TEXT NOT NULL,
            image VARCHAR(255),
            event_date DATE DEFAULT NULL,
            is_slider INT DEFAULT 0,
            is_published INT DEFAULT 1,
            views INT DEFAULT 0,
            published_at DATETIME DEFAULT CURRENT_TIMESTAMP
        )$engine",

        "CREATE TABLE IF NOT EXISTS board_members (
            id $autoInc,
            group_slug VARCHAR(80) NOT NULL DEFAULT 'yonetim-kurulu',
            group_title VARCHAR(150) NOT NULL DEFAULT 'Yönetim Kurulu',
            full_name VARCHAR(160) NOT NULL,
            role_title VARCHAR(160) NOT NULL,
            company_name VARCHAR(200),
            bio TEXT,
            photo VARCHAR(255),
            sort_order INT DEFAULT 0
        )$engine",

        "CREATE TABLE IF NOT EXISTS members (
            id $autoInc,
            legacy_id INT DEFAULT NULL,
            company_name VARCHAR(255) NOT NULL,
            representative_name VARCHAR(160),
            sector VARCHAR(120) NOT NULL DEFAULT 'Sanayi & Ticaret',
            email VARCHAR(160),
            phone VARCHAR(60),
            website VARCHAR(200),
            address TEXT,
            logo VARCHAR(255),
            password_hash VARCHAR(255),
            annual_dues DECIMAL(12,2) DEFAULT 0.00,
            is_active INT DEFAULT 1,
            created_at DATETIME DEFAULT CURRENT_TIMESTAMP
        )$engine",

        "CREATE TABLE IF NOT EXISTS membership_applications (
            id $autoInc,
            company_name VARCHAR(255) NOT NULL,
            representative_name VARCHAR(160) NOT NULL,
            title_role VARCHAR(120),
            sector VARCHAR(120) NOT NULL,
            tax_office VARCHAR(120),
            tax_number VARCHAR(60),
            employee_count VARCHAR(50),
            email VARCHAR(160) NOT NULL,
            phone VARCHAR(60) NOT NULL,
            website VARCHAR(200),
            address TEXT,
            reference_members VARCHAR(255),
            notes TEXT,
            status VARCHAR(30) DEFAULT 'pending',
            created_at DATETIME DEFAULT CURRENT_TIMESTAMP
        )$engine",

        "CREATE TABLE IF NOT EXISTS payments (
            id $autoInc,
            order_id VARCHAR(80) NOT NULL UNIQUE,
            member_id INT DEFAULT NULL,
            company_name VARCHAR(255) NOT NULL,
            payer_name VARCHAR(160),
            email VARCHAR(160),
            phone VARCHAR(60),
            payment_type VARCHAR(80) NOT NULL DEFAULT 'Üyelik Aidatı',
            period_note VARCHAR(200),
            amount DECIMAL(12,2) NOT NULL,
            currency_code VARCHAR(10) DEFAULT '949',
            ptkn VARCHAR(160),
            bank_mode VARCHAR(40) DEFAULT 'demo',
            status VARCHAR(30) DEFAULT 'pending',
            bank_result_code VARCHAR(60),
            bank_result_message TEXT,
            bank_auth_code VARCHAR(60),
            ip_address VARCHAR(60),
            created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
            paid_at DATETIME DEFAULT NULL
        )$engine",

        "CREATE TABLE IF NOT EXISTS contact_messages (
            id $autoInc,
            full_name VARCHAR(160) NOT NULL,
            email VARCHAR(160) NOT NULL,
            phone VARCHAR(60),
            subject VARCHAR(200),
            message TEXT NOT NULL,
            is_read INT DEFAULT 0,
            created_at DATETIME DEFAULT CURRENT_TIMESTAMP
        )$engine",
    ];

    foreach ($queries as $sql) {
        $pdo->exec($sql);
    }

    require_once __DIR__ . '/seed.php';
    seed_initial_data($pdo);
}

function ensure_v2_schema_and_data(PDO $pdo): void
{
    static $v2Checked = false;
    if ($v2Checked) {
        return;
    }
    $v2Checked = true;

    try {
        $stmt = $pdo->query("SELECT setting_value FROM settings WHERE setting_key = 'schema_version'");
        if ($stmt && (int)$stmt->fetchColumn() >= 2) {
            return;
        }
    } catch (Throwable) {
        return;
    }

    $isMysql = (DB_DRIVER === 'mysql');
    $autoInc = $isMysql ? 'INT AUTO_INCREMENT PRIMARY KEY' : 'INTEGER PRIMARY KEY AUTOINCREMENT';
    $engine = $isMysql ? ' ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci' : '';

    $pdo->exec(
        "CREATE TABLE IF NOT EXISTS hero_slides (
            id $autoInc,
            eyebrow VARCHAR(120) DEFAULT 'KAHRAMANMARAŞ · TÜRKİYE',
            title VARCHAR(255) NOT NULL,
            summary TEXT,
            image VARCHAR(255),
            btn1_label VARCHAR(80),
            btn1_url VARCHAR(255),
            btn2_label VARCHAR(80),
            btn2_url VARCHAR(255),
            sort_order INT DEFAULT 1,
            is_active INT DEFAULT 1
        )$engine"
    );

    $pdo->exec(
        "CREATE TABLE IF NOT EXISTS press_items (
            id $autoInc,
            source_name VARCHAR(120) NOT NULL,
            published_date VARCHAR(60),
            title VARCHAR(255) NOT NULL,
            summary TEXT,
            external_url VARCHAR(500) NOT NULL,
            image VARCHAR(255),
            sort_order INT DEFAULT 1,
            is_active INT DEFAULT 1,
            created_at DATETIME DEFAULT CURRENT_TIMESTAMP
        )$engine"
    );

    $pdo->exec(
        "CREATE TABLE IF NOT EXISTS menu_items (
            id $autoInc,
            menu_key VARCHAR(60) NOT NULL,
            label VARCHAR(100) NOT NULL,
            url VARCHAR(255) NOT NULL,
            sort_order INT DEFAULT 1,
            is_visible INT DEFAULT 1
        )$engine"
    );

    require_once __DIR__ . '/seed.php';
    seed_v2_upgrade($pdo);
}
