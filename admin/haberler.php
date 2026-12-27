<?php
declare(strict_types=1);

require_once __DIR__ . '/includes/layout.php';

$pdo = db();
$alert = null;

$categories = [
    'haberler' => 'Haberler',
    'duyurular' => 'Duyurular',
    'etkinlikler' => 'Etkinlikler',
    'basin-bultenleri' => 'Basın Bültenleri',
    'e-bulten' => 'E-Bülten',
];

if ($_SERVER['REQUEST_METHOD'] === 'POST' && verify_csrf()) {
    $action = (string)($_POST['action'] ?? '');

    if ($action === 'delete') {
        $id = (int)($_POST['id'] ?? 0);
        $pdo->prepare('DELETE FROM posts WHERE id = ?')->execute([$id]);
        $alert = ['type' => 'success', 'msg' => 'İçerik silindi.'];
    } elseif ($action === 'save') {
        $id = (int)($_POST['id'] ?? 0);
        $title = trim((string)($_POST['title'] ?? ''));
        $category = (string)($_POST['category'] ?? 'haberler');
        if (!isset($categories[$category])) {
            $category = 'haberler';
        }
        $summary = trim((string)($_POST['summary'] ?? ''));
        $content = trim((string)($_POST['content'] ?? ''));
        $eventDate = trim((string)($_POST['event_date'] ?? '')) ?: null;
        $isSlider = !empty($_POST['is_slider']) ? 1 : 0;
        $isPublished = !empty($_POST['is_published']) ? 1 : 0;

        $uploadedImg = handle_image_upload('image', 'posts');

        if ($title !== '' && $content !== '') {
            if ($id > 0) {
                if ($uploadedImg) {
                    $stmt = $pdo->prepare('UPDATE posts SET category=?, title=?, summary=?, content=?, image=?, event_date=?, is_slider=?, is_published=? WHERE id=?');
                    $stmt->execute([$category, $title, $summary, $content, $uploadedImg, $eventDate, $isSlider, $isPublished, $id]);
                } else {
                    $stmt = $pdo->prepare('UPDATE posts SET category=?, title=?, summary=?, content=?, event_date=?, is_slider=?, is_published=? WHERE id=?');
                    $stmt->execute([$category, $title, $summary, $content, $eventDate, $isSlider, $isPublished, $id]);
                }
                $alert = ['type' => 'success', 'msg' => 'İçerik güncellendi.'];
            } else {
                $baseSlug = slugify($title);
                $slug = $baseSlug;
                $check = $pdo->prepare('SELECT COUNT(*) FROM posts WHERE slug = ?');
                $check->execute([$slug]);
                if ((int)$check->fetchColumn() > 0) {
                    $slug = $baseSlug . '-' . random_int(100, 999);
                }
                $stmt = $pdo->prepare(
                    'INSERT INTO posts (category, title, slug, summary, content, image, event_date, is_slider, is_published)
                     VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)'
                );
                $stmt->execute([$category, $title, $slug, $summary, $content, $uploadedImg, $eventDate, $isSlider, $isPublished]);
                $alert = ['type' => 'success', 'msg' => 'Yeni içerik eklendi.'];
            }
        } else {
            $alert = ['type' => 'danger', 'msg' => 'Başlık ve içerik alanları zorunludur.'];
        }
    }
}

$editItem = null;
if (isset($_GET['duzenle'])) {
    $st = $pdo->prepare('SELECT * FROM posts WHERE id = ?');
    $st->execute([(int)$_GET['duzenle']]);
    $editItem = $st->fetch() ?: null;
}

$posts = $pdo->query('SELECT * FROM posts ORDER BY published_at DESC')->fetchAll();

admin_header('Haber, Duyuru ve Etkinlik Yönetimi', 'haberler');
?>

<?php if ($alert): ?>
    <div class="alert alert-<?= e($alert['type']) ?>"><?= e($alert['msg']) ?></div>
<?php endif; ?>

