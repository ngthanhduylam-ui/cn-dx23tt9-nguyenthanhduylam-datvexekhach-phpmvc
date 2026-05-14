<section class="card">
    <h2>Chọn ghế - <?= e($schedule['origin']) ?> → <?= e($schedule['destination']) ?></h2>
    <p>
        Chuyến: <strong><?= e($schedule['trip_code']) ?></strong> |
        Loại xe: <strong><?= e($schedule['bus_type_name']) ?></strong> |
        Ngày đi: <strong><?= e($travelDate) ?></strong> |
        Giá/vé: <strong><?= number_format((float) $schedule['base_price']) ?> đ</strong>
    </p>

    <div class="bus-layout" id="bus-layout" data-booked='<?= e(json_encode($bookedSeats)) ?>'>
        <div class="driver">Tài xế</div>
        <?php foreach ($layoutRows as $row): ?>
            <div class="bus-row">
                <div class="left-seats">
                    <?php foreach ($row['left'] as $seat): ?>
                        <?php $booked = in_array((int) $seat, $bookedSeats, true); ?>
                        <button type="button"
                                class="seat <?= $booked ? 'booked' : '' ?>"
                                data-seat="<?= (int) $seat ?>"
                            <?= $booked ? 'disabled' : '' ?>>
                            <?= (int) $seat ?>
                        </button>
                    <?php endforeach; ?>
                </div>
                <div class="aisle"></div>
                <div class="right-seats">
                    <?php foreach ($row['right'] as $seat): ?>
                        <?php $booked = in_array((int) $seat, $bookedSeats, true); ?>
                        <button type="button"
                                class="seat <?= $booked ? 'booked' : '' ?>"
                                data-seat="<?= (int) $seat ?>"
                            <?= $booked ? 'disabled' : '' ?>>
                            <?= (int) $seat ?>
                        </button>
                    <?php endforeach; ?>
                </div>
            </div>
        <?php endforeach; ?>
    </div>

    <div class="legend">
        <span><i class="seat-demo"></i> Trống</span>
        <span><i class="seat-demo selected"></i> Đang chọn</span>
        <span><i class="seat-demo booked"></i> Đã đặt</span>
    </div>
</section>

<section class="card">
    <h3>Bước 1: Chọn ghế</h3>
    <form method="post" action="<?= e(base_url('booking/review')) ?>" id="booking-form" class="grid-form">
        <input type="hidden" name="schedule_id" value="<?= (int) $schedule['id'] ?>">
        <input type="hidden" name="travel_date" value="<?= e($travelDate) ?>">
        <input type="hidden" name="seats" id="selected-seats" value="<?= e(old('seats')) ?>">

        <div class="full">
            <p>Ghế đã chọn: <strong id="selected-seat-text">(chưa chọn)</strong></p>
            <button type="submit" class="btn">Xác nhận ghế & Tiếp tục</button>
        </div>
    </form>
</section>

<script src="<?= e(base_url('public/js/booking.js')) ?>"></script>
