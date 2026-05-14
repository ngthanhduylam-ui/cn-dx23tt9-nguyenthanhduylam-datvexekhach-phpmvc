<h1><?= $action === 'create' ? 'Thêm lịch trình' : 'Sửa lịch trình' ?></h1>

<section class="card">
    <form method="post" class="grid-form">
        <div class="full">
            <label>Chuyến xe *</label>
            <select name="trip_id" required>
                <option value="">-- Chọn chuyến --</option>
                <?php foreach ($trips as $trip): ?>
                    <option value="<?= (int) $trip['id'] ?>" <?= ((int) ($schedule['trip_id'] ?? 0) === (int) $trip['id']) ? 'selected' : '' ?>>
                        <?= e($trip['trip_code']) ?> | <?= e($trip['origin']) ?> → <?= e($trip['destination']) ?> | <?= e($trip['bus_type_name']) ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </div>
        <div>
            <label>Giờ đi *</label>
            <input type="time" name="departure_time" value="<?= e(substr($schedule['departure_time'] ?? '00:00:00', 0, 5)) ?>" required>
        </div>
        <div>
            <label>Giờ đến *</label>
            <input type="time" name="arrival_time" value="<?= e(substr($schedule['arrival_time'] ?? '00:00:00', 0, 5)) ?>" required>
        </div>
        <div>
            <label>
                <input type="checkbox" name="is_active" value="1" <?= ((int) ($schedule['is_active'] ?? 1) === 1) ? 'checked' : '' ?>>
                Hoạt động
            </label>
        </div>
        <div class="full">
            <button class="btn" type="submit">Lưu</button>
            <a class="btn btn-secondary" href="<?= e(base_url('admin/schedules')) ?>">Quay lại</a>
        </div>
    </form>
</section>
