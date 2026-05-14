<?php

declare(strict_types=1);

namespace App\Models;

use App\Core\Model;

class Route extends Model
{
    public function all(): array
    {
        return $this->db->query('SELECT * FROM routes ORDER BY id DESC')->fetchAll();
    }

    public function allOrigins(): array
    {
        return $this->db->query('SELECT DISTINCT origin FROM routes ORDER BY origin ASC')->fetchAll();
    }

    public function allDestinations(): array
    {
        return $this->db->query('SELECT DISTINCT destination FROM routes ORDER BY destination ASC')->fetchAll();
    }

    public function find(int $id): ?array
    {
        $stmt = $this->db->prepare('SELECT * FROM routes WHERE id = :id LIMIT 1');
        $stmt->execute(['id' => $id]);
        $row = $stmt->fetch();
        return $row ?: null;
    }

    public function create(array $data): bool
    {
        $stmt = $this->db->prepare('INSERT INTO routes(origin, destination, distance_km, base_price) VALUES (:origin, :destination, :distance_km, :base_price)');
        return $stmt->execute([
            'origin' => $data['origin'],
            'destination' => $data['destination'],
            'distance_km' => $data['distance_km'],
            'base_price' => $data['base_price'],
        ]);
    }

    public function update(int $id, array $data): bool
    {
        $stmt = $this->db->prepare('UPDATE routes SET origin = :origin, destination = :destination, distance_km = :distance_km, base_price = :base_price WHERE id = :id');
        return $stmt->execute([
            'id' => $id,
            'origin' => $data['origin'],
            'destination' => $data['destination'],
            'distance_km' => $data['distance_km'],
            'base_price' => $data['base_price'],
        ]);
    }

    public function delete(int $id): bool
    {
        $stmt = $this->db->prepare('DELETE FROM routes WHERE id = :id');
        return $stmt->execute(['id' => $id]);
    }
}
