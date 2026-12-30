<?php
declare(strict_types=1);

require_once __DIR__ . '/includes/helpers.php';

$pdo = db();
$sector = trim((string)($_GET['sektor'] ?? ($_GET['sector'] ?? '')));
$q = trim((string)($_GET['q'] ?? ''));

$sectors = $pdo->query(
    'SELECT sector, COUNT(*) AS cnt FROM members WHERE is_active = 1 GROUP BY sector ORDER BY sector ASC'
)->fetchAll();

$totalMembers = (int)$pdo->query('SELECT COUNT(*) FROM members WHERE is_active = 1')->fetchColumn();

$sql = 'SELECT * FROM members WHERE is_active = 1';
$params = [];

if ($sector !== '') {
    $sql .= ' AND sector = ?';
    $params[] = $sector;
}
if ($q !== '') {
    $sql .= ' AND (company_name LIKE ? OR representative_name LIKE ? OR sector LIKE ?)';
    $like = '%' . $q . '%';
    $params[] = $like;
    $params[] = $like;
    $params[] = $like;
}
$sql .= ' ORDER BY company_name ASC';

$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$members = $stmt->fetchAll();

$pageTitle = $sector !== '' ? 'Üyeler: ' . $sector : 'Üye Rehberi';
$activeNav = 'uyeler';

include __DIR__ . '/includes/header.php';
?>

<div class="page-hero">
    <div class="container">
        <h1>Üye Rehberi</h1>
        <p class="subtitle">KASİAD Bünyesinde Faaliyet Gösteren Sanayi ve İş Kuruluşları (<?= $totalMembers ?> Üye Firma)</p>
        <ul class="breadcrumb">
            <li><a href="<?= e(url('index.php')) ?>">Anasayfa</a></li>
            <li>Üyeler</li>
            <li><?= e($sector !== '' ? $sector : 'Tüm Şirketler') ?></li>
        </ul>
    </div>
</div>

<section class="section">
    <div class="container layout-sidebar">
        <aside>
            <div class="sidebar-card">
                <h3 class="sidebar-title">Firma Ara</h3>
                <form action="<?= e(url('uyeler.php')) ?>" method="get">
                    <?php if ($sector !== ''): ?>
                        <input type="hidden" name="sektor" value="<?= e($sector) ?>">
                    <?php endif; ?>
                    <div class="form-group" style="margin-bottom:10px;">
                        <input type="text" name="q" value="<?= e($q) ?>" class="form-control" placeholder="Firma ünvanı yazın...">
                    </div>
                    <button type="submit" class="btn-kasiad" style="width:100%;">Rehberde Ara</button>
                </form>
            </div>

            <div class="sidebar-card">
                <h3 class="sidebar-title">Sektörler</h3>
                <ul class="sidebar-nav">
                    <li>
                        <a href="<?= e(url('uyeler.php')) ?>" class="<?= $sector === '' ? 'active' : '' ?>">
                            <span>Tüm Şirketler</span>
                            <small>(<?= $totalMembers ?>)</small>
                        </a>
                    </li>
                    <?php foreach ($sectors as $sec): ?>
                        <li>
                            <a href="<?= e(url('uyeler.php?sektor=' . urlencode((string)$sec['sector']))) ?>" class="<?= $sector === $sec['sector'] ? 'active' : '' ?>">
                                <span><?= e($sec['sector']) ?></span>
                                <small>(<?= (int)$sec['cnt'] ?>)</small>
                            </a>
                        </li>
                    <?php endforeach; ?>
                </ul>
            </div>
        </aside>

        <div>
            <div style="display:flex; justify-content:space-between; align-items:center; flex-wrap:wrap; gap:12px; margin-bottom:20px;">
                <div style="font-size:14px; color:var(--kasiad-muted);">
                    Toplam <strong><?= count($members) ?></strong> üye firma listeleniyor.
                    <?php if ($sector !== '' || $q !== ''): ?>
                        <a href="<?= e(url('uyeler.php')) ?>" style="color:var(--kasiad-red); margin-left:8px; font-weight:600;">Filtreyi Temizle</a>
                    <?php endif; ?>
                </div>
                <a href="<?= e(url('uyelik-basvuru.php')) ?>" class="btn-outline-dark" style="padding:8px 16px; font-size:13px;">
                    <i class="fa-solid fa-user-plus"></i> Üyelik Başvurusu Yap
                </a>
            </div>

            <?php if (empty($members)): ?>
                <div class="content-card">
                    <p>Arama kriterlerinize uygun üye firma bulunamadı.</p>
                </div>
            <?php else: ?>
                <div class="members-grid">
                    <?php foreach ($members as $m): ?>
                        <div class="member-card">
                            <div>
                                <?php if (!empty($m['logo'])): ?>
                                    <div style="height:68px; display:flex; align-items:center; justify-content:center; padding:8px; margin-bottom:12px; background:#f8f9fb; border:1px solid var(--kasiad-border); border-radius:var(--radius-sm);">
                                        <img src="<?= e(url($m['logo'])) ?>" alt="<?= e($m['company_name']) ?>" loading="lazy" style="max-height:52px; max-width:100%; width:auto; object-fit:contain;">
                                    </div>
                                <?php endif; ?>
                                <span class="member-sector-tag"><?= e($m['sector']) ?></span>
                                <h3 class="member-company"><?= e($m['company_name']) ?></h3>
                                <?php if (!empty($m['representative_name'])): ?>
                                    <div style="font-size:13px; color:var(--kasiad-muted); margin-top:4px;">
                                        <i class="fa-regular fa-user"></i> <?= e($m['representative_name']) ?>
                                    </div>
                                <?php endif; ?>
                            </div>

                            <?php if (!empty($m['phone']) || !empty($m['website'])): ?>
                                <div style="font-size:12.5px; color:var(--kasiad-muted); border-top:1px solid var(--kasiad-border); padding-top:10px; display:flex; flex-direction:column; gap:4px;">
                                    <?php if (!empty($m['phone'])): ?>
                                        <span><i class="fa-solid fa-phone" style="color:var(--kasiad-red);"></i> <?= e($m['phone']) ?></span>
                                    <?php endif; ?>
                                    <?php if (!empty($m['website'])): ?>
                                        <a href="<?= e(str_starts_with($m['website'], 'http') ? $m['website'] : 'https://' . $m['website']) ?>" target="_blank" rel="noopener" style="color:var(--kasiad-red); font-weight:500;">
                                            <i class="fa-solid fa-globe"></i> Web Sitesi
                                        </a>
                                    <?php endif; ?>
                                </div>
                            <?php endif; ?>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </div>
    </div>
</section>

<?php include __DIR__ . '/includes/footer.php'; ?>
