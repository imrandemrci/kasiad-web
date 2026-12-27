<?php
declare(strict_types=1);

require_once __DIR__ . '/includes/helpers.php';

unset($_SESSION['member_id']);
redirect('uye-giris.php');
