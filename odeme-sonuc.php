<?php
/**
 * VakıfBank Ortak Ödeme Dönüş (SuccessURL / FailURL) ve Tahsilat Makbuzu Ekranı
 */

declare(strict_types=1);

require_once __DIR__ . '/includes/VakifBankPos.php';

$pdo = db();
$orderId = trim((string)($_GET['order'] ?? ($_POST['OrderId'] ?? $_POST['TransactionId'] ?? '')));

if ($orderId === '') {
    redirect('aidat.php');
}

$stmt = $pdo->prepare('SELECT * FROM payments WHERE order_id = ? LIMIT 1');
$stmt->execute([$orderId]);
$payment = $stmt->fetch();

if (!$payment) {
    flash('payment_error', 'İşlem kaydı bulunamadı.', 'danger');
    redirect('aidat.php');
}

// Eğer işlem hâlâ "pending" ise ve bankadan/simülasyondan dönüş parametreleri geldiyse doğrula
if ($payment['status'] === 'pending' && ($_SERVER['REQUEST_METHOD'] === 'POST' || isset($_GET['cb']))) {
    $pos = new VakifBankPos();
    $verification = $pos->verifyCallback($payment, array_merge($_GET, $_POST));

    if ($verification['paid']) {
        $upd = $pdo->prepare(
            'UPDATE payments
             SET status = "paid", bank_result_code = ?, bank_result_message = ?, bank_auth_code = ?, paid_at = ?
             WHERE id = ?'
        );
        $upd->execute([
            $verification['result_code'],
            $verification['message'],
            $verification['auth_code'],
            date('Y-m-d H:i:s'),
            $payment['id'],
        ]);
    } else {
        $upd = $pdo->prepare(
            'UPDATE payments
             SET status = "failed", bank_result_code = ?, bank_result_message = ?
             WHERE id = ?'
        );
        $upd->execute([
            $verification['result_code'],
            $verification['message'],
            $payment['id'],
        ]);
    }

    $stmt->execute([$orderId]);
    $payment = $stmt->fetch();
}

$isPaid = ($payment['status'] === 'paid');
$pageTitle = $isPaid ? 'Ödeme Başarılı - Tahsilat Makbuzu' : 'Ödeme Sonucu';
$activeNav = 'uyeler';

include __DIR__ . '/includes/header.php';
?>

<div class="page-hero">
    <div class="container">
        <h1><?= $isPaid ? 'Ödeme Başarıyla Tamamlandı' : 'Ödeme Durumu' ?></h1>
        <p class="subtitle">İşlem Referans No: <?= e($payment['order_id']) ?></p>
    </div>
</div>

<section class="section">
    <div class="container" style="max-width:760px;">
        <div class="content-card" id="printableReceipt">
            <div style="display:flex; justify-content:space-between; align-items:center; flex-wrap:wrap; gap:16px; padding-bottom:20px; border-bottom:2px solid var(--kasiad-border); margin-bottom:22px;">
                <img src="<?= e(url('assets/images/logo.png')) ?>" alt="KASİAD" style="height:50px; width:auto;">
                <div style="text-align:right;">
                    <div style="font-size:12px; color:var(--kasiad-muted);">ONLINE TAHSİLAT BELGESİ</div>
                    <div style="font-size:16px; font-weight:700; color:var(--kasiad-navy);">#<?= e($payment['order_id']) ?></div>
                </div>
            </div>

            <?php if ($isPaid): ?>
                <div class="alert alert-success">
                    <i class="fa-solid fa-circle-check"></i>
                    <strong>Teşekkür ederiz!</strong> Ödemeniz VakıfBank 3D Secure sistemi üzerinden başarıyla onaylanmıştır.
                </div>
            <?php elseif ($payment['status'] === 'failed'): ?>
                <div class="alert alert-danger">
                    <i class="fa-solid fa-circle-xmark"></i>
                    <strong>Ödeme Tamamlanamadı:</strong> <?= e($payment['bank_result_message'] ?: 'İşlem banka tarafından onaylanmadı.') ?>
                </div>
            <?php else: ?>
                <div class="alert alert-info">
                    <strong>İşlem Beklemede:</strong> Bu ödeme oturumu henüz tamamlanmamış görünüyor.
                </div>
            <?php endif; ?>

            <table class="data-table" style="margin-top:10px;">
                <tbody>
                    <tr>
                        <th style="width:38%;">Üye Firma Ünvanı</th>
                        <td><strong><?= e($payment['company_name']) ?></strong></td>
                    </tr>
                    <tr>
                        <th>Ödemeyi Yapan</th>
                        <td><?= e((string)$payment['payer_name']) ?></td>
                    </tr>
                    <tr>
                        <th>Ödeme Türü / Açıklama</th>
                        <td><?= e($payment['payment_type']) ?><?= !empty($payment['period_note']) ? ' — ' . e($payment['period_note']) : '' ?></td>
                    </tr>
                    <tr>
                        <th>Tahsilat Tutarı</th>
                        <td><strong style="font-size:18px; color:var(--kasiad-red);"><?= e(format_money($payment['amount'])) ?></strong></td>
                    </tr>
                    <tr>
                        <th>Ödeme Kanalı</th>
                        <td>VakıfBank Güvenli Ortak Ödeme<?= $payment['bank_mode'] === 'demo' ? ' (Test Simülasyonu)' : '' ?></td>
                    </tr>
                    <?php if (!empty($payment['bank_auth_code'])): ?>
                        <tr>
                            <th>Banka Onay Kodu</th>
                            <td><code><?= e($payment['bank_auth_code']) ?></code></td>
                        </tr>
                    <?php endif; ?>
                    <?php if (!empty($payment['ptkn'])): ?>
                        <tr>
                            <th>VakıfBank Oturum Kodu (PTKN)</th>
                            <td><code style="font-size:12px;"><?= e($payment['ptkn']) ?></code></td>
                        </tr>
                    <?php endif; ?>
                    <tr>
                        <th>İşlem Tarihi</th>
                        <td><?= e($payment['paid_at'] ?: $payment['created_at']) ?></td>
                    </tr>
                </tbody>
            </table>

            <div style="margin-top:26px; display:flex; gap:12px; flex-wrap:wrap;">
                <?php if ($isPaid): ?>
                    <button type="button" onclick="window.print()" class="btn-kasiad">
                        <i class="fa-solid fa-print"></i> Makbuzu Yazdır / PDF Kaydet
                    </button>
                <?php else: ?>
                    <a href="<?= e(url('aidat.php')) ?>" class="btn-kasiad">
                        <i class="fa-solid fa-rotate-right"></i> Tekrar Ödeme Dene
                    </a>
                <?php endif; ?>
                <a href="<?= e(url('index.php')) ?>" class="btn-outline-dark">Anasayfaya Dön</a>
            </div>
        </div>
    </div>
</section>

<?php include __DIR__ . '/includes/footer.php'; ?>
