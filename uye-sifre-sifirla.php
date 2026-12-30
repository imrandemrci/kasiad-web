<?php
/**
 * Üye Portalı Şifre Sıfırlama Akışı
 * 1. E-posta ile sıfırlama talebi oluşturulur (süreli, tek kullanımlık SHA-256 hash'li token).
 * 2. Hesap mevcutsa PHP mail() ile sıfırlama bağlantısı gönderilir ve SMTP olmayan ortamlarda
 *    Genel Sekreterliğin görebilmesi için yönetim paneli mesaj kutusuna talep bildirimi düşer.
 * 3. Güvenlik için kullanıcıya e-postanın kayıtlı olup olmadığını belli etmeyen genel mesaj gösterilir.
 */

declare(strict_types=1);

require_once __DIR__ . '/includes/helpers.php';

if (is_member_logged_in()) {
    redirect('uye-panel.php');
}

$pdo = db();

// Mevcut veritabanlarında tablo yoksa otomatik oluştur (SQLite & MySQL uyumlu)
$isMysql = (DB_DRIVER === 'mysql');
$autoInc = $isMysql ? 'INT AUTO_INCREMENT PRIMARY KEY' : 'INTEGER PRIMARY KEY AUTOINCREMENT';
$engine = $isMysql ? ' ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci' : '';
$pdo->exec(
    "CREATE TABLE IF NOT EXISTS password_resets (
        id $autoInc,
        member_id INT NOT NULL,
        email VARCHAR(160) NOT NULL,
        token_hash VARCHAR(64) NOT NULL,
        expires_at DATETIME NOT NULL,
        used_at DATETIME DEFAULT NULL,
        created_at DATETIME DEFAULT CURRENT_TIMESTAMP
    )$engine"
);

$token = trim((string)($_GET['token'] ?? ($_POST['token'] ?? '')));
$alert = null;
$resetRow = null;
$mode = 'request';

if ($token !== '') {
    $tokenHash = hash('sha256', $token);
    $st = $pdo->prepare('SELECT * FROM password_resets WHERE token_hash = ? AND used_at IS NULL LIMIT 1');
    $st->execute([$tokenHash]);
    $candidate = $st->fetch();

    if ($candidate && strtotime((string)$candidate['expires_at']) > time()) {
        $resetRow = $candidate;
        $mode = 'reset';
    } else {
        $alert = [
            'type' => 'danger',
            'msg' => 'Şifre sıfırlama bağlantısı geçersiz veya süresi dolmuş. Lütfen yeni bir sıfırlama talebi oluşturun.',
        ];
        $mode = 'request';
    }
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!verify_csrf()) {
        $alert = ['type' => 'danger', 'msg' => 'Güvenlik doğrulaması başarısız oldu. Lütfen sayfayı yenileyip tekrar deneyin.'];
    } elseif (($_POST['action'] ?? '') === 'set_password' && $resetRow) {
        $newPass = (string)($_POST['new_password'] ?? '');
        $confirmPass = (string)($_POST['confirm_password'] ?? '');

        if (strlen($newPass) < 8) {
            $alert = ['type' => 'danger', 'msg' => 'Yeni şifreniz en az 8 karakter olmalıdır.'];
        } elseif ($newPass !== $confirmPass) {
            $alert = ['type' => 'danger', 'msg' => 'Girdiğiniz şifreler birbiriyle eşleşmiyor.'];
        } else {
            $now = date('Y-m-d H:i:s');
            $pdo->prepare('UPDATE members SET password_hash = ? WHERE id = ?')
                ->execute([password_hash($newPass, PASSWORD_DEFAULT), (int)$resetRow['member_id']]);
            $pdo->prepare('UPDATE password_resets SET used_at = ? WHERE id = ?')
                ->execute([$now, (int)$resetRow['id']]);

            flash('member_login_msg', 'Şifreniz başarıyla güncellendi. Yeni şifrenizle giriş yapabilirsiniz.', 'success');
            redirect('uye-giris.php');
        }
    } else {
        $email = trim((string)($_POST['email'] ?? ''));
        if ($email === '' || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $alert = ['type' => 'danger', 'msg' => 'Lütfen geçerli bir kurumsal e-posta adresi girin.'];
        } else {
            $stMember = $pdo->prepare('SELECT * FROM members WHERE email = ? AND is_active = 1 LIMIT 1');
            $stMember->execute([$email]);
            $member = $stMember->fetch();

            if ($member) {
                $rawToken = bin2hex(random_bytes(32));
                $tokenHash = hash('sha256', $rawToken);
                $now = date('Y-m-d H:i:s');
                $expires = date('Y-m-d H:i:s', time() + 3600); // 1 saat geçerli

                $pdo->prepare(
                    'INSERT INTO password_resets (member_id, email, token_hash, expires_at, created_at)
                     VALUES (?, ?, ?, ?, ?)'
                )->execute([(int)$member['id'], $email, $tokenHash, $expires, $now]);

                $resetLink = url('uye-sifre-sifirla.php?token=' . urlencode($rawToken));

                // cPanel/SMTP aktifse e-posta gönder
                $subject = '=?UTF-8?B?' . base64_encode('KASİAD Üye Portalı - Şifre Sıfırlama Talebi') . '?=';
                $body = "Merhaba,\n\n"
                    . $member['company_name'] . " üye portalı hesabınız için şifre sıfırlama talebi alındı.\n"
                    . "Yeni şifrenizi belirlemek için aşağıdaki bağlantıyı kullanabilirsiniz (1 saat geçerlidir):\n\n"
                    . $resetLink . "\n\n"
                    . "Bu talebi siz oluşturmadıysanız bu e-postayı dikkate almayabilirsiniz.\n\n"
                    . "KASİAD Genel Sekreterliği";
                $from = get_setting('contact_email', 'info@kasiad.org.tr');
                $headers = "From: KASIAD <{$from}>\r\nContent-Type: text/plain; charset=UTF-8\r\n";
                @mail($email, $subject, $body, $headers);

                // Mail sunucusu olmayan ortamlarda Genel Sekreterlik paneline de talep kaydı düş
                $pdo->prepare(
                    'INSERT INTO contact_messages (full_name, email, phone, subject, message)
                     VALUES (?, ?, ?, ?, ?)'
                )->execute([
                    (string)($member['representative_name'] ?: $member['company_name']),
                    $email,
                    (string)($member['phone'] ?? ''),
                    'Şifre Sıfırlama Talebi',
                    $member['company_name'] . " hesabı için online şifre sıfırlama bağlantısı oluşturuldu (Geçerlilik: " . $expires . ").",
                ]);
            }

            // Hesap varlığını dışarı sızdırmayan standart güvenli mesaj
            $alert = [
                'type' => 'success',
                'msg' => 'Girdiğiniz e-posta adresi sistemimizde kayıtlıysa şifre sıfırlama bağlantısı iletilmiştir. E-postanızı ve gereksiz/spam klasörünüzü kontrol edebilirsiniz. Destek için ' . get_setting('contact_phone') . ' numarasından Genel Sekreterliğimize ulaşabilirsiniz.',
            ];
        }
    }
}

