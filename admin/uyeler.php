<?php
declare(strict_types=1);

require_once __DIR__ . '/includes/layout.php';

$pdo = db();
$alert = null;
$tab = (string)($_GET['tab'] ?? 'uyeler');

if ($_SERVER['REQUEST_METHOD'] === 'POST' && verify_csrf()) {
    $action = (string)($_POST['action'] ?? '');

    if ($action === 'save_member') {
        $id = (int)($_POST['id'] ?? 0);
        $company = trim((string)($_POST['company_name'] ?? ''));
        $rep = trim((string)($_POST['representative_name'] ?? ''));
        $sector = trim((string)($_POST['sector'] ?? 'Sanayi & Ticaret'));
        $email = trim((string)($_POST['email'] ?? ''));
        $phone = trim((string)($_POST['phone'] ?? ''));
        $website = trim((string)($_POST['website'] ?? ''));
        $duesRaw = trim((string)($_POST['annual_dues'] ?? ''));
        $dues = $duesRaw !== '' ? round((float)$duesRaw, 2) : 0.00;
        $portalPass = trim((string)($_POST['portal_password'] ?? ''));

        if ($company !== '') {
            if ($id > 0) {
                $st = $pdo->prepare('UPDATE members SET company_name=?, representative_name=?, sector=?, email=?, phone=?, website=?, annual_dues=? WHERE id=?');
                $st->execute([$company, $rep, $sector, $email ?: null, $phone ?: null, $website ?: null, $dues, $id]);
                if ($portalPass !== '') {
                    $pdo->prepare('UPDATE members SET password_hash=? WHERE id=?')
                        ->execute([password_hash($portalPass, PASSWORD_DEFAULT), $id]);
                }
                $alert = ['type' => 'success', 'msg' => 'Üye firma bilgileri güncellendi.'];
            } else {
                $hash = $portalPass !== '' ? password_hash($portalPass, PASSWORD_DEFAULT) : null;
                $st = $pdo->prepare(
                    'INSERT INTO members (company_name, representative_name, sector, email, phone, website, password_hash, annual_dues, is_active)
                     VALUES (?, ?, ?, ?, ?, ?, ?, ?, 1)'
                );
                $st->execute([$company, $rep, $sector, $email ?: null, $phone ?: null, $website ?: null, $hash, $dues]);
                $alert = ['type' => 'success', 'msg' => 'Yeni üye firma rehbere eklendi.'];
            }
        }
    } elseif ($action === 'delete_member') {
        $pdo->prepare('DELETE FROM members WHERE id = ?')->execute([(int)($_POST['id'] ?? 0)]);
        $alert = ['type' => 'success', 'msg' => 'Üye kaydı silindi.'];
    } elseif ($action === 'approve_app') {
        $appId = (int)($_POST['app_id'] ?? 0);
        $st = $pdo->prepare('SELECT * FROM membership_applications WHERE id = ?');
        $st->execute([$appId]);
        $app = $st->fetch();
        if ($app) {
            $pdo->prepare(
                'INSERT INTO members (company_name, representative_name, sector, email, phone, website, address, annual_dues, is_active)
                 VALUES (?, ?, ?, ?, ?, ?, ?, ?, 1)'
            )->execute([
                $app['company_name'],
                $app['representative_name'],
                $app['sector'],
                $app['email'],
                $app['phone'],
                $app['website'],
                $app['address'],
                (float)get_setting('default_annual_dues', '0'),
            ]);
            $pdo->prepare("UPDATE membership_applications SET status = 'approved' WHERE id = ?")->execute([$appId]);
            $alert = ['type' => 'success', 'msg' => 'Başvuru onaylandı ve firma Üye Rehberine eklendi!'];
        }
        $tab = 'basvurular';
    } elseif ($action === 'reject_app') {
        $appId = (int)($_POST['app_id'] ?? 0);
        $pdo->prepare("UPDATE membership_applications SET status = 'rejected' WHERE id = ?")->execute([$appId]);
        $alert = ['type' => 'success', 'msg' => 'Başvuru durumu reddedildi olarak işaretlendi.'];
        $tab = 'basvurular';
    }
}

