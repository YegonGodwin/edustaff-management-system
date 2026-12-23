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

    /**
     * Get aggregate school capacity, enrollment, and staffing metrics
     */
    public function getCapacitySummary(): array
    {
        $sql = "
            SELECT
                COUNT(*) AS active_schools,
                COUNT(DISTINCT county) AS counties_count,
                COALESCE(SUM(total_students), 0) AS total_students,
                COALESCE(SUM(teacher_capacity), 0) AS total_capacity
            FROM {$this->table}
            WHERE status = 'active'
        ";

        $row = $this->db->query($sql)->fetch() ?: [];

        $totalCapacity = (int)($row['total_capacity'] ?? 0);
        $totalAll = $this->count();
        $activeTeachers = $this->countTotalActiveDeployments();
        $fillRate = $totalCapacity > 0
            ? min(100, (int)round(($activeTeachers / $totalCapacity) * 100))
            : 0;

        return [
            'active_schools' => (int)($row['active_schools'] ?? 0),
            'counties_count' => (int)($row['counties_count'] ?? 0),
            'total_students' => (int)($row['total_students'] ?? 0),
            'total_capacity' => $totalCapacity,
            'total_all' => $totalAll,
            'active_teachers' => $activeTeachers,
            'open_seats' => max(0, $totalCapacity - $activeTeachers),
            'fill_rate' => $fillRate,
        ];
    }

    /**
     * Get counts and teacher capacity grouped by school type
     */
    public function countByType(): array
    {
        $defaults = [
            'primary' => ['count' => 0, 'capacity' => 0, 'students' => 0],
            'secondary' => ['count' => 0, 'capacity' => 0, 'students' => 0],
            'high_school' => ['count' => 0, 'capacity' => 0, 'students' => 0],
            'college' => ['count' => 0, 'capacity' => 0, 'students' => 0],
            'mixed' => ['count' => 0, 'capacity' => 0, 'students' => 0],
        ];

        $sql = "
            SELECT
                school_type,
                COUNT(*) AS total,
                COALESCE(SUM(teacher_capacity), 0) AS capacity,
                COALESCE(SUM(total_students), 0) AS students
            FROM {$this->table}
            WHERE status = 'active'
            GROUP BY school_type
        ";

        foreach ($this->db->query($sql)->fetchAll() as $row) {
            if (array_key_exists($row['school_type'], $defaults)) {
                $defaults[$row['school_type']] = [
                    'count' => (int)$row['total'],
                    'capacity' => (int)$row['capacity'],
                    'students' => (int)$row['students'],
                ];
            }
        }

        return $defaults;
    }

    /**
     * Get top active schools with current deployed teacher count
     */
    public function getStaffingSnapshot(int $limit = 6): array
    {
        $sql = "
            SELECT
                s.id,
                s.school_code,
                s.school_name,
                s.school_type,
                s.county,
                s.total_students,
                s.teacher_capacity,
                s.principal_name,
                COUNT(d.id) AS active_teachers
            FROM {$this->table} s
            LEFT JOIN deployments d
                ON s.id = d.school_id AND d.deployment_status = 'active'
            WHERE s.status = 'active'
            GROUP BY s.id
            ORDER BY s.teacher_capacity DESC, s.school_name ASC
            LIMIT :limit
        ";

        $stmt = $this->db->prepare($sql);
        $stmt->bindValue(':limit', $limit, PDO::PARAM_INT);
        $stmt->execute();

        return $stmt->fetchAll();
    }

    /**
     * Paginate schools with search & attribute filters and active teacher count
     */
    public function paginate(int $page = 1, int $perPage = 10, array $filters = []): array
    {
        $page = max(1, $page);
        $offset = ($page - 1) * $perPage;
        [$whereSql, $params] = $this->buildFilterClause($filters);

        $sql = "
            SELECT
                s.*,
                COUNT(DISTINCT CASE WHEN d.deployment_status = 'active' THEN d.id END) AS active_teachers,
                COUNT(DISTINCT CASE WHEN d.deployment_status = 'pending' THEN d.id END) AS pending_deployments
            FROM {$this->table} s
            LEFT JOIN deployments d ON s.id = d.school_id
            WHERE {$whereSql}
            GROUP BY s.id
            ORDER BY s.school_name ASC
            LIMIT :limit OFFSET :offset
        ";

        $stmt = $this->db->prepare($sql);
        foreach ($params as $key => $value) {
            $stmt->bindValue(":{$key}", $value);
        }
        $stmt->bindValue(':limit', $perPage, PDO::PARAM_INT);
        $stmt->bindValue(':offset', $offset, PDO::PARAM_INT);
        $stmt->execute();

        return $stmt->fetchAll();
    }

    /**
     * Count schools matching filters
     */
    public function countWithFilters(array $filters = []): int
    {
        [$whereSql, $params] = $this->buildFilterClause($filters);

        $sql = "SELECT COUNT(*) FROM {$this->table} s WHERE {$whereSql}";
        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);

        return (int)$stmt->fetchColumn();
    }

    /**
     * Build shared WHERE clause for school directory filtering
     */
    private function buildFilterClause(array $filters): array
    {
        $clauses = ['1=1'];
        $params = [];

        if (!empty($filters['search'])) {
            $term = '%' . trim($filters['search']) . '%';
            $clauses[] = '(s.school_name LIKE :search1 OR s.school_code LIKE :search2 OR s.county LIKE :search3 OR s.principal_name LIKE :search4 OR s.sub_county LIKE :search5)';
            $params['search1'] = $term;
            $params['search2'] = $term;
            $params['search3'] = $term;
            $params['search4'] = $term;
            $params['search5'] = $term;
        }

        if (!empty($filters['county'])) {
            $clauses[] = 's.county = :county';
            $params['county'] = $filters['county'];
        }

        if (!empty($filters['school_type'])) {
            $clauses[] = 's.school_type = :school_type';
            $params['school_type'] = $filters['school_type'];
        }

        if (!empty($filters['status'])) {
            $clauses[] = 's.status = :status';
            $params['status'] = $filters['status'];
        }

        return [implode(' AND ', $clauses), $params];
    }

    /**
     * Get single school with active/pending/total deployment counts
     */
    public function findWithStats(int $id): ?array
    {
        $sql = "
            SELECT
                s.*,
                COUNT(DISTINCT CASE WHEN d.deployment_status = 'active' THEN d.id END) AS active_teachers,
                COUNT(DISTINCT CASE WHEN d.deployment_status = 'pending' THEN d.id END) AS pending_deployments,
                COUNT(DISTINCT d.id) AS total_deployments
            FROM {$this->table} s
            LEFT JOIN deployments d ON s.id = d.school_id
            WHERE s.id = :id
            GROUP BY s.id
            LIMIT 1
        ";

        $stmt = $this->db->prepare($sql);
        $stmt->execute(['id' => $id]);
        $result = $stmt->fetch();

        return $result ?: null;
    }

    /**
     * Get deployments and assigned teachers for a school
     */
    public function getDeploymentsBySchool(int $schoolId): array
    {
        $sql = "
            SELECT
                d.*,
                t.first_name,
                t.last_name,
                t.teacher_number,
                t.email AS teacher_email,
                t.phone AS teacher_phone,
                t.teaching_level,
                t.specialization
            FROM deployments d
            INNER JOIN teachers t ON d.teacher_id = t.id
            WHERE d.school_id = :school_id
            ORDER BY
                CASE d.deployment_status
                    WHEN 'active' THEN 1
                    WHEN 'pending' THEN 2
                    WHEN 'completed' THEN 3
                    ELSE 4
                END,
                d.deployment_date DESC
        ";

        $stmt = $this->db->prepare($sql);
        $stmt->execute(['school_id' => $schoolId]);

        return $stmt->fetchAll();
    }

    /**
     * Get total active teacher deployments across all active schools
     */
    public function countTotalActiveDeployments(): int
    {
        $sql = "
            SELECT COUNT(*)
            FROM deployments d
            INNER JOIN {$this->table} s ON d.school_id = s.id
            WHERE d.deployment_status = 'active' AND s.status = 'active'
        ";

        return (int)$this->db->query($sql)->fetchColumn();
    }

    /**
     * Generate the next sequential school code (e.g., SCH016)
     */
    public function generateSchoolCode(): string
    {
        $stmt = $this->db->query("SELECT school_code FROM {$this->table} WHERE school_code REGEXP '^SCH[0-9]+$' ORDER BY CAST(SUBSTRING(school_code, 4) AS UNSIGNED) DESC LIMIT 1");
        $lastCode = $stmt->fetchColumn();

        if ($lastCode) {
            $sequence = (int)substr($lastCode, 3) + 1;
        } else {
            $sequence = 1;
        }

        return sprintf('SCH%03d', $sequence);
    }

    /**
     * Validate school payload
     */
    public function validate(array $data, bool $isUpdate = false): array
    {
        $errors = [];
        $validTypes = ['primary', 'secondary', 'high_school', 'college', 'mixed'];
        $validStatuses = ['active', 'inactive', 'closed'];

        $code = trim($data['school_code'] ?? '');
        if ($code === '') {
            $errors['school_code'] = 'School code is required';
        } elseif (!preg_match('/^[A-Za-z0-9_-]{3,20}$/', $code)) {
            $errors['school_code'] = 'School code must be 3–20 letters, numbers, dashes, or underscores';
        } else {
            $existing = $this->findBySchoolCode($code);
            if ($existing && (!$isUpdate || (int)$existing['id'] !== (int)($data['id'] ?? 0))) {
                $errors['school_code'] = 'This school code is already in use';
            }
        }

        if (trim($data['school_name'] ?? '') === '') {
            $errors['school_name'] = 'School name is required';
        }

        if (empty($data['school_type']) || !in_array($data['school_type'], $validTypes, true)) {
            $errors['school_type'] = 'Please select a valid school type';
        }

        if (trim($data['county'] ?? '') === '') {
            $errors['county'] = 'County is required';
        }

        if (!empty($data['email']) && !filter_var($data['email'], FILTER_VALIDATE_EMAIL)) {
            $errors['email'] = 'Please enter a valid email address';
        }

        if (isset($data['total_students']) && (int)$data['total_students'] < 0) {
            $errors['total_students'] = 'Total students cannot be negative';
        }

        if (isset($data['teacher_capacity']) && (int)$data['teacher_capacity'] < 0) {
            $errors['teacher_capacity'] = 'Teacher capacity cannot be negative';
        }

        if (!empty($data['status']) && !in_array($data['status'], $validStatuses, true)) {
            $errors['status'] = 'Please select a valid status';
        }

        return $errors;
    }
}
