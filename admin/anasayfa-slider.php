<?php
declare(strict_types=1);

require_once __DIR__ . '/includes/layout.php';

$pdo = db();
$alert = null;

if ($_SERVER['REQUEST_METHOD'] === 'POST' && verify_csrf()) {
    $action = (string)($_POST['action'] ?? '');

    if ($action === 'delete') {
        $id = (int)($_POST['id'] ?? 0);
        $pdo->prepare('DELETE FROM hero_slides WHERE id = ?')->execute([$id]);
        $alert = ['type' => 'success', 'msg' => 'Slayt silindi.'];
    } elseif ($action === 'save') {
        $id = (int)($_POST['id'] ?? 0);
        $eyebrow = trim((string)($_POST['eyebrow'] ?? 'KAHRAMANMARAŞ · TÜRKİYE'));
        $title = trim((string)($_POST['title'] ?? ''));
        $summary = trim((string)($_POST['summary'] ?? ''));
        $btn1Label = trim((string)($_POST['btn1_label'] ?? ''));
        $btn1Url = trim((string)($_POST['btn1_url'] ?? ''));
        $btn2Label = trim((string)($_POST['btn2_label'] ?? ''));
        $btn2Url = trim((string)($_POST['btn2_url'] ?? ''));
        $sortOrder = (int)($_POST['sort_order'] ?? 1);
        $isActive = !empty($_POST['is_active']) ? 1 : 0;

        $uploadedImg = handle_image_upload('image', 'slider');

        if ($title === '') {
            $alert = ['type' => 'danger', 'msg' => 'Slayt ana başlığı zorunludur.'];
        } else {
            if ($id > 0) {
                if ($uploadedImg) {
                    $st = $pdo->prepare(
                        'UPDATE hero_slides
                         SET eyebrow=?, title=?, summary=?, image=?, btn1_label=?, btn1_url=?, btn2_label=?, btn2_url=?, sort_order=?, is_active=?
                         WHERE id=?'
                    );
                    $st->execute([$eyebrow, $title, $summary, $uploadedImg, $btn1Label, $btn1Url, $btn2Label, $btn2Url, $sortOrder, $isActive, $id]);
                } else {
                    $st = $pdo->prepare(
                        'UPDATE hero_slides
                         SET eyebrow=?, title=?, summary=?, btn1_label=?, btn1_url=?, btn2_label=?, btn2_url=?, sort_order=?, is_active=?
                         WHERE id=?'
                    );
                    $st->execute([$eyebrow, $title, $summary, $btn1Label, $btn1Url, $btn2Label, $btn2Url, $sortOrder, $isActive, $id]);
                }
                $alert = ['type' => 'success', 'msg' => 'Ana sayfa slaytı güncellendi.'];
            } else {
                $imgToSave = $uploadedImg ?: 'assets/images/news/slider-gelecek.jpg';
                $st = $pdo->prepare(
                    'INSERT INTO hero_slides (eyebrow, title, summary, image, btn1_label, btn1_url, btn2_label, btn2_url, sort_order, is_active)
                     VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)'
                );
                $st->execute([$eyebrow, $title, $summary, $imgToSave, $btn1Label, $btn1Url, $btn2Label, $btn2Url, $sortOrder, $isActive]);
                $alert = ['type' => 'success', 'msg' => 'Yeni ana sayfa slaytı eklendi.'];
            }
        }
    }
}

$editSlide = null;
if (isset($_GET['duzenle'])) {
    $st = $pdo->prepare('SELECT * FROM hero_slides WHERE id = ?');
    $st->execute([(int)$_GET['duzenle']]);
    $editSlide = $st->fetch() ?: null;
}

$slides = $pdo->query('SELECT * FROM hero_slides ORDER BY sort_order ASC, id ASC')->fetchAll();

admin_header('Ana Sayfa Görselleri, Başlıklar ve Butonlar', 'slider');
?>

<?php if ($alert): ?>
    <div class="alert alert-<?= e($alert['type']) ?>"><?= e($alert['msg']) ?></div>
<?php endif; ?>

