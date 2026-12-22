<?php

namespace App\Models;

use App\Core\Database;
use PDO;

/**
 * Teacher Self-Service Portal Data Access Model
 * Queries deployments, leave records, transfer requests, and performance evaluations
 * scoped strictly to a single teacher.
 */
class TeacherPortal
{
    public const ANNUAL_LEAVE_ENTITLEMENT = 30;

    private PDO $db;

    public function __construct()
    {
        $this->db = Database::getConnection();
    }

    /**
     * Resolve teacher record linked directly via teachers.user_id
     */
    public function findTeacherByUserId(int $userId): ?array
    {
        $stmt = $this->db->prepare("SELECT * FROM teachers WHERE user_id = :user_id LIMIT 1");
        $stmt->execute(['user_id' => $userId]);
        $row = $stmt->fetch();
        return $row ?: null;
    }

    /**
     * Resolve active teacher record by email
     */
    public function findTeacherByEmail(string $email): ?array
    {
        $stmt = $this->db->prepare("SELECT * FROM teachers WHERE email = :email LIMIT 1");
        $stmt->execute(['email' => $email]);
        $row = $stmt->fetch();
        return $row ?: null;
    }

    /**
     * Fetch lightweight list of teachers for admin preview selector
     */
    public function getAllTeachersForPicker(): array
    {
        $sql = "
            SELECT id, teacher_number, first_name, last_name, teaching_level, employment_status
            FROM teachers
            ORDER BY first_name ASC, last_name ASC
            LIMIT 200
        ";
        return $this->db->query($sql)->fetchAll();
    }

    /**
     * Fetch active deployment with full school details for a teacher
     */
    public function getCurrentDeployment(int $teacherId): ?array
    {
        $sql = "
            SELECT
                d.*,
                s.school_code,
                s.school_name,
                s.school_type,
                s.county,
                s.sub_county,
                s.ward,
                s.address AS school_address,
                s.phone AS school_phone,
                s.email AS school_email,
                s.principal_name,
                s.total_students,
                s.teacher_capacity
            FROM deployments d
            INNER JOIN schools s ON d.school_id = s.id
            WHERE d.teacher_id = :teacher_id
              AND d.deployment_status = 'active'
            ORDER BY d.deployment_date DESC
            LIMIT 1
        ";
        $stmt = $this->db->prepare($sql);
        $stmt->execute(['teacher_id' => $teacherId]);
        $row = $stmt->fetch();
        return $row ?: null;
    }

    /**
     * Full deployment history for a teacher (newest first)
     */
    public function getDeploymentHistory(int $teacherId): array
    {
        $sql = "
            SELECT
                d.*,
                s.school_code,
                s.school_name,
                s.school_type,
                s.county,
                s.sub_county,
                s.principal_name,
                u.full_name AS approved_by_name
            FROM deployments d
            INNER JOIN schools s ON d.school_id = s.id
            LEFT JOIN users u ON d.approved_by = u.id
            WHERE d.teacher_id = :teacher_id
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
        $stmt->execute(['teacher_id' => $teacherId]);
        return $stmt->fetchAll();
    }

    // =========================================================================
    // Leave Records
    // =========================================================================

    /**
     * Fetch leave records for a teacher
     */
    public function getLeaveRecords(int $teacherId, ?int $limit = null): array
    {
        $sql = "
            SELECT l.*, u.full_name AS approver_name
            FROM leave_records l
            LEFT JOIN users u ON l.approved_by = u.id
            WHERE l.teacher_id = :teacher_id
            ORDER BY l.created_at DESC
        ";
        if ($limit !== null) {
            $sql .= " LIMIT :limit";
        }

        $stmt = $this->db->prepare($sql);
        $stmt->bindValue(':teacher_id', $teacherId, PDO::PARAM_INT);
        if ($limit !== null) {
            $stmt->bindValue(':limit', $limit, PDO::PARAM_INT);
        }
        $stmt->execute();
        return $stmt->fetchAll();
    }

