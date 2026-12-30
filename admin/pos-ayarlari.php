<?php
declare(strict_types=1);

require_once __DIR__ . '/includes/layout.php';

$alert = null;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!verify_csrf()) {
        $alert = ['type' => 'danger', 'msg' => 'Güvenlik doğrulaması başarısız oldu.'];
    } else {
        $keys = [
            'vakifbank_mode',
            'vakifbank_api_type',
            'vakifbank_merchant_id',
            'vakifbank_terminal_id',
            'vakifbank_live_register_url',
            'vakifbank_live_query_url',
            'vakifbank_live_secure_url',
            'default_annual_dues',
        ];
        foreach ($keys as $k) {
            if (isset($_POST[$k])) {
                set_setting($k, trim((string)$_POST[$k]));
            }
        }
        $newPass = trim((string)($_POST['vakifbank_password'] ?? ''));
        if ($newPass !== '') {
            set_setting('vakifbank_password', $newPass);
        }
        $alert = ['type' => 'success', 'msg' => 'VakıfBank Sanal POS ayarları başarıyla kaydedildi.'];
    }
}

$mode = get_setting('vakifbank_mode', 'demo');
$apiType = get_setting('vakifbank_api_type', 'common_payment');
$hasPassword = get_setting('vakifbank_password', '') !== '';

admin_header('Aidat Tutarı ve VakıfBank POS Ayarları', 'pos');
?>

<div class="sub-tabs">
    <a href="<?= e(url('admin/odemeler.php')) ?>" class="btn btn-secondary">Gelen Tahsilatlar</a>
    <a href="<?= e(url('admin/pos-ayarlari.php')) ?>" class="btn btn-primary">Aidat Tutarı &amp; VakıfBank POS Ayarları</a>
</div>

<?php if ($alert): ?>
    <div class="alert alert-<?= e($alert['type']) ?>"><?= e($alert['msg']) ?></div>
<?php endif; ?>

