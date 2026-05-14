<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin - <?= e(config('app_name')) ?></title>
    <link rel="stylesheet" href="<?= e(base_url('public/css/app.css')) ?>">
</head>
<body class="admin-body">
<div class="admin-shell">
    <aside class="sidebar">
        <h2 class="sidebar-title">Admin Panel</h2>
        <nav class="sidebar-nav">
            <a href="<?= e(base_url('admin')) ?>">Dashboard</a>
            <a href="<?= e(base_url('admin/routes')) ?>">Tuyến xe</a>
            <a href="<?= e(base_url('admin/trips')) ?>">Chuyến xe</a>
            <a href="<?= e(base_url('admin/schedules')) ?>">Lịch trình</a>
            <a href="<?= e(base_url('admin/tickets')) ?>">Vé đã đặt</a>
            <a href="<?= e(base_url()) ?>" target="_blank">Trang người dùng</a>
        </nav>
        <form action="<?= e(base_url('admin/logout')) ?>" method="post">
            <button class="btn btn-danger" type="submit">Đăng xuất</button>
        </form>
    </aside>

    <main class="admin-main">
        <div class="admin-topbar">
            <strong><?= e(admin_user()['full_name'] ?? admin_user()['username'] ?? 'Admin') ?></strong>
        </div>

        <?php if ($message = flash('success')): ?>
            <div class="alert success"><?= e($message) ?></div>
        <?php endif; ?>
        <?php if ($message = flash('error')): ?>
            <div class="alert error"><?= e($message) ?></div>
        <?php endif; ?>

        <?= $content ?>
    </main>
</div>
<script src="<?= e(base_url('public/js/admin.js')) ?>"></script>
</body>
</html>
