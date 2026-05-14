<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Core\Controller;
use App\Core\Database;
use App\Models\Schedule;
use App\Models\Ticket;

class BookingController extends Controller
{
    public function seats(string $id): void
    {
        $scheduleId = (int) $id;
        $travelDate = $_GET['date'] ?? date('Y-m-d');

        $scheduleModel = new Schedule();
        $ticketModel = new Ticket();

        $schedule = $scheduleModel->find($scheduleId);
        if (!$schedule) {
            flash('error', 'Không tìm thấy lịch trình.');
            redirect('');
        }

        $bookedSeats = $ticketModel->getBookedSeatNumbers($scheduleId, $travelDate);
        $layout = seat_layout_for_capacity((int) $schedule['seat_count']);

        $this->view('booking/seats', [
            'schedule' => $schedule,
            'travelDate' => $travelDate,
            'bookedSeats' => $bookedSeats,
            'layoutRows' => $layout,
        ]);
    }

    public function confirm(): void
    {
        if (!method_is('POST')) {
            redirect('');
        }

        $scheduleId = (int) ($_POST['schedule_id'] ?? 0);
        $travelDate = trim($_POST['travel_date'] ?? '');
        $seatString = trim($_POST['seats'] ?? '');
        $customerName = trim($_POST['customer_name'] ?? '');
        $phone = trim($_POST['phone'] ?? '');
        $email = trim($_POST['email'] ?? '');
        $note = trim($_POST['note'] ?? '');

        set_old($_POST);

        if (!$scheduleId || !$travelDate || !$seatString || !$customerName || !$phone) {
            flash('error', 'Vui lòng nhập đầy đủ thông tin bắt buộc.');
            redirect('booking/review?schedule_id=' . $scheduleId . '&date=' . urlencode($travelDate) . '&seats=' . urlencode($seatString));
        }

        $seats = array_values(array_filter(array_map('intval', explode(',', $seatString))));
        if (empty($seats)) {
            flash('error', 'Bạn chưa chọn ghế.');
            redirect('booking/' . $scheduleId . '/seats?date=' . urlencode($travelDate));
        }

        $sql = 'SELECT s.id, r.base_price, b.seat_count
                FROM schedules s
                JOIN trips t ON t.id = s.trip_id
                JOIN routes r ON r.id = t.route_id
                JOIN bus_types b ON b.id = t.bus_type_id
                WHERE s.id = :id
                LIMIT 1';
        $stmt = Database::connection()->prepare($sql);
        $stmt->execute(['id' => $scheduleId]);
        $meta = $stmt->fetch();

        if (!$meta) {
            flash('error', 'Lịch trình không hợp lệ.');
            redirect('');
        }

        foreach ($seats as $seat) {
            if ($seat < 1 || $seat > (int) $meta['seat_count']) {
                flash('error', 'Có ghế không hợp lệ trong danh sách đã chọn.');
                redirect('booking/' . $scheduleId . '/seats?date=' . urlencode($travelDate));
            }
        }

        $seatPrice = (float) $meta['base_price'];
        $totalAmount = $seatPrice * count($seats);

        $ticketModel = new Ticket();
        $bookingCode = generate_booking_code();

        $result = $ticketModel->createBooking([
            'booking_code' => $bookingCode,
            'schedule_id' => $scheduleId,
            'travel_date' => $travelDate,
            'customer_name' => $customerName,
            'phone' => $phone,
            'email' => $email,
            'note' => $note,
            'seats' => $seats,
            'seat_price' => $seatPrice,
            'total_amount' => $totalAmount,
        ]);

        if (!$result['success']) {
            flash('error', $result['message'] ?? 'Đặt vé thất bại. Vui lòng thử lại.');
            redirect('booking/' . $scheduleId . '/seats?date=' . urlencode($travelDate));
        }

        clear_old();
        redirect('booking/success/' . $bookingCode);
    }

    public function review(): void
    {
        $scheduleId = (int) ($_POST['schedule_id'] ?? $_GET['schedule_id'] ?? 0);
        $travelDate = trim((string) ($_POST['travel_date'] ?? $_GET['date'] ?? ''));
        $seatString = trim((string) ($_POST['seats'] ?? $_GET['seats'] ?? ''));

        if (!$scheduleId || !$travelDate || !$seatString) {
            flash('error', 'Thiếu dữ liệu đặt vé. Vui lòng chọn ghế lại.');
            redirect('');
        }

        $scheduleModel = new Schedule();
        $ticketModel = new Ticket();
        $schedule = $scheduleModel->find($scheduleId);

        if (!$schedule) {
            flash('error', 'Không tìm thấy lịch trình.');
            redirect('');
        }

        $seats = array_values(array_unique(array_filter(array_map('intval', explode(',', $seatString)))));
        if (empty($seats)) {
            flash('error', 'Bạn chưa chọn ghế.');
            redirect('booking/' . $scheduleId . '/seats?date=' . urlencode($travelDate));
        }

        foreach ($seats as $seat) {
            if ($seat < 1 || $seat > (int) $schedule['seat_count']) {
                flash('error', 'Có ghế không hợp lệ trong danh sách đã chọn.');
                redirect('booking/' . $scheduleId . '/seats?date=' . urlencode($travelDate));
            }
        }

        $bookedSeats = $ticketModel->getBookedSeatNumbers($scheduleId, $travelDate);
        foreach ($seats as $seat) {
            if (in_array($seat, $bookedSeats, true)) {
                flash('error', "Ghế {$seat} vừa được người khác đặt. Vui lòng chọn lại.");
                redirect('booking/' . $scheduleId . '/seats?date=' . urlencode($travelDate));
            }
        }

        $seatPrice = (float) $schedule['base_price'];
        $totalAmount = $seatPrice * count($seats);

        $this->view('booking/review', [
            'schedule' => $schedule,
            'travelDate' => $travelDate,
            'seats' => $seats,
            'seatPrice' => $seatPrice,
            'totalAmount' => $totalAmount,
        ]);
    }

    public function success(string $code): void
    {
        $ticketModel = new Ticket();
        $ticket = $ticketModel->findByBookingCode($code);
        if (!$ticket) {
            flash('error', 'Không tìm thấy mã vé.');
            redirect('');
        }
        $this->view('booking/success', ['ticket' => $ticket]);
    }
}
