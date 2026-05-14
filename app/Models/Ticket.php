<?php

declare(strict_types=1);

namespace App\Models;

use App\Core\Model;
use Throwable;

class Ticket extends Model
{
    public function getBookedSeatNumbers(int $scheduleId, string $travelDate): array
    {
        $sql = "SELECT ts.seat_number
                FROM ticket_seats ts
                JOIN tickets t ON t.id = ts.ticket_id
                WHERE ts.schedule_id = :schedule_id
                  AND ts.travel_date = :travel_date
                  AND t.status IN ('pending', 'confirmed')";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([
            'schedule_id' => $scheduleId,
            'travel_date' => $travelDate,
        ]);
        return array_map('intval', array_column($stmt->fetchAll(), 'seat_number'));
    }

    public function countBookedSeats(int $scheduleId, string $travelDate): int
    {
        $sql = "SELECT COUNT(*)
                FROM ticket_seats ts
                JOIN tickets t ON t.id = ts.ticket_id
                WHERE ts.schedule_id = :schedule_id
                  AND ts.travel_date = :travel_date
                  AND t.status IN ('pending', 'confirmed')";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([
            'schedule_id' => $scheduleId,
            'travel_date' => $travelDate,
        ]);
        return (int) $stmt->fetchColumn();
    }

    public function createBooking(array $payload): array
    {
        $scheduleId = (int) $payload['schedule_id'];
        $travelDate = $payload['travel_date'];
        $seats = array_values(array_unique(array_map('intval', $payload['seats'])));

        $this->db->beginTransaction();

        try {
            // lock existing booked seats for same schedule/date
            $lockStmt = $this->db->prepare("SELECT ts.seat_number
                                            FROM ticket_seats ts
                                            JOIN tickets t ON t.id = ts.ticket_id
                                            WHERE ts.schedule_id = :schedule_id
                                              AND ts.travel_date = :travel_date
                                              AND t.status IN ('pending', 'confirmed')
                                            FOR UPDATE");
            $lockStmt->execute([
                'schedule_id' => $scheduleId,
                'travel_date' => $travelDate,
            ]);
            $bookedSeats = array_map('intval', array_column($lockStmt->fetchAll(), 'seat_number'));

            foreach ($seats as $seat) {
                if (in_array($seat, $bookedSeats, true)) {
                    throw new \RuntimeException("Ghế {$seat} đã được đặt. Vui lòng chọn ghế khác.");
                }
            }

            $ticketStmt = $this->db->prepare('INSERT INTO tickets(booking_code, schedule_id, travel_date, customer_name, phone, email, note, total_amount, status, payment_status)
                                              VALUES(:booking_code, :schedule_id, :travel_date, :customer_name, :phone, :email, :note, :total_amount, :status, :payment_status)');
            $ticketStmt->execute([
                'booking_code' => $payload['booking_code'],
                'schedule_id' => $scheduleId,
                'travel_date' => $travelDate,
                'customer_name' => $payload['customer_name'],
                'phone' => $payload['phone'],
                'email' => $payload['email'] ?: null,
                'note' => $payload['note'] ?: null,
                'total_amount' => $payload['total_amount'],
                'status' => 'pending',
                'payment_status' => 'unpaid',
            ]);

            $ticketId = (int) $this->db->lastInsertId();

            $seatStmt = $this->db->prepare('INSERT INTO ticket_seats(ticket_id, schedule_id, travel_date, seat_number, price)
                                            VALUES(:ticket_id, :schedule_id, :travel_date, :seat_number, :price)');

            foreach ($seats as $seat) {
                $seatStmt->execute([
                    'ticket_id' => $ticketId,
                    'schedule_id' => $scheduleId,
                    'travel_date' => $travelDate,
                    'seat_number' => $seat,
                    'price' => $payload['seat_price'],
                ]);
            }

            $this->db->commit();
            return ['success' => true, 'ticket_id' => $ticketId];
        } catch (Throwable $e) {
            $this->db->rollBack();
            return ['success' => false, 'message' => $e->getMessage()];
        }
    }

    public function findByBookingCode(string $code): ?array
    {
        $sql = 'SELECT t.*, s.departure_time, s.arrival_time,
                       tr.trip_code,
                       r.origin, r.destination,
                       b.name AS bus_type_name, b.seat_count
                FROM tickets t
                JOIN schedules s ON s.id = t.schedule_id
                JOIN trips tr ON tr.id = s.trip_id
                JOIN routes r ON r.id = tr.route_id
                JOIN bus_types b ON b.id = tr.bus_type_id
                WHERE t.booking_code = :code
                LIMIT 1';
        $stmt = $this->db->prepare($sql);
        $stmt->execute(['code' => $code]);
        $ticket = $stmt->fetch();
        if (!$ticket) {
            return null;
        }
        $ticket['seats'] = $this->getSeatsByTicketId((int) $ticket['id']);
        return $ticket;
    }

    public function findByPhone(string $phone): array
    {
        $sql = 'SELECT t.*, s.departure_time, s.arrival_time,
                       tr.trip_code,
                       r.origin, r.destination,
                       b.name AS bus_type_name
                FROM tickets t
                JOIN schedules s ON s.id = t.schedule_id
                JOIN trips tr ON tr.id = s.trip_id
                JOIN routes r ON r.id = tr.route_id
                JOIN bus_types b ON b.id = tr.bus_type_id
                WHERE t.phone = :phone
                ORDER BY t.id DESC';
        $stmt = $this->db->prepare($sql);
        $stmt->execute(['phone' => $phone]);
        $tickets = $stmt->fetchAll();
        foreach ($tickets as &$ticket) {
            $ticket['seats'] = $this->getSeatsByTicketId((int) $ticket['id']);
        }
        return $tickets;
    }

    public function allWithDetails(): array
    {
        $sql = 'SELECT t.*, s.departure_time,
                       tr.trip_code,
                       r.origin, r.destination,
                       b.name AS bus_type_name
                FROM tickets t
                JOIN schedules s ON s.id = t.schedule_id
                JOIN trips tr ON tr.id = s.trip_id
                JOIN routes r ON r.id = tr.route_id
                JOIN bus_types b ON b.id = tr.bus_type_id
                ORDER BY t.id DESC';
        $tickets = $this->db->query($sql)->fetchAll();
        foreach ($tickets as &$ticket) {
            $ticket['seats'] = $this->getSeatsByTicketId((int) $ticket['id']);
        }
        return $tickets;
    }

    public function updateStatus(int $id, string $status): bool
    {
        $stmt = $this->db->prepare('UPDATE tickets SET status = :status WHERE id = :id');
        return $stmt->execute(['id' => $id, 'status' => $status]);
    }

    public function updatePaymentStatus(int $id, string $paymentStatus): bool
    {
        $stmt = $this->db->prepare('UPDATE tickets SET payment_status = :payment_status WHERE id = :id');
        return $stmt->execute(['id' => $id, 'payment_status' => $paymentStatus]);
    }

    public function revenueSummary(): array
    {
        $total = (float) ($this->db->query("SELECT COALESCE(SUM(total_amount),0) FROM tickets WHERE status='confirmed'")->fetchColumn() ?: 0);
        $paid = (float) ($this->db->query("SELECT COALESCE(SUM(total_amount),0) FROM tickets WHERE status='confirmed' AND payment_status='paid'")->fetchColumn() ?: 0);
        $pending = (float) ($this->db->query("SELECT COALESCE(SUM(total_amount),0) FROM tickets WHERE status='pending'")->fetchColumn() ?: 0);

        $byDate = $this->db->query("SELECT travel_date, COALESCE(SUM(total_amount),0) AS total
                                    FROM tickets
                                    WHERE status='confirmed'
                                    GROUP BY travel_date
                                    ORDER BY travel_date ASC")->fetchAll();

        $byRoute = $this->db->query("SELECT CONCAT(r.origin, ' -> ', r.destination) AS route_name,
                                            COALESCE(SUM(t.total_amount),0) AS total
                                     FROM tickets t
                                     JOIN schedules s ON s.id = t.schedule_id
                                     JOIN trips tr ON tr.id = s.trip_id
                                     JOIN routes r ON r.id = tr.route_id
                                     WHERE t.status='confirmed'
                                     GROUP BY r.id
                                     ORDER BY total DESC")->fetchAll();

        return [
            'total_confirmed' => $total,
            'total_paid' => $paid,
            'total_pending' => $pending,
            'by_date' => $byDate,
            'by_route' => $byRoute,
        ];
    }

    private function getSeatsByTicketId(int $ticketId): array
    {
        $stmt = $this->db->prepare('SELECT seat_number, price FROM ticket_seats WHERE ticket_id = :ticket_id ORDER BY seat_number ASC');
        $stmt->execute(['ticket_id' => $ticketId]);
        return $stmt->fetchAll();
    }
}
