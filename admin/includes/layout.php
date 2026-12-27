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
                --red: #D83434;
                --red-dark: #b52424;
                --navy: #141926;
                --bg: #f4f6f9;
                --border: #e3e7ee;
                --text: #272d38;
                --muted: #68707e;
            }
            * { box-sizing: border-box; }
            body {
                margin: 0;
                font-family: 'Poppins', sans-serif;
                font-size: 14px;
                background: var(--bg);
                color: var(--text);
                display: flex;
                min-height: 100vh;
            }
            a { text-decoration: none; color: inherit; }
            .admin-sidebar {
                width: 260px;
                background: var(--navy);
                color: rgba(255,255,255,0.85);
                flex-shrink: 0;
                display: flex;
                flex-direction: column;
            }
            .admin-brand {
                padding: 20px 22px;
                border-bottom: 1px solid rgba(255,255,255,0.08);
                display: flex;
                align-items: center;
                gap: 10px;
            }
            .admin-brand img { height: 38px; width: auto; }
            .admin-nav {
                list-style: none;
                margin: 0;
                padding: 14px 12px;
                flex: 1;
            }
            .admin-nav li { margin-bottom: 4px; }
            .admin-nav a {
                display: flex;
                align-items: center;
                justify-content: space-between;
                padding: 10px 14px;
                border-radius: 8px;
                font-size: 13.5px;
                font-weight: 500;
                color: rgba(255,255,255,0.78);
            }
            .admin-nav a:hover, .admin-nav a.active {
                background: rgba(255,255,255,0.1);
                color: #fff;
            }
            .admin-nav a.active {
                background: var(--red);
            }
            .nav-left { display: flex; align-items: center; gap: 10px; }
            .badge-pill {
                background: var(--red);
                color: #fff;
                font-size: 11px;
                font-weight: 700;
                padding: 2px 7px;
                border-radius: 999px;
            }
            .admin-nav a.active .badge-pill {
                background: #fff;
                color: var(--red);
            }
            .admin-main {
                flex: 1;
                display: flex;
                flex-direction: column;
                min-width: 0;
            }
            .admin-topbar {
                background: #fff;
                border-bottom: 1px solid var(--border);
                padding: 14px 28px;
                display: flex;
                align-items: center;
                justify-content: space-between;
                gap: 16px;
            }
            .admin-content {
                padding: 28px;
                max-width: 1300px;
                width: 100%;
            }
            .card {
                background: #fff;
                border: 1px solid var(--border);
                border-radius: 12px;
                padding: 22px;
                margin-bottom: 22px;
            }
            .stats-row {
                display: grid;
                grid-template-columns: repeat(4, 1fr);
                gap: 18px;
                margin-bottom: 24px;
            }
            .stat-box {
                background: #fff;
                border: 1px solid var(--border);
                border-radius: 12px;
                padding: 20px;
                border-left: 4px solid var(--red);
            }
            .stat-box .num { font-size: 26px; font-weight: 700; color: var(--navy); }
            .stat-box .lbl { font-size: 12.5px; color: var(--muted); margin-top: 4px; }
            .btn {
                display: inline-flex;
                align-items: center;
                gap: 7px;
                padding: 9px 16px;
                border-radius: 7px;
                font-family: inherit;
                font-size: 13px;
                font-weight: 600;
                cursor: pointer;
                border: 1px solid transparent;
            }
            .btn-primary { background: var(--red); color: #fff; }
            .btn-primary:hover { background: var(--red-dark); }
            .btn-secondary { background: #fff; border-color: var(--border); color: var(--navy); }
            .btn-danger { background: #fef3f2; border-color: #fecdca; color: #b42318; }
            .btn-success { background: #ecfdf3; border-color: #abefc6; color: #067647; }
            .btn-sm { padding: 5px 10px; font-size: 12px; }
            .form-grid { display: grid; grid-template-columns: repeat(2, 1fr); gap: 16px; }
            .form-group { margin-bottom: 14px; }
            .form-group.full { grid-column: 1 / -1; }
            .form-label { display: block; font-size: 12.5px; font-weight: 600; margin-bottom: 5px; color: var(--navy); }
            .form-control {
                width: 100%;
                padding: 9px 12px;
                border: 1px solid #cfd5df;
                border-radius: 7px;
                font-family: inherit;
                font-size: 13.5px;
            }
            table { width: 100%; border-collapse: collapse; font-size: 13.5px; }
            th, td { padding: 11px 12px; text-align: left; border-bottom: 1px solid var(--border); }
            th { background: #f8f9fb; font-weight: 600; color: var(--navy); }
            .alert { padding: 12px 16px; border-radius: 8px; margin-bottom: 18px; font-weight: 500; }
            .alert-success { background: #ecfdf3; border: 1px solid #abefc6; color: #067647; }
            .alert-danger { background: #fef3f2; border: 1px solid #fecdca; color: #b42318; }
            .status-paid { background: #ecfdf3; color: #067647; padding: 3px 9px; border-radius: 999px; font-size: 12px; font-weight: 600; }
            .status-pending { background: #fffaeb; color: #b54708; padding: 3px 9px; border-radius: 999px; font-size: 12px; font-weight: 600; }
            .status-failed { background: #fef3f2; color: #b42318; padding: 3px 9px; border-radius: 999px; font-size: 12px; font-weight: 600; }
            @media (max-width: 960px) {
                body { flex-direction: column; }
                .admin-sidebar { width: 100%; }
                .stats-row, .form-grid { grid-template-columns: 1fr; }
            }
        </style>
    </head>
    <body>
    <aside class="admin-sidebar">
        <div class="admin-brand">
            <img src="<?= e(url('assets/images/logo-footer.png')) ?>" alt="KASİAD">
        </div>
        <ul class="admin-nav">
            <li><a href="<?= e(url('admin/index.php')) ?>" class="<?= $activeMenu === 'dashboard' ? 'active' : '' ?>">
                <span class="nav-left"><i class="fa-solid fa-gauge-high"></i> Genel Bakış</span>
            </a></li>
            <li><a href="<?= e(url('admin/odemeler.php')) ?>" class="<?= $activeMenu === 'odemeler' ? 'active' : '' ?>">
                <span class="nav-left"><i class="fa-solid fa-credit-card"></i> Gelen Ödemeler</span>
            </a></li>
            <li><a href="<?= e(url('admin/pos-ayarlari.php')) ?>" class="<?= $activeMenu === 'pos' ? 'active' : '' ?>">
                <span class="nav-left"><i class="fa-solid fa-building-columns"></i> VakıfBank POS Ayarları</span>
            </a></li>
            <li><a href="<?= e(url('admin/haberler.php')) ?>" class="<?= $activeMenu === 'haberler' ? 'active' : '' ?>">
                <span class="nav-left"><i class="fa-regular fa-newspaper"></i> Haber &amp; Duyurular</span>
            </a></li>
            <li><a href="<?= e(url('admin/sayfalar.php')) ?>" class="<?= $activeMenu === 'sayfalar' ? 'active' : '' ?>">
                <span class="nav-left"><i class="fa-regular fa-file-lines"></i> Kurumsal Sayfalar</span>
            </a></li>
            <li><a href="<?= e(url('admin/yonetim-kurulu.php')) ?>" class="<?= $activeMenu === 'yonetim' ? 'active' : '' ?>">
                <span class="nav-left"><i class="fa-solid fa-users-gear"></i> Yönetim &amp; Kurullar</span>
            </a></li>
            <li><a href="<?= e(url('admin/uyeler.php')) ?>" class="<?= $activeMenu === 'uyeler' ? 'active' : '' ?>">
                <span class="nav-left"><i class="fa-solid fa-building"></i> Üyeler &amp; Başvurular</span>
                <?php if ($pendingApps > 0): ?><span class="badge-pill"><?= $pendingApps ?></span><?php endif; ?>
            </a></li>
            <li><a href="<?= e(url('admin/mesajlar.php')) ?>" class="<?= $activeMenu === 'mesajlar' ? 'active' : '' ?>">
                <span class="nav-left"><i class="fa-regular fa-envelope"></i> İletişim Mesajları</span>
                <?php if ($unreadMsgs > 0): ?><span class="badge-pill"><?= $unreadMsgs ?></span><?php endif; ?>
            </a></li>
            <li><a href="<?= e(url('admin/ayarlar.php')) ?>" class="<?= $activeMenu === 'ayarlar' ? 'active' : '' ?>">
                <span class="nav-left"><i class="fa-solid fa-sliders"></i> Site Ayarları</span>
            </a></li>
        </ul>
        <div style="padding: 14px 16px; border-top: 1px solid rgba(255,255,255,0.08); display:flex; justify-content:space-between; font-size:12.5px;">
            <a href="<?= e(url('index.php')) ?>" target="_blank"><i class="fa-solid fa-arrow-up-right-from-square"></i> Siteyi Gör</a>
            <a href="<?= e(url('admin/logout.php')) ?>" style="color:#ff9b9b;"><i class="fa-solid fa-power-off"></i> Çıkış</a>
        </div>
    </aside>
    <div class="admin-main">
        <header class="admin-topbar">
            <h1 style="margin:0; font-size:18px; color:var(--navy);"><?= e($title) ?></h1>
            <div style="font-size:13px; color:var(--muted);">
                <i class="fa-regular fa-user"></i> <?= e($_SESSION['admin_name'] ?? 'Yönetici') ?>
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
    </body>
    </html>
    <?php
}
