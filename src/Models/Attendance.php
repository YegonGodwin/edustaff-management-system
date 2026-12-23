<?php

namespace App\Models;

use App\Core\Model;
use PDO;

/**
 * Attendance Model
 */
class Attendance extends Model
{
    protected string $table = 'teacher_attendance';

    /**
     * Record attendance for a teacher
     */
    public function recordAttendance(array $data): int|false
    {
        // Check if attendance already exists
        $existing = $this->findByTeacherAndDate($data['teacher_id'], $data['attendance_date']);
        
        if ($existing) {
            // Update existing record
            return $this->update($existing['id'], $data) ? $existing['id'] : false;
        }
        
        // Create new record
        return $this->create($data);
    }

    /**
     * Find attendance by teacher and date
     */
    public function findByTeacherAndDate(int $teacherId, string $date): ?array
    {
        $stmt = $this->db->prepare("SELECT * FROM {$this->table} WHERE teacher_id = :teacher_id AND attendance_date = :date LIMIT 1");
        $stmt->execute(['teacher_id' => $teacherId, 'date' => $date]);
        $result = $stmt->fetch();
        return $result ?: null;
    }

    /**
     * Fetch a single attendance record with teacher, school, and recorder details
     */
    public function findByIdWithDetails(int $id): ?array
    {
        $sql = "
            SELECT a.*,
                   CONCAT(t.first_name, ' ', t.last_name) AS teacher_name,
                   t.teacher_number,
                   s.school_name,
                   u.full_name AS recorded_by_name
            FROM {$this->table} a
            INNER JOIN teachers t ON a.teacher_id = t.id
            INNER JOIN schools s ON a.school_id = s.id
            LEFT JOIN users u ON a.recorded_by = u.id
            WHERE a.id = :id
            LIMIT 1
        ";

        $stmt = $this->db->prepare($sql);
        $stmt->execute(['id' => $id]);
        $row = $stmt->fetch();
        return $row ?: null;
    }

    /**
     * Get attendance for a date range
     */
    public function findByDateRange(string $startDate, string $endDate, array $filters = []): array
    {
        $sql = "
            SELECT a.*, 
                   CONCAT(t.first_name, ' ', t.last_name) as teacher_name,
                   t.teacher_number,
                   s.school_name,
                   u.full_name as recorded_by_name
            FROM {$this->table} a
            INNER JOIN teachers t ON a.teacher_id = t.id
            INNER JOIN schools s ON a.school_id = s.id
            LEFT JOIN users u ON a.recorded_by = u.id
            WHERE a.attendance_date BETWEEN :start_date AND :end_date
        ";
        
        $params = [
            'start_date' => $startDate,
            'end_date' => $endDate
        ];

        // Apply filters
        if (!empty($filters['teacher_id'])) {
            $sql .= " AND a.teacher_id = :teacher_id";
            $params['teacher_id'] = $filters['teacher_id'];
        }

        if (!empty($filters['school_id'])) {
            $sql .= " AND a.school_id = :school_id";
            $params['school_id'] = $filters['school_id'];
        }

        if (!empty($filters['status'])) {
            $sql .= " AND a.status = :status";
            $params['status'] = $filters['status'];
        }

        $sql .= " ORDER BY a.attendance_date DESC, t.first_name ASC";

        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchAll();
    }

    /**
     * Get attendance statistics for a teacher
     */
    public function getTeacherStats(int $teacherId, string $startDate, string $endDate): array
    {
        $sql = "
            SELECT 
                COUNT(*) as total_days,
                SUM(CASE WHEN status = 'present' THEN 1 ELSE 0 END) as present_days,
                SUM(CASE WHEN status = 'absent' THEN 1 ELSE 0 END) as absent_days,
                SUM(CASE WHEN status = 'late' THEN 1 ELSE 0 END) as late_days,
                SUM(CASE WHEN status = 'half_day' THEN 1 ELSE 0 END) as half_days,
                SUM(CASE WHEN status = 'on_leave' THEN 1 ELSE 0 END) as leave_days,
                SUM(CASE WHEN status = 'sick' THEN 1 ELSE 0 END) as sick_days,
                SUM(CASE WHEN status = 'authorized_absence' THEN 1 ELSE 0 END) as authorized_days
            FROM {$this->table}
            WHERE teacher_id = :teacher_id
            AND attendance_date BETWEEN :start_date AND :end_date
        ";

        $stmt = $this->db->prepare($sql);
        $stmt->execute([
            'teacher_id' => $teacherId,
            'start_date' => $startDate,
            'end_date' => $endDate
        ]);

        return $stmt->fetch() ?: [
            'total_days' => 0,
            'present_days' => 0,
            'absent_days' => 0,
            'late_days' => 0,
            'half_days' => 0,
            'leave_days' => 0,
            'sick_days' => 0,
            'authorized_days' => 0
        ];
    }

