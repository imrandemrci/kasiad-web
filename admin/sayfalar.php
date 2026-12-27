<?php
declare(strict_types=1);

require_once __DIR__ . '/includes/layout.php';

$pdo = db();
$alert = null;

if ($_SERVER['REQUEST_METHOD'] === 'POST' && verify_csrf()) {
    $id = (int)($_POST['id'] ?? 0);
    $title = trim((string)($_POST['title'] ?? ''));
    $subtitle = trim((string)($_POST['subtitle'] ?? ''));
    $content = trim((string)($_POST['content'] ?? ''));

    if ($id > 0 && $title !== '') {
        $stmt = $pdo->prepare('UPDATE pages SET title = ?, subtitle = ?, content = ?, updated_at = CURRENT_TIMESTAMP WHERE id = ?');
        $stmt->execute([$title, $subtitle, $content, $id]);
        $alert = ['type' => 'success', 'msg' => 'Kurumsal sayfa başarıyla güncellendi.'];
    }
}

$pages = $pdo->query('SELECT * FROM pages ORDER BY section ASC, sort_order ASC')->fetchAll();

$editPage = null;
if (isset($_GET['duzenle'])) {
    $st = $pdo->prepare('SELECT * FROM pages WHERE id = ?');
    $st->execute([(int)$_GET['duzenle']]);
    $editPage = $st->fetch() ?: null;
}

admin_header('Kurumsal Sayfa Yönetimi', 'sayfalar');
?>

<?php if ($alert): ?>
    <div class="alert alert-<?= e($alert['type']) ?>"><?= e($alert['msg']) ?></div>
<?php endif; ?>

<?php if ($editPage): ?>
    <div class="card">
        <h3 style="margin-top:0;">Sayfayı Düzenle: <?= e($editPage['title']) ?></h3>
        <form method="post">
            <?= csrf_field() ?>
            <input type="hidden" name="id" value="<?= (int)$editPage['id'] ?>">
            <div class="form-grid">
                <div class="form-group">
                    <label class="form-label">Sayfa Başlığı *</label>
                    <input type="text" name="title" class="form-control" required value="<?= e($editPage['title']) ?>">
                </div>
                <div class="form-group">
                    <label class="form-label">Alt Başlık</label>
                    <input type="text" name="subtitle" class="form-control" value="<?= e((string)$editPage['subtitle']) ?>">
                </div>
                <div class="form-group full">
                    <label class="form-label">Sayfa İçeriği (HTML kullanılabilir)</label>
                    <textarea name="content" rows="10" class="form-control" required><?= e($editPage['content']) ?></textarea>
                </div>
            </div>
            <button type="submit" class="btn btn-primary">Kaydet</button>
            <a href="<?= e(url('admin/sayfalar.php')) ?>" class="btn btn-secondary">Kapat</a>
        </form>
    </div>
<?php endif; ?>

<div class="card">
    <h3 style="margin-top:0;">Tüm Kurumsal Sayfalar</h3>
    <table>
        <thead>
            <tr>
                <th>Bölüm</th>
                <th>Sayfa Başlığı</th>
                <th>Bağlantı (Slug)</th>
                <th>İşlem</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($pages as $pg): ?>
                <tr>
                    <td><span class="status-pending"><?= e($pg['section']) ?></span></td>
                    <td><strong><?= e($pg['title']) ?></strong></td>
                    <td><code>sayfa.php?slug=<?= e($pg['slug']) ?></code></td>
                    <td style="display:flex; gap:6px;">
                        <a href="<?= e(url('admin/sayfalar.php?duzenle=' . (int)$pg['id'])) ?>" class="btn btn-primary btn-sm">Düzenle</a>
                        <a href="<?= e(url('sayfa.php?slug=' . $pg['slug'])) ?>" target="_blank" class="btn btn-secondary btn-sm">Görüntüle</a>
                    </td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>

<?php admin_footer(); ?>
