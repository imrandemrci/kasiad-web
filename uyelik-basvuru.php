<?php
declare(strict_types=1);

require_once __DIR__ . '/includes/helpers.php';

$pdo = db();
$alert = null;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!verify_csrf()) {
        $alert = ['type' => 'danger', 'msg' => 'Güvenlik doğrulaması başarısız oldu. Lütfen tekrar deneyin.'];
    } else {
        $company = trim((string)($_POST['company_name'] ?? ''));
        $rep = trim((string)($_POST['representative_name'] ?? ''));
        $role = trim((string)($_POST['title_role'] ?? ''));
        $sector = trim((string)($_POST['sector'] ?? 'Sanayi & Ticaret'));
        $taxOffice = trim((string)($_POST['tax_office'] ?? ''));
        $taxNo = trim((string)($_POST['tax_number'] ?? ''));
        $empCount = trim((string)($_POST['employee_count'] ?? ''));
        $email = trim((string)($_POST['email'] ?? ''));
        $phone = trim((string)($_POST['phone'] ?? ''));
        $website = trim((string)($_POST['website'] ?? ''));
        $address = trim((string)($_POST['address'] ?? ''));
        $refs = trim((string)($_POST['reference_members'] ?? ''));
        $notes = trim((string)($_POST['notes'] ?? ''));

        if ($company === '' || $rep === '' || $email === '' || $phone === '') {
            $alert = ['type' => 'danger', 'msg' => 'Lütfen Firma Ünvanı, Yetkili Ad Soyad, E-Posta ve Telefon alanlarını eksiksiz doldurun.'];
        } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $alert = ['type' => 'danger', 'msg' => 'Lütfen geçerli bir kurumsal e-posta adresi girin.'];
        } else {
            $stmt = $pdo->prepare(
                'INSERT INTO membership_applications
                 (company_name, representative_name, title_role, sector, tax_office, tax_number, employee_count, email, phone, website, address, reference_members, notes)
                 VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)'
            );
            $stmt->execute([
                $company, $rep, $role, $sector, $taxOffice, $taxNo, $empCount, $email, $phone, $website, $address, $refs, $notes,
            ]);
            $alert = [
                'type' => 'success',
                'msg' => 'Kurumsal üyelik ön başvurunuz başarıyla alınmıştır. Üye İlişkileri Çalışma Grubumuz ve Genel Sekreterliğimiz başvurunuzu inceleyerek sizinle iletişime geçecektir.',
            ];
        }
    }
}

$pageStmt = $pdo->prepare('SELECT content FROM pages WHERE slug = ? LIMIT 1');
$pageStmt->execute(['nasil-uye-olurum']);
$howToContent = (string)($pageStmt->fetchColumn() ?: '');

$pageTitle = 'Nasıl Üye Olurum & Kurumsal Ön Başvuru';
$activeNav = 'uyeler';

include __DIR__ . '/includes/header.php';
?>

<div class="page-hero">
    <div class="container">
        <h1>Nasıl Üye Olurum?</h1>
        <p class="subtitle">KASİAD Üyelik Koşulları ve Online Kurumsal Üyelik Ön Başvuru Formu</p>
        <ul class="breadcrumb">
            <li><a href="<?= e(url('index.php')) ?>">Anasayfa</a></li>
            <li><a href="<?= e(url('uyeler.php')) ?>">Üyeler</a></li>
            <li>Üyelik Başvurusu</li>
        </ul>
    </div>
</div>

