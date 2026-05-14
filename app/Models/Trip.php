<?php

declare(strict_types=1);

namespace App\Models;

use App\Core\Model;

class Trip extends Model
{
    public function all(): array
    {
        $sql = 'SELECT t.*, r.origin, r.destination, r.base_price, b.name AS bus_type_name, b.seat_count
                FROM trips t
                JOIN routes r ON r.id = t.route_id
                JOIN bus_types b ON b.id = t.bus_type_id
                ORDER BY t.id DESC';
        return $this->db->query($sql)->fetchAll();
    }

    public function find(int $id): ?array
    {
        $sql = 'SELECT t.*, r.origin, r.destination, r.base_price, b.name AS bus_type_name, b.seat_count
                FROM trips t
                JOIN routes r ON r.id = t.route_id
                JOIN bus_types b ON b.id = t.bus_type_id
                WHERE t.id = :id
                LIMIT 1';
        $stmt = $this->db->prepare($sql);
        $stmt->execute(['id' => $id]);
        $row = $stmt->fetch();
        return $row ?: null;
    }

    public function create(array $data): bool
    {
        $stmt = $this->db->prepare('INSERT INTO trips(route_id, bus_type_id, trip_code, note) VALUES (:route_id, :bus_type_id, :trip_code, :note)');
        return $stmt->execute([
            'route_id' => $data['route_id'],
            'bus_type_id' => $data['bus_type_id'],
            'trip_code' => $data['trip_code'],
            'note' => $data['note'] ?: null,
        ]);
    }

    public function update(int $id, array $data): bool
    {
        $stmt = $this->db->prepare('UPDATE trips SET route_id = :route_id, bus_type_id = :bus_type_id, trip_code = :trip_code, note = :note WHERE id = :id');
        return $stmt->execute([
            'id' => $id,
            'route_id' => $data['route_id'],
            'bus_type_id' => $data['bus_type_id'],
            'trip_code' => $data['trip_code'],
            'note' => $data['note'] ?: null,
        ]);
    }

    public function delete(int $id): bool
    {
        $stmt = $this->db->prepare('DELETE FROM trips WHERE id = :id');
        return $stmt->execute(['id' => $id]);
    }

    public function searchSchedules(string $travelDate, ?string $origin, ?string $destination, ?int $busTypeId): array
    {
        $sql = 'SELECT s.id AS schedule_id, s.departure_time, s.arrival_time,
                       t.id AS trip_id, t.trip_code,
                       r.origin, r.destination, r.base_price,
                       b.id AS bus_type_id, b.name AS bus_type_name, b.seat_count
                FROM schedules s
                JOIN trips t ON t.id = s.trip_id
                JOIN routes r ON r.id = t.route_id
                JOIN bus_types b ON b.id = t.bus_type_id
                WHERE s.is_active = 1';

        $params = [];

        if ($origin) {
            $sql .= ' AND r.origin = :origin';
            $params['origin'] = $origin;
        }
        if ($destination) {
            $sql .= ' AND r.destination = :destination';
            $params['destination'] = $destination;
        }
        if ($busTypeId) {
            $sql .= ' AND b.id = :bus_type_id';
            $params['bus_type_id'] = $busTypeId;
        }

        $sql .= ' ORDER BY s.departure_time ASC';

        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);
        $schedules = $stmt->fetchAll();

        $ticketModel = new Ticket();
        foreach ($schedules as &$schedule) {
            $bookedCount = $ticketModel->countBookedSeats((int) $schedule['schedule_id'], $travelDate);
            $schedule['booked_count'] = $bookedCount;
            $schedule['available_count'] = max(0, (int) $schedule['seat_count'] - $bookedCount);
        }

        return $schedules;
    }
}
