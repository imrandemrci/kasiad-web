<?php
declare(strict_types=1);

require_once __DIR__ . '/includes/helpers.php';

$pdo = db();

$categories = [
    '' => 'Tüm İçerikler',
    'haberler' => 'Haberler',
    'duyurular' => 'Duyurular',
    'etkinlikler' => 'Etkinlikler',
    'basin-bultenleri' => 'Basın Bültenleri',
    'e-bulten' => 'E-Bülten',
];

$cat = trim((string)($_GET['kategori'] ?? ''));
if (!isset($categories[$cat])) {
    $cat = '';
}
$q = trim((string)($_GET['q'] ?? ''));

$sql = 'SELECT * FROM posts WHERE is_published = 1';
$params = [];

if ($cat !== '') {
    $sql .= ' AND category = ?';
    $params[] = $cat;
}
if ($q !== '') {
    $sql .= ' AND (title LIKE ? OR summary LIKE ? OR content LIKE ?)';
    $like = '%' . $q . '%';
    $params[] = $like;
    $params[] = $like;
    $params[] = $like;
}
$sql .= ' ORDER BY published_at DESC';

$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$posts = $stmt->fetchAll();

$pageTitle = $q !== '' ? 'Arama: ' . $q : ($categories[$cat] ?? 'Medya ve Haberler');
$activeNav = 'medya';

include __DIR__ . '/includes/header.php';
?>

<div class="page-hero">
    <div class="container">
        <h1><?= e($pageTitle) ?></h1>
        <p class="subtitle">KASİAD Faaliyetleri, Duyurular, Etkinlikler ve Basın Bültenleri</p>
        <ul class="breadcrumb">
            <li><a href="<?= e(url('index.php')) ?>">Anasayfa</a></li>
            <li>Medya</li>
            <li><?= e($categories[$cat] ?? 'Tümü') ?></li>
        </ul>
    </div>
</div>

<section class="section">
    <div class="container layout-sidebar">
        <aside>
            <div class="sidebar-card">
                <h3 class="sidebar-title">Medya Kategorileri</h3>
                <ul class="sidebar-nav">
                    <?php foreach ($categories as $k => $label): ?>
                        <li>
                            <a href="<?= e(url($k === '' ? 'haberler.php' : 'haberler.php?kategori=' . $k)) ?>" class="<?= $cat === $k ? 'active' : '' ?>">
                                <?= e($label) ?> <i class="fa-solid fa-angle-right" style="font-size:11px;"></i>
                            </a>
                        </li>
                    <?php endforeach; ?>
                </ul>
            </div>

            <div class="sidebar-card">
                <h3 class="sidebar-title">İçerik Ara</h3>
                <form action="<?= e(url('haberler.php')) ?>" method="get">
                    <?php if ($cat !== ''): ?>
                        <input type="hidden" name="kategori" value="<?= e($cat) ?>">
                    <?php endif; ?>
                    <div class="form-group" style="margin-bottom:10px;">
                        <input type="text" name="q" class="form-control" value="<?= e($q) ?>" placeholder="Anahtar kelime...">
                    </div>
                    <button type="submit" class="btn-kasiad" style="width:100%;">Ara</button>
                </form>
            </div>
        </aside>

        <div>
            <?php if (empty($posts)): ?>
                <div class="content-card">
                    <p>Seçilen kriterlere uygun kayıt bulunamadı.</p>
                </div>
            <?php else: ?>
                <div class="posts-grid" style="grid-template-columns: repeat(2, 1fr);">
                    <?php foreach ($posts as $post): ?>
                        <article class="post-card">
                            <a href="<?= e(url('haber-detay.php?slug=' . $post['slug'])) ?>" class="post-thumb">
                                <span class="post-category-badge"><?= e($categories[$post['category']] ?? 'Haber') ?></span>
                                <?php if (!empty($post['image'])): ?>
                                    <img src="<?= e(url($post['image'])) ?>" alt="<?= e($post['title']) ?>">
                                <?php else: ?>
                                    <div class="post-thumb-brand">
                                        <img src="<?= e(url('assets/images/logo.png')) ?>" alt="KASİAD">
                                    </div>
                                <?php endif; ?>
                            </a>
                            <div class="post-body">
                                <div class="post-meta">
                                    <span><i class="fa-regular fa-calendar"></i> <?= e(format_date($post['published_at'])) ?></span>
                                    <?php if (!empty($post['event_date'])): ?>
                                        <span><i class="fa-regular fa-clock"></i> Etkinlik: <?= e(format_date($post['event_date'])) ?></span>
                                    <?php endif; ?>
                                </div>
                                <h3 class="post-title">
                                    <a href="<?= e(url('haber-detay.php?slug=' . $post['slug'])) ?>"><?= e($post['title']) ?></a>
                                </h3>
                                <p class="post-excerpt"><?= e($post['summary']) ?></p>
                                <a href="<?= e(url('haber-detay.php?slug=' . $post['slug'])) ?>" class="post-readmore">
                                    Devamını Oku <i class="fa-solid fa-arrow-right"></i>
                                </a>
                            </div>
                        </article>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </div>
    </div>
</section>

<?php include __DIR__ . '/includes/footer.php'; ?>
