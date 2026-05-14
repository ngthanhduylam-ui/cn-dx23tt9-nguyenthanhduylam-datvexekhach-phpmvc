<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Đăng nhập quản trị - <?= e(config('app_name')) ?></title>
    <link rel="stylesheet" href="<?= e(base_url('public/css/app.css')) ?>">
</head>
<body class="auth-body">
<div class="auth-card">
    <h2>Đăng nhập quản trị</h2>
    <?php if ($message = flash('error')): ?>
        <div class="alert error"><?= e($message) ?></div>
    <?php endif; ?>
    <?= $content ?>
</div>
</body>
</html>