<div class="card">
    <h3 style="margin-top:0;">VakıfBank Güvenli Ortak Ödeme (PTKN) Yapılandırması</h3>
    <p style="color:var(--muted); font-size:13px; margin-bottom:20px;">
        VakıfBank'tan aldığınız <strong>Üye İşyeri Numarası (HostMerchantId)</strong>, <strong>Terminal Numarası (HostTerminalId)</strong> ve <strong>Sanal POS Şifresini</strong> girip çalışma modunu <strong>Canlı (Live)</strong> olarak seçtiğinizde, aidat ödemeleri doğrudan <code>https://guvenliodeme.vakifbank.com.tr/CommonPayment/SecurePayment?PTKN=...</code> ekranına yönlendirilir.
    </p>

    <form method="post">
        <?= csrf_field() ?>
        <div class="form-grid">
            <div class="form-group">
                <label class="form-label">Çalışma Modu</label>
                <select name="vakifbank_mode" class="form-control">
                    <option value="demo" <?= $mode === 'demo' ? 'selected' : '' ?>>Demo / Simülasyon Modu (Şifresiz Akış Testi)</option>
                    <option value="test" <?= $mode === 'test' ? 'selected' : '' ?>>VakıfBank Test Ortamı (cptest.vakifbank.com.tr)</option>
                    <option value="live" <?= $mode === 'live' ? 'selected' : '' ?>>Canlı Ortam (guvenliodeme.vakifbank.com.tr)</option>
                </select>
            </div>

            <div class="form-group">
                <label class="form-label">VakıfBank Servis Protokolü</label>
                <select name="vakifbank_api_type" class="form-control">
                    <option value="common_payment" <?= $apiType === 'common_payment' ? 'selected' : '' ?>>PayFlex Ortak Ödeme (RegisterTransaction → SecurePayment?PTKN=)</option>
                    <option value="apigateway" <?= $apiType === 'apigateway' ? 'selected' : '' ?>>VakıfBank API Gateway (CreateToken → SecurePayment?PTKN=)</option>
                </select>
            </div>

            <div class="form-group">
                <label class="form-label">Üye İşyeri Numarası (HostMerchantId)</label>
                <input type="text" name="vakifbank_merchant_id" class="form-control" value="<?= e(get_setting('vakifbank_merchant_id')) ?>" placeholder="Örn: 000000000012345">
            </div>

            <div class="form-group">
                <label class="form-label">Terminal Numarası (HostTerminalId)</label>
                <input type="text" name="vakifbank_terminal_id" class="form-control" value="<?= e(get_setting('vakifbank_terminal_id')) ?>" placeholder="Örn: VP000123">
            </div>

            <div class="form-group">
                <label class="form-label">Sanal POS İşyeri Şifresi (MerchantPassword)</label>
                <input type="password" name="vakifbank_password" class="form-control" placeholder="<?= $hasPassword ? '•••••••• (Kayıtlı - değiştirmek için yeni şifre girin)' : 'Sanal POS şifrenizi girin' ?>">
            </div>

            <div class="form-group">
                <label class="form-label">Varsayılan Aidat Tutarı (TL — Boş bırakılırsa tutarı üye girer)</label>
                <input type="number" step="0.01" min="0" name="default_annual_dues" class="form-control" value="<?= e(get_setting('default_annual_dues', '')) ?>" placeholder="Serbest tutar için boş bırakın">
            </div>

            <div class="form-group full">
                <label class="form-label">Canlı Ortak Ödeme Yönlendirme Adresi (UI URL)</label>
                <input type="text" name="vakifbank_live_secure_url" class="form-control" value="<?= e(get_setting('vakifbank_live_secure_url', 'https://guvenliodeme.vakifbank.com.tr/CommonPayment/SecurePayment?PTKN=')) ?>">
            </div>

            <div class="form-group">
                <label class="form-label">Canlı Token Kayıt Servisi (RegisterTransaction URL)</label>
                <input type="text" name="vakifbank_live_register_url" class="form-control" value="<?= e(get_setting('vakifbank_live_register_url', 'https://cpweb.vakifbank.com.tr/CommonPayment/api/RegisterTransaction')) ?>">
            </div>

            <div class="form-group">
                <label class="form-label">Canlı İşlem Doğrulama Servisi (VposTransaction URL)</label>
                <input type="text" name="vakifbank_live_query_url" class="form-control" value="<?= e(get_setting('vakifbank_live_query_url', 'https://cpweb.vakifbank.com.tr/CommonPayment/api/VposTransaction')) ?>">
            </div>
        </div>

        <button type="submit" class="btn btn-primary">
            <i class="fa-solid fa-floppy-disk"></i> POS Ayarlarını Kaydet
        </button>
    </form>
</div>

<div class="card" style="background:#f8fafc;">
    <h4 style="margin-top:0;">Banka Paneline Tanımlanacak Dönüş Adresleri ve Notlar</h4>
    <ul style="margin:0; padding-left:18px; line-height:1.8; font-size:13px; color:var(--text);">
        <li><strong>Başarılı / Hatalı Dönüş Adresi:</strong> Sistem otomatik olarak <code><?= e(url('odeme-sonuc.php')) ?></code> adresini bankaya iletir.</li>
        <li><strong>Sunucu IP Tanımı (Whitelist):</strong> VakıfBank Sanal POS Yönetim Panelinde sunucu IP kısıtlaması açıksa, yeni hosting sunucunuzun çıkış IP adresini VakıfBank paneline eklemeyi unutmayın.</li>
        <li><strong>SSL Sertifikası:</strong> Canlı ortamda VakıfBank yalnızca <code>https://</code> üzerinden gelen dönüş adreslerini kabul eder (cPanel AutoSSL / Let's Encrypt aktif olmalıdır).</li>
    </ul>
</div>

<?php admin_footer(); ?>
