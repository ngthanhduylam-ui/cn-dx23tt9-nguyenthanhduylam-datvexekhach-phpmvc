<div class="page-actions">
    <h1>Quản lý chuyến xe</h1>
    <a class="btn" href="<?= e(base_url('admin/trips/create')) ?>">+ Thêm chuyến xe</a>
</div>

<section class="card">
    <div class="table-wrap">
        <table>
            <thead>
            <tr>
                <th>ID</th>
                <th>Mã chuyến</th>
                <th>Tuyến</th>
                <th>Loại xe</th>
                <th>Ghi chú</th>
                <th>Thao tác</th>
            </tr>
            </thead>
            <tbody>
            <?php foreach ($trips as $trip): ?>
                <tr>
                    <td><?= (int) $trip['id'] ?></td>
                    <td><?= e($trip['trip_code']) ?></td>
                    <td><?= e($trip['origin']) ?> → <?= e($trip['destination']) ?></td>
                    <td><?= e($trip['bus_type_name']) ?> (<?= (int) $trip['seat_count'] ?>)</td>
                    <td><?= e($trip['note'] ?? '') ?></td>
                    <td class="actions">
                        <a class="btn btn-secondary" href="<?= e(base_url('admin/trips/edit/' . $trip['id'])) ?>">Sửa</a>
                        <form method="post" action="<?= e(base_url('admin/trips/delete/' . $trip['id'])) ?>" onsubmit="return confirm('Xóa chuyến xe này?')">
                            <button class="btn btn-danger" type="submit">Xóa</button>
                        </form>
                    </td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</section>
