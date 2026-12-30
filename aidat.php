<?php
declare(strict_types=1);

require_once __DIR__ . '/includes/VakifBankPos.php';

$pdo = db();
$member = current_member();
$pos = new VakifBankPos();

// Datalist için üye firma listesi
$memberCompanies = $pdo->query('SELECT company_name FROM members WHERE is_active = 1 ORDER BY company_name ASC')->fetchAll(PDO::FETCH_COLUMN);

$rawDefaultDues = $member && (float)($member['annual_dues'] ?? 0) > 0
    ? (float)$member['annual_dues']
    : (float)get_setting('default_annual_dues', '');
$defaultAmount = $rawDefaultDues > 0 ? number_format($rawDefaultDues, 2, '.', '') : '';
$flashAlert = flash('payment_error');

$pageTitle = 'Online Aidat ve Katkı Ödeme';
$activeNav = 'uyeler';

include __DIR__ . '/includes/header.php';
?>

<div class="page-hero">
    <div class="container">
        <h1>Aidat Ödeme</h1>
        <p class="subtitle">VakıfBank 3D Secure Güvenli Ortak Ödeme Sistemi ile Online Tahsilat</p>
        <ul class="breadcrumb">
            <li><a href="<?= e(url('index.php')) ?>">Anasayfa</a></li>
            <li><a href="<?= e(url('uyeler.php')) ?>">Üyeler</a></li>
            <li>Aidat Ödeme</li>
        </ul>
    </div>
</div>

