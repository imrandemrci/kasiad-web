<?php
declare(strict_types=1);

require_once dirname(__DIR__, 2) . '/includes/helpers.php';
require_admin();

$pdo = db();
$pendingApps = (int)$pdo->query("SELECT COUNT(*) FROM membership_applications WHERE status = 'pending'")->fetchColumn();
$unreadMsgs = (int)$pdo->query('SELECT COUNT(*) FROM contact_messages WHERE is_read = 0')->fetchColumn();

function admin_header(string $title, string $activeMenu = 'dashboard'): void
{
    global $pendingApps, $unreadMsgs;

    // Eski activeMenu anahtarlarını yeni menü yapısıyla uyumlu eşle
    $menuMap = [
        'dashboard' => 'dashboard',
        'sayfalar' => 'sayfalar',
        'slider' => 'slider',
        'uyeler' => 'uyeler',
        'yonetim' => 'uyeler',
        'haberler' => 'haberler',
        'manset' => 'manset',
        'menu' => 'menu',
        'odemeler' => 'odemeler',
        'pos' => 'odemeler',
        'mesajlar' => 'ayarlar',
        'ayarlar' => 'ayarlar',
    ];
    $currentKey = $menuMap[$activeMenu] ?? $activeMenu;

    $navItems = [
        ['key' => 'dashboard', 'num' => '01', 'title' => 'Başlangıç', 'sub' => 'Hızlı işlemler', 'url' => 'admin/index.php', 'badge' => 0],
        ['key' => 'sayfalar', 'num' => '02', 'title' => 'Sayfa yazıları', 'sub' => 'Metinleri değiştir', 'url' => 'admin/sayfalar.php', 'badge' => 0],
        ['key' => 'slider', 'num' => '03', 'title' => 'Ana sayfa', 'sub' => 'Görseller ve butonlar', 'url' => 'admin/anasayfa-slider.php', 'badge' => 0],
        ['key' => 'uyeler', 'num' => '04', 'title' => 'Üyeler', 'sub' => 'Firmalar ve kurullar', 'url' => 'admin/uyeler.php', 'badge' => $pendingApps],
        ['key' => 'haberler', 'num' => '05', 'title' => 'Haberler', 'sub' => 'Haber ekle ve düzenle', 'url' => 'admin/haberler.php', 'badge' => 0],
        ['key' => 'manset', 'num' => '06', 'title' => 'Manşet', 'sub' => 'Basında KASİAD', 'url' => 'admin/manset.php', 'badge' => 0],
        ['key' => 'menu', 'num' => '07', 'title' => 'Menü ayarları', 'sub' => 'Gelişmiş', 'url' => 'admin/menu-ayarlari.php', 'badge' => 0],
        ['key' => 'odemeler', 'num' => '08', 'title' => 'Aidat ve ödeme', 'sub' => 'Tutar, POS ve tahsilatlar', 'url' => 'admin/odemeler.php', 'badge' => 0],
        ['key' => 'ayarlar', 'num' => '09', 'title' => 'Mesaj & Ayarlar', 'sub' => 'İletişim ve site bilgileri', 'url' => 'admin/ayarlar.php', 'badge' => $unreadMsgs],
    ];
    ?>
    <!DOCTYPE html>
    <html lang="tr">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title><?= e($title) ?> | KASİAD Yönetim Paneli</title>
        <link rel="icon" href="<?= e(url('assets/images/favicon.png')) ?>">
        <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
        <style>
            :root {
                --red: #b53229;
                --red-dark: #94261e;
                --gold: #c99b49;
                --gold-soft: #f5ede0;
                --dark-card: #242321;
                --navy: #1d1f24;
                --bg: #f6f5f1;
                --border: #e5e3dc;
                --text: #222428;
                --muted: #6c6f75;
            }
            * { box-sizing: border-box; }
            body {
                margin: 0;
                font-family: 'Poppins', -apple-system, BlinkMacSystemFont, sans-serif;
                font-size: 14px;
                background: var(--bg);
                color: var(--text);
                display: flex;
                min-height: 100vh;
            }
            a { text-decoration: none; color: inherit; }

            /* Sol Yönetim Menüsü (Numaralı Görev Odaklı Stil) */
            .admin-sidebar {
                width: 268px;
                background: #ffffff;
                border-right: 1px solid var(--border);
                flex-shrink: 0;
                display: flex;
                flex-direction: column;
            }
            .admin-brand {
                padding: 22px 20px 16px;
                border-bottom: 1px solid var(--border);
                display: flex;
                align-items: center;
                justify-content: space-between;
                gap: 10px;
            }
            .admin-brand-eyebrow {
                font-size: 10.5px;
                font-weight: 700;
                letter-spacing: 0.9px;
                text-transform: uppercase;
                color: #7d6738;
                margin-bottom: 2px;
            }
            .admin-brand-heading {
                font-size: 14.5px;
                font-weight: 700;
                color: var(--navy);
            }
            .admin-nav {
                list-style: none;
                margin: 0;
                padding: 14px 12px;
                flex: 1;
            }
            .admin-nav li { margin-bottom: 6px; }
            .admin-nav-link {
                display: flex;
                align-items: center;
                gap: 12px;
                padding: 10px 12px;
                border-radius: 10px;
                transition: background-color 0.15s ease;
            }
            .admin-nav-link:hover {
                background: #f3f2ed;
            }
            .admin-nav-link.active {
                background: var(--dark-card);
                color: #ffffff;
            }
            .nav-num {
                width: 30px;
                height: 30px;
                border-radius: 8px;
                background: #efeee9;
                color: #4a4b4f;
                font-size: 11.5px;
                font-weight: 700;
                display: inline-flex;
                align-items: center;
                justify-content: center;
                flex-shrink: 0;
            }
            .admin-nav-link.active .nav-num {
                background: var(--gold);
                color: #1f1c16;
            }
            .nav-copy {
                flex: 1;
                min-width: 0;
                line-height: 1.25;
            }
            .nav-copy strong {
                display: block;
                font-size: 13.5px;
                font-weight: 600;
            }
            .nav-copy small {
                display: block;
                font-size: 11.5px;
                color: var(--muted);
                margin-top: 2px;
            }
            .admin-nav-link.active .nav-copy small {
                color: rgba(255, 255, 255, 0.72);
            }
            .badge-pill {
                background: var(--red);
                color: #fff;
                font-size: 11px;
                font-weight: 700;
                padding: 2px 7px;
                border-radius: 999px;
            }
            .admin-sidebar-footer {
                padding: 14px 16px;
                border-top: 1px solid var(--border);
                display: flex;
                flex-direction: column;
                gap: 10px;
            }
            .session-safe-box {
                background: #f2f7f3;
                border: 1px solid #d5e6d9;
                border-radius: 9px;
                padding: 10px 12px;
                font-size: 11.5px;
                color: #215732;
                line-height: 1.35;
            }
            .session-safe-box strong {
                display: block;
                font-size: 12px;
            }

            /* Ana İçerik Alanı */
            .admin-main {
                flex: 1;
                display: flex;
                flex-direction: column;
                min-width: 0;
            }
            .admin-topbar {
                background: #ffffff;
                border-bottom: 1px solid var(--border);
                padding: 14px 30px;
                display: flex;
                align-items: center;
                justify-content: space-between;
                gap: 16px;
                flex-wrap: wrap;
            }
            .admin-content {
                padding: 28px 30px 40px;
                max-width: 1240px;
                width: 100%;
            }
            .card {
                background: #ffffff;
                border: 1px solid var(--border);
                border-radius: 14px;
                padding: 22px 24px;
                margin-bottom: 20px;
                overflow-x: auto;
            }

            /* Görev Odaklı Başlangıç Kartları (01..06) */
            .task-cards-grid {
                display: grid;
                grid-template-columns: repeat(2, 1fr);
                gap: 18px;
                margin-bottom: 22px;
            }
            .task-card {
                background: #ffffff;
                border: 1px solid var(--border);
                border-radius: 14px;
                padding: 24px 26px;
                display: flex;
                flex-direction: column;
                justify-content: space-between;
                gap: 18px;
                transition: border-color 0.18s ease, box-shadow 0.18s ease;
            }
            .task-card:hover {
                border-color: #c8c4b8;
                box-shadow: 0 6px 20px rgba(30, 30, 28, 0.05);
            }
            .task-card.featured {
                background: var(--dark-card);
                border-color: var(--dark-card);
                color: #ffffff;
            }
            .task-head {
                display: flex;
                align-items: flex-start;
                gap: 14px;
            }
            .task-num {
                width: 36px;
                height: 36px;
                border-radius: 9px;
                background: #f1f0eb;
                color: #5b5c60;
                font-size: 12.5px;
                font-weight: 700;
                display: inline-flex;
                align-items: center;
                justify-content: center;
                flex-shrink: 0;
            }
            .task-card.featured .task-num {
                background: #9f7935;
                color: #fff;
            }
            .task-eyebrow {
                font-size: 11px;
                font-weight: 700;
                letter-spacing: 0.8px;
                text-transform: uppercase;
                color: #8a8880;
                margin-bottom: 4px;
            }
            .task-card.featured .task-eyebrow {
                color: #e0b363;
            }
            .task-title {
                margin: 0 0 6px;
                font-size: 20px;
                font-weight: 700;
                color: var(--navy);
                line-height: 1.25;
            }
            .task-card.featured .task-title {
                color: #ffffff;
            }
            .task-desc {
                margin: 0;
                font-size: 13px;
                color: var(--muted);
                line-height: 1.5;
            }
            .task-card.featured .task-desc {
                color: rgba(255, 255, 255, 0.76);
            }
            .task-action {
                font-size: 13px;
                font-weight: 700;
                color: var(--red);
                display: inline-flex;
                align-items: center;
                gap: 6px;
            }
            .task-card.featured .task-action {
                color: #ecc06f;
            }

            .secondary-tools-bar {
                background: #ffffff;
                border: 1px solid var(--border);
                border-radius: 14px;
                padding: 18px 24px;
                display: flex;
                align-items: center;
                justify-content: space-between;
                gap: 16px;
                flex-wrap: wrap;
                margin-bottom: 22px;
            }
            .pill-links {
                display: flex;
                align-items: center;
                gap: 8px;
                flex-wrap: wrap;
            }
            .pill-link {
                background: #f3f2ed;
                border: 1px solid var(--border);
                padding: 7px 14px;
                border-radius: 8px;
                font-size: 12.5px;
                font-weight: 600;
                color: var(--navy);
            }
            .pill-link:hover {
                background: #e9e7df;
            }

            .stats-row {
                display: grid;
                grid-template-columns: repeat(4, 1fr);
                gap: 16px;
                margin-bottom: 22px;
            }
            .stat-box {
                background: #fff;
                border: 1px solid var(--border);
                border-radius: 12px;
                padding: 18px 20px;
            }
            .stat-box .num { font-size: 24px; font-weight: 700; color: var(--navy); }
            .stat-box .lbl { font-size: 12.5px; color: var(--muted); margin-top: 3px; }

            .sub-tabs {
                display: flex;
                gap: 8px;
                flex-wrap: wrap;
                margin-bottom: 18px;
            }

            .btn {
                display: inline-flex;
                align-items: center;
                gap: 7px;
                padding: 9px 16px;
                border-radius: 8px;
                font-family: inherit;
                font-size: 13px;
                font-weight: 600;
                cursor: pointer;
                border: 1px solid transparent;
            }
            .btn-primary { background: var(--red); color: #fff; }
            .btn-primary:hover { background: var(--red-dark); }
            .btn-secondary { background: #fff; border-color: var(--border); color: var(--navy); }
            .btn-secondary:hover { background: #f5f4ef; }
            .btn-danger { background: #fef3f2; border-color: #fecdca; color: #b42318; }
            .btn-success { background: #ecfdf3; border-color: #abefc6; color: #067647; }
            .btn-sm { padding: 6px 11px; font-size: 12px; }

            .form-grid { display: grid; grid-template-columns: repeat(2, 1fr); gap: 16px; }
            .form-group { margin-bottom: 14px; }
            .form-group.full { grid-column: 1 / -1; }
            .form-label { display: block; font-size: 12.5px; font-weight: 600; margin-bottom: 5px; color: var(--navy); }
            .form-control {
                width: 100%;
                padding: 9px 12px;
                border: 1px solid #d4d2c9;
                border-radius: 8px;
                font-family: inherit;
                font-size: 13.5px;
                background: #fff;
            }
            .form-control:focus {
                outline: none;
                border-color: var(--red);
            }
            table { width: 100%; border-collapse: collapse; font-size: 13.5px; }
            th, td { padding: 11px 12px; text-align: left; border-bottom: 1px solid var(--border); }
            th { background: #faf9f6; font-weight: 600; color: var(--navy); }
            .alert { padding: 12px 16px; border-radius: 9px; margin-bottom: 18px; font-weight: 500; }
            .alert-success { background: #ecfdf3; border: 1px solid #abefc6; color: #067647; }
            .alert-danger { background: #fef3f2; border: 1px solid #fecdca; color: #b42318; }
            .status-paid { background: #ecfdf3; color: #067647; padding: 3px 9px; border-radius: 999px; font-size: 12px; font-weight: 600; }
            .status-pending { background: #fffaeb; color: #b54708; padding: 3px 9px; border-radius: 999px; font-size: 12px; font-weight: 600; }
            .status-failed { background: #fef3f2; color: #b42318; padding: 3px 9px; border-radius: 999px; font-size: 12px; font-weight: 600; }

            .admin-menu-toggle {
                display: none;
                background: var(--dark-card);
                color: #fff;
                border: none;
                border-radius: 8px;
                padding: 7px 12px;
                font-family: inherit;
                font-size: 13px;
                font-weight: 600;
                cursor: pointer;
                align-items: center;
                gap: 7px;
            }

            @media (max-width: 960px) {
                body { flex-direction: column; }
                .admin-sidebar { width: 100%; border-right: none; border-bottom: 1px solid var(--border); }
                .admin-sidebar .admin-nav,
                .admin-sidebar .admin-sidebar-footer {
                    display: none;
                }
                .admin-sidebar.open .admin-nav {
                    display: block;
                }
                .admin-sidebar.open .admin-sidebar-footer {
                    display: flex;
                }
                .admin-menu-toggle {
                    display: inline-flex;
                }
                .admin-topbar { padding: 12px 16px; }
                .admin-content { padding: 16px; }
                .card { padding: 16px; }
                .task-cards-grid, .stats-row, .form-grid { grid-template-columns: 1fr; }
            }
        </style>
    </head>
    <body>
    <aside class="admin-sidebar" id="adminSidebar">
        <div class="admin-brand">
            <div>
                <div class="admin-brand-eyebrow">YÖNETİM MENÜSÜ</div>
                <div class="admin-brand-heading">İçeriğinizi kolayca yönetin</div>
            </div>
            <button type="button" class="admin-menu-toggle" id="adminMenuToggle" aria-expanded="false" aria-label="Yönetim Menüsünü Aç">
                <i class="fa-solid fa-bars"></i> Menü
            </button>
        </div>

        <ul class="admin-nav">
            <?php foreach ($navItems as $item): ?>
                <li>
                    <a href="<?= e(url($item['url'])) ?>" class="admin-nav-link <?= $currentKey === $item['key'] ? 'active' : '' ?>">
                        <span class="nav-num"><?= e($item['num']) ?></span>
                        <span class="nav-copy">
                            <strong><?= e($item['title']) ?></strong>
                            <small><?= e($item['sub']) ?></small>
                        </span>
                        <?php if ($item['badge'] > 0): ?>
                            <span class="badge-pill"><?= (int)$item['badge'] ?></span>
                        <?php endif; ?>
                    </a>
                </li>
            <?php endforeach; ?>
        </ul>

        <div class="admin-sidebar-footer">
            <div class="session-safe-box">
                <strong>Güvenli oturum</strong>
                CSRF korumalı yönetici oturumu etkin
            </div>
            <div style="display:flex; justify-content:space-between; font-size:12.5px; font-weight:600; padding:0 4px;">
                <a href="<?= e(url('index.php')) ?>" target="_blank" style="color:var(--navy);">
                    <i class="fa-solid fa-arrow-up-right-from-square"></i> Siteyi Gör
                </a>
                <a href="<?= e(url('admin/logout.php')) ?>" style="color:var(--red);">
                    <i class="fa-solid fa-power-off"></i> Çıkış
                </a>
            </div>
        </div>
    </aside>

    <div class="admin-main">
        <header class="admin-topbar">
            <div>
                <h1 style="margin:0; font-size:18px; color:var(--navy);"><?= e($title) ?></h1>
            </div>
            <div style="display:flex; align-items:center; gap:14px; font-size:13px; color:var(--muted);">
                <span><i class="fa-regular fa-user"></i> <?= e($_SESSION['admin_name'] ?? 'Yönetici') ?></span>
            </div>
        </header>
        <main class="admin-content">
    <?php
}

function admin_footer(): void
{
    ?>
        </main>
    </div>
    <script>
    document.addEventListener('DOMContentLoaded', function () {
        var btn = document.getElementById('adminMenuToggle');
        var sidebar = document.getElementById('adminSidebar');
        if (btn && sidebar) {
            btn.addEventListener('click', function () {
                var isOpen = sidebar.classList.toggle('open');
                btn.setAttribute('aria-expanded', isOpen ? 'true' : 'false');
                btn.setAttribute('aria-label', isOpen ? 'Yönetim Menüsünü Kapat' : 'Yönetim Menüsünü Aç');
                var icon = btn.querySelector('i');
                if (icon) icon.className = isOpen ? 'fa-solid fa-xmark' : 'fa-solid fa-bars';
            });
        }
    });
    </script>
    </body>
    </html>
    <?php
}
