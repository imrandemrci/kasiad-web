<?php
// Eski site uyumluluk yönlendirmesi: member-list.php -> uyeler.php
declare(strict_types=1);
require_once __DIR__ . '/includes/helpers.php';
$sector = trim((string)($_GET['sector'] ?? ''));
redirect($sector !== '' ? 'uyeler.php?sektor=' . urlencode($sector) : 'uyeler.php');