<section class="section">
    <div class="container split-grid payment-layout">
        <div class="content-card">
            <h2 style="margin-top:0; font-size:22px; color:var(--kasiad-navy);">Üyelik Aidatı &amp; Online Ödeme Formu</h2>
            <p style="font-size:13.5px; color:var(--kasiad-muted); margin-bottom:22px;">
                Bilgilerinizi girip <strong>"VakıfBank Güvenli Ödeme Sayfasına İlerle"</strong> butonuna tıkladığınızda, kart bilgileriniz sitemizde hiç istenmeden doğrudan <code>guvenliodeme.vakifbank.com.tr</code> ekranına yönlendirilirsiniz.
            </p>

            <?php if ($flashAlert): ?>
                <div class="alert alert-<?= e($flashAlert['type']) ?>"><?= e($flashAlert['message']) ?></div>
            <?php endif; ?>

            <?php if ($pos->getMode() === 'demo'): ?>
                <div class="alert alert-info">
                    <i class="fa-solid fa-circle-info"></i>
                    <strong>Test / Simülasyon Modu Aktif:</strong> Şu an sistem demo modundadır; ödeme başlattığınızda VakıfBank <code>PTKN</code> yönlendirme simülasyon ekranını uçtan uca test edebilirsiniz. Canlı POS bilgileri girildiğinde doğrudan <code>guvenliodeme.vakifbank.com.tr</code> adresine yönlendirecektir.
                </div>
            <?php endif; ?>

            <form method="post" action="<?= e(url('odeme-baslat.php')) ?>">
                <?= csrf_field() ?>
                <!-- Bot koruması (honeypot) -->
                <div style="position:absolute; left:-9999px;" aria-hidden="true">
                    <label for="payment_website">Web sitesi</label>
                    <input type="text" id="payment_website" name="website" tabindex="-1" autocomplete="off">
                </div>
                <div class="form-grid">
                    <div class="form-group full">
                        <label class="form-label">Üye Firma Ünvanı *</label>
                        <input
                            type="text"
                            name="company_name"
                            list="kasiadMemberList"
                            class="form-control"
                            required
                            value="<?= e($member['company_name'] ?? '') ?>"
                            placeholder="Firma ünvanınızı yazın veya listeden seçin">
                        <datalist id="kasiadMemberList">
                            <?php foreach ($memberCompanies as $comp): ?>
                                <option value="<?= e((string)$comp) ?>"></option>
                            <?php endforeach; ?>
                        </datalist>
                    </div>

                    <div class="form-group">
                        <label class="form-label">Ödemeyi Yapan Ad Soyad *</label>
                        <input
                            type="text"
                            name="payer_name"
                            class="form-control"
                            required
                            value="<?= e($member['representative_name'] ?? '') ?>"
                            placeholder="Ad Soyad">
                    </div>

                    <div class="form-group">
                        <label class="form-label">Ödeme Türü *</label>
                        <select name="payment_type" class="form-control" required>
                            <option value="Üyelik Aidatı">Yıllık Üyelik Aidatı</option>
                            <option value="Giriş Aidatı">Yeni Üyelik Giriş Aidatı</option>
                            <option value="Proje / Bağış Katkısı">Proje / Bağış Katkı Payı</option>
                            <option value="Etkinlik Katılımı">Etkinlik / Zirve Katılım Bedeli</option>
                        </select>
                    </div>

                    <div class="form-group">
                        <label class="form-label">E-Posta Adresi *</label>
                        <input
                            type="email"
                            name="email"
                            class="form-control"
                            required
                            value="<?= e($member['email'] ?? '') ?>"
                            placeholder="muhasebe@firma.com.tr">
                    </div>

                    <div class="form-group">
                        <label class="form-label">Telefon Numarası *</label>
                        <input
                            type="text"
                            name="phone"
                            class="form-control"
                            required
                            value="<?= e($member['phone'] ?? '') ?>"
                            placeholder="05xx xxx xx xx">
                    </div>

                    <div class="form-group">
                        <label class="form-label" for="payment_amount">Ödenecek Tutar (TL) *</label>
                        <input
                            id="payment_amount"
                            type="number"
                            name="amount"
                            step="0.01"
                            min="1"
                            max="5000000"
                            class="form-control"
                            required
                            value="<?= e($defaultAmount) ?>"
                            placeholder="Ödenecek tutarı yazın">
                    </div>

                    <div class="form-group">
                        <label class="form-label" for="payment_period_note">Dönem / Açıklama</label>
                        <input
                            id="payment_period_note"
                            type="text"
                            name="period_note"
                            class="form-control"
                            value="<?= date('Y') ?> Yılı Üyelik Aidatı"
                            placeholder="Örn: 2026 Yılı Aidat Ödemesi">
                    </div>

                    <div class="form-group full">
                        <label class="form-label" for="payment_member_no">Üye Numarası (Varsa)</label>
                        <input
                            id="payment_member_no"
                            type="text"
                            name="member_number"
                            class="form-control"
                            placeholder="Örn: KSD-0042">
                    </div>

                    <div class="form-group full">
                        <label style="display:flex; align-items:flex-start; gap:10px; font-size:13px; color:var(--kasiad-muted); cursor:pointer;">
                            <input type="checkbox" name="consent" value="1" required style="margin-top:3px;">
                            <span>Girilen bilgilerin doğruluğunu ve ödemenin VakıfBank 3D Secure Güvenli Ortak Ödeme sayfası üzerinden tek çekim olarak gerçekleştirileceğini onaylıyorum.</span>
                        </label>
                    </div>
                </div>

                <button type="submit" class="btn-kasiad" style="width:100%; padding:15px 24px; font-size:15px; margin-top:8px;">
                    <i class="fa-solid fa-lock"></i> VakıfBank Güvenli Ödeme Sayfasına İlerle
                </button>
            </form>
        </div>

        <aside>
            <div class="vakif-card">
                <div class="vakif-badge">
                    <i class="fa-solid fa-shield-halved"></i> VAKIFBANK ORTAK ÖDEME (3D SECURE)
                </div>
                <h3 style="margin:0 0 10px; font-size:19px; color:#fff;">Güvenli Ödeme Nasıl Çalışır?</h3>
                <p style="font-size:13.5px; color:rgba(255,255,255,0.82); margin:0;">
                    KASİAD online tahsilat sistemi, kart bilgilerinizi kendi sunucusunda <strong>kesinlikle talep etmez ve saklamaz</strong>.
                </p>

                <ul class="vakif-steps">
                    <li>
                        <span class="vakif-step-num">1</span>
                        <span>Firma ve tutar bilgilerinizi girip ödemeyi başlatırsınız.</span>
                    </li>
                    <li>
                        <span class="vakif-step-num">2</span>
                        <span>Sistemimiz işleme özel tek kullanımlık <code>PTKN</code> güvenlik anahtarı oluşturarak sizi <strong>guvenliodeme.vakifbank.com.tr</strong> adresine yönlendirir.</span>
                    </li>
                    <li>
                        <span class="vakif-step-num">3</span>
                        <span>Kart bilgilerinizi ve 3D Secure SMS şifrenizi doğrudan VakıfBank sayfasında girersiniz.</span>
                    </li>
                    <li>
                        <span class="vakif-step-num">4</span>
                        <span>Ödeme tamamlandığında otomatik olarak sitemize döner ve resmi ödeme makbuzunuzu görüntüleyebilirsiniz.</span>
                    </li>
                </ul>

                <div style="margin-top:22px; padding-top:16px; border-top:1px solid rgba(255,255,255,0.14); font-size:12.5px; color:rgba(255,255,255,0.75);">
                    <strong>Desteklenen Kartlar:</strong> Tüm bankaların Visa, Mastercard, Troy kredi ve banka kartları.
                </div>
            </div>

            <div class="sidebar-card" style="margin-top:20px;">
                <h3 class="sidebar-title">Sorularınız İçin</h3>
                <p style="font-size:13.5px; color:var(--kasiad-muted); margin:0;">
                    Aidat tutarı mutabakatı veya havale/EFT bilgileri için Genel Sekreterliğimize <strong><?= e(get_setting('contact_phone')) ?></strong> numaralı telefondan ulaşabilirsiniz.
                </p>
            </div>
        </aside>
    </div>
</section>

<?php include __DIR__ . '/includes/footer.php'; ?>
