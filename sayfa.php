<?php
declare(strict_types=1);

require_once __DIR__ . '/includes/helpers.php';

$pdo = db();
$slug = trim((string)($_GET['slug'] ?? 'tarihce'));

$stmt = $pdo->prepare('SELECT * FROM pages WHERE slug = ? LIMIT 1');
$stmt->execute([$slug]);
$page = $stmt->fetch();

if (!$page) {
    http_response_code(404);
    $page = [
        'title' => 'Sayfa Bulunamadı',
        'subtitle' => 'Aradığınız sayfa taşınmış veya kaldırılmış olabilir.',
        'section' => 'kurumsal',
        'slug' => '',
        'content' => '<p>Aradığınız içeriğe ulaşılamadı. Üst menüden diğer kurumsal sayfalarımıza göz atabilirsiniz.</p>',
    ];
}

$pageTitle = $page['title'];
$activeNav = $page['section'] === 'kahramanmaras' ? 'kahramanmaras' : ($page['section'] === 'manifesto' ? 'manifesto' : 'kurumsal');

// Yan menü için aynı bölümdeki sayfalar
$sideStmt = $pdo->prepare('SELECT slug, title FROM pages WHERE section = ? ORDER BY sort_order ASC');
$sideStmt->execute([$page['section']]);
$siblingPages = $sideStmt->fetchAll();

$sectionTitles = [
    'kurumsal' => 'Kurumsal',
    'manifesto' => 'Manifesto',
    'kahramanmaras' => 'Kahramanmaraş',
    'inisiyatif' => 'KASİAD Projeleri',
    'uyeler' => 'Üyelik',
    'medya' => 'Medya',
];

include __DIR__ . '/includes/header.php';
?>

<div class="page-hero">
    <div class="container">
        <h1><?= e($page['title']) ?></h1>
        <?php if (!empty($page['subtitle'])): ?>
            <p class="subtitle"><?= e($page['subtitle']) ?></p>
        <?php endif; ?>
        <ul class="breadcrumb">
            <li><a href="<?= e(url('index.php')) ?>">Anasayfa</a></li>
            <li><?= e($sectionTitles[$page['section']] ?? 'Kurumsal') ?></li>
            <li><?= e($page['title']) ?></li>
        </ul>
    </div>
</div>

<section class="section">
    <div class="container layout-sidebar">
        <aside>
            <div class="sidebar-card">
                <h3 class="sidebar-title"><?= e($sectionTitles[$page['section']] ?? 'Menü') ?></h3>
                <ul class="sidebar-nav">
                    <?php foreach ($siblingPages as $sp): ?>
                        <li>
                            <a href="<?= e(url('sayfa.php?slug=' . $sp['slug'])) ?>" class="<?= $sp['slug'] === $page['slug'] ? 'active' : '' ?>">
                                <?= e($sp['title']) ?> <i class="fa-solid fa-angle-right" style="font-size:11px;"></i>
                            </a>
                        </li>
                    <?php endforeach; ?>
                    <?php if ($page['section'] === 'kurumsal'): ?>
                        <li>
                            <a href="<?= e(url('yonetim.php')) ?>">
                                Yönetim Kurulu <i class="fa-solid fa-angle-right" style="font-size:11px;"></i>
                            </a>
                        </li>
                        <li>
                            <a href="<?= e(url('yonetim.php?grup=calisma-gruplari')) ?>">
                                Çalışma Grupları <i class="fa-solid fa-angle-right" style="font-size:11px;"></i>
                            </a>
                        </li>
                    <?php endif; ?>
                </ul>
            </div>

            <div class="sidebar-card" style="background:#141926; color:#fff; border-color:#141926;">
                <h3 class="sidebar-title" style="color:#fff;">Online Aidat Ödeme</h3>
                <p style="font-size:13px; color:rgba(255,255,255,0.8); margin:0 0 14px;">
                    Üyelik aidatı ve katkı ödemelerinizi VakıfBank 3D Secure Güvenli Ortak Ödeme sistemi üzerinden hızlıca yapabilirsiniz.
                </p>
                <a href="<?= e(url('aidat.php')) ?>" class="btn-kasiad" style="width:100%;">
                    <i class="fa-regular fa-credit-card"></i> Ödeme Sayfasına Git
                </a>
            </div>
        </aside>

        <div class="content-card prose">
            <?= $page['content'] ?>
        </div>
    </div>
</section>

<?php include __DIR__ . '/includes/footer.php'; ?>
