<?php

namespace App\Models;

use App\Core\Model;
use PDO;

/**
 * Teacher Model
 */
class Teacher extends Model
{
    protected string $table = 'teachers';

    /**
     * Find teachers with pagination
     */
    public function paginate(int $page = 1, int $perPage = 10, array $filters = []): array
    {
        $offset = ($page - 1) * $perPage;
        
        $sql = "SELECT * FROM {$this->table} WHERE 1=1";
        $params = [];

        // Apply filters
        if (!empty($filters['search'])) {
            $sql .= " AND (first_name LIKE :search OR last_name LIKE :search OR email LIKE :search OR teacher_number LIKE :search)";
            $params['search'] = '%' . $filters['search'] . '%';
        }

        if (!empty($filters['employment_status'])) {
            $sql .= " AND employment_status = :status";
            $params['status'] = $filters['employment_status'];
        }

        if (!empty($filters['teaching_level'])) {
            $sql .= " AND teaching_level = :level";
            $params['level'] = $filters['teaching_level'];
        }

        $sql .= " ORDER BY created_at DESC LIMIT :limit OFFSET :offset";

        $stmt = $this->db->prepare($sql);
        
        foreach ($params as $key => $value) {
            $stmt->bindValue(":$key", $value);
        }
        
        $stmt->bindValue(':limit', $perPage, PDO::PARAM_INT);
        $stmt->bindValue(':offset', $offset, PDO::PARAM_INT);
        $stmt->execute();

        return $stmt->fetchAll();
    }

