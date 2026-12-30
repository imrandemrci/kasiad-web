<?php
declare(strict_types=1);

require_once __DIR__ . '/includes/layout.php';
require_once dirname(__DIR__) . '/includes/VakifBankPos.php';

$pdo = db();
$alert = null;

if ($_SERVER['REQUEST_METHOD'] === 'POST' && verify_csrf()) {
    $action = (string)($_POST['action'] ?? '');
    $payId = (int)($_POST['payment_id'] ?? 0);

    $stRow = $pdo->prepare('SELECT * FROM payments WHERE id = ? LIMIT 1');
    $stRow->execute([$payId]);
    $row = $stRow->fetch();

    if ($row) {
        $now = date('Y-m-d H:i:s');

        if ($action === 'query_bank') {
            $pos = new VakifBankPos();
            $qRes = $pos->queryTransactionStatus($row);

            if (!$qRes['ok']) {
                $alert = ['type' => 'danger', 'msg' => $qRes['message']];
            } elseif ($qRes['status'] === 'paid') {
                $pdo->prepare(
                    'UPDATE payments SET status = "paid", bank_result_code = ?, bank_result_message = ?, bank_auth_code = ?, paid_at = COALESCE(paid_at, ?) WHERE id = ?'
                )->execute([$qRes['result_code'], $qRes['message'], $qRes['auth_code'], $now, $payId]);
                $alert = ['type' => 'success', 'msg' => '#' . $row['order_id'] . ' — ' . $qRes['message']];
            } elseif ($qRes['status'] === 'failed') {
                $pdo->prepare(
                    'UPDATE payments SET status = "failed", bank_result_code = ?, bank_result_message = ? WHERE id = ?'
                )->execute([$qRes['result_code'], $qRes['message'], $payId]);
                $alert = ['type' => 'danger', 'msg' => '#' . $row['order_id'] . ' — ' . $qRes['message']];
            } else {
                $pdo->prepare(
                    'UPDATE payments SET bank_result_code = ?, bank_result_message = ? WHERE id = ?'
                )->execute([$qRes['result_code'], $qRes['message'], $payId]);
                $alert = ['type' => 'danger', 'msg' => '#' . $row['order_id'] . ' henüz tamamlanmamış — ' . $qRes['message']];
            }
        } elseif ($action === 'manual_approve') {
            $pdo->prepare(
                'UPDATE payments SET status = "paid", bank_result_code = COALESCE(bank_result_code, "MANUEL"), bank_result_message = "Yönetici tarafından manuel onaylandı.", paid_at = COALESCE(paid_at, ?) WHERE id = ?'
            )->execute([$now, $payId]);
            $alert = ['type' => 'success', 'msg' => '#' . $row['order_id'] . ' numaralı işlem manuel olarak Onaylandı durumuna alındı.'];
        } elseif ($action === 'manual_reject') {
            $pdo->prepare(
                'UPDATE payments SET status = "failed", bank_result_code = "MANUEL_RED", bank_result_message = "Yönetici tarafından reddedildi / iptal edildi." WHERE id = ?'
            )->execute([$payId]);
            $alert = ['type' => 'success', 'msg' => '#' . $row['order_id'] . ' numaralı işlem Başarısız / İptal durumuna alındı.'];
        }
    }
}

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

admin_header('Aidat ve Ödeme — Gelen Tahsilatlar', 'odemeler');
?>

<div class="sub-tabs">
    <a href="<?= e(url('admin/odemeler.php')) ?>" class="btn btn-primary">Gelen Tahsilatlar</a>
    <a href="<?= e(url('admin/pos-ayarlari.php')) ?>" class="btn btn-secondary">Aidat Tutarı &amp; VakıfBank POS Ayarları</a>
</div>

<?php if ($alert): ?>
    <div class="alert alert-<?= e($alert['type']) ?>"><?= e($alert['msg']) ?></div>
<?php endif; ?>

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
                    <th>İşlemler</th>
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
                            <?php if (!empty($p['bank_result_message'])): ?>
                                <br><small style="color:var(--muted); font-size:11px;"><?= e(mb_substr((string)$p['bank_result_message'], 0, 65)) ?></small>
                            <?php endif; ?>
                        </td>
                        <td><small><?= e($p['paid_at'] ?: $p['created_at']) ?></small></td>
                        <td>
                            <div style="display:flex; flex-direction:column; gap:5px; align-items:flex-start;">
                                <a href="<?= e(url('odeme-sonuc.php?order=' . urlencode($p['order_id']))) ?>" target="_blank" class="btn btn-secondary btn-sm">
                                    Makbuz ↗
                                </a>

                                <?php if ($p['status'] !== 'paid'): ?>
                                    <form method="post" style="margin:0;">
                                        <?= csrf_field() ?>
                                        <input type="hidden" name="action" value="query_bank">
                                        <input type="hidden" name="payment_id" value="<?= (int)$p['id'] ?>">
                                        <button type="submit" class="btn btn-secondary btn-sm" title="VakıfBank VposTransaction servisinden işlemin güncel durumunu sorgula">
                                            <i class="fa-solid fa-rotate"></i> Bankadan Sorgula
                                        </button>
                                    </form>

                                    <div style="display:flex; gap:4px;">
                                        <form method="post" style="margin:0;" onsubmit="return confirm('Bu ödemeyi manuel olarak ONAYLI duruma almak istediğinize emin misiniz?');">
                                            <?= csrf_field() ?>
                                            <input type="hidden" name="action" value="manual_approve">
                                            <input type="hidden" name="payment_id" value="<?= (int)$p['id'] ?>">
                                            <button type="submit" class="btn btn-success btn-sm">Onayla</button>
                                        </form>
                                        <?php if ($p['status'] === 'pending'): ?>
                                            <form method="post" style="margin:0;" onsubmit="return confirm('Bu işlemi REDDETMEK / İPTAL etmek istediğinize emin misiniz?');">
                                                <?= csrf_field() ?>
                                                <input type="hidden" name="action" value="manual_reject">
                                                <input type="hidden" name="payment_id" value="<?= (int)$p['id'] ?>">
                                                <button type="submit" class="btn btn-danger btn-sm">Reddet</button>
                                            </form>
                                        <?php endif; ?>
                                    </div>
                                <?php endif; ?>
                            </div>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    <?php endif; ?>
</div>

<?php admin_footer(); ?>
