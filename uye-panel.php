<?php
declare(strict_types=1);

require_once __DIR__ . '/includes/helpers.php';

$member = current_member();
if (!$member) {
    redirect('uye-giris.php');
}

$pdo = db();
$alert = null;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!verify_csrf()) {
        $alert = ['type' => 'danger', 'msg' => 'Güvenlik doğrulaması başarısız oldu.'];
    } else {
        $rep = trim((string)($_POST['representative_name'] ?? ''));
        $phone = trim((string)($_POST['phone'] ?? ''));
        $website = trim((string)($_POST['website'] ?? ''));
        $address = trim((string)($_POST['address'] ?? ''));
        $newPass = (string)($_POST['new_password'] ?? '');

        $stmt = $pdo->prepare('UPDATE members SET representative_name = ?, phone = ?, website = ?, address = ? WHERE id = ?');
        $stmt->execute([$rep, $phone, $website, $address, $member['id']]);

        if ($newPass !== '') {
            if (strlen($newPass) < 6) {
                $alert = ['type' => 'danger', 'msg' => 'Bilgiler güncellendi ancak yeni şifre en az 6 karakter olmalıdır.'];
            } else {
                $pdo->prepare('UPDATE members SET password_hash = ? WHERE id = ?')
                    ->execute([password_hash($newPass, PASSWORD_DEFAULT), $member['id']]);
                $alert = ['type' => 'success', 'msg' => 'Firma profiliniz ve şifreniz başarıyla güncellendi.'];
            }
        } else {
            $alert = ['type' => 'success', 'msg' => 'Firma rehber bilgileriniz başarıyla güncellendi.'];
        }
        $member = current_member();
    }
}

$payStmt = $pdo->prepare('SELECT * FROM payments WHERE member_id = ? OR (email != "" AND email = ?) ORDER BY created_at DESC LIMIT 20');
$payStmt->execute([$member['id'], (string)$member['email']]);
$myPayments = $payStmt->fetchAll();

$pageTitle = 'Üye Panelim';
$activeNav = 'uyeler';

include __DIR__ . '/includes/header.php';
?>

<div class="page-hero">
    <div class="container" style="display:flex; justify-content:space-between; align-items:center; flex-wrap:wrap; gap:16px;">
        <div>
            <h1><?= e($member['company_name']) ?></h1>
            <p class="subtitle">KASİAD Kurumsal Üye Portalı — Sektör: <?= e($member['sector']) ?></p>
        </div>
        <div style="display:flex; gap:10px;">
            <a href="<?= e(url('aidat.php')) ?>" class="btn-kasiad">
                <i class="fa-regular fa-credit-card"></i> Online Aidat Öde
            </a>
            <a href="<?= e(url('uye-cikis.php')) ?>" class="btn-outline-light">
                <i class="fa-solid fa-arrow-right-from-bracket"></i> Çıkış
            </a>
        </div>
    </div>
</div>

<section class="section">
    <div class="container split-grid equal">
        <div class="content-card">
            <h3 style="margin-top:0; color:var(--kasiad-navy);">Firma Rehber Bilgilerim</h3>
            <?php if ($alert): ?>
                <div class="alert alert-<?= e($alert['type']) ?>"><?= e($alert['msg']) ?></div>
            <?php endif; ?>

            <form method="post" action="<?= e(url('uye-panel.php')) ?>">
                <?= csrf_field() ?>
                <div class="form-group">
                    <label class="form-label">Firma Ünvanı</label>
                    <input type="text" class="form-control" value="<?= e($member['company_name']) ?>" disabled>
                </div>
                <div class="form-group">
                    <label class="form-label">Firma Temsilcisi (Ad Soyad)</label>
                    <input type="text" name="representative_name" class="form-control" value="<?= e((string)$member['representative_name']) ?>">
                </div>
                <div class="form-group">
                    <label class="form-label">Telefon</label>
                    <input type="text" name="phone" class="form-control" value="<?= e((string)$member['phone']) ?>" placeholder="+90 344 ...">
                </div>
                <div class="form-group">
                    <label class="form-label">Web Sitesi</label>
                    <input type="text" name="website" class="form-control" value="<?= e((string)$member['website']) ?>" placeholder="https://...">
                </div>
                <div class="form-group">
                    <label class="form-label">Adres</label>
                    <textarea name="address" rows="2" class="form-control"><?= e((string)$member['address']) ?></textarea>
                </div>
                <div class="form-group">
                    <label class="form-label">Yeni Şifre Belirle (Değiştirmek istemiyorsanız boş bırakın)</label>
                    <input type="password" name="new_password" class="form-control" placeholder="En az 6 karakter">
                </div>
                <button type="submit" class="btn-kasiad">Bilgilerimi Güncelle</button>
            </form>
        </div>

        <div class="content-card">
            <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:18px; flex-wrap:wrap; gap:10px;">
                <h3 style="margin:0; color:var(--kasiad-navy);">Aidat Bilgisi &amp; Ödeme Geçmişim</h3>
                <?php
                $memberDuesVal = (float)($member['annual_dues'] ?? 0) > 0
                    ? (float)$member['annual_dues']
                    : (float)get_setting('default_annual_dues', '');
                ?>
                <span style="background:var(--kasiad-red-soft); color:var(--kasiad-red); padding:6px 12px; border-radius:6px; font-weight:700; font-size:13px;">
                    <?= $memberDuesVal > 0 ? 'Tanımlı Aidat: ' . e(format_money($memberDuesVal)) : 'Online Ödeme: Tutarı Siz Seçin' ?>
                </span>
            </div>

            <?php if (empty($myPayments)): ?>
                <p style="color:var(--kasiad-muted); font-size:14px;">Henüz online sistem üzerinden kayıtlı bir ödeme işleminiz bulunmuyor.</p>
                <a href="<?= e(url('aidat.php')) ?>" class="btn-kasiad">
                    <i class="fa-solid fa-shield-halved"></i> VakıfBank ile Aidat Öde
                </a>
            <?php else: ?>
                <div class="table-responsive">
                    <table class="data-table">
                        <thead>
                            <tr>
                                <th>Sipariş No</th>
                                <th>Tür</th>
                                <th>Tutar</th>
                                <th>Durum</th>
                                <th>Tarih</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($myPayments as $pay): ?>
                                <tr>
                                    <td>
                                        <a href="<?= e(url('odeme-sonuc.php?order=' . urlencode($pay['order_id']))) ?>" style="color:var(--kasiad-red); font-weight:600;">
                                            <?= e($pay['order_id']) ?>
                                        </a>
                                    </td>
                                    <td><?= e($pay['payment_type']) ?></td>
                                    <td><strong><?= e(format_money($pay['amount'])) ?></strong></td>
                                    <td>
                                        <?php if ($pay['status'] === 'paid'): ?>
                                            <span style="color:#067647; font-weight:600;">Ödendi</span>
                                        <?php elseif ($pay['status'] === 'failed'): ?>
                                            <span style="color:#b42318; font-weight:600;">Başarısız</span>
                                        <?php else: ?>
                                            <span style="color:#b54708; font-weight:600;">Bekliyor</span>
                                        <?php endif; ?>
                                    </td>
                                    <td><?= e(format_date($pay['created_at'])) ?></td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            <?php endif; ?>
        </div>
    </div>
</section>

<?php include __DIR__ . '/includes/footer.php'; ?>
