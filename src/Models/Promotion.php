<?php

namespace App\Models;

use App\Core\Model;
use PDO;

/**
 * Promotion Model
 * Handles teacher career progression, eligibility scoring, nominations,
 * self-service applications, review workflow, and transactional posting upgrades.
 */
class Promotion extends Model
{
    protected string $table = 'promotions';

    private ?bool $tableExistsCache = null;

    /**
     * Ordered career grade ladder (single source of truth)
     */
    public const GRADE_LADDER = [
        'C1' => [
            'code' => 'C1',
            'title' => 'Entry Educator',
            'label' => 'C1 - Entry Educator',
            'default_position' => 'Teacher',
            'min_years' => 0,
            'min_rating' => 2.5,
            'salary_min' => 34000,
            'salary_max' => 45000,
            'description' => 'Entry-level classroom educator building core instructional competence.',
        ],
        'C2' => [
            'code' => 'C2',
            'title' => 'Teacher II',
            'label' => 'C2 - Teacher II',
            'default_position' => 'Teacher II',
            'min_years' => 2,
            'min_rating' => 3.0,
            'salary_min' => 42000,
            'salary_max' => 56000,
            'description' => 'Established classroom educator with consistent lesson delivery.',
        ],
        'C3' => [
            'code' => 'C3',
            'title' => 'Senior Teacher',
            'label' => 'C3 - Senior Teacher',
            'default_position' => 'Senior Teacher',
            'min_years' => 4,
            'min_rating' => 3.5,
            'salary_min' => 52000,
            'salary_max' => 70000,
            'description' => 'Lead classroom practitioner who mentors junior colleagues.',
        ],
        'C4' => [
            'code' => 'C4',
            'title' => 'Head of Department',
            'label' => 'C4 - Head of Department',
            'default_position' => 'Head of Department',
            'min_years' => 6,
            'min_rating' => 3.8,
            'salary_min' => 66000,
            'salary_max' => 88000,
            'description' => 'Curriculum and departmental leader coordinating teaching teams.',
        ],
        'C5' => [
            'code' => 'C5',
            'title' => 'Deputy Principal',
            'label' => 'C5 - Deputy Principal',
            'default_position' => 'Deputy Principal',
            'min_years' => 8,
            'min_rating' => 4.0,
            'salary_min' => 82000,
            'salary_max' => 112000,
            'description' => 'Senior school administrator overseeing academics and discipline.',
        ],
        'D1' => [
            'code' => 'D1',
            'title' => 'Principal',
            'label' => 'D1 - Principal',
            'default_position' => 'Principal',
            'min_years' => 10,
            'min_rating' => 4.2,
            'salary_min' => 105000,
            'salary_max' => 145000,
            'description' => 'Institutional head responsible for overall school leadership.',
        ],
        'D2' => [
            'code' => 'D2',
            'title' => 'Chief Principal',
            'label' => 'D2 - Chief Principal',
            'default_position' => 'Chief Principal',
            'min_years' => 13,
            'min_rating' => 4.4,
            'salary_min' => 135000,
            'salary_max' => 185000,
            'description' => 'Executive education leader guiding major institutions or clusters.',
        ],
    ];

    public const PROMOTION_TYPES = [
        'merit' => 'Merit-Based',
        'seniority' => 'Seniority / Tenure',
        'qualification' => 'Academic Upgrade',
        'acting' => 'Acting Appointment',
        'regrading' => 'Job Regrading',
    ];

    public const TEACHING_LEVELS = [
        'primary' => 'Primary',
        'secondary' => 'Secondary',
        'high_school' => 'High School',
        'college' => 'College',
    ];

    /**
     * Check whether the promotions table exists in the database
     */
    public function tableExists(): bool
    {
        if ($this->tableExistsCache !== null) {
            return $this->tableExistsCache;
        }

        try {
            $stmt = $this->db->query("SHOW TABLES LIKE 'promotions'");
            $this->tableExistsCache = $stmt !== false && (bool)$stmt->fetchColumn();
        } catch (\Throwable) {
            $this->tableExistsCache = false;
        }

        return $this->tableExistsCache;
    }

