<section class="card">
    <h2>Tìm chuyến xe</h2>
    <form method="get" action="<?= e(base_url('search')) ?>" class="grid-form">
        <div>
            <label>Điểm đi</label>
            <select name="origin">
                <option value="">-- Tất cả --</option>
                <?php foreach ($origins as $o): ?>
                    <option value="<?= e($o['origin']) ?>" <?= ($filters['origin'] === $o['origin']) ? 'selected' : '' ?>><?= e($o['origin']) ?></option>
                <?php endforeach; ?>
            </select>
        </div>
        <div>
            <label>Điểm đến</label>
            <select name="destination">
                <option value="">-- Tất cả --</option>
                <?php foreach ($destinations as $d): ?>
                    <option value="<?= e($d['destination']) ?>" <?= ($filters['destination'] === $d['destination']) ? 'selected' : '' ?>><?= e($d['destination']) ?></option>
                <?php endforeach; ?>
            </select>
        </div>
        <div>
            <label>Ngày đi</label>
            <input type="date" name="date" value="<?= e($filters['date']) ?>">
        </div>
        <div>
            <label>Loại xe</label>
            <select name="bus_type_id">
                <option value="">-- Tất cả --</option>
                <?php foreach ($busTypes as $b): ?>
                    <option value="<?= (int) $b['id'] ?>" <?= ((int) ($filters['bus_type_id'] ?? 0) === (int) $b['id']) ? 'selected' : '' ?>>
                        <?= e($b['name']) ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </div>
        <div>
            <label>&nbsp;</label>
            <button class="btn" type="submit" name="search" value="1">Tìm chuyến</button>
        </div>
    </form>
</section>

<?php if (!empty($results)): ?>
    <section class="card">
        <h3>Kết quả lịch trình</h3>
        <div class="table-wrap">
            <table>
                <thead>
                <tr>
                    <th>Tuyến</th>
                    <th>Chuyến</th>
                    <th>Loại xe</th>
                    <th>Giờ đi</th>
                    <th>Giờ đến</th>
                    <th>Giá vé</th>
                    <th>Còn trống</th>
                    <th></th>
                </tr>
                </thead>
                <tbody>
                <?php foreach ($results as $r): ?>
                    <tr>
                        <td><?= e($r['origin']) ?> → <?= e($r['destination']) ?></td>
                        <td><?= e($r['trip_code']) ?></td>
                        <td><?= e($r['bus_type_name']) ?> (<?= (int) $r['seat_count'] ?> chỗ)</td>
                        <td><?= e(substr($r['departure_time'], 0, 5)) ?></td>
                        <td><?= e(substr($r['arrival_time'], 0, 5)) ?></td>
                        <td><?= number_format((float) $r['base_price']) ?> đ</td>
                        <td><?= (int) $r['available_count'] ?></td>
                        <td>
                            <?php if ((int) $r['available_count'] > 0): ?>
                                <a class="btn" href="<?= e(base_url('booking/' . $r['schedule_id'] . '/seats?date=' . urlencode($filters['date']))) ?>">Chọn ghế</a>
                            <?php else: ?>
                                <span class="badge badge-danger">Hết chỗ</span>
                            <?php endif; ?>
                        </td>
                    </tr>
                <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </section>
<?php elseif (isset($_GET['search'])): ?>
    <section class="card">Không tìm thấy lịch trình phù hợp.</section>
<?php endif; ?>
