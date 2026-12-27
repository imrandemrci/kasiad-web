<?php
/**
 * VakıfBank Güvenli Ortak Ödeme (CommonPayment/SecurePayment?PTKN=...) Demo Simülasyon Ekranı
 * Yalnızca Admin panelinde POS Modu = 'demo' seçili olduğunda test amacıyla çalışır.
 */

declare(strict_types=1);

require_once __DIR__ . '/includes/VakifBankPos.php';

$pos = new VakifBankPos();
if ($pos->getMode() !== 'demo') {
    redirect('aidat.php');
}

$ptkn = trim((string)($_GET['PTKN'] ?? ''));
if ($ptkn === '') {
    redirect('aidat.php');
}

$stmt = db()->prepare('SELECT * FROM payments WHERE ptkn = ? AND status = "pending" LIMIT 1');
$stmt->execute([$ptkn]);
$payment = $stmt->fetch();

if (!$payment) {
    flash('payment_error', 'Geçersiz veya süresi dolmuş ödeme oturumu (PTKN). Lütfen yeniden ödeme başlatın.', 'danger');
    redirect('aidat.php');
}

$sigSuccess = hash_hmac('sha256', $payment['order_id'] . '|' . $ptkn . '|success', csrf_token());
$sigFail = hash_hmac('sha256', $payment['order_id'] . '|' . $ptkn . '|fail', csrf_token());
?>
<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>VakıfBank Ortak Ödeme Simülasyonu | PTKN=<?= e($ptkn) ?></title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        body {
            margin: 0;
            font-family: 'Poppins', sans-serif;
            background: #f2f4f8;
            color: #1d2433;
            display: flex;
            align-items: center;
            justify-content: center;
            min-height: 100vh;
            padding: 20px;
        }
        .sim-box {
            background: #fff;
            max-width: 540px;
            width: 100%;
            border-radius: 14px;
            box-shadow: 0 16px 40px rgba(0, 0, 0, 0.1);
            overflow: hidden;
            border: 1px solid #e2e6ef;
        }
        .sim-header {
            background: #f5b301;
            color: #141926;
            padding: 20px 26px;
            display: flex;
            align-items: center;
            justify-content: space-between;
        }
        .sim-header h1 {
            margin: 0;
            font-size: 17px;
            font-weight: 700;
        }
        .sim-body {
            padding: 26px;
        }
        .url-preview {
            background: #141926;
            color: #9ef0b3;
            font-family: monospace;
            font-size: 12px;
            padding: 12px 14px;
            border-radius: 8px;
            word-break: break-all;
            margin-bottom: 18px;
        }
        .row {
            display: flex;
            justify-content: space-between;
            padding: 9px 0;
            border-bottom: 1px solid #eef0f5;
            font-size: 14px;
        }
        .btn {
            width: 100%;
            padding: 13px 18px;
            border: none;
            border-radius: 8px;
            font-family: inherit;
            font-size: 14px;
            font-weight: 600;
            cursor: pointer;
            margin-top: 10px;
        }
        .btn-approve {
            background: #0d8a4e;
            color: #fff;
        }
        .btn-reject {
            background: #fef3f2;
            color: #b42318;
            border: 1px solid #fecdca;
        }
    </style>
</head>
<body>
    <div class="sim-box">
        <div class="sim-header">
            <h1>VakıfBank Ortak Ödeme (Demo Simülasyon)</h1>
            <span style="font-size:11px; font-weight:700; background:#141926; color:#fff; padding:4px 9px; border-radius:4px;">3D SECURE</span>
        </div>
        <div class="sim-body">
            <div style="font-size:12.5px; color:#5a6270; margin-bottom:8px;">Canlı modda yönlendirilecek gerçek banka URL yapısı:</div>
            <div class="url-preview">
                https://guvenliodeme.vakifbank.com.tr/CommonPayment/SecurePayment?PTKN=<?= e($ptkn) ?>
            </div>

            <div class="row"><span>Üye İşyeri:</span><strong>KASİAD</strong></div>
            <div class="row"><span>İşlem / Sipariş No:</span><strong><?= e($payment['order_id']) ?></strong></div>
            <div class="row"><span>Üye Firma:</span><strong><?= e($payment['company_name']) ?></strong></div>
            <div class="row"><span>Ödeme Türü:</span><strong><?= e($payment['payment_type']) ?></strong></div>
            <div class="row"><span>Tahsilat Tutarı:</span><strong style="color:#D83434; font-size:16px;"><?= e(format_money($payment['amount'])) ?></strong></div>

            <form method="post" action="<?= e(url('odeme-sonuc.php?order=' . urlencode($payment['order_id']))) ?>" style="margin-top:16px;">
                <input type="hidden" name="sim_result" value="success">
                <input type="hidden" name="sim_sig" value="<?= e($sigSuccess) ?>">
                <button type="submit" class="btn btn-approve">3D Secure Onayla (Başarılı Ödeme Testi)</button>
            </form>

            <form method="post" action="<?= e(url('odeme-sonuc.php?order=' . urlencode($payment['order_id']))) ?>">
                <input type="hidden" name="sim_result" value="fail">
                <input type="hidden" name="sim_sig" value="<?= e($sigFail) ?>">
                <button type="submit" class="btn btn-reject">İptal / Başarısız Ödeme Testi</button>
            </form>
        </div>
    </div>
</body>
</html>
