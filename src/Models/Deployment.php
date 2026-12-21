<?php

namespace App\Models;

use App\Core\Model;
use PDO;

/**
 * Deployment Model
 */
class Deployment extends Model
{
    protected string $table = 'deployments';

    /**
     * Find deployments with teacher and school details
     */
    public function findAllWithDetails(int $limit = 100, int $offset = 0): array
    {
        $sql = "
            SELECT d.*, 
                   CONCAT(t.first_name, ' ', t.last_name) as teacher_name,
                   t.teacher_number,
                   s.school_name,
                   s.county
            FROM {$this->table} d
            INNER JOIN teachers t ON d.teacher_id = t.id
            INNER JOIN schools s ON d.school_id = s.id
            ORDER BY d.created_at DESC
            LIMIT :limit OFFSET :offset
        ";
        
        $stmt = $this->db->prepare($sql);
        $stmt->bindValue(':limit', $limit, PDO::PARAM_INT);
        $stmt->bindValue(':offset', $offset, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll();
    }

    /**
     * Find deployment by ID with details
     */
    public function findByIdWithDetails(int $id): ?array
    {
        $sql = "
            SELECT d.*,
                   t.first_name, t.last_name, t.email, t.phone, t.teacher_number,
                   s.school_name, s.school_code, s.county, s.address as school_address
            FROM {$this->table} d
            INNER JOIN teachers t ON d.teacher_id = t.id
            INNER JOIN schools s ON d.school_id = s.id
            WHERE d.id = :id
            LIMIT 1
        ";
        
        $stmt = $this->db->prepare($sql);
        $stmt->execute(['id' => $id]);
        $result = $stmt->fetch();
        return $result ?: null;
    }

    /**
     * Find deployments by teacher ID
     */
    public function findByTeacherId(int $teacherId): array
    {
        $sql = "
            SELECT d.*, s.school_name, s.county
            FROM {$this->table} d
            INNER JOIN schools s ON d.school_id = s.id
            WHERE d.teacher_id = :teacher_id
            ORDER BY d.deployment_date DESC
        ";
        
        $stmt = $this->db->prepare($sql);
        $stmt->execute(['teacher_id' => $teacherId]);
        return $stmt->fetchAll();
    }

    /**
     * Count by status
     */
    public function countByStatus(string $status): int
    {
        $stmt = $this->db->prepare("SELECT COUNT(*) FROM {$this->table} WHERE deployment_status = :status");
        $stmt->execute(['status' => $status]);
        return (int)$stmt->fetchColumn();
    }

    /**
     * Find recent deployments
     */
    public function findRecent(int $limit = 5): array
    {
        $sql = "
            SELECT d.*,
                   CONCAT(t.first_name, ' ', t.last_name) as teacher_name,
                   s.school_name
            FROM {$this->table} d
            INNER JOIN teachers t ON d.teacher_id = t.id
            INNER JOIN schools s ON d.school_id = s.id
            ORDER BY d.created_at DESC
            LIMIT :limit
        ";
        
        $stmt = $this->db->prepare($sql);
        $stmt->bindValue(':limit', $limit, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll();
    }

    /**
     * Get active deployment for teacher
     */
    public function getActiveDeployment(int $teacherId): ?array
    {
        $sql = "
            SELECT d.*, s.school_name, s.county
            FROM {$this->table} d
            INNER JOIN schools s ON d.school_id = s.id
            WHERE d.teacher_id = :teacher_id 
            AND d.deployment_status = 'active'
            ORDER BY d.deployment_date DESC
            LIMIT 1
        ";
        
        $stmt = $this->db->prepare($sql);
        $stmt->execute(['teacher_id' => $teacherId]);
        $result = $stmt->fetch();
        return $result ?: null;
    }
}
