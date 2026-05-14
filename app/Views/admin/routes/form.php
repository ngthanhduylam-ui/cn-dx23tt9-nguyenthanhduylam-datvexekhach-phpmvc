<h1><?= $action === 'create' ? 'Thêm tuyến xe' : 'Sửa tuyến xe' ?></h1>

<section class="card">
    <form method="post" class="grid-form">
        <div>
            <label>Điểm đi *</label>
            <input type="text" name="origin" value="<?= e($route['origin'] ?? '') ?>" required>
        </div>
        <div>
            <label>Điểm đến *</label>
            <input type="text" name="destination" value="<?= e($route['destination'] ?? '') ?>" required>
        </div>
        <div>
            <label>Khoảng cách (km)</label>
            <input type="number" step="0.01" name="distance_km" value="<?= e((string) ($route['distance_km'] ?? 0)) ?>">
        </div>
        <div>
            <label>Giá cơ bản *</label>
            <input type="number" step="1000" name="base_price" value="<?= e((string) ($route['base_price'] ?? 0)) ?>" required>
        </div>
        <div class="full">
            <button class="btn" type="submit">Lưu</button>
            <a class="btn btn-secondary" href="<?= e(base_url('admin/routes')) ?>">Quay lại</a>
        </div>
    </form>
</section>