<div class="card">
    <h3 style="margin-top:0;"><?= $editItem ? 'İçeriği Düzenle' : 'Yeni Haber / Duyuru / Etkinlik Ekle' ?></h3>
    <form method="post" enctype="multipart/form-data">
        <?= csrf_field() ?>
        <input type="hidden" name="action" value="save">
        <input type="hidden" name="id" value="<?= (int)($editItem['id'] ?? 0) ?>">

        <div class="form-grid">
            <div class="form-group">
                <label class="form-label">Başlık *</label>
                <input type="text" name="title" class="form-control" required value="<?= e($editItem['title'] ?? '') ?>">
            </div>

            <div class="form-group">
                <label class="form-label">Kategori *</label>
                <select name="category" class="form-control">
                    <?php foreach ($categories as $k => $lbl): ?>
                        <option value="<?= e($k) ?>" <?= ($editItem['category'] ?? 'haberler') === $k ? 'selected' : '' ?>><?= e($lbl) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div class="form-group">
                <label class="form-label">Görsel Yükle (Opsiyonel - JPG/PNG/WebP)</label>
                <input type="file" name="image" class="form-control" accept="image/*">
            </div>

            <div class="form-group">
                <label class="form-label">Etkinlik Tarihi (Sadece etkinlikler için)</label>
                <input type="date" name="event_date" class="form-control" value="<?= e((string)($editItem['event_date'] ?? '')) ?>">
            </div>

            <div class="form-group full">
                <label class="form-label">Kısa Özet</label>
                <textarea name="summary" rows="2" class="form-control"><?= e($editItem['summary'] ?? '') ?></textarea>
            </div>

            <div class="form-group full">
                <label class="form-label">Detay İçerik (HTML destekler) *</label>
                <textarea name="content" rows="6" class="form-control" required><?= e($editItem['content'] ?? '') ?></textarea>
            </div>

            <div class="form-group">
                <label style="display:inline-flex; align-items:center; gap:8px; cursor:pointer;">
                    <input type="checkbox" name="is_slider" value="1" <?= !empty($editItem['is_slider']) ? 'checked' : '' ?>>
                    <span>Anasayfa Manşet Slider'da Göster</span>
                </label>
            </div>

            <div class="form-group">
                <label style="display:inline-flex; align-items:center; gap:8px; cursor:pointer;">
                    <input type="checkbox" name="is_published" value="1" <?= (!isset($editItem) || !empty($editItem['is_published'])) ? 'checked' : '' ?>>
                    <span>Yayında</span>
                </label>
            </div>
        </div>

        <button type="submit" class="btn btn-primary"><?= $editItem ? 'Güncelle' : 'Yayınla' ?></button>
        <?php if ($editItem): ?>
            <a href="<?= e(url('admin/haberler.php')) ?>" class="btn btn-secondary">İptal</a>
        <?php endif; ?>
    </form>
</div>

<div class="card">
    <h3 style="margin-top:0;">Kayıtlı İçerikler (<?= count($posts) ?>)</h3>
    <table>
        <thead>
            <tr>
                <th>Başlık</th>
                <th>Kategori</th>
                <th>Slider</th>
                <th>Tarih</th>
                <th>İşlem</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($posts as $p): ?>
                <tr>
                    <td><strong><?= e($p['title']) ?></strong></td>
                    <td><?= e($categories[$p['category']] ?? $p['category']) ?></td>
                    <td><?= $p['is_slider'] ? '<span class="status-paid">Manşet</span>' : '-' ?></td>
                    <td><small><?= e(format_date($p['published_at'])) ?></small></td>
                    <td style="display:flex; gap:6px;">
                        <a href="<?= e(url('admin/haberler.php?duzenle=' . (int)$p['id'])) ?>" class="btn btn-secondary btn-sm">Düzenle</a>
                        <form method="post" onsubmit="return confirm('Bu içeriği silmek istediğinize emin misiniz?');">
                            <?= csrf_field() ?>
                            <input type="hidden" name="action" value="delete">
                            <input type="hidden" name="id" value="<?= (int)$p['id'] ?>">
                            <button type="submit" class="btn btn-danger btn-sm">Sil</button>
                        </form>
                    </td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>

<?php admin_footer(); ?>
