<section class="card">
    <h2>Tra cứu lịch sử vé</h2>
    <form method="post" class="grid-form">
        <div>
            <label>Số điện thoại</label>
            <input type="text" name="phone" value="<?= e($phone) ?>" placeholder="Nhập số điện thoại đặt vé">
        </div>
        <div>
            <label>&nbsp;</label>
            <button class="btn" type="submit">Tra cứu</button>
        </div>
    </form>
</section>

<?php if (!empty($tickets)): ?>
    <section class="card">
        <h3>Danh sách vé</h3>
        <div class="table-wrap">
            <table>
                <thead>
                <tr>
                    <th>Mã vé</th>
                    <th>Tuyến đi</th>
                    <th>Loại xe</th>
                    <th>Ngày đi</th>
                    <th>Số ghế</th>
                    <th>Số tiền</th>
                    <th>Trạng thái vé</th>
                    <th>Thanh toán</th>
                </tr>
                </thead>
                <tbody>
                <?php foreach ($tickets as $ticket): ?>
                    <tr>
                        <td><?= e($ticket['booking_code']) ?></td>
                        <td><?= e($ticket['origin']) ?> → <?= e($ticket['destination']) ?></td>
                        <td><?= e($ticket['bus_type_name']) ?></td>
                        <td><?= e($ticket['travel_date']) ?></td>
                        <td><?= e(implode(', ', array_column($ticket['seats'], 'seat_number'))) ?></td>
                        <td><?= number_format((float) $ticket['total_amount']) ?> đ</td>
                        <td><span class="badge"><?= e($ticket['status']) ?></span></td>
                        <td><span class="badge badge-secondary"><?= e($ticket['payment_status']) ?></span></td>
                    </tr>
                <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </section>
<?php elseif (method_is('POST') && $phone !== ''): ?>
    <section class="card">Không tìm thấy vé nào theo số điện thoại này.</section>
<?php endif; ?>
