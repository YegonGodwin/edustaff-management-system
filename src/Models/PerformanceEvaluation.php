<?php

namespace App\Models;

use App\Core\Model;
use PDO;

/**
 * Performance Evaluation Model
 */
class PerformanceEvaluation extends Model
{
    protected string $table = 'performance_evaluations';

    /**
     * Find evaluations with teacher and evaluator details
     */
    public function findAllWithDetails(int $limit = 100, int $offset = 0): array
    {
        $sql = "
            SELECT pe.*, 
                   CONCAT(t.first_name, ' ', t.last_name) as teacher_name,
                   t.teacher_number,
                   CONCAT(u.full_name) as evaluator_name
            FROM {$this->table} pe
            INNER JOIN teachers t ON pe.teacher_id = t.id
            LEFT JOIN users u ON pe.evaluator_id = u.id
            ORDER BY pe.evaluation_date DESC
            LIMIT :limit OFFSET :offset
        ";
        
        $stmt = $this->db->prepare($sql);
        $stmt->bindValue(':limit', $limit, PDO::PARAM_INT);
        $stmt->bindValue(':offset', $offset, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll();
    }

    /**
     * Find evaluations by teacher ID
     */
    public function findByTeacherId(int $teacherId): array
    {
        $sql = "
            SELECT pe.*,
                   u.full_name as evaluator_name
            FROM {$this->table} pe
            LEFT JOIN users u ON pe.evaluator_id = u.id
            WHERE pe.teacher_id = :teacher_id
            ORDER BY pe.evaluation_date DESC
        ";
        
        $stmt = $this->db->prepare($sql);
        $stmt->execute(['teacher_id' => $teacherId]);
        return $stmt->fetchAll();
    }

    /**
     * Get evaluation with full details
     */
    public function findByIdWithDetails(int $id): ?array
    {
        $sql = "
            SELECT pe.*,
                   t.first_name, t.last_name, t.teacher_number, t.email,
                   t.specialization, t.teaching_level,
                   u.full_name as evaluator_name,
                   d.school_id, s.school_name
            FROM {$this->table} pe
            INNER JOIN teachers t ON pe.teacher_id = t.id
            LEFT JOIN users u ON pe.evaluator_id = u.id
            LEFT JOIN deployments d ON t.id = d.teacher_id AND d.deployment_status = 'active'
            LEFT JOIN schools s ON d.school_id = s.id
            WHERE pe.id = :id
            LIMIT 1
        ";
        
        $stmt = $this->db->prepare($sql);
        $stmt->execute(['id' => $id]);
        $result = $stmt->fetch();
        return $result ?: null;
    }

    /**
     * Get teacher's latest evaluation
     */
    public function getLatestEvaluation(int $teacherId): ?array
    {
        $sql = "
            SELECT pe.*, u.full_name as evaluator_name
            FROM {$this->table} pe
            LEFT JOIN users u ON pe.evaluator_id = u.id
            WHERE pe.teacher_id = :teacher_id
            ORDER BY pe.evaluation_date DESC
            LIMIT 1
        ";
        
        $stmt = $this->db->prepare($sql);
        $stmt->execute(['teacher_id' => $teacherId]);
        $result = $stmt->fetch();
        return $result ?: null;
    }

    /**
     * Get evaluation statistics for a teacher
     */
    public function getTeacherStats(int $teacherId): array
    {
        $sql = "
            SELECT 
                COUNT(*) as total_evaluations,
                AVG(overall_rating) as average_rating,
                MAX(overall_rating) as highest_rating,
                MIN(overall_rating) as lowest_rating,
                AVG(academic_performance) as avg_academic,
                AVG(professionalism) as avg_professionalism,
                AVG(student_engagement) as avg_engagement,
                AVG(innovation) as avg_innovation
            FROM {$this->table}
            WHERE teacher_id = :teacher_id
        ";

        $stmt = $this->db->prepare($sql);
        $stmt->execute(['teacher_id' => $teacherId]);
        
        return $stmt->fetch() ?: [
            'total_evaluations' => 0,
            'average_rating' => 0,
            'highest_rating' => 0,
            'lowest_rating' => 0,
            'avg_academic' => 0,
            'avg_professionalism' => 0,
            'avg_engagement' => 0,
            'avg_innovation' => 0
        ];
    }

    /**
     * Get overall system statistics
     */
    public function getSystemStats(): array
    {
        $sql = "
            SELECT 
                COUNT(DISTINCT teacher_id) as teachers_evaluated,
                COUNT(*) as total_evaluations,
                AVG(overall_rating) as system_average,
                SUM(CASE WHEN overall_rating >= 4.5 THEN 1 ELSE 0 END) as excellent_count,
                SUM(CASE WHEN overall_rating >= 3.5 AND overall_rating < 4.5 THEN 1 ELSE 0 END) as good_count,
                SUM(CASE WHEN overall_rating >= 2.5 AND overall_rating < 3.5 THEN 1 ELSE 0 END) as average_count,
                SUM(CASE WHEN overall_rating < 2.5 THEN 1 ELSE 0 END) as below_average_count
            FROM {$this->table}
        ";

        $result = $this->db->query($sql)->fetch();
        
        return [
            'teachers_evaluated' => (int)($result['teachers_evaluated'] ?? 0),
            'total_evaluations' => (int)($result['total_evaluations'] ?? 0),
            'system_average' => round((float)($result['system_average'] ?? 0), 2),
            'excellent_count' => (int)($result['excellent_count'] ?? 0),
            'good_count' => (int)($result['good_count'] ?? 0),
            'average_count' => (int)($result['average_count'] ?? 0),
            'below_average_count' => (int)($result['below_average_count'] ?? 0)
        ];
    }

    /**
     * Get recent evaluations
     */
    public function findRecent(int $limit = 10): array
    {
        $sql = "
            SELECT pe.*,
                   CONCAT(t.first_name, ' ', t.last_name) as teacher_name,
                   t.teacher_number,
                   u.full_name as evaluator_name
            FROM {$this->table} pe
            INNER JOIN teachers t ON pe.teacher_id = t.id
            LEFT JOIN users u ON pe.evaluator_id = u.id
            ORDER BY pe.created_at DESC
            LIMIT :limit
        ";
        
        $stmt = $this->db->prepare($sql);
        $stmt->bindValue(':limit', $limit, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll();
    }

    /**
     * Search evaluations with filters
     */
    public function search(array $filters, int $page = 1, int $perPage = 10): array
    {
        $offset = ($page - 1) * $perPage;
        
        $sql = "
            SELECT pe.*,
                   CONCAT(t.first_name, ' ', t.last_name) as teacher_name,
                   t.teacher_number,
                   u.full_name as evaluator_name
            FROM {$this->table} pe
            INNER JOIN teachers t ON pe.teacher_id = t.id
            LEFT JOIN users u ON pe.evaluator_id = u.id
            WHERE 1=1
        ";
        
        $params = [];

        if (!empty($filters['teacher_id'])) {
            $sql .= " AND pe.teacher_id = :teacher_id";
            $params['teacher_id'] = $filters['teacher_id'];
        }

        if (!empty($filters['evaluator_id'])) {
            $sql .= " AND pe.evaluator_id = :evaluator_id";
            $params['evaluator_id'] = $filters['evaluator_id'];
        }

        if (!empty($filters['min_rating'])) {
            $sql .= " AND pe.overall_rating >= :min_rating";
            $params['min_rating'] = $filters['min_rating'];
        }

        if (!empty($filters['max_rating'])) {
            $sql .= " AND pe.overall_rating <= :max_rating";
            $params['max_rating'] = $filters['max_rating'];
        }

        if (!empty($filters['date_from'])) {
            $sql .= " AND pe.evaluation_date >= :date_from";
            $params['date_from'] = $filters['date_from'];
        }

        if (!empty($filters['date_to'])) {
            $sql .= " AND pe.evaluation_date <= :date_to";
            $params['date_to'] = $filters['date_to'];
        }

        $sql .= " ORDER BY pe.evaluation_date DESC LIMIT :limit OFFSET :offset";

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
     * Count evaluations with filters
     */
    public function countWithFilters(array $filters = []): int
    {
        $sql = "SELECT COUNT(*) FROM {$this->table} pe WHERE 1=1";
        $params = [];

        if (!empty($filters['teacher_id'])) {
            $sql .= " AND pe.teacher_id = :teacher_id";
            $params['teacher_id'] = $filters['teacher_id'];
        }

        if (!empty($filters['evaluator_id'])) {
            $sql .= " AND pe.evaluator_id = :evaluator_id";
            $params['evaluator_id'] = $filters['evaluator_id'];
        }

        if (!empty($filters['min_rating'])) {
            $sql .= " AND pe.overall_rating >= :min_rating";
            $params['min_rating'] = $filters['min_rating'];
        }

        if (!empty($filters['date_from'])) {
            $sql .= " AND pe.evaluation_date >= :date_from";
            $params['date_from'] = $filters['date_from'];
        }

        if (!empty($filters['date_to'])) {
            $sql .= " AND pe.evaluation_date <= :date_to";
            $params['date_to'] = $filters['date_to'];
        }

        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);
        return (int)$stmt->fetchColumn();
    }

    /**
     * Calculate performance trend
     */
    public function getPerformanceTrend(int $teacherId, int $months = 12): array
    {
        $sql = "
            SELECT 
                DATE_FORMAT(evaluation_date, '%Y-%m') as month,
                AVG(overall_rating) as avg_rating,
                COUNT(*) as evaluation_count
            FROM {$this->table}
            WHERE teacher_id = :teacher_id
            AND evaluation_date >= DATE_SUB(CURDATE(), INTERVAL :months MONTH)
            GROUP BY DATE_FORMAT(evaluation_date, '%Y-%m')
            ORDER BY month ASC
        ";

        $stmt = $this->db->prepare($sql);
        $stmt->execute([
            'teacher_id' => $teacherId,
            'months' => $months
        ]);

        return $stmt->fetchAll();
    }

    /**
     * Validate evaluation data
     */
    public function validate(array $data): array
    {
        $errors = [];

        if (empty($data['teacher_id'])) {
            $errors['teacher_id'] = 'Please select a teacher';
        }

        if (empty($data['evaluation_date'])) {
            $errors['evaluation_date'] = 'Evaluation date is required';
        }

        // Validate ratings (0-5 scale)
        $ratingFields = [
            'academic_performance',
            'professionalism',
            'student_engagement',
            'innovation',
            'overall_rating'
        ];

        foreach ($ratingFields as $field) {
            if (isset($data[$field])) {
                $value = (float)$data[$field];
                if ($value < 0 || $value > 5) {
                    $errors[$field] = ucwords(str_replace('_', ' ', $field)) . ' must be between 0 and 5';
                }
            }
        }

        return $errors;
    }
}