$editMember = null;
if (isset($_GET['duzenle'])) {
    $st = $pdo->prepare('SELECT * FROM members WHERE id = ?');
    $st->execute([(int)$_GET['duzenle']]);
    $editMember = $st->fetch() ?: null;
}

$members = $pdo->query('SELECT * FROM members ORDER BY company_name ASC')->fetchAll();
$applications = $pdo->query('SELECT * FROM membership_applications ORDER BY created_at DESC')->fetchAll();

admin_header('Üye Rehberi ve Başvuru Yönetimi', 'uyeler');
?>

<?php if ($alert): ?>
    <div class="alert alert-<?= e($alert['type']) ?>"><?= e($alert['msg']) ?></div>
<?php endif; ?>

<div class="sub-tabs">
    <a href="<?= e(url('admin/uyeler.php?tab=uyeler')) ?>" class="btn <?= $tab === 'uyeler' ? 'btn-primary' : 'btn-secondary' ?>">
        Üye Firmalar (<?= count($members) ?>)
    </a>
    <a href="<?= e(url('admin/uyeler.php?tab=basvurular')) ?>" class="btn <?= $tab === 'basvurular' ? 'btn-primary' : 'btn-secondary' ?>">
        Üyelik Ön Başvuruları (<?= count($applications) ?>)
    </a>
    <a href="<?= e(url('admin/yonetim-kurulu.php')) ?>" class="btn btn-secondary">
        Yönetim Kurulu &amp; Çalışma Grupları
    </a>
</div>

<?php if ($tab === 'basvurular'): ?>
    <div class="card">
        <h3 style="margin-top:0;">Gelen Kurumsal Üyelik Ön Başvuruları</h3>
        <?php if (empty($applications)): ?>
            <p style="color:var(--muted);">Henüz başvuru bulunmuyor.</p>
        <?php else: ?>
            <table>
                <thead>
                    <tr>
                        <th>Firma &amp; Vergi</th>
                        <th>Yetkili</th>
                        <th>Sektör / Çalışan</th>
                        <th>İletişim</th>
                        <th>Referans / Not</th>
                        <th>Durum</th>
                        <th>İşlem</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($applications as $app): ?>
                        <tr>
                            <td>
                                <strong><?= e($app['company_name']) ?></strong><br>
                                <small style="color:var(--muted);"><?= e((string)$app['tax_office']) ?> <?= e((string)$app['tax_number']) ?></small>
                            </td>
                            <td>
                                <?= e($app['representative_name']) ?><br>
                                <small style="color:var(--muted);"><?= e((string)$app['title_role']) ?></small>
                            </td>
                            <td><?= e($app['sector']) ?><br><small><?= e((string)$app['employee_count']) ?></small></td>
                            <td><small><?= e($app['email']) ?><br><?= e($app['phone']) ?></small></td>
                            <td><small>Ref: <?= e((string)$app['reference_members']) ?><br><?= e((string)$app['notes']) ?></small></td>
                            <td>
                                <?php if ($app['status'] === 'approved'): ?>
                                    <span class="status-paid">Onaylandı</span>
                                <?php elseif ($app['status'] === 'rejected'): ?>
                                    <span class="status-failed">Reddedildi</span>
                                <?php else: ?>
                                    <span class="status-pending">Bekliyor</span>
                                <?php endif; ?>
                            </td>
                            <td style="display:flex; gap:6px;">
                                <?php if ($app['status'] === 'pending'): ?>
                                    <form method="post">
                                        <?= csrf_field() ?>
                                        <input type="hidden" name="action" value="approve_app">
                                        <input type="hidden" name="app_id" value="<?= (int)$app['id'] ?>">
                                        <button type="submit" class="btn btn-success btn-sm">Onayla &amp; Rehbere Ekle</button>
                                    </form>
                                    <form method="post">
                                        <?= csrf_field() ?>
                                        <input type="hidden" name="action" value="reject_app">
                                        <input type="hidden" name="app_id" value="<?= (int)$app['id'] ?>">
                                        <button type="submit" class="btn btn-danger btn-sm">Reddet</button>
                                    </form>
                                <?php endif; ?>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        <?php endif; ?>
    </div>
