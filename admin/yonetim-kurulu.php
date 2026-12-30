<?php
declare(strict_types=1);

require_once __DIR__ . '/includes/layout.php';

$pdo = db();
$alert = null;

$groups = [
    'yonetim-kurulu' => 'Yönetim Kurulu',
    'danisma-kurulu' => 'Danışma Kurulu',
    'genc-kasiad' => 'Genç KASİAD',
    'denetleme-kurulu' => 'Denetleme Kurulu',
    'disiplin-kurulu' => 'Disiplin Kurulu',
    'calisma-gruplari' => 'Çalışma Grupları',
];

if ($_SERVER['REQUEST_METHOD'] === 'POST' && verify_csrf()) {
    $action = (string)($_POST['action'] ?? '');
    if ($action === 'delete') {
        $pdo->prepare('DELETE FROM board_members WHERE id = ?')->execute([(int)($_POST['id'] ?? 0)]);
        $alert = ['type' => 'success', 'msg' => 'Kayıt silindi.'];
    } elseif ($action === 'save') {
        $id = (int)($_POST['id'] ?? 0);
        $gSlug = (string)($_POST['group_slug'] ?? 'yonetim-kurulu');
        if (!isset($groups[$gSlug])) {
            $gSlug = 'yonetim-kurulu';
        }
        $gTitle = $groups[$gSlug];
        $fullName = trim((string)($_POST['full_name'] ?? ''));
        $roleTitle = trim((string)($_POST['role_title'] ?? ''));
        $companyName = trim((string)($_POST['company_name'] ?? ''));
        $sortOrder = (int)($_POST['sort_order'] ?? 10);
        $photo = handle_image_upload('photo', 'board');

        if ($fullName !== '' && $roleTitle !== '') {
            if ($id > 0) {
                if ($photo) {
                    $st = $pdo->prepare('UPDATE board_members SET group_slug=?, group_title=?, full_name=?, role_title=?, company_name=?, photo=?, sort_order=? WHERE id=?');
                    $st->execute([$gSlug, $gTitle, $fullName, $roleTitle, $companyName, $photo, $sortOrder, $id]);
                } else {
                    $st = $pdo->prepare('UPDATE board_members SET group_slug=?, group_title=?, full_name=?, role_title=?, company_name=?, sort_order=? WHERE id=?');
                    $st->execute([$gSlug, $gTitle, $fullName, $roleTitle, $companyName, $sortOrder, $id]);
                }
                $alert = ['type' => 'success', 'msg' => 'Kurul üyesi güncellendi.'];
            } else {
                $st = $pdo->prepare('INSERT INTO board_members (group_slug, group_title, full_name, role_title, company_name, photo, sort_order) VALUES (?, ?, ?, ?, ?, ?, ?)');
                $st->execute([$gSlug, $gTitle, $fullName, $roleTitle, $companyName, $photo, $sortOrder]);
                $alert = ['type' => 'success', 'msg' => 'Yeni kurul üyesi eklendi.'];
            }
        }
    }
}

$editItem = null;
if (isset($_GET['duzenle'])) {
    $st = $pdo->prepare('SELECT * FROM board_members WHERE id = ?');
    $st->execute([(int)$_GET['duzenle']]);
    $editItem = $st->fetch() ?: null;
}

$items = $pdo->query('SELECT * FROM board_members ORDER BY group_slug ASC, sort_order ASC, id ASC')->fetchAll();

admin_header('Yönetim Kurulu ve Çalışma Grupları', 'yonetim');
?>

<div class="sub-tabs">
    <a href="<?= e(url('admin/uyeler.php?tab=uyeler')) ?>" class="btn btn-secondary">Üye Firmalar</a>
    <a href="<?= e(url('admin/uyeler.php?tab=basvurular')) ?>" class="btn btn-secondary">Üyelik Ön Başvuruları</a>
    <a href="<?= e(url('admin/yonetim-kurulu.php')) ?>" class="btn btn-primary">Yönetim Kurulu &amp; Çalışma Grupları</a>
