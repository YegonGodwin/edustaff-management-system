<?php

namespace App\Controllers;

use App\Core\View;
use App\Core\Session;
use App\Models\Promotion;
use App\Models\Teacher;
use App\Models\Deployment;

/**
 * Promotion Controller
 * Admin console for career progression, eligibility discovery,
 * nominations, multi-stage review, and automatic posting upgrades.
 */
class PromotionController
{
    private Promotion $promotionModel;
    private Teacher $teacherModel;
    private Deployment $deploymentModel;

    public function __construct()
    {
        $this->promotionModel = new Promotion();
        $this->teacherModel = new Teacher();
        $this->deploymentModel = new Deployment();
    }

    /**
     * Promotions Hub / Index
     */
    public function index(): void
    {
        self::requireStaff();

        $tableReady = $this->promotionModel->tableExists();
        $page = max(1, (int)($_GET['page'] ?? 1));
        $perPage = 12;

        $status = trim($_GET['status'] ?? '');
        $validStatuses = ['', 'pending', 'under_review', 'approved', 'rejected', 'withdrawn'];
        if (!in_array($status, $validStatuses, true)) {
            $status = '';
        }

        $type = trim($_GET['type'] ?? '');
        if ($type !== '' && !isset(Promotion::PROMOTION_TYPES[$type])) {
            $type = '';
        }

        $source = trim($_GET['source'] ?? '');
        if (!in_array($source, ['', 'admin_nomination', 'teacher_application'], true)) {
            $source = '';
        }

        $search = trim($_GET['search'] ?? '');

        $filters = [
            'status' => $status,
            'promotion_type' => $type,
            'source' => $source,
            'search' => $search,
        ];

        $promotions = $tableReady ? $this->promotionModel->search($filters, $page, $perPage) : [];
        $totalPromotions = $tableReady ? $this->promotionModel->countWithFilters($filters) : 0;
        $totalPages = max(1, (int)ceil($totalPromotions / $perPage));

        $promotionStats = $this->promotionModel->getStats();
        $gradeDistribution = $this->promotionModel->getGradeDistribution();

        // Count how many active teachers currently hit "Ready Now" (>= 75 score)
        $candidates = $this->promotionModel->getEligibleCandidates([], 200);
        $readyCandidatesCount = count(array_filter($candidates, static fn(array $c): bool => $c['tier'] === 'ready' && !$c['has_active_promotion']));
        $topCandidates = array_slice(
            array_values(array_filter($candidates, static fn(array $c): bool => !$c['has_active_promotion'])),
            0,
            4
        );

        $pendingDeployments = $this->deploymentModel->countByStatus('pending');
        $pendingTransfers = $this->deploymentModel->countRelatedPending('transfer_requests');
        $pendingLeaves = $this->deploymentModel->countRelatedPending('leave_records');

        $gradeChart = [
            'labels' => array_keys(Promotion::GRADE_LADDER),
            'fullLabels' => array_column(Promotion::GRADE_LADDER, 'label'),
            'values' => array_values($gradeDistribution),
        ];

        View::renderWithLayout('promotions/index', [
            'title' => 'Promotions - Teacher Management System',
            'pageTitle' => 'Promotions',
            'activeNav' => 'promotions',
            'useCharts' => true,
            'tableReady' => $tableReady,
            'promotions' => $promotions,
            'totalPromotions' => $totalPromotions,
            'currentPage' => $page,
            'totalPages' => $totalPages,
            'filters' => $filters,
            'promotionStats' => $promotionStats,
            'readyCandidatesCount' => $readyCandidatesCount,
            'topCandidates' => $topCandidates,
            'gradeChart' => $gradeChart,
            'promotionTypes' => Promotion::PROMOTION_TYPES,
            'stats' => [
                'pending_deployments' => $pendingDeployments,
                'pending_transfers' => $pendingTransfers,
                'pending_leaves' => $pendingLeaves,
                'pending_promotions' => $promotionStats['open_total'],
            ],
        ]);
    }