    /**
     * Generate a unique sequential promotion code (e.g., PRM-2026-0001)
     */
    public function generatePromotionCode(): string
    {
        $year = date('Y');
        $prefix = "PRM-{$year}-";

        $stmt = $this->db->prepare("
            SELECT promotion_code
            FROM {$this->table}
            WHERE promotion_code LIKE :pattern
            ORDER BY promotion_code DESC
            LIMIT 1
        ");
        $stmt->execute(['pattern' => "{$prefix}%"]);
        $lastCode = $stmt->fetchColumn();

        if ($lastCode) {
            $sequence = (int)substr((string)$lastCode, -4) + 1;
        } else {
            $sequence = 1;
        }

        return sprintf('%s%04d', $prefix, $sequence);
    }

    /**
     * Resolve a grade key (e.g. 'C3') from a stored label or code
     */
    public static function resolveGradeCode(?string $gradeString): string
    {
        if ($gradeString === null || trim($gradeString) === '') {
            return 'C1';
        }

        $trimmed = trim($gradeString);
        if (isset(self::GRADE_LADDER[$trimmed])) {
            return $trimmed;
        }

        foreach (self::GRADE_LADDER as $code => $meta) {
            if (
                str_starts_with(strtoupper($trimmed), $code) ||
                stripos($trimmed, $meta['title']) !== false
            ) {
                return $code;
            }
        }

        return 'C1';
    }

    /**
     * Infer starting grade from active deployment position and years of service
     */
    public static function inferGradeFromProfile(?string $position, float $yearsOfService): string
    {
        $pos = strtolower(trim((string)$position));

        if ($pos !== '') {
            if (str_contains($pos, 'chief principal') || str_contains($pos, 'director')) {
                return 'D2';
            }
            if (str_contains($pos, 'deputy')) {
                return 'C5';
            }
            if (str_contains($pos, 'principal') || str_contains($pos, 'headteacher') || str_contains($pos, 'head teacher')) {
                return 'D1';
            }
            if (str_contains($pos, 'hod') || str_contains($pos, 'head of department') || str_contains($pos, 'department head')) {
                return 'C4';
            }
            if (str_contains($pos, 'senior')) {
                return 'C3';
            }
            if (str_contains($pos, 'teacher ii')) {
                return 'C2';
            }
        }

        if ($yearsOfService >= 10) {
            return 'C4';
        }
        if ($yearsOfService >= 6) {
            return 'C3';
        }
        if ($yearsOfService >= 3) {
            return 'C2';
        }

        return 'C1';
    }

    /**
     * Get the next grade code up the ladder (or null if already at top)
     */
    public static function getNextGradeCode(string $currentCode): ?string
    {
        $codes = array_keys(self::GRADE_LADDER);
        $idx = array_search($currentCode, $codes, true);
        if ($idx === false || $idx >= count($codes) - 1) {
            return null;
        }
        return $codes[$idx + 1];
    }

    /**
     * Compute index on grade ladder for comparison
     */
    public static function gradeRank(string $gradeString): int
    {
        $code = self::resolveGradeCode($gradeString);
        $codes = array_keys(self::GRADE_LADDER);
        $idx = array_search($code, $codes, true);
        return $idx === false ? 0 : (int)$idx;
    }

    /**
     * Heuristic score (0-10) for teacher academic qualification
     */
    public static function scoreQualification(?string $qualification): array
    {
        $q = strtolower(trim((string)$qualification));
        if ($q === '') {
            return ['points' => 2.0, 'label' => 'Not specified'];
        }
        if (str_contains($q, 'phd') || str_contains($q, 'doctor') || str_contains($q, 'ed.d')) {
            return ['points' => 10.0, 'label' => 'Doctorate'];
        }
        if (str_contains($q, 'master') || str_contains($q, 'm.ed') || str_contains($q, 'msc') || str_contains($q, 'm.a') || str_contains($q, 'mba')) {
            return ['points' => 9.0, 'label' => 'Master\'s Degree'];
        }
        if (str_contains($q, 'postgraduate') || str_contains($q, 'pgde')) {
            return ['points' => 8.0, 'label' => 'Postgraduate Diploma'];
        }
        if (str_contains($q, 'bachelor') || str_contains($q, 'b.ed') || str_contains($q, 'degree') || str_contains($q, 'bsc') || str_contains($q, 'b.a')) {
            return ['points' => 7.0, 'label' => 'Bachelor\'s Degree'];
        }
        if (str_contains($q, 'diploma') || str_contains($q, 'dip')) {
            return ['points' => 5.0, 'label' => 'Diploma'];
        }
        if (str_contains($q, 'certificate') || str_contains($q, 'p1') || str_contains($q, 'cert')) {
            return ['points' => 3.5, 'label' => 'Certificate'];
        }
        return ['points' => 4.0, 'label' => 'Other'];
    }

    /**
     * Calculate years of service from hire_date and experience_years
     */
    public static function computeYearsOfService(?string $hireDate, int $experienceYears = 0): float
    {
        $hireYears = 0.0;
        if (!empty($hireDate)) {
            try {
                $start = new \DateTimeImmutable($hireDate);
                $now = new \DateTimeImmutable('today');
                if ($start < $now) {
                    $diff = $start->diff($now);
                    $hireYears = round($diff->y + ($diff->m / 12), 1);
                }
            } catch (\Throwable) {
                $hireYears = 0.0;
            }
        }

        return round(max($hireYears, (float)$experienceYears), 1);
    }

    /**
     * Evaluate live promotion eligibility and readiness score (0-100) for a teacher
     */
    public function evaluateEligibility(int $teacherId): ?array
    {
        $stmt = $this->db->prepare("
            SELECT t.*,
                   d.id AS deployment_id,
                   d.school_id,
                   d.position AS current_position,
                   d.deployment_date,
                   d.deployment_type,
                   s.school_name,
                   s.county AS school_county
            FROM teachers t
            LEFT JOIN deployments d ON t.id = d.teacher_id AND d.deployment_status = 'active'
            LEFT JOIN schools s ON d.school_id = s.id
            WHERE t.id = :id
            ORDER BY d.deployment_date DESC
            LIMIT 1
        ");
        $stmt->execute(['id' => $teacherId]);
        $teacher = $stmt->fetch();

        if (!$teacher) {
            return null;
        }

        // Years of service
        $yearsOfService = self::computeYearsOfService($teacher['hire_date'] ?? null, (int)($teacher['experience_years'] ?? 0));

        // Latest approved promotion (if promotions table exists)
        $latestApproved = $this->getLatestApprovedByTeacher($teacherId);
        $hasActivePromotion = $this->hasActivePromotion($teacherId);

        // Current & suggested next grade
        $currentPosition = !empty($teacher['current_position'])
            ? $teacher['current_position']
            : 'Teacher';

        if ($latestApproved && !empty($latestApproved['proposed_grade'])) {
            $currentGradeCode = self::resolveGradeCode($latestApproved['proposed_grade']);
        } else {
            $currentGradeCode = self::inferGradeFromProfile($currentPosition, $yearsOfService);
        }

        $currentGradeMeta = self::GRADE_LADDER[$currentGradeCode];
        $nextGradeCode = self::getNextGradeCode($currentGradeCode);
        $nextGradeMeta = $nextGradeCode ? self::GRADE_LADDER[$nextGradeCode] : $currentGradeMeta;

        $currentSalary = $latestApproved && $latestApproved['proposed_salary'] !== null
            ? (float)$latestApproved['proposed_salary']
            : round(($currentGradeMeta['salary_min'] + $currentGradeMeta['salary_max']) / 2, -2);

        $suggestedSalary = $nextGradeCode
            ? round(($nextGradeMeta['salary_min'] + $nextGradeMeta['salary_max']) / 2, -2)
            : $currentSalary;

        // 1. Performance Evaluations (max 40 pts)
        $evalStats = ['eval_count' => 0, 'avg_rating' => null, 'latest_rating' => null];
        try {
            $evStmt = $this->db->prepare("
                SELECT COUNT(*) AS eval_count,
                       AVG(overall_rating) AS avg_rating,
                       (SELECT overall_rating FROM performance_evaluations
                        WHERE teacher_id = :tid1 ORDER BY evaluation_date DESC, id DESC LIMIT 1) AS latest_rating
                FROM performance_evaluations
                WHERE teacher_id = :tid2
            ");
            $evStmt->execute(['tid1' => $teacherId, 'tid2' => $teacherId]);
            $row = $evStmt->fetch();
            if ($row) {
                $evalStats = [
                    'eval_count' => (int)($row['eval_count'] ?? 0),
                    'avg_rating' => $row['avg_rating'] !== null ? round((float)$row['avg_rating'], 2) : null,
                    'latest_rating' => $row['latest_rating'] !== null ? round((float)$row['latest_rating'], 2) : null,
                ];
            }
        } catch (\Throwable) {
            // Optional table safety
        }

        $hasEvaluations = $evalStats['eval_count'] > 0 && $evalStats['avg_rating'] !== null;
        $perfPoints = $hasEvaluations ? round(min(40.0, ($evalStats['avg_rating'] / 5.0) * 40.0), 1) : 16.0;

        // 2. Service & Experience (max 30 pts; 12+ years achieves full score)
        $expPoints = round(min(30.0, ($yearsOfService / 12.0) * 30.0), 1);

        // 3. Attendance Rate (max 20 pts; uses last 180 days or overall)
        $attendanceRate = null;
        $attendanceDays = 0;
        try {
            $attStmt = $this->db->prepare("
                SELECT
                    COUNT(*) AS total_days,
                    SUM(CASE WHEN status IN ('present', 'late', 'authorized_absence') THEN 1
                             WHEN status = 'half_day' THEN 0.5
                             ELSE 0 END) AS attended_days
                FROM teacher_attendance
                WHERE teacher_id = :tid
                  AND attendance_date >= DATE_SUB(CURDATE(), INTERVAL 180 DAY)
            ");
            $attStmt->execute(['tid' => $teacherId]);
            $attRow = $attStmt->fetch();
            $attendanceDays = (int)($attRow['total_days'] ?? 0);

            if ($attendanceDays === 0) {
                $attFallback = $this->db->prepare("
                    SELECT
                        COUNT(*) AS total_days,
                        SUM(CASE WHEN status IN ('present', 'late', 'authorized_absence') THEN 1
                                 WHEN status = 'half_day' THEN 0.5
                                 ELSE 0 END) AS attended_days
                    FROM teacher_attendance
                    WHERE teacher_id = :tid
                ");
                $attFallback->execute(['tid' => $teacherId]);
                $attRow = $attFallback->fetch();
                $attendanceDays = (int)($attRow['total_days'] ?? 0);
            }

            if ($attendanceDays > 0) {
                $attendanceRate = round(min(100.0, ((float)$attRow['attended_days'] / $attendanceDays) * 100.0), 1);
            }
        } catch (\Throwable) {
            // teacher_attendance may not be installed
        }

        $attPoints = $attendanceRate !== null ? round(($attendanceRate / 100.0) * 20.0, 1) : 12.0;

        // 4. Academic Qualification (max 10 pts)
        $qualInfo = self::scoreQualification($teacher['qualification'] ?? null);
        $qualPoints = $qualInfo['points'];

        // Total Readiness Score
        $score = round(min(100.0, $perfPoints + $expPoints + $attPoints + $qualPoints), 1);

        if ($score >= 75) {
            $tier = 'ready';
            $tierLabel = 'Ready Now';
        } elseif ($score >= 55) {
            $tier = 'promising';
            $tierLabel = 'Promising';
        } else {
            $tier = 'developing';
            $tierLabel = 'Developing';
        }

        // Criteria checklist targeting the next grade
        $targetMinYears = $nextGradeMeta['min_years'];
        $targetMinRating = $nextGradeMeta['min_rating'];

        $criteria = [
            [
                'key' => 'active_status',
                'label' => 'Active employment status',
                'actual' => ucwords(str_replace('_', ' ', $teacher['employment_status'])),
                'required' => 'Active',
                'met' => $teacher['employment_status'] === 'active',
            ],
            [
                'key' => 'experience',
                'label' => 'Service tenure for ' . $nextGradeMeta['code'],
                'actual' => number_format($yearsOfService, 1) . ' yrs',
                'required' => $targetMinYears . '+ yrs',
                'met' => $yearsOfService >= $targetMinYears,
            ],
            [
                'key' => 'performance',
                'label' => 'Performance rating threshold',
                'actual' => $hasEvaluations ? number_format($evalStats['avg_rating'], 2) . ' / 5.0' : 'No review yet',
                'required' => number_format($targetMinRating, 1) . '+ / 5.0',
                'met' => $hasEvaluations && $evalStats['avg_rating'] >= $targetMinRating,
            ],
            [
                'key' => 'attendance',
                'label' => 'Attendance discipline',
                'actual' => $attendanceRate !== null ? number_format($attendanceRate, 1) . '%' : 'No log yet',
                'required' => '85%+ attendance',
                'met' => $attendanceRate !== null && $attendanceRate >= 85.0,
            ],
            [
                'key' => 'no_pending',
                'label' => 'No active promotion request',
                'actual' => $hasActivePromotion ? 'Open request exists' : 'Clear',
                'required' => 'Clear queue',
                'met' => !$hasActivePromotion,
            ],
        ];

        $metCount = count(array_filter($criteria, static fn(array $c): bool => $c['met']));

        return [
            'teacher' => $teacher,
            'teacher_id' => $teacherId,
            'teacher_name' => trim($teacher['first_name'] . ' ' . $teacher['last_name']),
            'teacher_number' => $teacher['teacher_number'],
            'employment_status' => $teacher['employment_status'],
            'teaching_level' => $teacher['teaching_level'],
            'qualification' => $teacher['qualification'] ?: 'Not specified',
            'qualification_tier' => $qualInfo['label'],
            'school_name' => $teacher['school_name'] ?: null,
            'school_county' => $teacher['school_county'] ?: null,
            'deployment_id' => $teacher['deployment_id'] ? (int)$teacher['deployment_id'] : null,
            'current_position' => $currentPosition,
            'current_grade_code' => $currentGradeCode,
            'current_grade_label' => $currentGradeMeta['label'],
            'next_grade_code' => $nextGradeCode,
            'next_grade_label' => $nextGradeCode ? $nextGradeMeta['label'] : null,
            'suggested_position' => $nextGradeCode ? $nextGradeMeta['default_position'] : $currentPosition,
            'current_salary_guide' => $currentSalary,
            'suggested_salary_guide' => $suggestedSalary,
            'salary_band_min' => $nextGradeMeta['salary_min'],
            'salary_band_max' => $nextGradeMeta['salary_max'],
            'years_of_service' => $yearsOfService,
            'eval_count' => $evalStats['eval_count'],
            'avg_rating' => $evalStats['avg_rating'],
            'latest_rating' => $evalStats['latest_rating'],
            'attendance_rate' => $attendanceRate,
            'attendance_days' => $attendanceDays,
            'score' => $score,
            'score_breakdown' => [
                'performance' => ['points' => $perfPoints, 'max' => 40, 'estimated' => !$hasEvaluations],
                'experience' => ['points' => $expPoints, 'max' => 30, 'estimated' => false],
                'attendance' => ['points' => $attPoints, 'max' => 20, 'estimated' => $attendanceRate === null],
                'qualification' => ['points' => $qualPoints, 'max' => 10, 'estimated' => false],
            ],
            'tier' => $tier,
            'tier_label' => $tierLabel,
            'criteria' => $criteria,
            'criteria_met' => $metCount,
            'criteria_total' => count($criteria),
            'has_active_promotion' => $hasActivePromotion,
            'is_at_top_grade' => $nextGradeCode === null,
        ];
    }

    /**
     * Rank active teachers by promotion readiness score
     */
    public function getEligibleCandidates(array $filters = [], int $limit = 100): array
    {
        $sql = "SELECT id FROM teachers WHERE employment_status = 'active'";
        $params = [];

        if (!empty($filters['teaching_level'])) {
            $sql .= " AND teaching_level = :level";
            $params['level'] = $filters['teaching_level'];
        }
        if (!empty($filters['search'])) {
            $term = '%' . trim($filters['search']) . '%';
            $sql .= " AND (first_name LIKE :s1 OR last_name LIKE :s2 OR teacher_number LIKE :s3)";
            $params['s1'] = $term;
            $params['s2'] = $term;
            $params['s3'] = $term;
        }

        $sql .= " ORDER BY experience_years DESC, hire_date ASC LIMIT :limit";

        $stmt = $this->db->prepare($sql);
        foreach ($params as $key => $value) {
            $stmt->bindValue(":{$key}", $value);
        }
        $stmt->bindValue(':limit', $limit, PDO::PARAM_INT);
        $stmt->execute();

        $candidates = [];
        foreach ($stmt->fetchAll(PDO::FETCH_COLUMN) as $tid) {
            $eval = $this->evaluateEligibility((int)$tid);
            if (!$eval || $eval['is_at_top_grade']) {
                continue;
            }
            if (!empty($filters['tier']) && $eval['tier'] !== $filters['tier']) {
                continue;
            }
            $candidates[] = $eval;
        }

        usort($candidates, static function (array $a, array $b): int {
            return $b['score'] <=> $a['score'];
        });

        return $candidates;
    }

    /**
     * Grade distribution across active teachers for dashboard visualization
     */
    public function getGradeDistribution(): array
    {
        $counts = [];
        foreach (array_keys(self::GRADE_LADDER) as $code) {
            $counts[$code] = 0;
        }

        $sql = "
            SELECT t.id, t.experience_years, t.hire_date, d.position
            FROM teachers t
            LEFT JOIN deployments d ON t.id = d.teacher_id AND d.deployment_status = 'active'
            WHERE t.employment_status = 'active'
        ";
        $teachers = $this->db->query($sql)->fetchAll();

        $latestGrades = [];
        if ($this->tableExists()) {
            $pSql = "
                SELECT p.teacher_id, p.proposed_grade
                FROM {$this->table} p
                INNER JOIN (
                    SELECT teacher_id, MAX(id) AS max_id
                    FROM {$this->table}
                    WHERE status = 'approved'
                    GROUP BY teacher_id
                ) latest ON p.id = latest.max_id
            ";
            foreach ($this->db->query($pSql)->fetchAll() as $row) {
                $latestGrades[(int)$row['teacher_id']] = self::resolveGradeCode($row['proposed_grade']);
            }
        }

        foreach ($teachers as $t) {
            $tid = (int)$t['id'];
            if (isset($latestGrades[$tid])) {
                $code = $latestGrades[$tid];
            } else {
                $years = self::computeYearsOfService($t['hire_date'] ?? null, (int)($t['experience_years'] ?? 0));
                $code = self::inferGradeFromProfile($t['position'] ?? null, $years);
            }
            if (isset($counts[$code])) {
                $counts[$code]++;
            }
        }

        return $counts;
    }

    /**
     * Search promotions with filters and pagination
     */
    public function search(array $filters = [], int $page = 1, int $perPage = 12): array
    {
        if (!$this->tableExists()) {
            return [];
        }

        $offset = max(0, ($page - 1) * $perPage);
        [$whereSql, $params] = $this->buildFilterClause($filters);

        $sql = "
            SELECT p.*,
                   CONCAT(t.first_name, ' ', t.last_name) AS teacher_name,
                   t.teacher_number,
                   t.teaching_level,
                   t.employment_status,
                   s.school_name,
                   s.county AS school_county,
                   nom.full_name AS nominated_by_name,
                   rev.full_name AS reviewer_name
            FROM {$this->table} p
            INNER JOIN teachers t ON p.teacher_id = t.id
            LEFT JOIN deployments d ON p.deployment_id = d.id
            LEFT JOIN schools s ON d.school_id = s.id
            LEFT JOIN users nom ON p.nominated_by = nom.id
            LEFT JOIN users rev ON p.reviewed_by = rev.id
            {$whereSql}
            ORDER BY
                CASE p.status
                    WHEN 'pending' THEN 1
                    WHEN 'under_review' THEN 2
                    WHEN 'approved' THEN 3
                    WHEN 'rejected' THEN 4
                    ELSE 5
                END,
                p.created_at DESC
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
     * Count promotions matching filters
     */
    public function countWithFilters(array $filters = []): int
    {
        if (!$this->tableExists()) {
            return 0;
        }

        [$whereSql, $params] = $this->buildFilterClause($filters);
        $sql = "
            SELECT COUNT(*)
            FROM {$this->table} p
            INNER JOIN teachers t ON p.teacher_id = t.id
            {$whereSql}
        ";

        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);
        return (int)$stmt->fetchColumn();
    }

    /**
     * Find single promotion with full teacher, school, and reviewer details
     */
    public function findByIdWithDetails(int $id): ?array
    {
        if (!$this->tableExists()) {
            return null;
        }

        $sql = "
            SELECT p.*,
                   t.first_name,
                   t.last_name,
                   t.email AS teacher_email,
                   t.phone AS teacher_phone,
                   t.teacher_number,
                   t.qualification AS teacher_qualification,
                   t.specialization AS teacher_specialization,
                   t.hire_date,
                   t.experience_years,
                   t.employment_status,
                   s.school_name,
                   s.school_code,
                   s.county AS school_county,
                   s.principal_name,
                   nom.full_name AS nominated_by_name,
                   rev.full_name AS reviewer_name
            FROM {$this->table} p
            INNER JOIN teachers t ON p.teacher_id = t.id
            LEFT JOIN deployments d ON p.deployment_id = d.id
            LEFT JOIN schools s ON d.school_id = s.id
            LEFT JOIN users nom ON p.nominated_by = nom.id
            LEFT JOIN users rev ON p.reviewed_by = rev.id
            WHERE p.id = :id
            LIMIT 1
        ";

        $stmt = $this->db->prepare($sql);
        $stmt->execute(['id' => $id]);
        $row = $stmt->fetch();
        return $row ?: null;
    }

    /**
     * Fetch promotions history for a specific teacher
     */
    public function findByTeacherId(int $teacherId, ?int $limit = null): array
    {
        if (!$this->tableExists()) {
            return [];
        }

        $sql = "
            SELECT p.*,
                   nom.full_name AS nominated_by_name,
                   rev.full_name AS reviewer_name
            FROM {$this->table} p
            LEFT JOIN users nom ON p.nominated_by = nom.id
            LEFT JOIN users rev ON p.reviewed_by = rev.id
            WHERE p.teacher_id = :teacher_id
            ORDER BY p.created_at DESC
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
     * Latest approved promotion for a teacher
     */
    public function getLatestApprovedByTeacher(int $teacherId): ?array
    {
        if (!$this->tableExists()) {
            return null;
        }

        $stmt = $this->db->prepare("
            SELECT *
            FROM {$this->table}
            WHERE teacher_id = :teacher_id
              AND status = 'approved'
            ORDER BY COALESCE(effective_date, review_date, DATE(created_at)) DESC, id DESC
            LIMIT 1
        ");
        $stmt->execute(['teacher_id' => $teacherId]);
        $row = $stmt->fetch();
        return $row ?: null;
    }

    /**
     * Check if a teacher currently has an open (pending / under_review) promotion
     */
    public function hasActivePromotion(int $teacherId, ?int $excludeId = null): bool
    {
        if (!$this->tableExists()) {
            return false;
        }

        $sql = "
            SELECT COUNT(*)
            FROM {$this->table}
            WHERE teacher_id = :teacher_id
              AND status IN ('pending', 'under_review')
        ";
        $params = ['teacher_id' => $teacherId];

        if ($excludeId !== null) {
            $sql .= " AND id != :exclude_id";
            $params['exclude_id'] = $excludeId;
        }

        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);
        return (int)$stmt->fetchColumn() > 0;
    }

    /**
     * Status breakdown counts
     */
    public function countByStatusBreakdown(): array
    {
        $defaults = [
            'pending' => 0,
            'under_review' => 0,
            'approved' => 0,
            'rejected' => 0,
            'withdrawn' => 0,
        ];

        if (!$this->tableExists()) {
            return $defaults;
        }

        try {
            $stmt = $this->db->query("SELECT status, COUNT(*) AS total FROM {$this->table} GROUP BY status");
            foreach ($stmt->fetchAll() as $row) {
                if (array_key_exists($row['status'], $defaults)) {
                    $defaults[$row['status']] = (int)$row['total'];
                }
            }
        } catch (\Throwable) {
            // Keep defaults
        }

        return $defaults;
    }

    /**
     * Count actionable promotions (pending + under_review) for sidebar badge
     */
    public function countPending(): int
    {
        if (!$this->tableExists()) {
            return 0;
        }

        try {
            return (int)$this->db->query("
                SELECT COUNT(*) FROM {$this->table} WHERE status IN ('pending', 'under_review')
            ")->fetchColumn();
        } catch (\Throwable) {
            return 0;
        }
    }

    /**
     * Executive KPI stats for the Promotions hub
     */
    public function getStats(): array
    {
        $breakdown = $this->countByStatusBreakdown();
        $approvedThisYear = 0;
        $avgRaisePct = 0.0;

        if ($this->tableExists()) {
            try {
                $stmt = $this->db->prepare("
                    SELECT
                        COUNT(CASE WHEN status = 'approved' AND YEAR(COALESCE(review_date, created_at)) = :yr THEN 1 END) AS approved_year,
                        AVG(CASE WHEN status = 'approved' AND current_salary > 0 AND proposed_salary > 0
                                 THEN ((proposed_salary - current_salary) / current_salary) * 100 END) AS avg_raise
                    FROM {$this->table}
                ");
                $stmt->execute(['yr' => (int)date('Y')]);
                $row = $stmt->fetch() ?: [];
                $approvedThisYear = (int)($row['approved_year'] ?? 0);
                $avgRaisePct = round((float)($row['avg_raise'] ?? 0), 1);
            } catch (\Throwable) {
                // Keep defaults
            }
        }

        return [
            'pending' => $breakdown['pending'],
            'under_review' => $breakdown['under_review'],
            'open_total' => $breakdown['pending'] + $breakdown['under_review'],
            'approved' => $breakdown['approved'],
            'approved_this_year' => $approvedThisYear,
            'rejected' => $breakdown['rejected'],
            'withdrawn' => $breakdown['withdrawn'],
            'total' => array_sum($breakdown),
            'avg_raise_pct' => $avgRaisePct,
        ];
    }

    /**
     * Validate promotion nomination/application payload
     */
    public function validate(array $data): array
    {
        $errors = [];

        if (empty($data['teacher_id'])) {
            $errors['teacher_id'] = 'Please select a teacher.';
        }

        if (empty($data['proposed_grade']) || !isset(self::GRADE_LADDER[$data['proposed_grade']])) {
            $errors['proposed_grade'] = 'Please select a valid proposed grade.';
        }

        if (empty($data['proposed_position'])) {
            $errors['proposed_position'] = 'Proposed position title is required.';
        }

        if (!isset(self::PROMOTION_TYPES[$data['promotion_type'] ?? ''])) {
            $errors['promotion_type'] = 'Please select a valid promotion type.';
        }

        if (!empty($data['proposed_teaching_level']) && !isset(self::TEACHING_LEVELS[$data['proposed_teaching_level']])) {
            $errors['proposed_teaching_level'] = 'Please select a valid teaching level.';
        }

        if (isset($data['current_salary']) && $data['current_salary'] !== null && (float)$data['current_salary'] < 0) {
            $errors['current_salary'] = 'Current salary cannot be negative.';
        }

        if (isset($data['proposed_salary']) && $data['proposed_salary'] !== null && (float)$data['proposed_salary'] < 0) {
            $errors['proposed_salary'] = 'Proposed salary cannot be negative.';
        }

        if (empty(trim((string)($data['justification'] ?? '')))) {
            $errors['justification'] = 'Please provide a clear justification for this promotion.';
        }

        if (!empty($data['effective_date']) && !$this->isValidDate((string)$data['effective_date'])) {
            $errors['effective_date'] = 'Please provide a valid effective date.';
        }

        if (!empty($data['teacher_id']) && $this->hasActivePromotion((int)$data['teacher_id'])) {
            $errors['teacher_id'] = 'This teacher already has a pending or under-review promotion record.';
        }

        return $errors;
    }

    /**
     * Transition promotion status; approval atomically updates teacher level & active posting position
     */
    public function transitionStatus(
        int $id,
        string $newStatus,
        int $reviewerId,
        string $comments = '',
        ?string $effectiveDate = null
    ): array {
        if (!$this->tableExists()) {
            return ['ok' => false, 'message' => 'Promotions table does not exist yet.'];
        }

        if (!in_array($newStatus, ['under_review', 'approved', 'rejected'], true)) {
            return ['ok' => false, 'message' => 'Invalid promotion decision.'];
        }

        try {
            $this->db->beginTransaction();

            $fetch = $this->db->prepare("SELECT * FROM {$this->table} WHERE id = :id FOR UPDATE");
            $fetch->execute(['id' => $id]);
            $promotion = $fetch->fetch();

            if (!$promotion) {
                $this->db->rollBack();
                return ['ok' => false, 'message' => 'Promotion record not found.'];
            }

            if (!in_array($promotion['status'], ['pending', 'under_review'], true)) {
                $this->db->rollBack();
                return ['ok' => false, 'message' => 'This promotion has already been finalized.'];
            }

            $reviewDate = date('Y-m-d');
            $finalEffectiveDate = $effectiveDate && $this->isValidDate($effectiveDate)
                ? $effectiveDate
                : (!empty($promotion['effective_date']) ? $promotion['effective_date'] : $reviewDate);

            $appliedAt = null;
            $updatedDeployment = false;
            $updatedLevel = false;

            if ($newStatus === 'approved') {
                $appliedAt = date('Y-m-d H:i:s');

                // Upgrade active deployment position if teacher is currently deployed
                $depStmt = $this->db->prepare("
                    SELECT id, notes
                    FROM deployments
                    WHERE teacher_id = :teacher_id AND deployment_status = 'active'
                    ORDER BY deployment_date DESC
                    LIMIT 1
                ");
                $depStmt->execute(['teacher_id' => $promotion['teacher_id']]);
                $activeDep = $depStmt->fetch();

                if ($activeDep) {
                    $auditLine = sprintf(
                        '[%s] Promoted to %s (%s) under order %s.',
                        $reviewDate,
                        $promotion['proposed_position'],
                        $promotion['proposed_grade'],
                        $promotion['promotion_code']
                    );
                    $existingNotes = trim((string)($activeDep['notes'] ?? ''));
                    $newNotes = $existingNotes !== '' ? $existingNotes . "\n" . $auditLine : $auditLine;

                    $upDep = $this->db->prepare("
                        UPDATE deployments
                        SET position = :position, notes = :notes
                        WHERE id = :id
                    ");
                    $upDep->execute([
                        'position' => $promotion['proposed_position'],
                        'notes' => $newNotes,
                        'id' => $activeDep['id'],
                    ]);
                    $updatedDeployment = true;
                }

                // Upgrade teacher's teaching level if a new level was approved
                if (
                    !empty($promotion['proposed_teaching_level']) &&
                    $promotion['proposed_teaching_level'] !== $promotion['current_teaching_level']
                ) {
                    $upTeacher = $this->db->prepare("
                        UPDATE teachers
                        SET teaching_level = :level
                        WHERE id = :id
                    ");
                    $upTeacher->execute([
                        'level' => $promotion['proposed_teaching_level'],
                        'id' => $promotion['teacher_id'],
                    ]);
                    $updatedLevel = true;
                }
            }

            $update = $this->db->prepare("
                UPDATE {$this->table}
                SET status = :status,
                    reviewed_by = :reviewed_by,
                    review_date = :review_date,
                    review_comments = :review_comments,
                    effective_date = :effective_date,
                    applied_at = COALESCE(:applied_at, applied_at)
                WHERE id = :id
            ");
            $update->execute([
                'status' => $newStatus,
                'reviewed_by' => $reviewerId,
                'review_date' => $reviewDate,
                'review_comments' => $comments !== '' ? $comments : $promotion['review_comments'],
                'effective_date' => $finalEffectiveDate,
                'applied_at' => $appliedAt,
                'id' => $id,
            ]);

            $this->db->commit();

            return [
                'ok' => true,
                'updated_deployment' => $updatedDeployment,
                'updated_level' => $updatedLevel,
                'promotion_code' => $promotion['promotion_code'],
            ];
        } catch (\Throwable $e) {
            if ($this->db->inTransaction()) {
                $this->db->rollBack();
            }
            error_log('Promotion transition error: ' . $e->getMessage());
            return ['ok' => false, 'message' => 'A database error occurred while updating this promotion.'];
        }
    }

    /**
     * Allow a teacher to withdraw their own pending promotion application
     */
    public function withdraw(int $promotionId, int $teacherId): bool
    {
        if (!$this->tableExists()) {
            return false;
        }

        $stmt = $this->db->prepare("
            UPDATE {$this->table}
            SET status = 'withdrawn'
            WHERE id = :id
              AND teacher_id = :teacher_id
              AND status = 'pending'
        ");
        $stmt->execute(['id' => $promotionId, 'teacher_id' => $teacherId]);
        return $stmt->rowCount() > 0;
    }

    /**
     * Fetch promotions within a date range for reports & CSV export
     */
    public function findForReport(string $dateFrom, string $dateTo, ?string $status = null): array
    {
        if (!$this->tableExists()) {
            return [];
        }

        $clauses = ['DATE(p.created_at) BETWEEN :date_from AND :date_to'];
        $params = [
            'date_from' => $dateFrom,
            'date_to' => $dateTo,
        ];

        if ($status !== null && $status !== '') {
            $clauses[] = 'p.status = :status';
            $params['status'] = $status;
        }

        $whereSql = implode(' AND ', $clauses);

        $sql = "
            SELECT p.promotion_code,
                   CONCAT(t.first_name, ' ', t.last_name) AS teacher_name,
                   t.teacher_number,
                   COALESCE(s.school_name, 'Unassigned') AS school_name,
                   p.current_grade,
                   p.proposed_grade,
                   p.current_position,
                   p.proposed_position,
                   p.promotion_type,
                   p.source,
                   p.eligibility_score,
                   p.current_salary,
                   p.proposed_salary,
                   p.status,
                   p.effective_date,
                   p.review_date,
                   COALESCE(rev.full_name, '') AS reviewer_name,
                   DATE(p.created_at) AS submitted_date
            FROM {$this->table} p
            INNER JOIN teachers t ON p.teacher_id = t.id
            LEFT JOIN deployments d ON p.deployment_id = d.id
            LEFT JOIN schools s ON d.school_id = s.id
            LEFT JOIN users rev ON p.reviewed_by = rev.id
            WHERE {$whereSql}
            ORDER BY p.created_at DESC
        ";

        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchAll();
    }

    /**
     * Build reusable WHERE clause and parameter bindings
     */
    private function buildFilterClause(array $filters): array
    {
        $clauses = ['1=1'];
        $params = [];

        if (!empty($filters['status'])) {
            $clauses[] = 'p.status = :status';
            $params['status'] = $filters['status'];
        }
        if (!empty($filters['promotion_type'])) {
            $clauses[] = 'p.promotion_type = :promotion_type';
            $params['promotion_type'] = $filters['promotion_type'];
        }
        if (!empty($filters['source'])) {
            $clauses[] = 'p.source = :source';
            $params['source'] = $filters['source'];
        }
        if (!empty($filters['teacher_id'])) {
            $clauses[] = 'p.teacher_id = :teacher_id';
            $params['teacher_id'] = (int)$filters['teacher_id'];
        }
        if (!empty($filters['search'])) {
            $term = '%' . trim((string)$filters['search']) . '%';
            $clauses[] = '(t.first_name LIKE :s1 OR t.last_name LIKE :s2 OR t.teacher_number LIKE :s3 OR p.promotion_code LIKE :s4 OR p.proposed_position LIKE :s5)';
            $params['s1'] = $term;
            $params['s2'] = $term;
            $params['s3'] = $term;
            $params['s4'] = $term;
            $params['s5'] = $term;
        }

        return ['WHERE ' . implode(' AND ', $clauses), $params];
    }

    private function isValidDate(string $date): bool
    {
        if (!preg_match('/^\d{4}-\d{2}-\d{2}$/', $date)) {
            return false;
        }
        $dt = \DateTime::createFromFormat('Y-m-d', $date);
        return $dt && $dt->format('Y-m-d') === $date;
    }
}
