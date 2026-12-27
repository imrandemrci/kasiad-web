<?php
declare(strict_types=1);

require_once __DIR__ . '/includes/helpers.php';

$pdo = db();
$slug = trim((string)($_GET['slug'] ?? ''));

$stmt = $pdo->prepare('SELECT * FROM posts WHERE slug = ? AND is_published = 1 LIMIT 1');
$stmt->execute([$slug]);
$post = $stmt->fetch();

if (!$post) {
    redirect('haberler.php');
}

$pdo->prepare('UPDATE posts SET views = views + 1 WHERE id = ?')->execute([$post['id']]);

$categoryLabels = [
    'haberler' => 'Haberler',
    'duyurular' => 'Duyurular',
    'etkinlikler' => 'Etkinlikler',
    'basin-bultenleri' => 'Basın Bültenleri',
    'e-bulten' => 'E-Bülten',
];

$recent = $pdo->prepare('SELECT slug, title, published_at FROM posts WHERE is_published = 1 AND id != ? ORDER BY published_at DESC LIMIT 5');
$recent->execute([$post['id']]);
$recentPosts = $recent->fetchAll();

$pageTitle = $post['title'];
$metaDesc = $post['summary'] ?: $post['title'];
$activeNav = 'medya';

include __DIR__ . '/includes/header.php';
?>

<div class="page-hero">
    <div class="container">
        <h1><?= e($post['title']) ?></h1>
        <ul class="breadcrumb">
            <li><a href="<?= e(url('index.php')) ?>">Anasayfa</a></li>
            <li><a href="<?= e(url('haberler.php?kategori=' . $post['category'])) ?>"><?= e($categoryLabels[$post['category']] ?? 'Medya') ?></a></li>
            <li>Detay</li>
        </ul>
    </div>
</div>

<section class="section">
    <div class="container layout-sidebar">
        <aside>
            <div class="sidebar-card">
                <h3 class="sidebar-title">Son Yayınlananlar</h3>
                <ul class="sidebar-nav">
                    <?php foreach ($recentPosts as $rp): ?>
                        <li>
                            <a href="<?= e(url('haber-detay.php?slug=' . $rp['slug'])) ?>" style="display:block;">
                                <div style="font-weight:600; line-height:1.35;"><?= e($rp['title']) ?></div>
                                <small style="color:var(--kasiad-muted);"><?= e(format_date($rp['published_at'])) ?></small>
                            </a>
                        </li>
                    <?php endforeach; ?>
                </ul>
            </div>
        </aside>

        <article class="content-card prose">
            <div style="display:flex; gap:16px; flex-wrap:wrap; font-size:13px; color:var(--kasiad-muted); margin-bottom:20px; padding-bottom:14px; border-bottom:1px solid var(--kasiad-border);">
                <span><strong style="color:var(--kasiad-red);"><?= e($categoryLabels[$post['category']] ?? 'Haber') ?></strong></span>
                <span><i class="fa-regular fa-calendar"></i> <?= e(format_date($post['published_at'])) ?></span>
                <?php if (!empty($post['event_date'])): ?>
                    <span><i class="fa-regular fa-clock"></i> Etkinlik Tarihi: <?= e(format_date($post['event_date'])) ?></span>
                <?php endif; ?>
            </div>

            <?php if (!empty($post['image'])): ?>
                <div style="margin-bottom:24px;">
                    <img src="<?= e(url($post['image'])) ?>" alt="<?= e($post['title']) ?>" style="border-radius:10px; width:100%; max-height:440px; object-fit:cover;">
                </div>
            <?php endif; ?>

            <?= $post['content'] ?>

            <div style="margin-top:30px; padding-top:18px; border-top:1px solid var(--kasiad-border);">
                <a href="<?= e(url('haberler.php?kategori=' . $post['category'])) ?>" class="btn-outline-dark">
                    <i class="fa-solid fa-arrow-left"></i> Listeye Dön
                </a>
            </div>
        </article>
    </div>
</section>

<?php include __DIR__ . '/includes/footer.php'; ?>
