<?php

declare(strict_types=1);

namespace App\Models;

use App\Core\Model;

class Schedule extends Model
{
    public function all(): array
    {
        $sql = 'SELECT s.*, t.trip_code, r.origin, r.destination, b.name AS bus_type_name
                FROM schedules s
                JOIN trips t ON t.id = s.trip_id
                JOIN routes r ON r.id = t.route_id
                JOIN bus_types b ON b.id = t.bus_type_id
                ORDER BY s.id DESC';
        return $this->db->query($sql)->fetchAll();
    }

    public function find(int $id): ?array
    {
        $sql = 'SELECT s.*, t.trip_code, r.origin, r.destination, r.base_price,
                       b.name AS bus_type_name, b.seat_count
                FROM schedules s
                JOIN trips t ON t.id = s.trip_id
                JOIN routes r ON r.id = t.route_id
                JOIN bus_types b ON b.id = t.bus_type_id
                WHERE s.id = :id
                LIMIT 1';
        $stmt = $this->db->prepare($sql);
        $stmt->execute(['id' => $id]);
        $row = $stmt->fetch();
        return $row ?: null;
    }

    public function create(array $data): bool
    {
        $stmt = $this->db->prepare('INSERT INTO schedules(trip_id, departure_time, arrival_time, is_active) VALUES (:trip_id, :departure_time, :arrival_time, :is_active)');
        return $stmt->execute([
            'trip_id' => $data['trip_id'],
            'departure_time' => $data['departure_time'],
            'arrival_time' => $data['arrival_time'],
            'is_active' => $data['is_active'],
        ]);
    }

    public function update(int $id, array $data): bool
    {
        $stmt = $this->db->prepare('UPDATE schedules SET trip_id = :trip_id, departure_time = :departure_time, arrival_time = :arrival_time, is_active = :is_active WHERE id = :id');
        return $stmt->execute([
            'id' => $id,
            'trip_id' => $data['trip_id'],
            'departure_time' => $data['departure_time'],
            'arrival_time' => $data['arrival_time'],
            'is_active' => $data['is_active'],
        ]);
    }

    public function delete(int $id): bool
    {
        $stmt = $this->db->prepare('DELETE FROM schedules WHERE id = :id');
        return $stmt->execute(['id' => $id]);
    }
}
