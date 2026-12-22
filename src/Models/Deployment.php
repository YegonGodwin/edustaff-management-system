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
     * Get counts grouped by deployment status
     */
    public function countByStatusBreakdown(): array
    {
        $defaults = [
            'active' => 0,
            'pending' => 0,
            'completed' => 0,
            'cancelled' => 0,
        ];

        $stmt = $this->db->query("SELECT deployment_status, COUNT(*) AS total FROM {$this->table} GROUP BY deployment_status");
        foreach ($stmt->fetchAll() as $row) {
            if (array_key_exists($row['deployment_status'], $defaults)) {
                $defaults[$row['deployment_status']] = (int)$row['total'];
            }
        }

        return $defaults;
    }

    /**
     * Get monthly deployment volume for the last N months (zero-filled)
     */
    public function getMonthlyTrend(int $months = 6): array
    {
        $series = [];
        $current = new \DateTimeImmutable('first day of this month');

        for ($i = $months - 1; $i >= 0; $i--) {
            $dt = $current->modify("-{$i} months");
            $key = $dt->format('Y-m');
            $series[$key] = [
                'label' => $dt->format('M Y'),
                'short' => $dt->format('M'),
                'total' => 0,
            ];
        }

        $startDate = $current->modify('-' . ($months - 1) . ' months')->format('Y-m-01');
        $stmt = $this->db->prepare("
            SELECT DATE_FORMAT(deployment_date, '%Y-%m') AS ym, COUNT(*) AS total
            FROM {$this->table}
            WHERE deployment_date >= :start_date
            GROUP BY ym
            ORDER BY ym ASC
        ");
        $stmt->execute(['start_date' => $startDate]);

        foreach ($stmt->fetchAll() as $row) {
            if (isset($series[$row['ym']])) {
                $series[$row['ym']]['total'] = (int)$row['total'];
            }
        }

        return array_values($series);
    }

    /**
     * Count pending records from related HR workflow tables safely
     */
    public function countRelatedPending(string $table): int
    {
        $allowed = ['transfer_requests', 'leave_records'];
        if (!in_array($table, $allowed, true)) {
            return 0;
        }

        try {
            return (int)$this->db->query("SELECT COUNT(*) FROM {$table} WHERE status = 'pending'")->fetchColumn();
        } catch (\Throwable) {
            return 0;
        }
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

    /**
     * Find deployments by school ID
     */
    public function findBySchoolId(int $schoolId): array
    {
        $sql = "
            SELECT d.*,
                   CONCAT(t.first_name, ' ', t.last_name) as teacher_name,
                   t.teacher_number,
                   t.email as teacher_email,
                   t.phone as teacher_phone
            FROM {$this->table} d
            INNER JOIN teachers t ON d.teacher_id = t.id
            WHERE d.school_id = :school_id
            ORDER BY d.deployment_date DESC
        ";
        
        $stmt = $this->db->prepare($sql);
        $stmt->execute(['school_id' => $schoolId]);
        return $stmt->fetchAll();
    }

    /**
     * Count active teachers by school
     */
    public function countActiveTeachersBySchool(int $schoolId): int
    {
        $stmt = $this->db->prepare("SELECT COUNT(*) FROM {$this->table} WHERE school_id = :school_id AND deployment_status = 'active'");
        $stmt->execute(['school_id' => $schoolId]);
        return (int)$stmt->fetchColumn();
    }
}
