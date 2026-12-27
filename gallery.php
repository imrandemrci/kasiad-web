<?php
// Eski site uyumluluk yönlendirmesi: gallery.php?i=1 -> yonetim.php
declare(strict_types=1);
require_once __DIR__ . '/includes/helpers.php';

$map = [
    1 => 'yonetim-kurulu',
    2 => 'genc-kasiad',
    3 => 'danisma-kurulu',
    4 => 'disiplin-kurulu',
    5 => 'denetleme-kurulu',
];
$id = (int)($_GET['i'] ?? 1);
$grup = $map[$id] ?? ($id >= 95 ? 'calisma-gruplari' : 'yonetim-kurulu');
redirect('yonetim.php?grup=' . $grup);