    /**
     * Eligible Candidates Discovery Radar
     */
    public function eligible(): void
    {
        self::requireStaff();

        $tier = trim($_GET['tier'] ?? '');
        if (!in_array($tier, ['', 'ready', 'promising', 'developing'], true)) {
            $tier = '';
        }

        $level = trim($_GET['level'] ?? '');
        if ($level !== '' && !isset(Promotion::TEACHING_LEVELS[$level])) {
            $level = '';
        }

        $search = trim($_GET['search'] ?? '');

        $allCandidates = $this->promotionModel->getEligibleCandidates([
            'teaching_level' => $level,
            'search' => $search,
        ], 250);

        $tierCounts = [
            'all' => count($allCandidates),
            'ready' => 0,
            'promising' => 0,
            'developing' => 0,
        ];
        foreach ($allCandidates as $cand) {
            $tierCounts[$cand['tier']]++;
        }

        $candidates = $tier !== ''
            ? array_values(array_filter($allCandidates, static fn(array $c): bool => $c['tier'] === $tier))
            : $allCandidates;

        View::renderWithLayout('promotions/eligible', [
            'title' => 'Eligible Candidates - Promotions',
            'pageTitle' => 'Eligible Candidates',
            'activeNav' => 'promotions',
            'tableReady' => $this->promotionModel->tableExists(),
            'candidates' => $candidates,
            'tierCounts' => $tierCounts,
            'filters' => [
                'tier' => $tier,
                'level' => $level,
                'search' => $search,
            ],
            'stats' => $this->sidebarStats(),
        ]);
    }

    /**
     * Live eligibility JSON endpoint for nomination form
     */
    public function eligibilityJson(string $teacherId): void
    {
        self::requireStaff();

        header('Content-Type: application/json; charset=utf-8');
        $evaluation = $this->promotionModel->evaluateEligibility((int)$teacherId);

        if (!$evaluation) {
            http_response_code(404);
            echo json_encode(['error' => 'Teacher not found']);
            return;
        }

        // Remove raw nested teacher record to keep payload focused
        unset($evaluation['teacher']);
        echo json_encode($evaluation);
    }

    /**
     * Show nomination / create promotion form
     */
    public function create(): void
    {
        self::requireStaff();

        $tableReady = $this->promotionModel->tableExists();
        $teachers = $this->teacherModel->findAll(1000);
        $preSelectedId = (int)($_GET['teacher_id'] ?? 0);
        $oldInput = Session::get('old_input', []);
        $errors = Session::get('errors', []);
        Session::remove('old_input');
        Session::remove('errors');

        if ($preSelectedId <= 0 && !empty($oldInput['teacher_id'])) {
            $preSelectedId = (int)$oldInput['teacher_id'];
        }

        $eligibility = $preSelectedId > 0 ? $this->promotionModel->evaluateEligibility($preSelectedId) : null;

        View::renderWithLayout('promotions/create', [
            'title' => 'Nominate Teacher for Promotion - EduStaff',
            'pageTitle' => 'New Promotion',
            'activeNav' => 'promotions',
            'tableReady' => $tableReady,
            'teachers' => $teachers,
            'preSelectedId' => $preSelectedId,
            'eligibility' => $eligibility,
            'gradeLadder' => Promotion::GRADE_LADDER,
            'promotionTypes' => Promotion::PROMOTION_TYPES,
            'teachingLevels' => Promotion::TEACHING_LEVELS,
            'oldInput' => $oldInput,
            'errors' => $errors,
            'stats' => $this->sidebarStats(),
        ]);
    }

    /**
     * Store a new admin-initiated promotion nomination
     */
    public function store(): void
    {
        self::requireStaff();

        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header('Location: /teacher-management-system/public/promotions/create');
            exit;
        }

        if (!$this->promotionModel->tableExists()) {
            Session::flash('error', 'Please run database/create_promotions_table.sql first to enable promotions.');
            header('Location: /teacher-management-system/public/promotions');
            exit;
        }

        $teacherId = (int)($_POST['teacher_id'] ?? 0);
        $eligibility = $teacherId > 0 ? $this->promotionModel->evaluateEligibility($teacherId) : null;

