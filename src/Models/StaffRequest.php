<?php

namespace App\Models;

use App\Core\Database;
use PDO;

/**
 * Staff Request Model
 * Admin-facing access to teacher leave applications and transfer requests,
 * including approval decisions and transfer fulfilment.
 */
class StaffRequest
{
    private PDO $db;

    public function __construct()
    {
        $this->db = Database::getConnection();
    }

    /**
     * Fetch leave applications with teacher and approver details
     */
    public function leaveQueue(?string $status = null, ?string $search = null, int $limit = 200): array
    {
        $clauses = [];
        $params = [];

        if ($status !== null && $status !== '') {
            $clauses[] = 'l.status = :status';
            $params['status'] = $status;
        }
        if ($search !== null && $search !== '') {
            $term = '%' . trim($search) . '%';
            $clauses[] = '(t.first_name LIKE :search1 OR t.last_name LIKE :search2 OR t.teacher_number LIKE :search3)';
            $params['search1'] = $term;
            $params['search2'] = $term;
            $params['search3'] = $term;
        }

        $where = $clauses ? 'WHERE ' . implode(' AND ', $clauses) : '';

        $sql = "
            SELECT
                l.*,
                CONCAT(t.first_name, ' ', t.last_name) AS teacher_name,
                t.teacher_number,
                t.teaching_level,
                t.employment_status,
                u.full_name AS approver_name
            FROM leave_records l
            INNER JOIN teachers t ON l.teacher_id = t.id
            LEFT JOIN users u ON l.approved_by = u.id
            {$where}
            ORDER BY
                CASE l.status WHEN 'pending' THEN 1 WHEN 'approved' THEN 2 WHEN 'rejected' THEN 3 ELSE 4 END,
                l.created_at DESC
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
     * Fetch transfer requests with teacher, school, and reviewer details
     */
    public function transferQueue(?string $status = null, ?string $search = null, int $limit = 200): array
    {
        $clauses = [];
        $params = [];

        if ($status !== null && $status !== '') {
            $clauses[] = 'tr.status = :status';
            $params['status'] = $status;
        }
        if ($search !== null && $search !== '') {
            $term = '%' . trim($search) . '%';
            $clauses[] = '(t.first_name LIKE :search1 OR t.last_name LIKE :search2 OR t.teacher_number LIKE :search3)';
            $params['search1'] = $term;
            $params['search2'] = $term;
            $params['search3'] = $term;
        }

        $where = $clauses ? 'WHERE ' . implode(' AND ', $clauses) : '';

        $sql = "
            SELECT
                tr.*,
                CONCAT(t.first_name, ' ', t.last_name) AS teacher_name,
                t.teacher_number,
                t.teaching_level,
                t.employment_status,
                cs.school_name AS current_school_name,
                cs.county AS current_school_county,
                rs.school_name AS requested_school_name,
                rs.county AS requested_school_county,
                u.full_name AS reviewer_name
            FROM transfer_requests tr
            INNER JOIN teachers t ON tr.teacher_id = t.id
            INNER JOIN schools cs ON tr.current_school_id = cs.id
            INNER JOIN schools rs ON tr.requested_school_id = rs.id
            LEFT JOIN users u ON tr.reviewed_by = u.id
            {$where}
            ORDER BY
                CASE tr.status WHEN 'pending' THEN 1 WHEN 'approved' THEN 2 WHEN 'rejected' THEN 3 ELSE 4 END,
                CASE tr.priority WHEN 'urgent' THEN 1 WHEN 'high' THEN 2 WHEN 'medium' THEN 3 ELSE 4 END,
                tr.created_at DESC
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
     * Leave application counts grouped by status
     */
    public function leaveStatusBreakdown(): array
    {
        return $this->statusBreakdown('leave_records');
    }

    /**
     * Transfer request counts grouped by status
     */
    public function transferStatusBreakdown(): array
    {
        return $this->statusBreakdown('transfer_requests');
    }

    /**
     * Shared status counter for HR workflow tables
     */
    private function statusBreakdown(string $table): array
    {
        $allowed = ['leave_records', 'transfer_requests'];
        if (!in_array($table, $allowed, true)) {
            return [];
        }

        $defaults = ['pending' => 0, 'approved' => 0, 'rejected' => 0, 'closed' => 0];

        try {
            $stmt = $this->db->query("SELECT status, COUNT(*) AS total FROM {$table} GROUP BY status");
            foreach ($stmt->fetchAll() as $row) {
                if (array_key_exists($row['status'], $defaults)) {
                    $defaults[$row['status']] = (int)$row['total'];
                } elseif (!array_key_exists($row['status'], $defaults)) {
                    // cancelled / withdrawn both count as terminal states
                    $defaults['closed'] += (int)$row['total'];
                }
            }
        } catch (\Throwable) {
            // Table may not exist yet in fresh installs; keep zero defaults
        }

        return $defaults;
    }

    /**
     * Approve or reject a pending leave application
     */
    public function decideLeave(int $leaveId, string $decision, int $approverId): bool
    {
        if (!in_array($decision, ['approved', 'rejected'], true)) {
            return false;
        }

        $sql = "
            UPDATE leave_records
            SET status = :status, approved_by = :approved_by, approval_date = :approval_date
            WHERE id = :id AND status = 'pending'
        ";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([
            'status' => $decision,
            'approved_by' => $approverId,
            'approval_date' => date('Y-m-d'),
            'id' => $leaveId,
        ]);

        return $stmt->rowCount() > 0;
    }