$pageTitle = $mode === 'reset' ? 'Yeni Şifre Belirle' : 'Şifremi Unuttum';
$activeNav = 'uyeler';

include __DIR__ . '/includes/header.php';
?>

<div class="page-hero">
    <div class="container">
        <h1><?= $mode === 'reset' ? 'Yeni Şifre Belirle' : 'Şifremi Unuttum' ?></h1>
        <p class="subtitle">KASİAD Üye Portalı Güvenli Şifre Sıfırlama Ekranı</p>
        <ul class="breadcrumb">
            <li><a href="<?= e(url('index.php')) ?>">Anasayfa</a></li>
            <li><a href="<?= e(url('uye-giris.php')) ?>">Üye Girişi</a></li>
            <li>Şifre Sıfırlama</li>
        </ul>
    </div>
</div>

<section class="section">
    <div class="container" style="max-width:520px;">
        <div class="content-card">
            <?php if ($alert): ?>
                <div class="alert alert-<?= e($alert['type']) ?>"><?= e($alert['msg']) ?></div>
            <?php endif; ?>

            <?php if ($mode === 'reset' && $resetRow): ?>
                <h3 style="margin-top:0; color:var(--kasiad-navy);">Yeni Şifrenizi Belirleyin</h3>
                <p style="font-size:13.5px; color:var(--kasiad-muted); margin-bottom:20px;">
                    <strong><?= e($resetRow['email']) ?></strong> hesabı için en az 8 karakter uzunluğunda yeni bir şifre girin.
                </p>

                <form method="post" action="<?= e(url('uye-sifre-sifirla.php?token=' . urlencode($token))) ?>">
                    <?= csrf_field() ?>
                    <input type="hidden" name="action" value="set_password">
                    <input type="hidden" name="token" value="<?= e($token) ?>">

                    <div class="form-group">
                        <label class="form-label" for="reset_new_password">Yeni Şifre *</label>
                        <input id="reset_new_password" type="password" name="new_password" class="form-control" autocomplete="new-password" minlength="8" required placeholder="En az 8 karakter">
                    </div>
                    <div class="form-group">
                        <label class="form-label" for="reset_confirm_password">Yeni Şifre (Tekrar) *</label>
                        <input id="reset_confirm_password" type="password" name="confirm_password" class="form-control" autocomplete="new-password" minlength="8" required placeholder="Şifrenizi tekrar girin">
                    </div>
                    <button type="submit" class="btn-kasiad" style="width:100%;">
                        <i class="fa-solid fa-key"></i> Şifremi Güncelle
                    </button>
                </form>
            <?php else: ?>
                <h3 style="margin-top:0; color:var(--kasiad-navy);">Şifre Sıfırlama Bağlantısı İste</h3>
                <p style="font-size:13.5px; color:var(--kasiad-muted); margin-bottom:20px;">
                    Kayıtlı kurumsal e-posta adresinizi girin; şifre sıfırlama bağlantısı ve talebiniz güvenli şekilde işleme alınacaktır.
                </p>

                <form method="post" action="<?= e(url('uye-sifre-sifirla.php')) ?>">
                    <?= csrf_field() ?>
                    <input type="hidden" name="action" value="request">

                    <div class="form-group">
                        <label class="form-label" for="forgot_email">Kayıtlı Kurumsal E-Posta *</label>
                        <input id="forgot_email" type="email" name="email" class="form-control" autocomplete="email" required placeholder="ornek@firma.com.tr">
                    </div>
                    <button type="submit" class="btn-kasiad" style="width:100%;">
                        <i class="fa-regular fa-paper-plane"></i> Sıfırlama Talebi Gönder
                    </button>
                </form>
            <?php endif; ?>

            <div style="margin-top:20px; padding-top:16px; border-top:1px solid var(--kasiad-border); font-size:13px; color:var(--kasiad-muted); text-align:center;">
                <a href="<?= e(url('uye-giris.php')) ?>" style="color:var(--kasiad-red); font-weight:600;">
                    <i class="fa-solid fa-arrow-left"></i> Üye Girişi Sayfasına Dön
                </a>
            </div>
        </div>
    </div>
</section>

<?php include __DIR__ . '/includes/footer.php'; ?>
