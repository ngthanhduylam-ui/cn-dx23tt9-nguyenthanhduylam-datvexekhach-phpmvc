<h1><?= $action === 'create' ? 'Thêm chuyến xe' : 'Sửa chuyến xe' ?></h1>

<section class="card">
    <form method="post" class="grid-form">
        <div>
            <label>Tuyến xe *</label>
            <select name="route_id" required>
                <option value="">-- Chọn tuyến --</option>
                <?php foreach ($routes as $route): ?>
                    <option value="<?= (int) $route['id'] ?>" <?= ((int) ($trip['route_id'] ?? 0) === (int) $route['id']) ? 'selected' : '' ?>>
                        <?= e($route['origin']) ?> → <?= e($route['destination']) ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </div>
        <div>
            <label>Loại xe *</label>
            <select name="bus_type_id" required>
                <option value="">-- Chọn loại xe --</option>
                <?php foreach ($busTypes as $bus): ?>
                    <option value="<?= (int) $bus['id'] ?>" <?= ((int) ($trip['bus_type_id'] ?? 0) === (int) $bus['id']) ? 'selected' : '' ?>>
                        <?= e($bus['name']) ?> (<?= (int) $bus['seat_count'] ?> chỗ)
                    </option>
                <?php endforeach; ?>
            </select>
        </div>
        <div>
            <label>Mã chuyến *</label>
            <input type="text" name="trip_code" value="<?= e($trip['trip_code'] ?? '') ?>" required>
        </div>
        <div>
            <label>Ghi chú</label>
            <input type="text" name="note" value="<?= e($trip['note'] ?? '') ?>">
        </div>
        <div class="full">
            <button class="btn" type="submit">Lưu</button>
            <a class="btn btn-secondary" href="<?= e(base_url('admin/trips')) ?>">Quay lại</a>
        </div>
    </form>
</section>