        $proposedGradeCode = trim($_POST['proposed_grade'] ?? '');
        $proposedPosition = trim($_POST['proposed_position'] ?? '');
        $proposedLevel = trim($_POST['proposed_teaching_level'] ?? '');
        $promotionType = trim($_POST['promotion_type'] ?? 'merit');
        $effectiveDate = trim($_POST['effective_date'] ?? '');
        $initialStatus = ($_POST['initial_status'] ?? 'pending') === 'under_review' ? 'under_review' : 'pending';
        $justification = trim($_POST['justification'] ?? '');
        $supportingNotes = trim($_POST['supporting_notes'] ?? '');

        $currentSalaryRaw = trim($_POST['current_salary'] ?? '');
        $proposedSalaryRaw = trim($_POST['proposed_salary'] ?? '');
        $currentSalary = $currentSalaryRaw !== '' ? round((float)$currentSalaryRaw, 2) : null;
        $proposedSalary = $proposedSalaryRaw !== '' ? round((float)$proposedSalaryRaw, 2) : null;

        $validationInput = [
            'teacher_id' => $teacherId,
            'proposed_grade' => $proposedGradeCode,
            'proposed_position' => $proposedPosition,
            'promotion_type' => $promotionType,
            'proposed_teaching_level' => $proposedLevel,
            'current_salary' => $currentSalary,
            'proposed_salary' => $proposedSalary,
            'effective_date' => $effectiveDate,
            'justification' => $justification,
        ];

        $errors = $this->promotionModel->validate($validationInput);

        if ($teacherId > 0 && !$eligibility) {
            $errors['teacher_id'] = 'Selected teacher was not found.';
        }

        if (!empty($errors)) {
            Session::set('errors', $errors);
            Session::set('old_input', $_POST);
            header('Location: /teacher-management-system/public/promotions/create' . ($teacherId > 0 ? '?teacher_id=' . $teacherId : ''));
            exit;
        }

        $proposedGradeLabel = Promotion::GRADE_LADDER[$proposedGradeCode]['label'];
        $currentLevel = $eligibility['teaching_level'] ?? null;
        $finalProposedLevel = $proposedLevel !== '' ? $proposedLevel : $currentLevel;

        $record = [
            'promotion_code' => $this->promotionModel->generatePromotionCode(),
            'teacher_id' => $teacherId,
            'deployment_id' => $eligibility['deployment_id'],
            'current_grade' => $eligibility['current_grade_label'],
            'proposed_grade' => $proposedGradeLabel,
            'current_position' => $eligibility['current_position'],
            'proposed_position' => $proposedPosition,
            'current_teaching_level' => $currentLevel,
            'proposed_teaching_level' => $finalProposedLevel,
            'current_salary' => $currentSalary,
            'proposed_salary' => $proposedSalary,
            'promotion_type' => $promotionType,
            'source' => 'admin_nomination',
            'eligibility_score' => $eligibility['score'],
            'avg_performance_rating' => $eligibility['avg_rating'],
            'attendance_rate' => $eligibility['attendance_rate'],
            'years_of_service' => $eligibility['years_of_service'],
            'qualification_snapshot' => $eligibility['qualification'],
            'justification' => $justification,
            'supporting_notes' => $supportingNotes !== '' ? $supportingNotes : null,
            'effective_date' => $effectiveDate !== '' ? $effectiveDate : null,
            'status' => $initialStatus,
            'nominated_by' => (int)Session::get('user_id'),
        ];

        $id = $this->promotionModel->create($record);

