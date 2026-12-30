<?php
declare(strict_types=1);

require_once __DIR__ . '/includes/helpers.php';

$pdo = db();

$groups = [
    'yonetim-kurulu' => 'Yönetim Kurulu',
    'danisma-kurulu' => 'Danışma Kurulu',
    'genc-kasiad' => 'Genç KASİAD',
    'denetleme-kurulu' => 'Denetleme Kurulu',
    'disiplin-kurulu' => 'Disiplin Kurulu',
    'calisma-gruplari' => 'Çalışma Grupları',
];

$currentGroup = trim((string)($_GET['grup'] ?? 'yonetim-kurulu'));
if (!isset($groups[$currentGroup])) {
    $currentGroup = 'yonetim-kurulu';
}

$stmt = $pdo->prepare('SELECT * FROM board_members WHERE group_slug = ? ORDER BY sort_order ASC, id ASC');
$stmt->execute([$currentGroup]);
$members = $stmt->fetchAll();

$pageTitle = $groups[$currentGroup];
$activeNav = 'kurumsal';

function initials_tr(string $name): string
{
    $parts = preg_split('/\s+/u', trim($name)) ?: [];
    $first = mb_substr($parts[0] ?? 'K', 0, 1, 'UTF-8');
    $last = count($parts) > 1 ? mb_substr((string)end($parts), 0, 1, 'UTF-8') : '';
    return mb_strtoupper($first . $last, 'UTF-8');
}

include __DIR__ . '/includes/header.php';
?>

<div class="page-hero">
    <div class="container">
        <h1><?= e($groups[$currentGroup]) ?></h1>
        <p class="subtitle">Kahramanmaraş Sanayici ve İş İnsanları Derneği Kurumsal Yönetim Organları</p>
        <ul class="breadcrumb">
            <li><a href="<?= e(url('index.php')) ?>">Anasayfa</a></li>
            <li><a href="<?= e(url('sayfa.php?slug=tarihce')) ?>">Kurumsal</a></li>
            <li><?= e($groups[$currentGroup]) ?></li>
        </ul>
    </div>
</div>

<section class="section">
    <div class="container layout-sidebar">
        <aside>
            <div class="sidebar-card">
                <h3 class="sidebar-title">Yönetim ve Kurullar</h3>
                <ul class="sidebar-nav">
                    <?php foreach ($groups as $slug => $label): ?>
                        <li>
                            <a href="<?= e(url('yonetim.php?grup=' . $slug)) ?>" class="<?= $slug === $currentGroup ? 'active' : '' ?>">
                                <?= e($label) ?> <i class="fa-solid fa-angle-right" style="font-size:11px;"></i>
                            </a>
                        </li>
                    <?php endforeach; ?>
                </ul>
            </div>
        </aside>

        <div>
            <?php if ($currentGroup === 'yonetim-kurulu'): ?>
                <div style="display:flex; justify-content:space-between; align-items:center; flex-wrap:wrap; gap:12px; margin-bottom:20px;">
                    <div style="font-size:14px; color:var(--kasiad-muted);">
                        13 Mayıs 2026 tarihli <strong>16. Olağan Genel Kurulda</strong> seçilen Yönetim Kurulu.
                    </div>
                    <span class="period-badge"><i class="fa-regular fa-calendar-check" style="color:var(--kasiad-red);"></i> 2026–2029 Dönemi</span>
                </div>
            <?php endif; ?>
            <?php if (empty($members)): ?>
                <div class="content-card">
                    <p>Bu kurul için kayıtlı liste yakında güncellenecektir.</p>
                </div>
            <?php else: ?>
                <div class="board-grid">
                    <?php foreach ($members as $idx => $m): ?>
                        <?php $isPresident = ($currentGroup === 'yonetim-kurulu' && $idx === 0); ?>
                        <div class="board-card <?= $isPresident ? 'president' : '' ?>">
                            <div class="board-avatar">
                                <?php if (!empty($m['photo'])): ?>
                                    <img src="<?= e(url($m['photo'])) ?>" alt="<?= e($m['full_name']) ?>">
                                <?php else: ?>
                                    <?= e(initials_tr($m['full_name'])) ?>
                                <?php endif; ?>
                            </div>
                            <h3 class="board-name"><?= e($m['full_name']) ?></h3>
                            <div class="board-role"><?= e($m['role_title']) ?></div>
                            <?php if (!empty($m['company_name'])): ?>
                                <p class="board-company"><?= e($m['company_name']) ?></p>
                            <?php endif; ?>
                            <?php if (!empty($m['bio'])): ?>
                                <p style="font-size:13px; color:var(--kasiad-muted); margin-top:8px;"><?= e($m['bio']) ?></p>
                            <?php endif; ?>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </div>
    </div>
</section>

<?php include __DIR__ . '/includes/footer.php'; ?>