<section class="section">
    <div class="container" style="display:grid; grid-template-columns: 0.95fr 1.25fr; gap:32px; align-items:start;">
        <div class="content-card prose">
            <h3 style="margin-top:0;">Üyelik Süreci</h3>
            <?= $howToContent ?>
            <div style="margin-top:22px; padding:16px; background:var(--kasiad-bg); border-radius:8px; font-size:13.5px;">
                <strong>Genel Sekreterlik İletişim:</strong><br>
                Tel: <?= e(get_setting('contact_phone')) ?><br>
                E-Posta: <?= e(get_setting('contact_email')) ?>
            </div>
        </div>

        <div class="content-card" id="basvuru-formu">
            <h3 style="margin-top:0; color:var(--kasiad-navy);">Ön Başvuru Formu (Kurumsal)</h3>
            <p style="font-size:13.5px; color:var(--kasiad-muted); margin-bottom:20px;">
                Aşağıdaki formu doldurarak KASİAD üyeliği için online ön başvurunuzu iletebilirsiniz.
            </p>

            <?php if ($alert): ?>
                <div class="alert alert-<?= e($alert['type']) ?>"><?= e($alert['msg']) ?></div>
            <?php endif; ?>

            <form method="post" action="<?= e(url('uyelik-basvuru.php#basvuru-formu')) ?>">
                <?= csrf_field() ?>
                <div class="form-grid">
                    <div class="form-group full">
                        <label class="form-label">Firma Resmi Ünvanı *</label>
                        <input type="text" name="company_name" class="form-control" required placeholder="Örn: Örnek Tekstil San. ve Tic. A.Ş.">
                    </div>
                    <div class="form-group">
                        <label class="form-label">Başvuru Sahibi Ad Soyad *</label>
                        <input type="text" name="representative_name" class="form-control" required placeholder="Ad Soyad">
                    </div>
                    <div class="form-group">
                        <label class="form-label">Firmadaki Görevi / Ünvanı</label>
                        <input type="text" name="title_role" class="form-control" placeholder="Yönetim Kurulu Başkanı / Genel Müdür">
                    </div>
                    <div class="form-group">
                        <label class="form-label">Faaliyet Sektörü *</label>
                        <select name="sector" class="form-control" required>
                            <option value="Tekstil">Tekstil</option>
                            <option value="Hazır Giyim">Hazır Giyim</option>
                            <option value="Metal & Mutfak Eşyası">Metal &amp; Mutfak Eşyası</option>
                            <option value="Gıda & Tarım">Gıda &amp; Tarım</option>
                            <option value="İnşaat">İnşaat &amp; Yapı</option>
                            <option value="Enerji">Enerji &amp; Elektrik</option>
                            <option value="Kağıt Sanayi">Kağıt &amp; Ambalaj Sanayi</option>
                            <option value="Makine & Mühendislik">Makine &amp; Mühendislik</option>
                            <option value="Kuyumculuk">Kuyumculuk</option>
                            <option value="Lojistik">Lojistik</option>
                            <option value="Mobilya">Mobilya &amp; Ahşap</option>
                            <option value="Otomotiv">Otomotiv</option>
                            <option value="Danışmanlık">Hizmet &amp; Danışmanlık</option>
                            <option value="Sanayi & Ticaret">Diğer Sanayi &amp; Ticaret</option>
                        </select>
                    </div>
                    <div class="form-group">
                        <label class="form-label">Çalışan Sayısı</label>
                        <select name="employee_count" class="form-control">
                            <option value="1-25">1 - 25 Çalışan</option>
                            <option value="26-100">26 - 100 Çalışan</option>
                            <option value="101-250">101 - 250 Çalışan</option>
                            <option value="250+">250+ Çalışan</option>
                        </select>
                    </div>
                    <div class="form-group">
                        <label class="form-label">Kurumsal E-Posta *</label>
                        <input type="email" name="email" class="form-control" required placeholder="ad.soyad@firma.com.tr">
                    </div>
                    <div class="form-group">
                        <label class="form-label">Telefon Numarası *</label>
                        <input type="text" name="phone" class="form-control" required placeholder="0344 / 05xx ...">
                    </div>
                    <div class="form-group">
                        <label class="form-label">Vergi Dairesi</label>
                        <input type="text" name="tax_office" class="form-control" placeholder="Aslanbey / Aksu V.D.">
                    </div>
                    <div class="form-group">
                        <label class="form-label">Vergi Numarası</label>
                        <input type="text" name="tax_number" class="form-control" placeholder="10 haneli vergi no">
                    </div>
                    <div class="form-group full">
                        <label class="form-label">Web Sitesi</label>
                        <input type="text" name="website" class="form-control" placeholder="https://www.firma.com.tr">
                    </div>
                    <div class="form-group full">
                        <label class="form-label">Referans KASİAD Üyeleri (Varsa 2 Üye)</label>
                        <input type="text" name="reference_members" class="form-control" placeholder="Referans üye isimleri">
                    </div>
                    <div class="form-group full">
                        <label class="form-label">Firma Adresi</label>
                        <textarea name="address" rows="2" class="form-control" placeholder="Merkez / Fabrika adresi"></textarea>
                    </div>
                    <div class="form-group full">
                        <label class="form-label">Ek Notlar / Firma Kısa Tanıtımı</label>
                        <textarea name="notes" rows="3" class="form-control" placeholder="Firmanızın üretim/faaliyet alanları hakkında kısa bilgi..."></textarea>
                    </div>
                </div>
                <button type="submit" class="btn-kasiad">
                    <i class="fa-solid fa-check"></i> Ön Başvuruyu Gönder
                </button>
            </form>
        </div>
    </div>
</section>

<?php include __DIR__ . '/includes/footer.php'; ?>
