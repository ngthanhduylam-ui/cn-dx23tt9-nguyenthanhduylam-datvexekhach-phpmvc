<section class="card">
    <h2>Cảm ơn bạn đã đặt vé 🎉</h2>
    <p>Đơn đặt vé đã được ghi nhận với mã: <strong><?= e($ticket['booking_code']) ?></strong></p>
    <p>
        Trạng thái hiện tại:
        <strong><?= e($ticket['status']) ?></strong>
        (chờ nhà xe xác nhận)
        - Thanh toán: <strong><?= e($ticket['payment_status']) ?></strong>
    </p>

    <div class="table-wrap">
        <table>
            <tbody>
            <tr><th>Tuyến đi</th><td><?= e($ticket['origin']) ?> → <?= e($ticket['destination']) ?></td></tr>
            <tr><th>Loại xe</th><td><?= e($ticket['bus_type_name']) ?></td></tr>
            <tr><th>Ngày đi</th><td><?= e($ticket['travel_date']) ?></td></tr>
            <tr><th>Giờ đi</th><td><?= e(substr($ticket['departure_time'], 0, 5)) ?></td></tr>
            <tr><th>Số ghế</th><td><?= e(implode(', ', array_column($ticket['seats'], 'seat_number'))) ?></td></tr>
            <tr><th>Số tiền</th><td><?= number_format((float) $ticket['total_amount']) ?> đ</td></tr>
            </tbody>
        </table>
    </div>

    <p>
        <a class="btn" href="<?= e(base_url()) ?>">Đặt vé mới</a>
        <a class="btn btn-secondary" href="<?= e(base_url('history')) ?>">Tra cứu lịch sử</a>
    </p>
</section>