    /**
     * Count teachers with filters
     */
    public function countWithFilters(array $filters = []): int
    {
        $sql = "SELECT COUNT(*) FROM {$this->table} WHERE 1=1";
        $params = [];

        if (!empty($filters['search'])) {
            $sql .= " AND (first_name LIKE :search OR last_name LIKE :search OR email LIKE :search OR teacher_number LIKE :search)";
            $params['search'] = '%' . $filters['search'] . '%';
        }

        if (!empty($filters['employment_status'])) {
            $sql .= " AND employment_status = :status";
            $params['status'] = $filters['employment_status'];
        }

        if (!empty($filters['teaching_level'])) {
            $sql .= " AND teaching_level = :level";
            $params['level'] = $filters['teaching_level'];
        }

        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);
        return (int)$stmt->fetchColumn();
    }

    /**
     * Count by status
     */
    public function countByStatus(string $status): int
    {
        $stmt = $this->db->prepare("SELECT COUNT(*) FROM {$this->table} WHERE employment_status = :status");
        $stmt->execute(['status' => $status]);
        return (int)$stmt->fetchColumn();
    }

    /**
     * Get counts grouped by employment status
     */
    public function countByStatusBreakdown(): array
    {
        $defaults = [
            'active' => 0,
            'on_leave' => 0,
            'transferred' => 0,
            'retired' => 0,
            'terminated' => 0,
        ];

        $stmt = $this->db->query("SELECT employment_status, COUNT(*) AS total FROM {$this->table} GROUP BY employment_status");
        foreach ($stmt->fetchAll() as $row) {
            if (array_key_exists($row['employment_status'], $defaults)) {
                $defaults[$row['employment_status']] = (int)$row['total'];
            }
        }

        return $defaults;
    }

    /**
     * Get counts grouped by teaching level
     */
    public function countByLevel(): array
    {
        $defaults = [
            'primary' => 0,
            'secondary' => 0,
            'high_school' => 0,
            'college' => 0,
        ];

        $stmt = $this->db->query("SELECT teaching_level, COUNT(*) AS total FROM {$this->table} GROUP BY teaching_level");
        foreach ($stmt->fetchAll() as $row) {
            if (array_key_exists($row['teaching_level'], $defaults)) {
                $defaults[$row['teaching_level']] = (int)$row['total'];
            }
        }

        return $defaults;
    }

    /**
     * Count active teachers who do not currently have an active deployment
     */
    public function countUnassignedActive(): int
    {
        $sql = "
            SELECT COUNT(*)
            FROM {$this->table} t
            LEFT JOIN deployments d
                ON t.id = d.teacher_id AND d.deployment_status = 'active'
            WHERE t.employment_status = 'active'
              AND d.id IS NULL
        ";

        return (int)$this->db->query($sql)->fetchColumn();
    }

    /**
     * Find recent teachers
     */
    public function findRecent(int $limit = 5): array
    {
        $stmt = $this->db->prepare("SELECT * FROM {$this->table} ORDER BY created_at DESC LIMIT :limit");
        $stmt->bindValue(':limit', $limit, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll();
    }

    /**
     * Find by teacher number
     */
    public function findByTeacherNumber(string $teacherNumber): ?array
    {
        $stmt = $this->db->prepare("SELECT * FROM {$this->table} WHERE teacher_number = :teacher_number LIMIT 1");
        $stmt->execute(['teacher_number' => $teacherNumber]);
        $result = $stmt->fetch();
        return $result ?: null;
    }

    /**
     * Find by email
     */
    public function findByEmail(string $email): ?array
    {
        $stmt = $this->db->prepare("SELECT * FROM {$this->table} WHERE email = :email LIMIT 1");
        $stmt->execute(['email' => $email]);
        $result = $stmt->fetch();
        return $result ?: null;
    }

    /**
     * Generate unique teacher number
     */
    public function generateTeacherNumber(): string
    {
        $year = date('Y');
        $prefix = 'TCH';
        
        // Get last teacher number for this year
        $stmt = $this->db->prepare("SELECT teacher_number FROM {$this->table} WHERE teacher_number LIKE :pattern ORDER BY teacher_number DESC LIMIT 1");
        $stmt->execute(['pattern' => "$prefix$year%"]);
        $lastNumber = $stmt->fetchColumn();

        if ($lastNumber) {
            $sequence = (int)substr($lastNumber, -4) + 1;
        } else {
            $sequence = 1;
        }

        return sprintf('%s%s%04d', $prefix, $year, $sequence);
    }

    /**
     * Get teacher with current deployment and linked portal account info
     */
    public function findWithDeployment(int $id): ?array
    {
        $sql = "
            SELECT t.*, 
                   d.id as deployment_id, 
                   d.school_id,
                   d.position,
                   d.deployment_date,
                   d.deployment_status,
                   s.school_name,
                   s.county,
                   u.username as portal_username,
                   u.email as portal_email,
                   u.role as portal_role,
                   u.must_change_password
            FROM {$this->table} t
            LEFT JOIN deployments d ON t.id = d.teacher_id AND d.deployment_status = 'active'
            LEFT JOIN schools s ON d.school_id = s.id
            LEFT JOIN users u ON t.user_id = u.id
            WHERE t.id = :id
            LIMIT 1
        ";
        
        $stmt = $this->db->prepare($sql);
        $stmt->execute(['id' => $id]);
        $result = $stmt->fetch();
        return $result ?: null;
    }

    /**
     * Link a teacher profile to a users login account
     */
    public function linkUser(int $teacherId, int $userId): bool
    {
        $stmt = $this->db->prepare("UPDATE {$this->table} SET user_id = :user_id WHERE id = :id");
        return $stmt->execute(['user_id' => $userId, 'id' => $teacherId]);
    }

    /**
     * Validate teacher data
     */
    public function validate(array $data, bool $isUpdate = false): array
    {
        $errors = [];

        // Required fields for create
        if (!$isUpdate) {
            if (empty($data['first_name'])) {
                $errors['first_name'] = 'First name is required';
            }

            if (empty($data['last_name'])) {
                $errors['last_name'] = 'Last name is required';
            }

            if (empty($data['email'])) {
                $errors['email'] = 'Email is required';
            } elseif (!filter_var($data['email'], FILTER_VALIDATE_EMAIL)) {
                $errors['email'] = 'Invalid email format';
            }

            if (empty($data['teaching_level'])) {
                $errors['teaching_level'] = 'Teaching level is required';
            }

            if (empty($data['hire_date'])) {
                $errors['hire_date'] = 'Hire date is required';
            }
        }

        // Check for unique email
        if (!empty($data['email'])) {
            $existing = $this->findByEmail($data['email']);
            if ($existing && (!$isUpdate || $existing['id'] != ($data['id'] ?? 0))) {
                $errors['email'] = 'Email already exists';
            }
        }

        return $errors;
    }
}