    /**
     * Recent attendance records for a single teacher with school context
     */
    public function findRecentByTeacher(int $teacherId, int $limit = 6): array
    {
        $sql = "
            SELECT a.*,
                   s.school_name,
                   u.full_name AS recorded_by_name
            FROM {$this->table} a
            INNER JOIN schools s ON a.school_id = s.id
            LEFT JOIN users u ON a.recorded_by = u.id
            WHERE a.teacher_id = :teacher_id
            ORDER BY a.attendance_date DESC, a.id DESC
            LIMIT :limit
        ";

        $stmt = $this->db->prepare($sql);
        $stmt->bindValue(':teacher_id', $teacherId, PDO::PARAM_INT);
        $stmt->bindValue(':limit', $limit, PDO::PARAM_INT);
        $stmt->execute();

        return $stmt->fetchAll();
    }

    /**
     * Aggregate attendance totals for a date range (reports)
     */
    public function getRangeSummary(string $startDate, string $endDate, ?int $schoolId = null): array
    {
        $sql = "
            SELECT
                COUNT(*) AS total_records,
                COUNT(DISTINCT a.teacher_id) AS total_teachers,
                COUNT(DISTINCT a.attendance_date) AS total_days,
                SUM(CASE WHEN a.status = 'present' THEN 1 ELSE 0 END) AS present,
                SUM(CASE WHEN a.status = 'absent' THEN 1 ELSE 0 END) AS absent,
                SUM(CASE WHEN a.status = 'late' THEN 1 ELSE 0 END) AS late,
                SUM(CASE WHEN a.status = 'half_day' THEN 1 ELSE 0 END) AS half_day,
                SUM(CASE WHEN a.status = 'on_leave' THEN 1 ELSE 0 END) AS on_leave,
                SUM(CASE WHEN a.status = 'sick' THEN 1 ELSE 0 END) AS sick,
                SUM(CASE WHEN a.status = 'authorized_absence' THEN 1 ELSE 0 END) AS authorized_absence
            FROM {$this->table} a
            WHERE a.attendance_date BETWEEN :start_date AND :end_date
        ";

        $params = ['start_date' => $startDate, 'end_date' => $endDate];

        if ($schoolId) {
            $sql .= " AND a.school_id = :school_id";
            $params['school_id'] = $schoolId;
        }

        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);

        $row = $stmt->fetch() ?: [];

