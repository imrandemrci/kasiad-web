<?php
declare(strict_types=1);

require_once __DIR__ . '/includes/layout.php';

$pdo = db();

if ($_SERVER['REQUEST_METHOD'] === 'POST' && verify_csrf()) {
    $action = (string)($_POST['action'] ?? '');
    $id = (int)($_POST['id'] ?? 0);
    if ($action === 'delete' && $id > 0) {
        $pdo->prepare('DELETE FROM contact_messages WHERE id = ?')->execute([$id]);
    }
}

$pdo->exec('UPDATE contact_messages SET is_read = 1 WHERE is_read = 0');
$messages = $pdo->query('SELECT * FROM contact_messages ORDER BY created_at DESC')->fetchAll();

admin_header('İletişim Mesajları', 'mesajlar');
?>

<div class="sub-tabs">
    <a href="<?= e(url('admin/ayarlar.php')) ?>" class="btn btn-secondary">Site Bilgileri &amp; Şifre</a>
    <a href="<?= e(url('admin/mesajlar.php')) ?>" class="btn btn-primary">İletişim Mesajları</a>
</div>

<div class="card">
    <h3 style="margin-top:0;">Gelen İletişim Formu Mesajları (<?= count($messages) ?>)</h3>
    <?php if (empty($messages)): ?>
        <p style="color:var(--muted); margin:0;">Henüz gelen mesaj bulunmuyor.</p>
    <?php else: ?>
        <table>
            <thead>
                <tr>
                    <th>Gönderen</th>
                    <th>İletişim</th>
                    <th>Konu &amp; Mesaj</th>
                    <th>Tarih</th>
                    <th>İşlem</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($messages as $m): ?>
                    <tr>
                        <td><strong><?= e($m['full_name']) ?></strong></td>
                        <td><small><?= e($m['email']) ?><br><?= e((string)$m['phone']) ?></small></td>
                        <td>
                            <strong><?= e((string)$m['subject']) ?></strong><br>
                            <span style="color:var(--text);"><?= nl2br(e($m['message'])) ?></span>
                        </td>
                        <td><small><?= e($m['created_at']) ?></small></td>
                        <td>
                            <form method="post" onsubmit="return confirm('Mesajı silmek istediğinize emin misiniz?');">
                                <?= csrf_field() ?>
                                <input type="hidden" name="action" value="delete">
                                <input type="hidden" name="id" value="<?= (int)$m['id'] ?>">
                                <button type="submit" class="btn btn-danger btn-sm">Sil</button>
                            </form>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    <?php endif; ?>
</div>

<?php admin_footer(); ?>
