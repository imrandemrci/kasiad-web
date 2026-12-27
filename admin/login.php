<?php
declare(strict_types=1);

require_once dirname(__DIR__) . '/includes/helpers.php';

if (is_admin_logged_in()) {
    redirect('admin/index.php');
}

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!verify_csrf()) {
        $error = 'Güvenlik doğrulaması başarısız oldu.';
    } else {
        $username = trim((string)($_POST['username'] ?? ''));
        $password = (string)($_POST['password'] ?? '');

        $stmt = db()->prepare('SELECT * FROM admins WHERE username = ? LIMIT 1');
        $stmt->execute([$username]);
        $admin = $stmt->fetch();

        if ($admin && password_verify($password, $admin['password_hash'])) {
            session_regenerate_id(true);
            $_SESSION['admin_id'] = (int)$admin['id'];
            $_SESSION['admin_name'] = $admin['full_name'];
            redirect('admin/index.php');
        } else {
            $error = 'Kullanıcı adı veya şifre hatalı.';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Yönetici Girişi | KASİAD</title>
    <link rel="icon" href="<?= e(url('assets/images/favicon.png')) ?>">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        body {
            margin: 0;
            font-family: 'Poppins', sans-serif;
            background: linear-gradient(135deg, #141926, #272f45);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px;
        }
        .login-card {
            background: #fff;
            width: 100%;
            max-width: 410px;
            border-radius: 14px;
            padding: 34px 30px;
            box-shadow: 0 20px 50px rgba(0,0,0,0.25);
        }
        .form-label { display:block; font-size:13px; font-weight:600; margin-bottom:6px; color:#141926; }
        .form-control {
            width:100%;
            box-sizing:border-box;
            padding:11px 13px;
            border:1px solid #cfd5df;
            border-radius:8px;
            font-family:inherit;
            font-size:14px;
            margin-bottom:16px;
        }
        .btn {
            width:100%;
            padding:12px;
            background:#D83434;
            color:#fff;
            border:none;
            border-radius:8px;
            font-family:inherit;
            font-size:14px;
            font-weight:600;
            cursor:pointer;
        }
        .btn:hover { background:#b52424; }
        .err {
            background:#fef3f2;
            border:1px solid #fecdca;
            color:#b42318;
            padding:10px 14px;
            border-radius:8px;
            font-size:13px;
            margin-bottom:16px;
        }
    </style>
</head>
<body>
    <div class="login-card">
        <div style="text-align:center; margin-bottom:24px;">
            <img src="<?= e(url('assets/images/logo.png')) ?>" alt="KASİAD" style="height:52px; width:auto;">
            <h2 style="margin:12px 0 4px; font-size:18px; color:#141926;">Yönetim Paneli Girişi</h2>
        </div>

        <?php if ($error !== ''): ?>
            <div class="err"><?= e($error) ?></div>
        <?php endif; ?>

        <form method="post">
            <?= csrf_field() ?>
            <label class="form-label">Kullanıcı Adı</label>
            <input type="text" name="username" class="form-control" required autofocus>

            <label class="form-label">Şifre</label>
            <input type="password" name="password" class="form-control" required>

            <button type="submit" class="btn">Giriş Yap</button>
        </form>

        <div style="text-align:center; margin-top:18px; font-size:12.5px;">
            <a href="<?= e(url('index.php')) ?>" style="color:#68707e; text-decoration:none;">← Siteye Dön</a>
        </div>
    </div>
</body>
</html>