        return [
            'total_records' => (int)($row['total_records'] ?? 0),
            'total_teachers' => (int)($row['total_teachers'] ?? 0),
            'total_days' => (int)($row['total_days'] ?? 0),
            'present' => (int)($row['present'] ?? 0),
            'absent' => (int)($row['absent'] ?? 0),
            'late' => (int)($row['late'] ?? 0),
            'half_day' => (int)($row['half_day'] ?? 0),
            'on_leave' => (int)($row['on_leave'] ?? 0),
            'sick' => (int)($row['sick'] ?? 0),
            'authorized_absence' => (int)($row['authorized_absence'] ?? 0),
        ];
    }

    /**
     * Teachers ranked by absence volume for a date range (reports)
     */
    public function getAbsenteeismLeaders(string $startDate, string $endDate, ?int $schoolId = null, int $limit = 20): array
    {
        $sql = "
            SELECT
                a.teacher_id,
                CONCAT(t.first_name, ' ', t.last_name) AS teacher_name,
                t.teacher_number,
                s.school_name,
                COUNT(*) AS total_marked,
                SUM(CASE WHEN a.status = 'absent' THEN 1 ELSE 0 END) AS absent_days,
                SUM(CASE WHEN a.status = 'late' THEN 1 ELSE 0 END) AS late_days,
                SUM(CASE WHEN a.status = 'sick' THEN 1 ELSE 0 END) AS sick_days
            FROM {$this->table} a
            INNER JOIN teachers t ON a.teacher_id = t.id
            INNER JOIN schools s ON a.school_id = s.id
            WHERE a.attendance_date BETWEEN :start_date AND :end_date
        ";

        $params = ['start_date' => $startDate, 'end_date' => $endDate];

        if ($schoolId) {
            $sql .= " AND a.school_id = :school_id";
            $params['school_id'] = $schoolId;
        }

        $sql .= "
            GROUP BY a.teacher_id, s.school_name
            HAVING absent_days > 0 OR late_days > 0
            ORDER BY absent_days DESC, late_days DESC, teacher_name ASC
            LIMIT :limit
        ";

        $stmt = $this->db->prepare($sql);
        foreach ($params as $key => $value) {
            $stmt->bindValue(":{$key}", $value);
        }
        $stmt->bindValue(':limit', $limit, PDO::PARAM_INT);
        $stmt->execute();

        return $stmt->fetchAll();
    }

    /**
     * Get attendance statistics for a school
     */
    public function getSchoolStats(int $schoolId, string $date): array
    {
        $sql = "
            SELECT 
                COUNT(DISTINCT a.teacher_id) as total_teachers,
                SUM(CASE WHEN a.status = 'present' THEN 1 ELSE 0 END) as present,
                SUM(CASE WHEN a.status = 'absent' THEN 1 ELSE 0 END) as absent,
                SUM(CASE WHEN a.status = 'late' THEN 1 ELSE 0 END) as late,
                SUM(CASE WHEN a.status = 'on_leave' THEN 1 ELSE 0 END) as on_leave
            FROM {$this->table} a
            WHERE a.school_id = :school_id 
            AND a.attendance_date = :date
        ";

        $stmt = $this->db->prepare($sql);
        $stmt->execute([
            'school_id' => $schoolId,
            'date' => $date
        ]);
        
        return $stmt->fetch() ?: [
            'total_teachers' => 0,
            'present' => 0,
            'absent' => 0,
            'late' => 0,
            'on_leave' => 0
        ];
    }

    /**
     * Get attendance calendar for a month
     */
    public function getMonthlyCalendar(int $teacherId, int $year, int $month): array
    {
        $startDate = date('Y-m-01', strtotime("$year-$month-01"));
        $endDate = date('Y-m-t', strtotime("$year-$month-01"));

        $sql = "
            SELECT attendance_date, status, check_in_time, check_out_time
            FROM {$this->table}
            WHERE teacher_id = :teacher_id
            AND attendance_date BETWEEN :start_date AND :end_date
        ";

        $stmt = $this->db->prepare($sql);
        $stmt->execute([
            'teacher_id' => $teacherId,
            'start_date' => $startDate,
            'end_date' => $endDate
        ]);

        $attendance = [];
        foreach ($stmt->fetchAll() as $row) {
            $attendance[$row['attendance_date']] = $row;
        }

        return $attendance;
    }

    /**
     * Get daily attendance summary
     */
    public function getDailySummary(string $date, int $schoolId = null): array
    {
        $sql = "
            SELECT 
                a.status,
                COUNT(*) as count,
                GROUP_CONCAT(CONCAT(t.first_name, ' ', t.last_name) SEPARATOR ', ') as teachers
            FROM {$this->table} a
            INNER JOIN teachers t ON a.teacher_id = t.id
            WHERE a.attendance_date = :date
        ";

        $params = ['date' => $date];

        if ($schoolId) {
            $sql .= " AND a.school_id = :school_id";
            $params['school_id'] = $schoolId;
        }

        $sql .= " GROUP BY a.status";

        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);

        $summary = [];
        foreach ($stmt->fetchAll() as $row) {
            $summary[$row['status']] = [
                'count' => $row['count'],
                'teachers' => $row['teachers']
            ];
        }

        return $summary;
    }

    /**
     * Bulk record attendance
     */
    public function bulkRecord(array $records, int $recordedBy): array
    {
        $results = ['success' => 0, 'failed' => 0, 'errors' => []];

        foreach ($records as $record) {
            $record['recorded_by'] = $recordedBy;
            
            try {
                $id = $this->recordAttendance($record);
                if ($id) {
                    $results['success']++;
                } else {
                    $results['failed']++;
                    $results['errors'][] = "Failed to record attendance for teacher ID: {$record['teacher_id']}";
                }
            } catch (\Exception $e) {
                $results['failed']++;
                $results['errors'][] = $e->getMessage();
            }
        }

        return $results;
    }

    /**
     * Get teachers without attendance for a date
     */
    public function getTeachersWithoutAttendance(string $date, int $schoolId = null): array
    {
        $sql = "
            SELECT t.id, t.teacher_number, 
                   CONCAT(t.first_name, ' ', t.last_name) as teacher_name,
                   d.school_id, s.school_name
            FROM teachers t
            INNER JOIN deployments d ON t.id = d.teacher_id
            INNER JOIN schools s ON d.school_id = s.id
            WHERE t.employment_status = 'active'
            AND d.deployment_status = 'active'
            AND NOT EXISTS (
                SELECT 1 FROM {$this->table} a 
                WHERE a.teacher_id = t.id 
                AND a.attendance_date = :date
            )
        ";

        $params = ['date' => $date];

        if ($schoolId) {
            $sql .= " AND d.school_id = :school_id";
            $params['school_id'] = $schoolId;
        }

        $sql .= " ORDER BY s.school_name, t.first_name";

        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);

        return $stmt->fetchAll();
    }

    /**
     * Calculate attendance percentage
     */
    public function calculateAttendanceRate(int $teacherId, string $startDate, string $endDate): float
    {
        $stats = $this->getTeacherStats($teacherId, $startDate, $endDate);
        
        if ($stats['total_days'] == 0) {
            return 0.0;
        }

        $presentDays = $stats['present_days'] + ($stats['half_days'] * 0.5);
        return round(($presentDays / $stats['total_days']) * 100, 2);
    }
}