    /**
     * Fetch a single transfer request with route details
     */
    public function findTransfer(int $transferId): ?array
    {
        $sql = "
            SELECT
                tr.*,
                rs.school_name AS requested_school_name
            FROM transfer_requests tr
            INNER JOIN schools rs ON tr.requested_school_id = rs.id
            WHERE tr.id = :id
            LIMIT 1
        ";
        $stmt = $this->db->prepare($sql);
        $stmt->execute(['id' => $transferId]);
        $row = $stmt->fetch();
        return $row ?: null;
    }

    /**
     * Approve or reject a pending transfer request
     */
    public function decideTransfer(int $transferId, string $decision, int $reviewerId, string $comments = ''): bool
    {
        if (!in_array($decision, ['approved', 'rejected'], true)) {
            return false;
        }

        $sql = "
            UPDATE transfer_requests
            SET status = :status, reviewed_by = :reviewed_by, review_date = :review_date, review_comments = :review_comments
            WHERE id = :id AND status = 'pending'
        ";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([
            'status' => $decision,
            'reviewed_by' => $reviewerId,
            'review_date' => date('Y-m-d'),
            'review_comments' => $comments,
            'id' => $transferId,
        ]);

        return $stmt->rowCount() > 0;
    }

    /**
     * Fulfil an approved transfer: close the teacher's active posting(s)
     * at the current school and open an active posting at the destination.
     */
    public function applyTransfer(int $teacherId, int $currentSchoolId, int $requestedSchoolId, int $approverId): int|false
    {
        try {
            $this->db->beginTransaction();

            // Capture role details from the posting being replaced
            $fetch = $this->db->prepare("
                SELECT position, subject, deployment_type
                FROM deployments
                WHERE teacher_id = :teacher_id AND deployment_status = 'active'
                ORDER BY deployment_date DESC
                LIMIT 1
            ");
            $fetch->execute(['teacher_id' => $teacherId]);
            $current = $fetch->fetch() ?: [];

            // Close any active postings at the outgoing school
            $close = $this->db->prepare("
                UPDATE deployments
                SET deployment_status = 'completed', end_date = :end_date
                WHERE teacher_id = :teacher_id
                  AND school_id = :school_id
                  AND deployment_status = 'active'
            ");
            $close->execute([
                'end_date' => date('Y-m-d'),
                'teacher_id' => $teacherId,
                'school_id' => $currentSchoolId,
            ]);

            // Open the new posting at the destination school
            $insert = $this->db->prepare("
                INSERT INTO deployments
                    (teacher_id, school_id, deployment_date, position, subject, deployment_type,
                     deployment_status, deployment_reason, deployment_order_number, approved_by, approval_date, notes)
                VALUES
                    (:teacher_id, :school_id, :deployment_date, :position, :subject, :deployment_type,
                     'active', :deployment_reason, :order_number, :approved_by, :approval_date, :notes)
            ");
            $insert->execute([
                'teacher_id' => $teacherId,
                'school_id' => $requestedSchoolId,
                'deployment_date' => date('Y-m-d'),
                'position' => $current['position'] ?? 'Teacher',
                'subject' => $current['subject'] ?? null,
                'deployment_type' => $current['deployment_type'] ?? 'permanent',
                'deployment_reason' => 'Transfer request approved',
                'order_number' => 'TRF-' . date('ymd') . '-' . $teacherId,
                'approved_by' => $approverId,
                'approval_date' => date('Y-m-d'),
                'notes' => 'Created automatically from an approved transfer request.',
            ]);

            $deploymentId = (int)$this->db->lastInsertId();
            $this->db->commit();

            return $deploymentId > 0 ? $deploymentId : false;
        } catch (\Throwable) {
            if ($this->db->inTransaction()) {
                $this->db->rollBack();
            }
            return false;
        }
    }
}
