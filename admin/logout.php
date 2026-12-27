<?php
declare(strict_types=1);

require_once dirname(__DIR__) . '/includes/helpers.php';

unset($_SESSION['admin_id'], $_SESSION['admin_name']);
redirect('admin/login.php');
