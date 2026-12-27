<?php
declare(strict_types=1);

require_once __DIR__ . '/includes/layout.php';

$pdo = db();
$statusFilter = trim((string)($_GET['durum'] ?? ''));

$sql = 'SELECT * FROM payments';
$params = [];
if (in_array($statusFilter, ['paid', 'pending', 'failed'], true)) {
    $sql .= ' WHERE status = ?';
    $params[] = $statusFilter;
}
$sql .= ' ORDER BY created_at DESC';

$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$payments = $stmt->fetchAll();

$paidSum = (float)$pdo->query("SELECT COALESCE(SUM(amount), 0) FROM payments WHERE status = 'paid'")->fetchColumn();

admin_header('Gelen Online Ödemeler (VakıfBank)', 'odemeler');
?>

<div class="card" style="display:flex; justify-content:space-between; align-items:center; flex-wrap:wrap; gap:12px;">
    <div style="display:flex; gap:8px; flex-wrap:wrap;">
        <a href="<?= e(url('admin/odemeler.php')) ?>" class="btn <?= $statusFilter === '' ? 'btn-primary' : 'btn-secondary' ?> btn-sm">Tümü</a>
        <a href="<?= e(url('admin/odemeler.php?durum=paid')) ?>" class="btn <?= $statusFilter === 'paid' ? 'btn-primary' : 'btn-secondary' ?> btn-sm">Onaylananlar</a>
        <a href="<?= e(url('admin/odemeler.php?durum=pending')) ?>" class="btn <?= $statusFilter === 'pending' ? 'btn-primary' : 'btn-secondary' ?> btn-sm">Bekleyenler</a>
        <a href="<?= e(url('admin/odemeler.php?durum=failed')) ?>" class="btn <?= $statusFilter === 'failed' ? 'btn-primary' : 'btn-secondary' ?> btn-sm">Başarısız</a>
    </div>
    <div>
        Toplam Onaylı Tahsilat: <strong style="color:var(--red); font-size:16px;"><?= e(format_money($paidSum)) ?></strong>
    </div>
</div>

<div class="card" style="overflow-x:auto;">
    <?php if (empty($payments)): ?>
        <p style="color:var(--muted); margin:0;">Seçili filtrede ödeme kaydı bulunamadı.</p>
    <?php else: ?>
        <table>
            <thead>
                <tr>
                    <th>Sipariş No</th>
                    <th>Üye Firma / Ödeyen</th>
                    <th>İletişim</th>
                    <th>Tür &amp; Dönem</th>
                    <th>Tutar</th>
                    <th>PTKN &amp; Onay</th>
                    <th>Durum</th>
                    <th>Tarih</th>
                    <th>Makbuz</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($payments as $p): ?>
                    <tr>
                        <td><code><?= e($p['order_id']) ?></code></td>
                        <td>
                            <strong><?= e($p['company_name']) ?></strong><br>
                            <small style="color:var(--muted);"><?= e((string)$p['payer_name']) ?></small>
                        </td>
                        <td>
                            <small><?= e((string)$p['email']) ?><br><?= e((string)$p['phone']) ?></small>
                        </td>
                        <td>
                            <?= e($p['payment_type']) ?><br>
                            <small style="color:var(--muted);"><?= e((string)$p['period_note']) ?></small>
                        </td>
                        <td><strong><?= e(format_money($p['amount'])) ?></strong></td>
                        <td>
                            <?php if (!empty($p['ptkn'])): ?>
                                <small title="<?= e($p['ptkn']) ?>">PTKN: <code><?= e(substr($p['ptkn'], 0, 12)) ?>...</code></small><br>
                            <?php endif; ?>
                            <?php if (!empty($p['bank_auth_code'])): ?>
                                <small>Onay: <code><?= e($p['bank_auth_code']) ?></code></small>
                            <?php endif; ?>
                        </td>
                        <td>
                            <?php if ($p['status'] === 'paid'): ?>
                                <span class="status-paid">Ödendi</span>
                            <?php elseif ($p['status'] === 'failed'): ?>
                                <span class="status-failed" title="<?= e((string)$p['bank_result_message']) ?>">Başarısız</span>
                            <?php else: ?>
                                <span class="status-pending">Bekliyor</span>
                            <?php endif; ?>
                            <?php if ($p['bank_mode'] === 'demo'): ?>
                                <br><small style="color:var(--muted);">(Demo)</small>
                            <?php endif; ?>
                        </td>
                        <td><small><?= e($p['paid_at'] ?: $p['created_at']) ?></small></td>
                        <td>
                            <a href="<?= e(url('odeme-sonuc.php?order=' . urlencode($p['order_id']))) ?>" target="_blank" class="btn btn-secondary btn-sm">
                                Görüntüle
                            </a>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    <?php endif; ?>
</div>

<?php admin_footer(); ?>
