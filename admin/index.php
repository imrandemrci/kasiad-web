<?php
declare(strict_types=1);

require_once __DIR__ . '/includes/layout.php';

$pdo = db();
$totalMembers = (int)$pdo->query('SELECT COUNT(*) FROM members WHERE is_active = 1')->fetchColumn();
$totalPosts = (int)$pdo->query('SELECT COUNT(*) FROM posts')->fetchColumn();
$paidTotal = (float)$pdo->query("SELECT COALESCE(SUM(amount), 0) FROM payments WHERE status = 'paid'")->fetchColumn();
$pendingAppsCount = (int)$pdo->query("SELECT COUNT(*) FROM membership_applications WHERE status = 'pending'")->fetchColumn();

$recentPayments = $pdo->query('SELECT * FROM payments ORDER BY created_at DESC LIMIT 6')->fetchAll();
$recentApps = $pdo->query('SELECT * FROM membership_applications ORDER BY created_at DESC LIMIT 5')->fetchAll();
$posMode = get_setting('vakifbank_mode', 'demo');

admin_header('Genel Bakış', 'dashboard');
?>

<div class="stats-row">
    <div class="stat-box">
        <div class="num"><?= $totalMembers ?></div>
        <div class="lbl">Aktif Üye Firma</div>
    </div>
    <div class="stat-box">
        <div class="num"><?= e(format_money($paidTotal)) ?></div>
        <div class="lbl">Onaylanan Online Tahsilat</div>
    </div>
    <div class="stat-box">
        <div class="num"><?= $pendingAppsCount ?></div>
        <div class="lbl">Bekleyen Üyelik Başvurusu</div>
    </div>
    <div class="stat-box">
        <div class="num"><?= $totalPosts ?></div>
        <div class="lbl">Haber, Duyuru &amp; Etkinlik</div>
    </div>
</div>

<div class="card" style="display:flex; justify-content:space-between; align-items:center; flex-wrap:wrap; gap:14px;">
    <div>
        <strong>VakıfBank Sanal POS Durumu:</strong>
        <?php if ($posMode === 'live'): ?>
            <span class="status-paid" style="margin-left:8px;">Canlı Mod (guvenliodeme.vakifbank.com.tr)</span>
        <?php elseif ($posMode === 'test'): ?>
            <span class="status-pending" style="margin-left:8px;">VakıfBank Test Ortamı (cptest)</span>
        <?php else: ?>
            <span class="status-pending" style="margin-left:8px;">Demo / Simülasyon Modu</span>
        <?php endif; ?>
    </div>
    <a href="<?= e(url('admin/pos-ayarlari.php')) ?>" class="btn btn-secondary btn-sm">
        <i class="fa-solid fa-gear"></i> POS Ayarlarını Düzenle
    </a>
</div>

<div class="card">
    <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:14px;">
        <h3 style="margin:0;">Son Online Ödeme İşlemleri</h3>
        <a href="<?= e(url('admin/odemeler.php')) ?>" class="btn btn-secondary btn-sm">Tümünü Gör</a>
    </div>
    <?php if (empty($recentPayments)): ?>
        <p style="color:var(--muted); margin:0;">Henüz kayıtlı bir ödeme işlemi yok.</p>
    <?php else: ?>
        <table>
            <thead>
                <tr>
                    <th>Sipariş No</th>
                    <th>Firma</th>
                    <th>Tür</th>
                    <th>Tutar</th>
                    <th>Durum</th>
                    <th>Tarih</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($recentPayments as $p): ?>
                    <tr>
                        <td><code><?= e($p['order_id']) ?></code></td>
                        <td><strong><?= e($p['company_name']) ?></strong></td>
                        <td><?= e($p['payment_type']) ?></td>
                        <td><strong><?= e(format_money($p['amount'])) ?></strong></td>
                        <td>
                            <?php if ($p['status'] === 'paid'): ?>
                                <span class="status-paid">Ödendi</span>
                            <?php elseif ($p['status'] === 'failed'): ?>
                                <span class="status-failed">Başarısız</span>
                            <?php else: ?>
                                <span class="status-pending">Bekliyor</span>
                            <?php endif; ?>
                        </td>
                        <td><?= e($p['created_at']) ?></td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    <?php endif; ?>
</div>

<div class="card">
    <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:14px;">
        <h3 style="margin:0;">Son Üyelik Ön Başvuruları</h3>
        <a href="<?= e(url('admin/uyeler.php?tab=basvurular')) ?>" class="btn btn-secondary btn-sm">Başvuruları Yönet</a>
    </div>
    <?php if (empty($recentApps)): ?>
        <p style="color:var(--muted); margin:0;">Henüz online üyelik ön başvurusu bulunmuyor.</p>
    <?php else: ?>
        <table>
            <thead>
                <tr>
                    <th>Firma Ünvanı</th>
                    <th>Yetkili</th>
                    <th>Sektör</th>
                    <th>Telefon</th>
                    <th>Durum</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($recentApps as $app): ?>
                    <tr>
                        <td><strong><?= e($app['company_name']) ?></strong></td>
                        <td><?= e($app['representative_name']) ?></td>
                        <td><?= e($app['sector']) ?></td>
                        <td><?= e($app['phone']) ?></td>
                        <td><?= e($app['status']) ?></td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    <?php endif; ?>
</div>

<?php admin_footer(); ?>
