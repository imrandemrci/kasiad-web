<?php
declare(strict_types=1);

require_once __DIR__ . '/includes/layout.php';

$pdo = db();
$alert = null;

if ($_SERVER['REQUEST_METHOD'] === 'POST' && verify_csrf()) {
    $action = (string)($_POST['action'] ?? '');

    if ($action === 'delete') {
        $id = (int)($_POST['id'] ?? 0);
        $pdo->prepare('DELETE FROM press_items WHERE id = ?')->execute([$id]);
        $alert = ['type' => 'success', 'msg' => 'Basın manşet kaydı silindi.'];
    } elseif ($action === 'save') {
        $id = (int)($_POST['id'] ?? 0);
        $sourceName = trim((string)($_POST['source_name'] ?? ''));
        $pubDate = trim((string)($_POST['published_date'] ?? ''));
        $title = trim((string)($_POST['title'] ?? ''));
        $summary = trim((string)($_POST['summary'] ?? ''));
        $extUrl = trim((string)($_POST['external_url'] ?? ''));
        $sortOrder = (int)($_POST['sort_order'] ?? 1);
        $isActive = !empty($_POST['is_active']) ? 1 : 0;

        $uploadedImg = handle_image_upload('image', 'press');

        if ($title === '' || $sourceName === '' || $extUrl === '') {
            $alert = ['type' => 'danger', 'msg' => 'Lütfen Haber Başlığı, Basın Kaynağı ve Kaynak Bağlantısı alanlarını doldurun.'];
        } else {
            if ($id > 0) {
                if ($uploadedImg) {
                    $st = $pdo->prepare(
                        'UPDATE press_items SET source_name=?, published_date=?, title=?, summary=?, external_url=?, image=?, sort_order=?, is_active=? WHERE id=?'
                    );
                    $st->execute([$sourceName, $pubDate, $title, $summary, $extUrl, $uploadedImg, $sortOrder, $isActive, $id]);
                } else {
                    $st = $pdo->prepare(
                        'UPDATE press_items SET source_name=?, published_date=?, title=?, summary=?, external_url=?, sort_order=?, is_active=? WHERE id=?'
                    );
                    $st->execute([$sourceName, $pubDate, $title, $summary, $extUrl, $sortOrder, $isActive, $id]);
                }
                $alert = ['type' => 'success', 'msg' => 'Basın haberi güncellendi.'];
            } else {
                $st = $pdo->prepare(
                    'INSERT INTO press_items (source_name, published_date, title, summary, external_url, image, sort_order, is_active)
                     VALUES (?, ?, ?, ?, ?, ?, ?, ?)'
                );
                $st->execute([$sourceName, $pubDate, $title, $summary, $extUrl, $uploadedImg, $sortOrder, $isActive]);
                $alert = ['type' => 'success', 'msg' => 'Yeni basın manşeti yayınlandı.'];
            }
        }
    }
}

$editPress = null;
if (isset($_GET['duzenle'])) {
    $st = $pdo->prepare('SELECT * FROM press_items WHERE id = ?');
    $st->execute([(int)$_GET['duzenle']]);
    $editPress = $st->fetch() ?: null;
}

$items = $pdo->query('SELECT * FROM press_items ORDER BY sort_order ASC, id DESC')->fetchAll();

admin_header('Manşet — Basında KASİAD Yönetimi', 'manset');
?>

<?php if ($alert): ?>
    <div class="alert alert-<?= e($alert['type']) ?>"><?= e($alert['msg']) ?></div>
<?php endif; ?>

