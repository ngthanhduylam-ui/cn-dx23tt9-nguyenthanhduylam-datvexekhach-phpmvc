<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= e(config('app_name')) ?></title>
    <link rel="stylesheet" href="<?= e(base_url('public/css/app.css')) ?>">
</head>
<body>
<header class="topbar">
    <div class="container topbar-inner">
        <h1><a href="<?= e(base_url()) ?>" class="brand">🚍 <?= e(config('app_name')) ?></a></h1>
        <nav>
            <a href="<?= e(base_url()) ?>">Tìm chuyến</a>
            <a href="<?= e(base_url('history')) ?>">Tra cứu vé</a>
            <a href="<?= e(base_url('admin/login')) ?>">Quản trị</a>
        </nav>
    </div>
</header>

<main class="container">
    <?php if ($message = flash('success')): ?>
        <div class="alert success"><?= e($message) ?></div>
    <?php endif; ?>
    <?php if ($message = flash('error')): ?>
        <div class="alert error"><?= e($message) ?></div>
    <?php endif; ?>

    <?= $content ?>
</main>

<footer class="footer container">Hệ thống đặt vé xe khách trực tuyến</footer>
</body>
</html>
