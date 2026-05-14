<?php

declare(strict_types=1);

namespace App\Models;

use App\Core\Model;

class BusType extends Model
{
    public function all(): array
    {
        return $this->db->query('SELECT * FROM bus_types ORDER BY seat_count ASC')->fetchAll();
    }

    public function find(int $id): ?array
    {
        $stmt = $this->db->prepare('SELECT * FROM bus_types WHERE id = :id LIMIT 1');
        $stmt->execute(['id' => $id]);
        $row = $stmt->fetch();
        return $row ?: null;
    }
}
