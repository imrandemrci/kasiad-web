<?php
// Eski site uyumluluk yönlendirmesi: article-cat.php?i=2 -> haberler.php
declare(strict_types=1);
require_once __DIR__ . '/includes/helpers.php';

$map = [
    2 => 'haberler',
    3 => 'duyurular',
    12 => 'basin-bultenleri',
    15 => 'e-bulten',
];
$id = (int)($_GET['i'] ?? 0);
redirect(isset($map[$id]) ? 'haberler.php?kategori=' . $map[$id] : 'haberler.php');