    /**
     * Summarize current-year annual leave balance and pending leave count
     */
    public function getLeaveSummary(int $teacherId): array
    {
        $year = (int)date('Y');
        $yearStart = sprintf('%d-01-01', $year);
        $yearEnd = sprintf('%d-12-31', $year);

        $sql = "
            SELECT
                COALESCE(SUM(CASE WHEN leave_type = 'annual' AND status = 'approved' AND start_date BETWEEN :y_start1 AND :y_end1 THEN days_count ELSE 0 END), 0) AS annual_used,
                COALESCE(SUM(CASE WHEN leave_type = 'annual' AND status = 'pending' AND start_date BETWEEN :y_start2 AND :y_end2 THEN days_count ELSE 0 END), 0) AS annual_pending,
                COALESCE(SUM(CASE WHEN leave_type = 'sick' AND status = 'approved' AND start_date BETWEEN :y_start3 AND :y_end3 THEN days_count ELSE 0 END), 0) AS sick_used,
                COUNT(CASE WHEN status = 'pending' THEN 1 END) AS pending_count,
                COUNT(CASE WHEN status = 'approved' THEN 1 END) AS approved_count
            FROM leave_records
            WHERE teacher_id = :teacher_id
        ";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([
            'teacher_id' => $teacherId,
            'y_start1' => $yearStart, 'y_end1' => $yearEnd,
            'y_start2' => $yearStart, 'y_end2' => $yearEnd,
            'y_start3' => $yearStart, 'y_end3' => $yearEnd,
        ]);
        $row = $stmt->fetch() ?: [];

        $annualUsed = (int)($row['annual_used'] ?? 0);
        $annualPending = (int)($row['annual_pending'] ?? 0);
        $remaining = max(0, self::ANNUAL_LEAVE_ENTITLEMENT - $annualUsed);

        return [
            'entitlement' => self::ANNUAL_LEAVE_ENTITLEMENT,
            'annual_used' => $annualUsed,
            'annual_pending' => $annualPending,
            'annual_remaining' => $remaining,
            'sick_used' => (int)($row['sick_used'] ?? 0),
            'pending_count' => (int)($row['pending_count'] ?? 0),
            'approved_count' => (int)($row['approved_count'] ?? 0),
            'used_pct' => min(100, (int)round(($annualUsed / self::ANNUAL_LEAVE_ENTITLEMENT) * 100)),
        ];
    }

    /**
     * Check whether a teacher has overlapping pending or approved leave dates
     */
    public function hasOverlappingLeave(int $teacherId, string $startDate, string $endDate): bool
    {
        $sql = "
            SELECT COUNT(*)
            FROM leave_records
            WHERE teacher_id = :teacher_id
              AND status IN ('pending', 'approved')
              AND start_date <= :end_date
              AND end_date >= :start_date
        ";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([
            'teacher_id' => $teacherId,
            'start_date' => $startDate,
            'end_date' => $endDate,
        ]);
        return (int)$stmt->fetchColumn() > 0;
    }

    /**
     * Create a new leave request for a teacher
     */
    public function createLeaveRequest(array $data): int|false
    {
        $sql = "
            INSERT INTO leave_records (teacher_id, leave_type, start_date, end_date, days_count, reason, status)
            VALUES (:teacher_id, :leave_type, :start_date, :end_date, :days_count, :reason, 'pending')
        ";
        $stmt = $this->db->prepare($sql);
        $ok = $stmt->execute([
            'teacher_id' => $data['teacher_id'],
            'leave_type' => $data['leave_type'],
            'start_date' => $data['start_date'],
            'end_date' => $data['end_date'],
            'days_count' => $data['days_count'],
            'reason' => $data['reason'],
        ]);
        return $ok ? (int)$this->db->lastInsertId() : false;
    }

    /**
     * Cancel a teacher's own pending leave request
     */
    public function cancelLeaveRequest(int $leaveId, int $teacherId): bool
    {
        $sql = "
            UPDATE leave_records
            SET status = 'cancelled'
            WHERE id = :id AND teacher_id = :teacher_id AND status = 'pending'
        ";
        $stmt = $this->db->prepare($sql);
        $stmt->execute(['id' => $leaveId, 'teacher_id' => $teacherId]);
        return $stmt->rowCount() > 0;
    }

    // =========================================================================
    // Transfer Requests
    // =========================================================================

    /**
     * Fetch transfer requests for a teacher
     */
    public function getTransferRequests(int $teacherId, ?int $limit = null): array
    {
        $sql = "
            SELECT
                tr.*,
                cs.school_name AS current_school_name,
                cs.county AS current_school_county,
                rs.school_name AS requested_school_name,
                rs.county AS requested_school_county,
                u.full_name AS reviewer_name
            FROM transfer_requests tr
            INNER JOIN schools cs ON tr.current_school_id = cs.id
            INNER JOIN schools rs ON tr.requested_school_id = rs.id
            LEFT JOIN users u ON tr.reviewed_by = u.id
            WHERE tr.teacher_id = :teacher_id
            ORDER BY tr.created_at DESC
        ";
        if ($limit !== null) {
            $sql .= " LIMIT :limit";
        }

        $stmt = $this->db->prepare($sql);
        $stmt->bindValue(':teacher_id', $teacherId, PDO::PARAM_INT);
        if ($limit !== null) {
            $stmt->bindValue(':limit', $limit, PDO::PARAM_INT);
        }
        $stmt->execute();
        return $stmt->fetchAll();
    }

    /**
     * Count pending transfer requests for a teacher
     */
    public function countPendingTransfers(int $teacherId): int
    {
        $stmt = $this->db->prepare("SELECT COUNT(*) FROM transfer_requests WHERE teacher_id = :teacher_id AND status = 'pending'");
        $stmt->execute(['teacher_id' => $teacherId]);
        return (int)$stmt->fetchColumn();
    }

    /**
     * Create a transfer request
     */
    public function createTransferRequest(array $data): int|false
    {
        $sql = "
            INSERT INTO transfer_requests (teacher_id, current_school_id, requested_school_id, request_date, reason, status, priority)
            VALUES (:teacher_id, :current_school_id, :requested_school_id, :request_date, :reason, 'pending', :priority)
        ";
        $stmt = $this->db->prepare($sql);
        $ok = $stmt->execute([
            'teacher_id' => $data['teacher_id'],
            'current_school_id' => $data['current_school_id'],
            'requested_school_id' => $data['requested_school_id'],
            'request_date' => date('Y-m-d'),
            'reason' => $data['reason'],
            'priority' => $data['priority'],
        ]);
        return $ok ? (int)$this->db->lastInsertId() : false;
    }

    /**
     * Withdraw a teacher's own pending transfer request
     */
    public function withdrawTransferRequest(int $transferId, int $teacherId): bool
    {
        $sql = "
            UPDATE transfer_requests
            SET status = 'withdrawn'
            WHERE id = :id AND teacher_id = :teacher_id AND status = 'pending'
        ";
        $stmt = $this->db->prepare($sql);
        $stmt->execute(['id' => $transferId, 'teacher_id' => $teacherId]);
        return $stmt->rowCount() > 0;
    }

    // =========================================================================
    // Performance Evaluations
    // =========================================================================

    /**
     * Fetch performance evaluations for a teacher (latest first)
     */
    public function getEvaluations(int $teacherId, ?int $limit = null): array
    {
        $sql = "
            SELECT pe.*, u.full_name AS evaluator_name
            FROM performance_evaluations pe
            LEFT JOIN users u ON pe.evaluator_id = u.id
            WHERE pe.teacher_id = :teacher_id
            ORDER BY pe.evaluation_date DESC, pe.id DESC
        ";
        if ($limit !== null) {
            $sql .= " LIMIT :limit";
        }

        $stmt = $this->db->prepare($sql);
        $stmt->bindValue(':teacher_id', $teacherId, PDO::PARAM_INT);
        if ($limit !== null) {
            $stmt->bindValue(':limit', $limit, PDO::PARAM_INT);
        }
        $stmt->execute();
        return $stmt->fetchAll();
    }

    // =========================================================================
    // Helper: Tenure formatter
    // =========================================================================

    public static function formatTenure(?string $startDate): string
    {
        if (empty($startDate)) {
            return '—';
        }
        try {
            $start = new \DateTimeImmutable($startDate);
            $now = new \DateTimeImmutable('today');
            if ($start > $now) {
                return 'Starts ' . $start->format('M j, Y');
            }
            $diff = $start->diff($now);
            if ($diff->y >= 1) {
                return $diff->y . ' yr' . ($diff->y > 1 ? 's' : '') . ($diff->m > 0 ? ' ' . $diff->m . ' mo' . ($diff->m > 1 ? 's' : '') : '');
            }
            if ($diff->m >= 1) {
                return $diff->m . ' mo' . ($diff->m > 1 ? 's' : '');
            }
            return max(1, $diff->d) . ' day' . ($diff->d > 1 ? 's' : '');
        } catch (\Throwable) {
            return '—';
        }
    }
}
