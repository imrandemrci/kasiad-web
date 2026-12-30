<?php
declare(strict_types=1);

require_once __DIR__ . '/includes/layout.php';

$pdo = db();
$alert = null;

$builtInKeys = ['kurumsal', 'uyeler', 'faaliyetler', 'medya', 'kahramanmaras', 'manifesto', 'iletisim'];

if ($_SERVER['REQUEST_METHOD'] === 'POST' && verify_csrf()) {
    $action = (string)($_POST['action'] ?? '');

    if ($action === 'update_all' && !empty($_POST['items']) && is_array($_POST['items'])) {
        $st = $pdo->prepare('UPDATE menu_items SET label = ?, url = ?, sort_order = ?, is_visible = ? WHERE id = ?');
        foreach ($_POST['items'] as $id => $row) {
            $label = trim((string)($row['label'] ?? ''));
            $targetUrl = trim((string)($row['url'] ?? ''));
            $order = (int)($row['sort_order'] ?? 1);
            $vis = !empty($row['is_visible']) ? 1 : 0;
            if ($label !== '' && $targetUrl !== '') {
                $st->execute([$label, $targetUrl, $order, $vis, (int)$id]);
            }
        }
        $alert = ['type' => 'success', 'msg' => 'Üst menü sıralaması ve başlıkları güncellendi.'];
    } elseif ($action === 'add_custom') {
        $label = trim((string)($_POST['label'] ?? ''));
        $targetUrl = trim((string)($_POST['url'] ?? ''));
        $order = (int)($_POST['sort_order'] ?? 8);
        if ($label !== '' && $targetUrl !== '') {
            $key = 'custom-' . slugify($label);
            $pdo->prepare('INSERT INTO menu_items (menu_key, label, url, sort_order, is_visible) VALUES (?, ?, ?, ?, 1)')
                ->execute([$key, $label, $targetUrl, $order]);
            $alert = ['type' => 'success', 'msg' => 'Yeni menü bağlantısı eklendi.'];
        }
    } elseif ($action === 'delete_custom') {
        $id = (int)($_POST['id'] ?? 0);
        $st = $pdo->prepare('SELECT menu_key FROM menu_items WHERE id = ?');
        $st->execute([$id]);
        $mKey = (string)$st->fetchColumn();
        if ($mKey !== '' && !in_array($mKey, $builtInKeys, true)) {
            $pdo->prepare('DELETE FROM menu_items WHERE id = ?')->execute([$id]);
            $alert = ['type' => 'success', 'msg' => 'Özel menü bağlantısı silindi.'];
        }
    }
}

$menuItems = $pdo->query('SELECT * FROM menu_items ORDER BY sort_order ASC, id ASC')->fetchAll();

admin_header('Menü Ayarları — Üst Navigasyon', 'menu');
?>

<?php if ($alert): ?>
    <div class="alert alert-<?= e($alert['type']) ?>"><?= e($alert['msg']) ?></div>
<?php endif; ?>

<div class="card">
    <h3 style="margin-top:0;">Üst Menü Başlıkları ve Sıralaması</h3>
    <p style="color:var(--muted); font-size:13px; margin-bottom:18px;">
        Menü başlıklarını yeniden adlandırabilir, sıra numaralarını değiştirebilir veya istediğiniz bir menüyü geçici olarak gizleyebilirsiniz.
    </p>

    <form method="post">
        <?= csrf_field() ?>
        <input type="hidden" name="action" value="update_all">
        <table>
            <thead>
                <tr>
                    <th style="width:90px;">Sıra</th>
                    <th>Menü Başlığı</th>
                    <th>Hedef Sayfa / URL</th>
                    <th style="width:110px;">Görünür</th>
                    <th style="width:90px;">Tür</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($menuItems as $mi):
                    $id = (int)$mi['id'];
                    $isBuiltIn = in_array($mi['menu_key'], $builtInKeys, true);
                ?>
                    <tr>
                        <td>
                            <input type="number" name="items[<?= $id ?>][sort_order]" class="form-control" value="<?= (int)$mi['sort_order'] ?>">
                        </td>
                        <td>
                            <input type="text" name="items[<?= $id ?>][label]" class="form-control" required value="<?= e($mi['label']) ?>">
                        </td>
                        <td>
                            <input type="text" name="items[<?= $id ?>][url]" class="form-control" required value="<?= e($mi['url']) ?>">
                        </td>
                        <td>
                            <label style="display:inline-flex; align-items:center; gap:6px; cursor:pointer;">
                                <input type="checkbox" name="items[<?= $id ?>][is_visible]" value="1" <?= $mi['is_visible'] ? 'checked' : '' ?>>
                                <span>Aktif</span>
                            </label>
                        </td>
                        <td>
                            <?php if ($isBuiltIn): ?>
                                <small style="color:var(--muted);">Standart</small>
                            <?php else: ?>
                                <button type="submit" form="delMenu<?= $id ?>" class="btn btn-danger btn-sm">Sil</button>
                            <?php endif; ?>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>

        <div style="margin-top:16px;">
            <button type="submit" class="btn btn-primary">Menü Değişikliklerini Kaydet</button>
        </div>
    </form>

    <?php foreach ($menuItems as $mi):
        if (!in_array($mi['menu_key'], $builtInKeys, true)):
            $id = (int)$mi['id'];
    ?>
        <form id="delMenu<?= $id ?>" method="post" onsubmit="return confirm('Bu özel menü bağlantısını silmek istediğinize emin misiniz?');">
            <?= csrf_field() ?>
            <input type="hidden" name="action" value="delete_custom">
            <input type="hidden" name="id" value="<?= $id ?>">
        </form>
    <?php endif; endforeach; ?>
</div>

<div class="card">
    <h3 style="margin-top:0;">Yeni Özel Menü Bağlantısı Ekle</h3>
    <form method="post">
        <?= csrf_field() ?>
        <input type="hidden" name="action" value="add_custom">
        <div class="form-grid">
            <div class="form-group">
                <label class="form-label">Menü Başlığı *</label>
                <input type="text" name="label" class="form-control" required placeholder="Örn: ZİRVE 2027">
            </div>
            <div class="form-group">
                <label class="form-label">Hedef Adres (Sayfa veya https://...) *</label>
                <input type="text" name="url" class="form-control" required placeholder="Örn: sayfa.php?slug=kasiad-ekonomi-zirvesi">
            </div>
            <div class="form-group">
                <label class="form-label">Sıra</label>
                <input type="number" name="sort_order" class="form-control" value="<?= count($menuItems) + 1 ?>">
            </div>
        </div>
        <button type="submit" class="btn btn-secondary">Menüye Ekle</button>
    </form>
</div>

<?php admin_footer(); ?>
