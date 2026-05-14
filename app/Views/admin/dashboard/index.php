<h1>Dashboard</h1>

<div class="stats-grid">
    <div class="stat-card"><span>Tuyến xe</span><strong><?= (int) $routeCount ?></strong></div>
    <div class="stat-card"><span>Chuyến xe</span><strong><?= (int) $tripCount ?></strong></div>
    <div class="stat-card"><span>Lịch trình</span><strong><?= (int) $scheduleCount ?></strong></div>
    <div class="stat-card"><span>Vé đã đặt</span><strong><?= (int) $ticketCount ?></strong></div>
</div>

<section class="card">
    <h3>Doanh thu tổng quan</h3>
    <div class="stats-grid">
        <div class="stat-card"><span>Tổng doanh thu đã xác nhận</span><strong><?= number_format((float) $revenue['total_confirmed']) ?> đ</strong></div>
        <div class="stat-card"><span>Đã thanh toán</span><strong><?= number_format((float) $revenue['total_paid']) ?> đ</strong></div>
        <div class="stat-card"><span>Đang chờ xác nhận</span><strong><?= number_format((float) $revenue['total_pending']) ?> đ</strong></div>
    </div>
</section>

<section class="card">
    <h3>Biểu đồ doanh thu theo ngày đi</h3>
    <canvas id="revenueByDateChart" height="120"></canvas>
</section>

<section class="card">
    <h3>Báo cáo doanh thu theo tuyến</h3>
    <div class="table-wrap">
        <table>
            <thead>
            <tr>
                <th>Tuyến</th>
                <th>Doanh thu</th>
            </tr>
            </thead>
            <tbody>
            <?php foreach ($revenue['by_route'] as $row): ?>
                <tr>
                    <td><?= e($row['route_name']) ?></td>
                    <td><?= number_format((float) $row['total']) ?> đ</td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</section>

<script>
    window.__revenueByDate = <?= json_encode($revenue['by_date'], JSON_UNESCAPED_UNICODE) ?>;
</script>
