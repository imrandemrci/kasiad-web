<?php
declare(strict_types=1);

require_once __DIR__ . '/includes/helpers.php';

if (is_member_logged_in()) {
    redirect('uye-panel.php');
}

$pdo = db();
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!verify_csrf()) {
        $error = 'Güvenlik doğrulaması başarısız oldu. Lütfen tekrar deneyin.';
    } else {
        $email = trim((string)($_POST['email'] ?? ''));
        $password = (string)($_POST['password'] ?? '');

        if ($email === '' || $password === '') {
            $error = 'Lütfen e-posta adresinizi ve şifrenizi girin.';
        } else {
            $stmt = $pdo->prepare('SELECT * FROM members WHERE email = ? AND is_active = 1 LIMIT 1');
            $stmt->execute([$email]);
            $member = $stmt->fetch();

            if ($member && !empty($member['password_hash']) && password_verify($password, $member['password_hash'])) {
                session_regenerate_id(true);
                $_SESSION['member_id'] = (int)$member['id'];
                redirect('uye-panel.php');
            } else {
                $error = 'E-posta adresi veya şifre hatalı, ya da üye portal erişiminiz henüz tanımlanmamış.';
            }
        }
    }
}

$pageTitle = 'Üye Portalı Girişi';
$activeNav = 'uyeler';

include __DIR__ . '/includes/header.php';
?>

<div class="page-hero">
    <div class="container">
        <h1>Üye Portalı Girişi</h1>
        <p class="subtitle">KASİAD Üye Firmaları Bilgi Güncelleme ve Online Aidat Takip Ekranı</p>
        <ul class="breadcrumb">
            <li><a href="<?= e(url('index.php')) ?>">Anasayfa</a></li>
            <li><a href="<?= e(url('uyeler.php')) ?>">Üyeler</a></li>
            <li>Üye Girişi</li>
        </ul>
    </div>
</div>

<section class="section">
    <div class="container" style="max-width:520px;">
        <div class="content-card">
            <h3 style="margin-top:0; color:var(--kasiad-navy);">Üye Hesabınıza Giriş Yapın</h3>
            <p style="font-size:13.5px; color:var(--kasiad-muted); margin-bottom:20px;">
                Üye portalına giriş yaparak firma rehber bilgilerinizi güncelleyebilir ve aidat ödeme geçmişinizi görüntüleyebilirsiniz.
                <em>(Giriş yapmadan hızlı aidat ödemek için <a href="<?= e(url('aidat.php')) ?>" style="color:var(--kasiad-red); font-weight:600;">Online Aidat Ödeme</a> sayfasını da kullanabilirsiniz.)</em>
            </p>

            <?php if ($flashLogin = flash('member_login_msg')): ?>
                <div class="alert alert-<?= e($flashLogin['type']) ?>"><?= e($flashLogin['message']) ?></div>
            <?php endif; ?>

            <?php if ($error !== ''): ?>
                <div class="alert alert-danger"><?= e($error) ?></div>
            <?php endif; ?>

            <form method="post" action="<?= e(url('uye-giris.php')) ?>">
                <?= csrf_field() ?>
                <div class="form-group">
                    <label class="form-label" for="member_email">Kayıtlı Kurumsal E-Posta</label>
                    <input id="member_email" type="email" name="email" class="form-control" autocomplete="email" required placeholder="ornek@firma.com.tr">
                </div>
                <div class="form-group">
                    <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:6px; gap:8px;">
                        <label class="form-label" for="member_password" style="margin-bottom:0;">Şifre</label>
                        <a href="<?= e(url('uye-sifre-sifirla.php')) ?>" style="font-size:12.5px; color:var(--kasiad-red); font-weight:600;">Şifremi Unuttum</a>
                    </div>
                    <input id="member_password" type="password" name="password" class="form-control" autocomplete="current-password" required placeholder="••••••••">
                </div>
                <button type="submit" class="btn-kasiad" style="width:100%;">
                    <i class="fa-solid fa-right-to-bracket"></i> Giriş Yap
                </button>
            </form>

            <div style="margin-top:20px; padding-top:16px; border-top:1px solid var(--kasiad-border); font-size:13px; color:var(--kasiad-muted); text-align:center;">
                Şifrenizi mi unuttunuz? <a href="<?= e(url('uye-sifre-sifirla.php')) ?>" style="color:var(--kasiad-red); font-weight:600;">Online şifre sıfırlama talebi oluşturun</a><br>
                <span style="font-size:12px;">veya Genel Sekreterliğimize (<strong><?= e(get_setting('contact_phone')) ?></strong>) ulaşın.</span>
            </div>
        </div>
    </div>
</section>

<?php include __DIR__ . '/includes/footer.php'; ?>
