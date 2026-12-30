<?php
declare(strict_types=1);

require_once __DIR__ . '/includes/helpers.php';

$pdo = db();
$pressItems = $pdo->query('SELECT * FROM press_items WHERE is_active = 1 ORDER BY sort_order ASC, id DESC')->fetchAll();

$pageTitle = 'Basında KASİAD';
$activeNav = 'medya';

include __DIR__ . '/includes/header.php';
?>

<div class="page-hero">
    <div class="container">
        <h1>Basında KASİAD</h1>
        <p class="subtitle">Yazılı ve Dijital Basında Yer Alan KASİAD Haberleri ve Röportajlar</p>
        <ul class="breadcrumb">
            <li><a href="<?= e(url('index.php')) ?>">Anasayfa</a></li>
            <li><a href="<?= e(url('haberler.php')) ?>">Medya</a></li>
            <li>Basında KASİAD</li>
        </ul>
    </div>
</div>

<section class="section">
    <div class="container">
        <?php if (empty($pressItems)): ?>
            <div class="content-card">
                <p>Basın arşivi yakında güncellenecektir.</p>
            </div>
        <?php else: ?>
            <div class="posts-grid">
                <?php foreach ($pressItems as $item): ?>
                    <article class="post-card">
                        <a href="<?= e($item['external_url']) ?>" target="_blank" rel="noopener noreferrer" class="post-thumb">
                            <span class="post-category-badge"><?= e($item['source_name']) ?></span>
                            <?php if (!empty($item['image'])): ?>
                                <img src="<?= e(url($item['image'])) ?>" alt="<?= e($item['title']) ?>" loading="lazy">
                            <?php else: ?>
                                <div class="post-thumb-brand">
                                    <img src="<?= e(url('assets/images/logo.png')) ?>" alt="KASİAD">
                                </div>
                            <?php endif; ?>
                        </a>
                        <div class="post-body">
                            <?php if (!empty($item['published_date'])): ?>
                                <div class="post-meta">
                                    <span><i class="fa-regular fa-calendar"></i> <?= e($item['published_date']) ?></span>
                                </div>
                            <?php endif; ?>
                            <h3 class="post-title">
                                <a href="<?= e($item['external_url']) ?>" target="_blank" rel="noopener noreferrer"><?= e($item['title']) ?></a>
                            </h3>
                            <p class="post-excerpt"><?= e((string)$item['summary']) ?></p>
                            <a href="<?= e($item['external_url']) ?>" target="_blank" rel="noopener noreferrer" class="post-readmore">
                                Haberi Kaynağında Oku <i class="fa-solid fa-up-right-from-square" style="font-size:11px;"></i>
                            </a>
                        </div>
                    </article>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </div>
</section>

<?php include __DIR__ . '/includes/footer.php'; ?>