        if ($id) {
            Session::flash('success', "Promotion nomination {$record['promotion_code']} created for {$eligibility['teacher_name']}.");
            header('Location: /teacher-management-system/public/promotions/' . $id);
        } else {
            Session::flash('error', 'Failed to save promotion nomination. Please try again.');
            header('Location: /teacher-management-system/public/promotions/create');
        }
        exit;
    }

    /**
     * Show promotion detail, workflow timeline, and decision workbench
     */
    public function show(string $id): void
    {
        self::requireStaff();

        $promotion = $this->promotionModel->findByIdWithDetails((int)$id);

        if (!$promotion) {
            Session::flash('error', 'Promotion record not found.');
            header('Location: /teacher-management-system/public/promotions');
            exit;
        }

        $eligibility = $this->promotionModel->evaluateEligibility((int)$promotion['teacher_id']);
        $history = $this->promotionModel->findByTeacherId((int)$promotion['teacher_id']);

        View::renderWithLayout('promotions/show', [
            'title' => $promotion['promotion_code'] . ' - Promotion Review',
            'pageTitle' => 'Promotion ' . $promotion['promotion_code'],
            'activeNav' => 'promotions',
            'promotion' => $promotion,
            'eligibility' => $eligibility,
            'history' => $history,
            'gradeLadder' => Promotion::GRADE_LADDER,
            'promotionTypes' => Promotion::PROMOTION_TYPES,
            'stats' => $this->sidebarStats(),
        ]);
    }

    /**
     * Review / approve / reject a promotion
     */
    public function decide(string $id): void
    {
        self::requireStaff();

        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header('Location: /teacher-management-system/public/promotions/' . (int)$id);
            exit;
        }

        $promotionId = (int)$id;
        $decision = trim($_POST['decision'] ?? '');
        $comments = trim($_POST['review_comments'] ?? '');
        $effectiveDate = trim($_POST['effective_date'] ?? '') ?: null;

        if (!in_array($decision, ['under_review', 'approved', 'rejected'], true)) {
            Session::flash('error', 'Invalid promotion decision.');
            header('Location: /teacher-management-system/public/promotions/' . $promotionId);
            exit;
        }

        $result = $this->promotionModel->transitionStatus(
            $promotionId,
            $decision,
            (int)Session::get('user_id'),
            $comments,
            $effectiveDate
        );

        if (!$result['ok']) {
            Session::flash('error', $result['message'] ?? 'Unable to update promotion status.');
        } elseif ($decision === 'approved') {
            $extras = [];
            if (!empty($result['updated_deployment'])) {
                $extras[] = 'active posting position updated';
            }
            if (!empty($result['updated_level'])) {
                $extras[] = 'teaching level upgraded';
            }
            $suffix = !empty($extras) ? ' (' . implode(' & ', $extras) . ')' : '';
            Session::flash('success', "Promotion {$result['promotion_code']} approved{$suffix}.");
        } elseif ($decision === 'under_review') {
            Session::flash('info', "Promotion {$result['promotion_code']} moved to Under Review.");
        } else {
            Session::flash('warning', "Promotion {$result['promotion_code']} has been rejected.");
        }

        header('Location: /teacher-management-system/public/promotions/' . $promotionId);
        exit;
    }

    /**
     * Delete a promotion record
     */
    public function delete(string $id): void
    {
        self::requireStaff();

        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header('Location: /teacher-management-system/public/promotions');
            exit;
        }

        $promotionId = (int)$id;
        if ($this->promotionModel->tableExists() && $this->promotionModel->delete($promotionId)) {
            Session::flash('success', 'Promotion record deleted.');
        } else {
            Session::flash('error', 'Unable to delete promotion record.');
        }

        header('Location: /teacher-management-system/public/promotions');
        exit;
    }

    /**
     * Shared sidebar badge counts
     */
    private function sidebarStats(): array
    {
        return [
            'pending_deployments' => $this->deploymentModel->countByStatus('pending'),
            'pending_transfers' => $this->deploymentModel->countRelatedPending('transfer_requests'),
            'pending_leaves' => $this->deploymentModel->countRelatedPending('leave_records'),
            'pending_promotions' => $this->promotionModel->countPending(),
        ];
    }

    /**
     * Require non-teacher (admin/manager) role
     */
    private static function requireStaff(): void
    {
        AuthController::requireAuth();

        if (Session::get('role') === 'teacher') {
            Session::flash('error', 'Promotion reviews are handled by administrative staff.');
            header('Location: /teacher-management-system/public/teacher/promotions');
            exit;
        }
    }
}
