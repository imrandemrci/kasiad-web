<?php
declare(strict_types=1);

require_once __DIR__ . '/includes/layout.php';

$pdo = db();
$alert = null;

if ($_SERVER['REQUEST_METHOD'] === 'POST' && verify_csrf()) {
    $action = (string)($_POST['action'] ?? 'settings');

    if ($action === 'settings') {
        $keys = [
            'site_title',
            'site_description',
            'contact_address',
            'contact_phone',
            'contact_fax',
            'contact_email',
            'social_linkedin',
            'social_twitter',
            'social_instagram',
            'social_youtube',
        ];
        foreach ($keys as $k) {
            if (isset($_POST[$k])) {
                set_setting($k, trim((string)$_POST[$k]));
            }
        }
        $alert = ['type' => 'success', 'msg' => 'Genel site ayarları kaydedildi.'];
    } elseif ($action === 'password') {
        $newPass = (string)($_POST['new_password'] ?? '');
        if (strlen($newPass) < 6) {
            $alert = ['type' => 'danger', 'msg' => 'Yönetici şifresi en az 6 karakter olmalıdır.'];
        } else {
            $pdo->prepare('UPDATE admins SET password_hash = ? WHERE id = ?')
                ->execute([password_hash($newPass, PASSWORD_DEFAULT), (int)$_SESSION['admin_id']]);
            $alert = ['type' => 'success', 'msg' => 'Yönetici şifreniz güncellendi.'];
        }
    }
}

admin_header('Site Bilgileri ve Yönetici Ayarları', 'ayarlar');
?>

<div class="sub-tabs">
    <a href="<?= e(url('admin/ayarlar.php')) ?>" class="btn btn-primary">Site Bilgileri &amp; Şifre</a>
    <a href="<?= e(url('admin/mesajlar.php')) ?>" class="btn btn-secondary">İletişim Mesajları</a>
</div>

<?php if ($alert): ?>
    <div class="alert alert-<?= e($alert['type']) ?>"><?= e($alert['msg']) ?></div>
<?php endif; ?>

<div class="card">
    <h3 style="margin-top:0;">Kurumsal İletişim ve Sosyal Medya Bilgileri</h3>
    <form method="post">
        <?= csrf_field() ?>
        <input type="hidden" name="action" value="settings">
        <div class="form-grid">
            <div class="form-group">
                <label class="form-label">Site Başlığı</label>
                <input type="text" name="site_title" class="form-control" value="<?= e(get_setting('site_title')) ?>">
            </div>
            <div class="form-group">
                <label class="form-label">Kurumsal E-Posta</label>
                <input type="email" name="contact_email" class="form-control" value="<?= e(get_setting('contact_email')) ?>">
            </div>
            <div class="form-group">
                <label class="form-label">Telefon</label>
                <input type="text" name="contact_phone" class="form-control" value="<?= e(get_setting('contact_phone')) ?>">
            </div>
            <div class="form-group">
                <label class="form-label">Faks</label>
                <input type="text" name="contact_fax" class="form-control" value="<?= e(get_setting('contact_fax')) ?>">
            </div>
            <div class="form-group full">
                <label class="form-label">Merkez Adresi</label>
                <input type="text" name="contact_address" class="form-control" value="<?= e(get_setting('contact_address')) ?>">
            </div>
            <div class="form-group full">
                <label class="form-label">SEO Açıklaması (Meta Description)</label>
                <input type="text" name="site_description" class="form-control" value="<?= e(get_setting('site_description')) ?>">
            </div>
            <div class="form-group">
                <label class="form-label">LinkedIn Adresi</label>
                <input type="text" name="social_linkedin" class="form-control" value="<?= e(get_setting('social_linkedin')) ?>">
            </div>
            <div class="form-group">
                <label class="form-label">X / Twitter Adresi</label>
                <input type="text" name="social_twitter" class="form-control" value="<?= e(get_setting('social_twitter')) ?>">
            </div>
            <div class="form-group">
                <label class="form-label">Instagram Adresi</label>
                <input type="text" name="social_instagram" class="form-control" value="<?= e(get_setting('social_instagram')) ?>">
            </div>
            <div class="form-group">
                <label class="form-label">YouTube Adresi</label>
                <input type="text" name="social_youtube" class="form-control" value="<?= e(get_setting('social_youtube')) ?>">
            </div>
        </div>
        <button type="submit" class="btn btn-primary">Ayarları Kaydet</button>
    </form>
</div>

<div class="card">
    <h3 style="margin-top:0;">Yönetici Şifresini Değiştir</h3>
    <form method="post" style="max-width:420px;">
        <?= csrf_field() ?>
        <input type="hidden" name="action" value="password">
        <div class="form-group">
            <label class="form-label">Yeni Yönetici Şifresi</label>
            <input type="password" name="new_password" class="form-control" required placeholder="En az 6 karakter">
        </div>
        <button type="submit" class="btn btn-secondary">Şifreyi Güncelle</button>
    </form>
</div>

<?php admin_footer(); ?>