<?php else: ?>
    <div class="card">
        <h3 style="margin-top:0;"><?= $editMember ? 'Üye Firmayı Düzenle' : 'Yeni Üye Firma Ekle' ?></h3>
        <form method="post">
            <?= csrf_field() ?>
            <input type="hidden" name="action" value="save_member">
            <input type="hidden" name="id" value="<?= (int)($editMember['id'] ?? 0) ?>">

            <div class="form-grid">
                <div class="form-group">
                    <label class="form-label">Firma Resmi Ünvanı *</label>
                    <input type="text" name="company_name" class="form-control" required value="<?= e($editMember['company_name'] ?? '') ?>">
                </div>
                <div class="form-group">
                    <label class="form-label">Sektör *</label>
                    <input type="text" name="sector" class="form-control" required value="<?= e($editMember['sector'] ?? 'Tekstil') ?>">
                </div>
                <div class="form-group">
                    <label class="form-label">Firma Temsilcisi (Ad Soyad)</label>
                    <input type="text" name="representative_name" class="form-control" value="<?= e((string)($editMember['representative_name'] ?? '')) ?>">
                </div>
                <div class="form-group">
                    <label class="form-label">Özel Aidat / Bakiye Tutarı (TL — Boş/0 ise serbest tutar)</label>
                    <?php $editDues = (float)($editMember['annual_dues'] ?? 0); ?>
                    <input type="number" step="0.01" min="0" name="annual_dues" class="form-control" value="<?= $editDues > 0 ? e((string)$editDues) : '' ?>" placeholder="Serbest tutar için boş bırakın">
                </div>
                <div class="form-group">
                    <label class="form-label">E-Posta (Üye Portalı Girişi İçin)</label>
                    <input type="email" name="email" class="form-control" value="<?= e((string)($editMember['email'] ?? '')) ?>">
                </div>
                <div class="form-group">
                    <label class="form-label">Üye Portalı Şifresi <?= $editMember ? '(Değiştirmek için yazın)' : '(Opsiyonel)' ?></label>
                    <input type="password" name="portal_password" class="form-control" placeholder="En az 6 karakter">
                </div>
                <div class="form-group">
                    <label class="form-label">Telefon</label>
                    <input type="text" name="phone" class="form-control" value="<?= e((string)($editMember['phone'] ?? '')) ?>">
                </div>
                <div class="form-group">
                    <label class="form-label">Web Sitesi</label>
                    <input type="text" name="website" class="form-control" value="<?= e((string)($editMember['website'] ?? '')) ?>">
                </div>
            </div>
            <button type="submit" class="btn btn-primary"><?= $editMember ? 'Güncelle' : 'Rehbere Ekle' ?></button>
            <?php if ($editMember): ?>
                <a href="<?= e(url('admin/uyeler.php')) ?>" class="btn btn-secondary">İptal</a>
            <?php endif; ?>
        </form>
    </div>

    <div class="card">
        <h3 style="margin-top:0;">Kayıtlı Üye Firmalar (<?= count($members) ?>)</h3>
        <table>
            <thead>
                <tr>
                    <th>Firma Ünvanı</th>
                    <th>Sektör</th>
                    <th>Portal E-Posta</th>
                    <th>Aidat</th>
                    <th>İşlem</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($members as $m): ?>
                    <tr>
                        <td><strong><?= e($m['company_name']) ?></strong></td>
                        <td><?= e($m['sector']) ?></td>
                        <td><small><?= e((string)($m['email'] ?: '-')) ?></small></td>
                        <td><?= (float)($m['annual_dues'] ?? 0) > 0 ? e(format_money($m['annual_dues'])) : '<small style="color:var(--muted);">Serbest Tutar</small>' ?></td>
                        <td style="display:flex; gap:6px;">
                            <a href="<?= e(url('admin/uyeler.php?duzenle=' . (int)$m['id'])) ?>" class="btn btn-secondary btn-sm">Düzenle</a>
                            <form method="post" onsubmit="return confirm('Bu üyeyi silmek istediğinize emin misiniz?');">
                                <?= csrf_field() ?>
                                <input type="hidden" name="action" value="delete_member">
                                <input type="hidden" name="id" value="<?= (int)$m['id'] ?>">
                                <button type="submit" class="btn btn-danger btn-sm">Sil</button>
                            </form>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
<?php endif; ?>

<?php admin_footer(); ?>
