<div class="page-actions">
    <h1>Quản lý tuyến xe</h1>
    <a class="btn" href="<?= e(base_url('admin/routes/create')) ?>">+ Thêm tuyến xe</a>
</div>

<section class="card">
    <div class="table-wrap">
        <table>
            <thead>
            <tr>
                <th>ID</th>
                <th>Điểm đi</th>
                <th>Điểm đến</th>
                <th>Khoảng cách (km)</th>
                <th>Giá cơ bản</th>
                <th>Thao tác</th>
            </tr>
            </thead>
            <tbody>
            <?php foreach ($routes as $route): ?>
                <tr>
                    <td><?= (int) $route['id'] ?></td>
                    <td><?= e($route['origin']) ?></td>
                    <td><?= e($route['destination']) ?></td>
                    <td><?= e((string) $route['distance_km']) ?></td>
                    <td><?= number_format((float) $route['base_price']) ?> đ</td>
                    <td class="actions">
                        <a class="btn btn-secondary" href="<?= e(base_url('admin/routes/edit/' . $route['id'])) ?>">Sửa</a>
                        <form method="post" action="<?= e(base_url('admin/routes/delete/' . $route['id'])) ?>" onsubmit="return confirm('Xóa tuyến xe này?')">
                            <button class="btn btn-danger" type="submit">Xóa</button>
                        </form>
                    </td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</section>