</div>

<?php if ($alert): ?>
    <div class="alert alert-<?= e($alert['type']) ?>"><?= e($alert['msg']) ?></div>
<?php endif; ?>

<div class="card">
    <h3 style="margin-top:0;"><?= $editItem ? 'Kaydı Düzenle' : 'Yeni Kurul Üyesi / Çalışma Grubu Ekle' ?></h3>
    <form method="post" enctype="multipart/form-data">
        <?= csrf_field() ?>
        <input type="hidden" name="action" value="save">
        <input type="hidden" name="id" value="<?= (int)($editItem['id'] ?? 0) ?>">

        <div class="form-grid">
            <div class="form-group">
                <label class="form-label">Kurul / Grup *</label>
                <select name="group_slug" class="form-control">
                    <?php foreach ($groups as $k => $lbl): ?>
                        <option value="<?= e($k) ?>" <?= ($editItem['group_slug'] ?? 'yonetim-kurulu') === $k ? 'selected' : '' ?>><?= e($lbl) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="form-group">
                <label class="form-label">Ad Soyad (veya Çalışma Grubu Adı) *</label>
                <input type="text" name="full_name" class="form-control" required value="<?= e($editItem['full_name'] ?? '') ?>">
            </div>
            <div class="form-group">
                <label class="form-label">Görevi / Ünvanı *</label>
                <input type="text" name="role_title" class="form-control" required value="<?= e($editItem['role_title'] ?? 'Yönetim Kurulu Üyesi') ?>">
            </div>
            <div class="form-group">
                <label class="form-label">Firma / Açıklama</label>
                <input type="text" name="company_name" class="form-control" value="<?= e($editItem['company_name'] ?? '') ?>">
            </div>
            <div class="form-group">
                <label class="form-label">Sıra No (Küçük olan üstte görünür, Başkan = 1)</label>
                <input type="number" name="sort_order" class="form-control" value="<?= (int)($editItem['sort_order'] ?? 10) ?>">
            </div>
            <div class="form-group">
                <label class="form-label">Fotoğraf (Opsiyonel)</label>
                <input type="file" name="photo" class="form-control" accept="image/*">
            </div>
        </div>
        <button type="submit" class="btn btn-primary"><?= $editItem ? 'Güncelle' : 'Ekle' ?></button>
        <?php if ($editItem): ?>
            <a href="<?= e(url('admin/yonetim-kurulu.php')) ?>" class="btn btn-secondary">İptal</a>
        <?php endif; ?>
    </form>
</div>

<div class="card">
    <h3 style="margin-top:0;">Kayıtlı Kurul Üyeleri ve Çalışma Grupları</h3>
    <table>
        <thead>
            <tr>
                <th>Sıra</th>
                <th>Kurul</th>
                <th>Ad Soyad / Grup</th>
                <th>Görev</th>
                <th>İşlem</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($items as $it): ?>
                <tr>
                    <td><?= (int)$it['sort_order'] ?></td>
                    <td><?= e($it['group_title']) ?></td>
                    <td><strong><?= e($it['full_name']) ?></strong></td>
                    <td><?= e($it['role_title']) ?></td>
                    <td style="display:flex; gap:6px;">
                        <a href="<?= e(url('admin/yonetim-kurulu.php?duzenle=' . (int)$it['id'])) ?>" class="btn btn-secondary btn-sm">Düzenle</a>
                        <form method="post" onsubmit="return confirm('Silmek istediğinize emin misiniz?');">
                            <?= csrf_field() ?>
                            <input type="hidden" name="action" value="delete">
                            <input type="hidden" name="id" value="<?= (int)$it['id'] ?>">
                            <button type="submit" class="btn btn-danger btn-sm">Sil</button>
                        </form>
                    </td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>

<?php admin_footer(); ?>