<div class="card">
    <h3 style="margin-top:0;"><?= $editSlide ? 'Slaytı Düzenle' : 'Yeni Ana Sayfa Slaytı Ekle' ?></h3>
    <p style="color:var(--muted); font-size:13px; margin-bottom:18px;">
        Ana sayfanın en üstündeki tam ekran fotoğraf, üzerindeki başlıklar ve iki aksiyon butonu buradan yönetilir. İkinci butonu göstermek istemiyorsanız yazı alanını boş bırakabilirsiniz.
    </p>

    <form method="post" enctype="multipart/form-data">
        <?= csrf_field() ?>
        <input type="hidden" name="action" value="save">
        <input type="hidden" name="id" value="<?= (int)($editSlide['id'] ?? 0) ?>">

        <div class="form-grid">
            <div class="form-group">
                <label class="form-label">Üst Küçük Etiket (Kırmızı Çizgi Yanı)</label>
                <input type="text" name="eyebrow" class="form-control" value="<?= e($editSlide['eyebrow'] ?? 'KAHRAMANMARAŞ · TÜRKİYE') ?>" placeholder="Örn: GELECEK · İNOVASYON">
            </div>

            <div class="form-group">
                <label class="form-label">Sıra No (1 = İlk Slayt)</label>
                <input type="number" name="sort_order" class="form-control" value="<?= (int)($editSlide['sort_order'] ?? (count($slides) + 1)) ?>">
            </div>

            <div class="form-group full">
                <label class="form-label">Büyük Ana Başlık *</label>
                <input type="text" name="title" class="form-control" required value="<?= e($editSlide['title'] ?? '') ?>" placeholder="Örn: Kahramanmaraş'ın Geleceğine Yatırım">
            </div>

            <div class="form-group full">
                <label class="form-label">Alt Açıklama Metni</label>
                <textarea name="summary" rows="2" class="form-control" placeholder="Başlığın altında görünecek kısa açıklama..."><?= e($editSlide['summary'] ?? '') ?></textarea>
            </div>

            <div class="form-group full">
                <label class="form-label">Arka Plan Büyük Görsel (Yatay Yüksek Çözünürlük JPG/PNG/WebP)</label>
                <?php if (!empty($editSlide['image'])): ?>
                    <div style="margin-bottom:8px;">
                        <img src="<?= e(url($editSlide['image'])) ?>" alt="" style="height:84px; width:160px; object-fit:cover; border-radius:6px; border:1px solid var(--border);">
                    </div>
                <?php endif; ?>
                <input type="file" name="image" class="form-control" accept="image/*">
            </div>

            <div class="form-group">
                <label class="form-label">1. Buton Yazısı (Kırmızı Ana Buton)</label>
                <input type="text" name="btn1_label" class="form-control" value="<?= e($editSlide['btn1_label'] ?? 'Faaliyetlerimiz') ?>" placeholder="Örn: Faaliyetlerimiz">
            </div>

            <div class="form-group">
                <label class="form-label">1. Buton Hedef Adresi</label>
                <input type="text" name="btn1_url" class="form-control" value="<?= e($editSlide['btn1_url'] ?? 'projeler.php') ?>" placeholder="Örn: projeler.php veya haber-detay.php?slug=...">
            </div>

            <div class="form-group">
                <label class="form-label">2. Buton Yazısı (Çerçeveli İkinci Buton - Opsiyonel)</label>
                <input type="text" name="btn2_label" class="form-control" value="<?= e($editSlide['btn2_label'] ?? '') ?>" placeholder="Örn: İletişime Geçin (Boş bırakılırsa gizlenir)">
            </div>

            <div class="form-group">
                <label class="form-label">2. Buton Hedef Adresi</label>
                <input type="text" name="btn2_url" class="form-control" value="<?= e($editSlide['btn2_url'] ?? '') ?>" placeholder="Örn: iletisim.php veya sayfa.php?slug=baskanin-mesaji">
            </div>

            <div class="form-group full">
                <label style="display:inline-flex; align-items:center; gap:8px; cursor:pointer;">
                    <input type="checkbox" name="is_active" value="1" <?= (!isset($editSlide) || !empty($editSlide['is_active'])) ? 'checked' : '' ?>>
                    <span>Bu slayt ana sayfada aktif olarak gösterilsin</span>
                </label>
            </div>
        </div>

        <button type="submit" class="btn btn-primary"><?= $editSlide ? 'Slaytı Güncelle' : 'Slaytı Ekle' ?></button>
        <?php if ($editSlide): ?>
            <a href="<?= e(url('admin/anasayfa-slider.php')) ?>" class="btn btn-secondary">İptal</a>
        <?php endif; ?>
    </form>
</div>

<div class="card">
    <h3 style="margin-top:0;">Mevcut Ana Sayfa Slaytları (<?= count($slides) ?>)</h3>
    <table>
        <thead>
            <tr>
                <th>Sıra</th>
                <th>Görsel</th>
                <th>Başlık &amp; Üst Etiket</th>
                <th>Butonlar</th>
                <th>Durum</th>
                <th>İşlem</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($slides as $s): ?>
                <tr>
                    <td><strong><?= (int)$s['sort_order'] ?></strong></td>
                    <td>
                        <?php if (!empty($s['image'])): ?>
                            <img src="<?= e(url($s['image'])) ?>" alt="" style="width:92px; height:52px; object-fit:cover; border-radius:6px;">
                        <?php endif; ?>
                    </td>
                    <td>
                        <small style="color:var(--red); font-weight:700;"><?= e((string)$s['eyebrow']) ?></small><br>
                        <strong><?= e($s['title']) ?></strong>
                    </td>
                    <td>
                        <?php if (!empty($s['btn1_label'])): ?>
                            <span class="pill-link" style="padding:3px 8px; font-size:11.5px;"><?= e($s['btn1_label']) ?></span>
                        <?php endif; ?>
                        <?php if (!empty($s['btn2_label'])): ?>
                            <span class="pill-link" style="padding:3px 8px; font-size:11.5px;"><?= e($s['btn2_label']) ?></span>
                        <?php endif; ?>
                    </td>
                    <td><?= $s['is_active'] ? '<span class="status-paid">Yayında</span>' : '<span class="status-pending">Pasif</span>' ?></td>
                    <td style="display:flex; gap:6px;">
                        <a href="<?= e(url('admin/anasayfa-slider.php?duzenle=' . (int)$s['id'])) ?>" class="btn btn-secondary btn-sm">Düzenle</a>
                        <form method="post" onsubmit="return confirm('Bu slaytı silmek istediğinize emin misiniz?');">
                            <?= csrf_field() ?>
                            <input type="hidden" name="action" value="delete">
                            <input type="hidden" name="id" value="<?= (int)$s['id'] ?>">
                            <button type="submit" class="btn btn-danger btn-sm">Sil</button>
                        </form>
                    </td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>

<?php admin_footer(); ?>
