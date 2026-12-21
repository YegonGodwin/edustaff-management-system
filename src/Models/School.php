<?php

namespace App\Models;

use App\Core\Model;
use PDO;

/**
 * School Model
 */
class School extends Model
{
    protected string $table = 'schools';

    /**
     * Find all active schools
     */
    public function findAllActive(): array
    {
        $stmt = $this->db->prepare("SELECT * FROM {$this->table} WHERE status = 'active' ORDER BY school_name ASC");
        $stmt->execute();
        return $stmt->fetchAll();
    }

    /**
     * Find by school code
     */
    public function findBySchoolCode(string $schoolCode): ?array
    {
        $stmt = $this->db->prepare("SELECT * FROM {$this->table} WHERE school_code = :school_code LIMIT 1");
        $stmt->execute(['school_code' => $schoolCode]);
        $result = $stmt->fetch();
        return $result ?: null;
    }

    /**
     * Find schools by county
     */
    public function findByCounty(string $county): array
    {
        $stmt = $this->db->prepare("SELECT * FROM {$this->table} WHERE county = :county AND status = 'active' ORDER BY school_name ASC");
        $stmt->execute(['county' => $county]);
        return $stmt->fetchAll();
    }

    /**
     * Get all counties
     */
    public function getCounties(): array
    {
        $stmt = $this->db->query("SELECT DISTINCT county FROM {$this->table} WHERE county IS NOT NULL ORDER BY county ASC");
        return $stmt->fetchAll(PDO::FETCH_COLUMN);
    }

    /**
     * Count by status
     */
    public function countByStatus(string $status): int
    {
        $stmt = $this->db->prepare("SELECT COUNT(*) FROM {$this->table} WHERE status = :status");
        $stmt->execute(['status' => $status]);
        return (int)$stmt->fetchColumn();
    }
}
