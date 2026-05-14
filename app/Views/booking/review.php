<section class="card">
    <h2>Bước 2: Điền thông tin & xác nhận vé</h2>
    <p>
        Tuyến: <strong><?= e($schedule['origin']) ?> → <?= e($schedule['destination']) ?></strong> |
        Chuyến: <strong><?= e($schedule['trip_code']) ?></strong> |
        Loại xe: <strong><?= e($schedule['bus_type_name']) ?></strong>
    </p>

    <div class="table-wrap">
        <table>
            <tbody>
            <tr><th>Ngày đi</th><td><?= e($travelDate) ?></td></tr>
            <tr><th>Giờ đi</th><td><?= e(substr($schedule['departure_time'], 0, 5)) ?></td></tr>
            <tr><th>Ghế đã chọn</th><td><?= e(implode(', ', $seats)) ?></td></tr>
            <tr><th>Giá/ghế</th><td><?= number_format((float) $seatPrice) ?> đ</td></tr>
            <tr><th>Tổng tiền</th><td><strong><?= number_format((float) $totalAmount) ?> đ</strong></td></tr>
            </tbody>
        </table>
    </div>
</section>

<section class="card">
    <h3>Thông tin hành khách</h3>
    <form method="post" action="<?= e(base_url('booking/confirm')) ?>" class="grid-form">
        <input type="hidden" name="schedule_id" value="<?= (int) $schedule['id'] ?>">
        <input type="hidden" name="travel_date" value="<?= e($travelDate) ?>">
        <input type="hidden" name="seats" value="<?= e(implode(',', $seats)) ?>">

        <div>
            <label>Họ tên *</label>
            <input type="text" name="customer_name" value="<?= e(old('customer_name')) ?>" required>
        </div>
        <div>
            <label>Số điện thoại *</label>
            <input type="text" name="phone" value="<?= e(old('phone')) ?>" required>
        </div>
        <div>
            <label>Email</label>
            <input type="email" name="email" value="<?= e(old('email')) ?>">
        </div>
        <div>
            <label>Ghi chú</label>
            <input type="text" name="note" value="<?= e(old('note')) ?>">
        </div>

        <div class="full">
            <p>
                Sau khi bấm <strong>Xác nhận đặt vé</strong>, hệ thống sẽ tạo vé ở trạng thái
                <span class="badge">pending</span> để nhà xe kiểm tra và xác nhận.
            </p>
            <div class="actions">
                <a class="btn btn-secondary" href="<?= e(base_url('booking/' . (int) $schedule['id'] . '/seats?date=' . urlencode($travelDate))) ?>">Quay lại chọn ghế</a>
                <button type="submit" class="btn">Xác nhận đặt vé</button>
            </div>
        </div>
    </form>
</section>