<div class="card">
    <h3 style="margin-top:0;"><?= $editPress ? 'Basın Haberini Düzenle' : 'Yeni Manşet Haberi Ekle (Basında KASİAD)' ?></h3>
    <p style="color:var(--muted); font-size:13px; margin-bottom:18px;">
        Ulusal veya yerel basında çıkan KASİAD haberlerini başlık, kapak fotoğrafı ve dış kaynak bağlantısıyla tek formda yayınlayın.
    </p>

    <form method="post" enctype="multipart/form-data">
        <?= csrf_field() ?>
        <input type="hidden" name="action" value="save">
        <input type="hidden" name="id" value="<?= (int)($editPress['id'] ?? 0) ?>">

        <div class="form-grid">
            <div class="form-group full">
                <label class="form-label">Haber Başlığı *</label>
                <input type="text" name="title" class="form-control" required value="<?= e($editPress['title'] ?? '') ?>" placeholder="Örn: Kahramanmaraş'ın başarı hikâyeleri ödüllendirildi">
            </div>

            <div class="form-group">
                <label class="form-label">Basın Kaynağı / Gazete Adı *</label>
                <input type="text" name="source_name" class="form-control" required value="<?= e($editPress['source_name'] ?? '') ?>" placeholder="Örn: Haber Merkezi 46 / Maraş Bugün">
            </div>

            <div class="form-group">
                <label class="form-label">Yayın Tarihi</label>
                <input type="text" name="published_date" class="form-control" value="<?= e($editPress['published_date'] ?? format_date(date('Y-m-d'))) ?>" placeholder="Örn: 21 Ekim 2026">
            </div>

            <div class="form-group full">
                <label class="form-label">Dış Haber Kaynak Bağlantısı (URL) *</label>
                <input type="url" name="external_url" class="form-control" required value="<?= e($editPress['external_url'] ?? '') ?>" placeholder="https://...">
            </div>

            <div class="form-group full">
                <label class="form-label">Kısa Açıklama</label>
                <textarea name="summary" rows="2" class="form-control" placeholder="Haber hakkında 1-2 cümlelik özet..."><?= e($editPress['summary'] ?? '') ?></textarea>
            </div>

            <div class="form-group">
                <label class="form-label">Kapak Görseli (JPG/PNG/WebP)</label>
                <input type="file" name="image" class="form-control" accept="image/*">
            </div>

            <div class="form-group">
                <label class="form-label">Sıra No</label>
                <input type="number" name="sort_order" class="form-control" value="<?= (int)($editPress['sort_order'] ?? 1) ?>">
            </div>

            <div class="form-group full">
                <label style="display:inline-flex; align-items:center; gap:8px; cursor:pointer;">
                    <input type="checkbox" name="is_active" value="1" <?= (!isset($editPress) || !empty($editPress['is_active'])) ? 'checked' : '' ?>>
                    <span>Basında KASİAD sayfasında gösterilsin</span>
                </label>
            </div>
        </div>

        <button type="submit" class="btn btn-primary"><?= $editPress ? 'Güncelle' : 'Yayınla' ?></button>
        <?php if ($editPress): ?>
            <a href="<?= e(url('admin/manset.php')) ?>" class="btn btn-secondary">İptal</a>
        <?php endif; ?>
    </form>
</div>

<div class="card">
    <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:14px;">
        <h3 style="margin:0;">Mevcut Basın Manşetleri (<?= count($items) ?>)</h3>
        <a href="<?= e(url('manset.php')) ?>" target="_blank" class="btn btn-secondary btn-sm">Sayfayı Görüntüle ↗</a>
    </div>
    <table>
        <thead>
            <tr>
                <th>Görsel</th>
                <th>Kaynak &amp; Tarih</th>
                <th>Başlık</th>
                <th>Durum</th>
                <th>İşlem</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($items as $it): ?>
                <tr>
                    <td>
                        <?php if (!empty($it['image'])): ?>
                            <img src="<?= e(url($it['image'])) ?>" alt="" style="width:76px; height:48px; object-fit:cover; border-radius:6px;">
                        <?php endif; ?>
                    </td>
                    <td>
                        <strong><?= e($it['source_name']) ?></strong><br>
                        <small style="color:var(--muted);"><?= e((string)$it['published_date']) ?></small>
                    </td>
                    <td>
                        <strong><?= e($it['title']) ?></strong><br>
                        <a href="<?= e($it['external_url']) ?>" target="_blank" rel="noopener" style="font-size:12px; color:var(--red);">Kaynağı aç ↗</a>
                    </td>
                    <td><?= $it['is_active'] ? '<span class="status-paid">Yayında</span>' : '<span class="status-pending">Pasif</span>' ?></td>
                    <td style="display:flex; gap:6px;">
                        <a href="<?= e(url('admin/manset.php?duzenle=' . (int)$it['id'])) ?>" class="btn btn-secondary btn-sm">Düzenle</a>
                        <form method="post" onsubmit="return confirm('Bu basın haberini silmek istediğinize emin misiniz?');">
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
