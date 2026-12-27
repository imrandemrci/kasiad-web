<?php
declare(strict_types=1);

require_once __DIR__ . '/includes/helpers.php';

$pdo = db();
$alert = null;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!verify_csrf()) {
        $alert = ['type' => 'danger', 'msg' => 'Güvenlik doğrulaması başarısız oldu. Lütfen sayfayı yenileyip tekrar deneyin.'];
    } else {
        $fullName = trim((string)($_POST['full_name'] ?? ''));
        $email = trim((string)($_POST['email'] ?? ''));
        $phone = trim((string)($_POST['phone'] ?? ''));
        $subject = trim((string)($_POST['subject'] ?? ''));
        $message = trim((string)($_POST['message'] ?? ''));

        if ($fullName === '' || $email === '' || $message === '') {
            $alert = ['type' => 'danger', 'msg' => 'Lütfen Ad Soyad, E-Posta ve Mesaj alanlarını doldurun.'];
        } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $alert = ['type' => 'danger', 'msg' => 'Lütfen geçerli bir e-posta adresi girin.'];
        } else {
            $stmt = $pdo->prepare(
                'INSERT INTO contact_messages (full_name, email, phone, subject, message) VALUES (?, ?, ?, ?, ?)'
            );
            $stmt->execute([$fullName, $email, $phone, $subject, $message]);
            $alert = ['type' => 'success', 'msg' => 'Mesajınız başarıyla iletildi. Genel sekreterliğimiz en kısa sürede dönüş yapacaktır.'];
        }
    }
}

$pageTitle = 'İletişim';
$activeNav = 'iletisim';

include __DIR__ . '/includes/header.php';
?>

<div class="page-hero">
    <div class="container">
        <h1>İletişim</h1>
        <p class="subtitle">KASİAD Genel Merkezi İletişim Bilgileri ve Bize Ulaşın Formu</p>
        <ul class="breadcrumb">
            <li><a href="<?= e(url('index.php')) ?>">Anasayfa</a></li>
            <li>İletişim</li>
        </ul>
    </div>
</div>

<section class="section">
    <div class="container" style="display:grid; grid-template-columns: 1fr 1.25fr; gap:32px; align-items:start;">
        <div class="content-card">
            <h3 style="margin-top:0; color:var(--kasiad-navy);">Merkez İletişim Bilgileri</h3>
            <p style="color:var(--kasiad-muted); font-size:14px;">
                Dernek merkezimizle görüş, öneri, üyelik ve iş birliği talepleriniz için doğrudan iletişime geçebilirsiniz.
            </p>

            <div style="margin-top:22px; display:flex; flex-direction:column; gap:18px;">
                <div style="display:flex; gap:14px;">
                    <div class="initiative-icon" style="flex-shrink:0;"><i class="fa-solid fa-location-dot"></i></div>
                    <div>
                        <div style="font-weight:700; color:var(--kasiad-navy);">Adres</div>
                        <div style="font-size:14px; color:var(--kasiad-muted);"><?= nl2br(e(get_setting('contact_address'))) ?></div>
                    </div>
                </div>

                <div style="display:flex; gap:14px;">
                    <div class="initiative-icon" style="flex-shrink:0;"><i class="fa-solid fa-phone"></i></div>
                    <div>
                        <div style="font-weight:700; color:var(--kasiad-navy);">Telefon &amp; Faks</div>
                        <div style="font-size:14px; color:var(--kasiad-muted);">
                            Tel: <a href="tel:<?= e(preg_replace('/\s+/', '', get_setting('contact_phone'))) ?>"><?= e(get_setting('contact_phone')) ?></a><br>
                            Faks: <?= e(get_setting('contact_fax')) ?>
                        </div>
                    </div>
                </div>

                <div style="display:flex; gap:14px;">
                    <div class="initiative-icon" style="flex-shrink:0;"><i class="fa-regular fa-envelope"></i></div>
                    <div>
                        <div style="font-weight:700; color:var(--kasiad-navy);">E-Posta</div>
                        <div style="font-size:14px; color:var(--kasiad-muted);">
                            <a href="mailto:<?= e(get_setting('contact_email')) ?>"><?= e(get_setting('contact_email')) ?></a>
                        </div>
                    </div>
                </div>
            </div>

            <div style="margin-top:24px; border-radius:10px; overflow:hidden; border:1px solid var(--kasiad-border);">
                <iframe
                    title="KASİAD Harita"
                    src="https://www.google.com/maps?q=Bah%C3%A7elievler+Mahallesi+100.+Y%C4%B1l+Caddesi+No:19+Dulkadiro%C4%9Flu+Kahramanmara%C5%9F&output=embed"
                    width="100%"
                    height="230"
                    style="border:0; display:block;"
                    loading="lazy"></iframe>
            </div>
        </div>

        <div class="content-card">
            <h3 style="margin-top:0; color:var(--kasiad-navy);">İletişim Formu</h3>
            <?php if ($alert): ?>
                <div class="alert alert-<?= e($alert['type']) ?>"><?= e($alert['msg']) ?></div>
            <?php endif; ?>

            <form method="post" action="<?= e(url('iletisim.php')) ?>">
                <?= csrf_field() ?>
                <div class="form-grid">
                    <div class="form-group">
                        <label class="form-label">Adınız Soyadınız *</label>
                        <input type="text" name="full_name" class="form-control" required placeholder="Ad Soyad">
                    </div>
                    <div class="form-group">
                        <label class="form-label">E-Posta Adresiniz *</label>
                        <input type="email" name="email" class="form-control" required placeholder="ornek@firma.com">
                    </div>
                    <div class="form-group">
                        <label class="form-label">Telefon Numaranız</label>
                        <input type="text" name="phone" class="form-control" placeholder="05xx xxx xx xx">
                    </div>
                    <div class="form-group">
                        <label class="form-label">Konu</label>
                        <input type="text" name="subject" class="form-control" placeholder="Mesaj konusu">
                    </div>
                    <div class="form-group full">
                        <label class="form-label">Mesajınız *</label>
                        <textarea name="message" rows="5" class="form-control" required placeholder="İletmek istediğiniz mesajı yazınız..."></textarea>
                    </div>
                </div>
                <button type="submit" class="btn-kasiad">
                    <i class="fa-regular fa-paper-plane"></i> Mesajı Gönder
                </button>
            </form>
        </div>
    </div>
</section>

<?php include __DIR__ . '/includes/footer.php'; ?>
