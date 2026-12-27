<?php
// Eski site uyumluluk yönlendirmesi: article.php?i=4 -> ilgili kurumsal sayfa veya haber
declare(strict_types=1);
require_once __DIR__ . '/includes/helpers.php';

$legacyId = (int)($_GET['i'] ?? 0);
if ($legacyId > 0) {
    $stmt = db()->prepare('SELECT slug FROM pages WHERE legacy_id = ? LIMIT 1');
    $stmt->execute([$legacyId]);
    if ($slug = $stmt->fetchColumn()) {
        redirect('sayfa.php?slug=' . $slug);
    }
    $stmtPost = db()->prepare('SELECT slug FROM posts WHERE legacy_id = ? LIMIT 1');
    $stmtPost->execute([$legacyId]);
    if ($postSlug = $stmtPost->fetchColumn()) {
        redirect('haber-detay.php?slug=' . $postSlug);
    }
}
redirect('sayfa.php?slug=tarihce');
