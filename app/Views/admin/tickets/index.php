<h1>Quản lý vé đã đặt</h1>

<section class="card">
    <div class="table-wrap">
        <table>
            <thead>
            <tr>
                <th>Mã vé</th>
                <th>Khách hàng</th>
                <th>SĐT</th>
                <th>Tuyến</th>
                <th>Ngày đi</th>
                <th>Ghế</th>
                <th>Số tiền</th>
                <th>Trạng thái vé</th>
                <th>Thanh toán</th>
            </tr>
            </thead>
            <tbody>
            <?php foreach ($tickets as $ticket): ?>
                <tr>
                    <td><?= e($ticket['booking_code']) ?></td>
                    <td><?= e($ticket['customer_name']) ?></td>
                    <td><?= e($ticket['phone']) ?></td>
                    <td><?= e($ticket['origin']) ?> → <?= e($ticket['destination']) ?></td>
                    <td><?= e($ticket['travel_date']) ?></td>
                    <td><?= e(implode(', ', array_column($ticket['seats'], 'seat_number'))) ?></td>
                    <td><?= number_format((float) $ticket['total_amount']) ?> đ</td>
                    <td>
                        <form method="post" action="<?= e(base_url('admin/tickets/update-status/' . $ticket['id'])) ?>">
                            <select name="status" onchange="this.form.submit()">
                                <?php foreach ($ticketStatuses as $st): ?>
                                    <option value="<?= e($st) ?>" <?= $ticket['status'] === $st ? 'selected' : '' ?>><?= e($st) ?></option>
                                <?php endforeach; ?>
                            </select>
                        </form>
                    </td>
                    <td>
                        <form method="post" action="<?= e(base_url('admin/tickets/update-payment/' . $ticket['id'])) ?>">
                            <select name="payment_status" onchange="this.form.submit()">
                                <?php foreach ($paymentStatuses as $ps): ?>
                                    <option value="<?= e($ps) ?>" <?= $ticket['payment_status'] === $ps ? 'selected' : '' ?>><?= e($ps) ?></option>
                                <?php endforeach; ?>
                            </select>
                        </form>
                    </td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</section>
