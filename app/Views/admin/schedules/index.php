<div class="page-actions">
    <h1>Quản lý lịch trình</h1>
    <a class="btn" href="<?= e(base_url('admin/schedules/create')) ?>">+ Thêm lịch trình</a>
</div>

<section class="card">
    <div class="table-wrap">
        <table>
            <thead>
            <tr>
                <th>ID</th>
                <th>Chuyến</th>
                <th>Tuyến</th>
                <th>Loại xe</th>
                <th>Giờ đi</th>
                <th>Giờ đến</th>
                <th>Trạng thái</th>
                <th>Thao tác</th>
            </tr>
            </thead>
            <tbody>
            <?php foreach ($schedules as $item): ?>
                <tr>
                    <td><?= (int) $item['id'] ?></td>
                    <td><?= e($item['trip_code']) ?></td>
                    <td><?= e($item['origin']) ?> → <?= e($item['destination']) ?></td>
                    <td><?= e($item['bus_type_name']) ?></td>
                    <td><?= e(substr($item['departure_time'], 0, 5)) ?></td>
                    <td><?= e(substr($item['arrival_time'], 0, 5)) ?></td>
                    <td><?= (int) $item['is_active'] === 1 ? 'Hoạt động' : 'Tạm dừng' ?></td>
                    <td class="actions">
                        <a class="btn btn-secondary" href="<?= e(base_url('admin/schedules/edit/' . $item['id'])) ?>">Sửa</a>
                        <form method="post" action="<?= e(base_url('admin/schedules/delete/' . $item['id'])) ?>" onsubmit="return confirm('Xóa lịch trình này?')">
                            <button class="btn btn-danger" type="submit">Xóa</button>
                        </form>
                    </td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</section>
