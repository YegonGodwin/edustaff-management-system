<?php

namespace App\Controllers;

use App\Core\View;
use App\Core\Session;
use App\Models\Teacher;
use App\Models\School;
use App\Models\TeacherPortal;
use App\Models\Attendance;
use App\Models\Promotion;

/**
 * Teacher Self-Service Portal Controller
 *
 * Accessible to:
 *  - Authenticated teachers (scoped strictly to their linked teacher record)
 *  - Admins & managers (preview mode with teacher selector via ?teacher_id=)
 */
class TeacherPortalController
{
    private TeacherPortal $portal;
    private Teacher $teacherModel;
    private School $schoolModel;
    private Attendance $attendanceModel;

    public function __construct()
    {
        $this->portal = new TeacherPortal();
        $this->teacherModel = new Teacher();
        $this->schoolModel = new School();
        $this->attendanceModel = new Attendance();
    }

    /**
     * Teacher Dashboard Overview
     */
    public function dashboard(): void
    {
        $ctx = $this->resolveContext();
        $teacher = $ctx['teacher'];

        $currentDeployment = null;
        $deployments = [];
        $leaveSummary = [
            'entitlement' => TeacherPortal::ANNUAL_LEAVE_ENTITLEMENT,
            'annual_used' => 0,
            'annual_pending' => 0,
            'annual_remaining' => TeacherPortal::ANNUAL_LEAVE_ENTITLEMENT,
            'sick_used' => 0,
            'pending_count' => 0,
            'approved_count' => 0,
            'used_pct' => 0,
        ];
        $recentLeaves = [];
        $recentTransfers = [];
        $pendingTransfers = 0;
        $evaluations = [];
        $latestEval = null;
        $previousEval = null;
        $attendanceStats = [
            'total_days' => 0,
            'present_days' => 0,
            'absent_days' => 0,
            'late_days' => 0,
            'half_days' => 0,
            'leave_days' => 0,
            'sick_days' => 0,
            'authorized_days' => 0,
        ];
        $attendanceRate = 0.0;
        $recentAttendance = [];

        if ($teacher) {
            $tid = (int)$teacher['id'];
            $currentDeployment = $this->portal->getCurrentDeployment($tid);
            $deployments = $this->portal->getDeploymentHistory($tid);
            $leaveSummary = $this->portal->getLeaveSummary($tid);
            $recentLeaves = $this->portal->getLeaveRecords($tid, 5);
            $recentTransfers = $this->portal->getTransferRequests($tid, 5);
            $pendingTransfers = $this->portal->countPendingTransfers($tid);
            $evaluations = $this->portal->getEvaluations($tid, 4);
            $latestEval = $evaluations[0] ?? null;
            $previousEval = $evaluations[1] ?? null;
            [$attendanceStats, $attendanceRate, $recentAttendance] = $this->attendanceSnapshot($tid, (int)date('Y'), (int)date('n'), 5);
        }

        $schools = $this->schoolModel->findAllActive();
        $hour = (int)date('G');
        $greeting = $hour < 12 ? 'Good morning' : ($hour < 17 ? 'Good afternoon' : 'Good evening');

        $radarData = [
            'labels' => ['Academic', 'Professionalism', 'Engagement', 'Innovation'],
            'values' => $latestEval ? [
                (float)$latestEval['academic_performance'],
                (float)$latestEval['professionalism'],
                (float)$latestEval['student_engagement'],
                (float)$latestEval['innovation'],
            ] : [0, 0, 0, 0],
            'hasData' => $latestEval !== null,
        ];

        $this->renderPortal('teacher/dashboard', array_merge($ctx, [
            'title' => 'My Dashboard - Teacher Portal',
            'pageTitle' => 'My Dashboard',
            'activeNav' => 't_dashboard',
            'useCharts' => true,
            'greeting' => $greeting,
            'currentDeployment' => $currentDeployment,
            'deployments' => $deployments,
            'leaveSummary' => $leaveSummary,
            'recentLeaves' => $recentLeaves,
            'recentTransfers' => $recentTransfers,
            'pendingTransfers' => $pendingTransfers,
            'openRequestsCount' => $leaveSummary['pending_count'] + $pendingTransfers,
            'evaluations' => $evaluations,
            'latestEval' => $latestEval,
            'previousEval' => $previousEval,
            'radarData' => $radarData,
            'attendanceStats' => $attendanceStats,
            'attendanceRate' => $attendanceRate,
            'recentAttendance' => $recentAttendance,
            'schools' => $schools,
            'tenure' => $currentDeployment ? TeacherPortal::formatTenure($currentDeployment['deployment_date']) : null,
            'serviceDuration' => $teacher ? TeacherPortal::formatTenure($teacher['hire_date']) : null,
        ]));
    }

    /**
     * Leave Requests Page
     */
    public function leave(): void
    {
        $ctx = $this->resolveContext();
        $teacher = $ctx['teacher'];

        $leaveRecords = $teacher ? $this->portal->getLeaveRecords((int)$teacher['id']) : [];
        $leaveSummary = $teacher ? $this->portal->getLeaveSummary((int)$teacher['id']) : [
            'entitlement' => TeacherPortal::ANNUAL_LEAVE_ENTITLEMENT,
            'annual_used' => 0,
            'annual_pending' => 0,
            'annual_remaining' => TeacherPortal::ANNUAL_LEAVE_ENTITLEMENT,
            'sick_used' => 0,
            'pending_count' => 0,
            'approved_count' => 0,
            'used_pct' => 0,
        ];

        $this->renderPortal('teacher/leave', array_merge($ctx, [
            'title' => 'Leave Requests - Teacher Portal',
            'pageTitle' => 'Leave Requests',
            'activeNav' => 't_leave',
            'leaveRecords' => $leaveRecords,
            'leaveSummary' => $leaveSummary,
        ]));
    }

    /**
     * Submit a new leave request
     */
    public function storeLeave(): void
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header('Location: /teacher-management-system/public/teacher/leave');
            exit;
        }

        $ctx = $this->resolveContext();
        $teacher = $ctx['teacher'];
        $redirectTo = $this->safeReturnUrl($_POST['return_to'] ?? '', '/teacher-management-system/public/teacher/leave');

        if (!$teacher) {
            Session::flash('error', 'No teacher profile is linked to submit a leave request.');
            header('Location: ' . $redirectTo);
            exit;
        }

        $validTypes = ['annual', 'sick', 'maternity', 'paternity', 'study', 'unpaid', 'other'];
        $leaveType = trim($_POST['leave_type'] ?? '');
        $startDate = trim($_POST['start_date'] ?? '');
        $endDate = trim($_POST['end_date'] ?? '');
        $reason = trim($_POST['reason'] ?? '');

        $errors = [];
        if (!in_array($leaveType, $validTypes, true)) {
            $errors[] = 'Please select a valid leave type.';
        }
        if (!$this->isValidDate($startDate) || !$this->isValidDate($endDate)) {
            $errors[] = 'Please provide valid start and end dates.';
        } elseif ($endDate < $startDate) {
            $errors[] = 'End date cannot be earlier than start date.';
        }

        if ($reason === '') {
            $errors[] = 'Please provide a brief reason for your leave request.';
        }

        $daysCount = 0;
        if (empty($errors)) {
            $start = new \DateTimeImmutable($startDate);
            $end = new \DateTimeImmutable($endDate);
            $daysCount = (int)$start->diff($end)->days + 1;

            if ($this->portal->hasOverlappingLeave((int)$teacher['id'], $startDate, $endDate)) {
                $errors[] = 'These dates overlap with an existing pending or approved leave request.';
            }

            if ($leaveType === 'annual') {
                $summary = $this->portal->getLeaveSummary((int)$teacher['id']);
                if ($daysCount > $summary['annual_remaining']) {
                    $errors[] = "Requested {$daysCount} day(s) exceeds your remaining annual leave balance ({$summary['annual_remaining']} days).";
                }
            }
        }

        if (!empty($errors)) {
            Session::flash('error', implode(' ', $errors));
            header('Location: ' . $redirectTo);
            exit;
        }

        $id = $this->portal->createLeaveRequest([
            'teacher_id' => (int)$teacher['id'],
            'leave_type' => $leaveType,
            'start_date' => $startDate,
            'end_date' => $endDate,
            'days_count' => $daysCount,
            'reason' => $reason,
        ]);

        if ($id) {
            Session::flash('success', "Leave request submitted ({$daysCount} day" . ($daysCount > 1 ? 's' : '') . "). Awaiting administrator review.");
        } else {
            Session::flash('error', 'Failed to submit leave request. Please try again.');
        }

        header('Location: ' . $redirectTo);
        exit;
    }

    /**
     * Cancel a pending leave request
     */
    public function cancelLeave(string $id): void
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header('Location: /teacher-management-system/public/teacher/leave');
            exit;
        }

        $ctx = $this->resolveContext();
        $teacher = $ctx['teacher'];

        if ($teacher && $this->portal->cancelLeaveRequest((int)$id, (int)$teacher['id'])) {
            Session::flash('success', 'Leave request cancelled.');
        } else {
            Session::flash('error', 'Unable to cancel this leave request.');
        }

        header('Location: /teacher-management-system/public/teacher/leave');
        exit;
    }

    /**
     * Transfer Requests Page
     */
    public function transfers(): void
    {
        $ctx = $this->resolveContext();
        $teacher = $ctx['teacher'];

        $currentDeployment = $teacher ? $this->portal->getCurrentDeployment((int)$teacher['id']) : null;
        $transfers = $teacher ? $this->portal->getTransferRequests((int)$teacher['id']) : [];
        $schools = $this->schoolModel->findAllActive();

        $this->renderPortal('teacher/transfers', array_merge($ctx, [
            'title' => 'Transfer Requests - Teacher Portal',
            'pageTitle' => 'Transfer Requests',
            'activeNav' => 't_transfers',
            'currentDeployment' => $currentDeployment,
            'transfers' => $transfers,
            'schools' => $schools,
        ]));
    }

    /**
     * Submit a new transfer request
     */
    public function storeTransfer(): void
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header('Location: /teacher-management-system/public/teacher/transfers');
            exit;
        }

        $ctx = $this->resolveContext();
        $teacher = $ctx['teacher'];
        $redirectTo = $this->safeReturnUrl($_POST['return_to'] ?? '', '/teacher-management-system/public/teacher/transfers');

        if (!$teacher) {
            Session::flash('error', 'No teacher profile is linked to submit a transfer request.');
            header('Location: ' . $redirectTo);
            exit;
        }

        $currentDeployment = $this->portal->getCurrentDeployment((int)$teacher['id']);
        if (!$currentDeployment) {
            Session::flash('error', 'You must have an active school deployment before requesting a transfer.');
            header('Location: ' . $redirectTo);
            exit;
        }

        $requestedSchoolId = (int)($_POST['requested_school_id'] ?? 0);
        $priority = trim($_POST['priority'] ?? 'medium');
        $reason = trim($_POST['reason'] ?? '');
        $validPriorities = ['low', 'medium', 'high', 'urgent'];

        $errors = [];
        if ($requestedSchoolId <= 0 || !$this->schoolModel->findById($requestedSchoolId)) {
            $errors[] = 'Please select a valid destination school.';
        } elseif ($requestedSchoolId === (int)$currentDeployment['school_id']) {
            $errors[] = 'Destination school must be different from your current school.';
        }

        if (!in_array($priority, $validPriorities, true)) {
            $priority = 'medium';
        }

        if ($reason === '') {
            $errors[] = 'Please explain your reason for requesting this transfer.';
        }

        if (!empty($errors)) {
            Session::flash('error', implode(' ', $errors));
            header('Location: ' . $redirectTo);
            exit;
        }

        $id = $this->portal->createTransferRequest([
            'teacher_id' => (int)$teacher['id'],
            'current_school_id' => (int)$currentDeployment['school_id'],
            'requested_school_id' => $requestedSchoolId,
            'priority' => $priority,
            'reason' => $reason,
        ]);

        if ($id) {
            Session::flash('success', 'Transfer request submitted and queued for review.');
        } else {
            Session::flash('error', 'Failed to submit transfer request. Please try again.');
        }

        header('Location: ' . $redirectTo);
        exit;
    }

    /**
     * Withdraw a pending transfer request
     */
    public function withdrawTransfer(string $id): void
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header('Location: /teacher-management-system/public/teacher/transfers');
            exit;
        }

        $ctx = $this->resolveContext();
        $teacher = $ctx['teacher'];

        if ($teacher && $this->portal->withdrawTransferRequest((int)$id, (int)$teacher['id'])) {
            Session::flash('success', 'Transfer request withdrawn.');
        } else {
            Session::flash('error', 'Unable to withdraw this transfer request.');
        }

        header('Location: /teacher-management-system/public/teacher/transfers');
        exit;
    }

    /**
     * My Attendance Records Page
     */
    public function attendance(): void
    {
        $ctx = $this->resolveContext();
        $teacher = $ctx['teacher'];

        $month = (int)($_GET['month'] ?? date('n'));
        $year = (int)($_GET['year'] ?? date('Y'));

        if ($month < 1 || $month > 12) {
            $month = (int)date('n');
        }
        if ($year < 2000 || $year > 2100) {
            $year = (int)date('Y');
        }

        $defaults = [
            'total_days' => 0,
            'present_days' => 0,
            'absent_days' => 0,
            'late_days' => 0,
            'half_days' => 0,
            'leave_days' => 0,
            'sick_days' => 0,
            'authorized_days' => 0,
        ];
        $stats = $defaults;
        $rate = 0.0;
        $records = [];
        $calendar = [];

        if ($teacher) {
            [$stats, $rate, $records] = $this->attendanceSnapshot((int)$teacher['id'], $year, $month, 31);
            $calendar = $this->attendanceModel->getMonthlyCalendar((int)$teacher['id'], $year, $month);
        }

        $prevMonth = $month === 1 ? 12 : $month - 1;
        $prevYear = $month === 1 ? $year - 1 : $year;
        $nextMonth = $month === 12 ? 1 : $month + 1;
        $nextYear = $month === 12 ? $year + 1 : $year;

        $isCurrentMonth = ((int)date('n') === $month && (int)date('Y') === $year);

        $this->renderPortal('teacher/attendance', array_merge($ctx, [
            'title' => 'My Attendance - Teacher Portal',
            'pageTitle' => 'My Attendance',
            'activeNav' => 't_attendance',
            'month' => $month,
            'year' => $year,
            'monthLabel' => date('F Y', mktime(0, 0, 0, $month, 1, $year)),
            'prevMonth' => $prevMonth,
            'prevYear' => $prevYear,
            'nextMonth' => $nextMonth,
            'nextYear' => $nextYear,
            'isCurrentMonth' => $isCurrentMonth,
            'attendanceStats' => $stats,
            'attendanceRate' => $rate,
            'attendanceRecords' => $records,
            'calendar' => $calendar,
        ]));
    }

    /**
     * Current Deployment & Career Posting History (Print-friendly)
     */
    public function deployment(): void
    {
        $ctx = $this->resolveContext();
        $teacher = $ctx['teacher'];

        $currentDeployment = $teacher ? $this->portal->getCurrentDeployment((int)$teacher['id']) : null;
        $deployments = $teacher ? $this->portal->getDeploymentHistory((int)$teacher['id']) : [];

        $this->renderPortal('teacher/deployment', array_merge($ctx, [
            'title' => 'My Posting - Teacher Portal',
            'pageTitle' => 'My Posting',
            'activeNav' => 't_deployment',
            'currentDeployment' => $currentDeployment,
            'deployments' => $deployments,
            'tenure' => $currentDeployment ? TeacherPortal::formatTenure($currentDeployment['deployment_date']) : null,
        ]));
    }

    /**
     * Performance Evaluations & Growth Page
     */
    public function evaluations(): void
    {
        $ctx = $this->resolveContext();
        $teacher = $ctx['teacher'];

        $evaluations = $teacher ? $this->portal->getEvaluations((int)$teacher['id']) : [];
        $latestEval = $evaluations[0] ?? null;

        $radarData = [
            'labels' => ['Academic', 'Professionalism', 'Engagement', 'Innovation'],
            'values' => $latestEval ? [
                (float)$latestEval['academic_performance'],
                (float)$latestEval['professionalism'],
                (float)$latestEval['student_engagement'],
                (float)$latestEval['innovation'],
            ] : [0, 0, 0, 0],
            'hasData' => $latestEval !== null,
        ];

        $this->renderPortal('teacher/evaluations', array_merge($ctx, [
            'title' => 'Performance & Growth - Teacher Portal',
            'pageTitle' => 'Performance',
            'activeNav' => 't_evaluations',
            'useCharts' => true,
            'evaluations' => $evaluations,
            'latestEval' => $latestEval,
            'radarData' => $radarData,
        ]));
    }

    /**
     * Teacher Career Progression & Promotions Page
     */
    public function promotions(): void
    {
        $ctx = $this->resolveContext();
        $teacher = $ctx['teacher'];
        $promotionModel = new Promotion();

        $tableReady = $promotionModel->tableExists();
        $eligibility = $teacher ? $promotionModel->evaluateEligibility((int)$teacher['id']) : null;
        $history = ($teacher && $tableReady) ? $promotionModel->findByTeacherId((int)$teacher['id']) : [];

        $this->renderPortal('teacher/promotions', array_merge($ctx, [
            'title' => 'Career & Promotions - Teacher Portal',
            'pageTitle' => 'Career & Promotions',
            'activeNav' => 't_promotions',
            'tableReady' => $tableReady,
            'eligibility' => $eligibility,
            'promotions' => $history,
            'gradeLadder' => Promotion::GRADE_LADDER,
            'promotionTypes' => Promotion::PROMOTION_TYPES,
        ]));
    }

    /**
     * Submit a teacher self-service promotion application
     */
    public function storePromotion(): void
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header('Location: /teacher-management-system/public/teacher/promotions');
            exit;
        }

        $ctx = $this->resolveContext();
        $teacher = $ctx['teacher'];

        if (!$teacher) {
            Session::flash('error', 'No teacher profile is linked to submit a promotion application.');
            header('Location: /teacher-management-system/public/teacher/promotions');
            exit;
        }

        $promotionModel = new Promotion();
        if (!$promotionModel->tableExists()) {
            Session::flash('error', 'Promotions module is not yet initialized. Please contact an administrator.');
            header('Location: /teacher-management-system/public/teacher/promotions');
            exit;
        }

        $eligibility = $promotionModel->evaluateEligibility((int)$teacher['id']);
        if (!$eligibility) {
            Session::flash('error', 'Could not evaluate your promotion eligibility.');
            header('Location: /teacher-management-system/public/teacher/promotions');
            exit;
        }

        if ($eligibility['is_at_top_grade']) {
            Session::flash('info', 'You are already at the highest grade (D2) on the career ladder.');
            header('Location: /teacher-management-system/public/teacher/promotions');
            exit;
        }

        $proposedGradeCode = trim($_POST['proposed_grade'] ?? ($eligibility['next_grade_code'] ?? ''));
        $proposedPosition = trim($_POST['proposed_position'] ?? ($eligibility['suggested_position'] ?? ''));
        $promotionType = trim($_POST['promotion_type'] ?? 'merit');
        $justification = trim($_POST['justification'] ?? '');
        $supportingNotes = trim($_POST['supporting_notes'] ?? '');

        $errors = $promotionModel->validate([
            'teacher_id' => (int)$teacher['id'],
            'proposed_grade' => $proposedGradeCode,
            'proposed_position' => $proposedPosition,
            'promotion_type' => $promotionType,
            'justification' => $justification,
        ]);

        if (!empty($errors)) {
            Session::flash('error', implode(' ', $errors));
            header('Location: /teacher-management-system/public/teacher/promotions');
            exit;
        }

        $gradeMeta = Promotion::GRADE_LADDER[$proposedGradeCode];
        $suggestedSalary = round(($gradeMeta['salary_min'] + $gradeMeta['salary_max']) / 2, -2);
        $code = $promotionModel->generatePromotionCode();

        $createdId = $promotionModel->create([
            'promotion_code' => $code,
            'teacher_id' => (int)$teacher['id'],
            'deployment_id' => $eligibility['deployment_id'],
            'current_grade' => $eligibility['current_grade_label'],
            'proposed_grade' => $gradeMeta['label'],
            'current_position' => $eligibility['current_position'],
            'proposed_position' => $proposedPosition,
            'current_teaching_level' => $eligibility['teaching_level'],
            'proposed_teaching_level' => $eligibility['teaching_level'],
            'current_salary' => $eligibility['current_salary_guide'],
            'proposed_salary' => $suggestedSalary,
            'promotion_type' => $promotionType,
            'source' => 'teacher_application',
            'eligibility_score' => $eligibility['score'],
            'avg_performance_rating' => $eligibility['avg_rating'],
            'attendance_rate' => $eligibility['attendance_rate'],
            'years_of_service' => $eligibility['years_of_service'],
            'qualification_snapshot' => $eligibility['qualification'],
            'justification' => $justification,
            'supporting_notes' => $supportingNotes !== '' ? $supportingNotes : null,
            'status' => 'pending',
            'nominated_by' => (int)Session::get('user_id'),
        ]);

        if ($createdId) {
            Session::flash('success', "Promotion application {$code} submitted for administrative review.");
        } else {
            Session::flash('error', 'Failed to submit promotion application. Please try again.');
        }

        header('Location: /teacher-management-system/public/teacher/promotions');
        exit;
    }

    /**
     * Withdraw a teacher's own pending promotion application
     */
    public function withdrawPromotion(string $id): void
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header('Location: /teacher-management-system/public/teacher/promotions');
            exit;
        }

        $ctx = $this->resolveContext();
        $teacher = $ctx['teacher'];
        $promotionModel = new Promotion();

        if ($teacher && $promotionModel->withdraw((int)$id, (int)$teacher['id'])) {
            Session::flash('success', 'Promotion application withdrawn.');
        } else {
            Session::flash('error', 'Unable to withdraw this promotion application.');
        }

        header('Location: /teacher-management-system/public/teacher/promotions');
        exit;
    }

    /**
     * Teacher Self-Service Profile Page
     */
    public function profile(): void
    {
        $ctx = $this->resolveContext();
        $this->renderPortal('teacher/profile', array_merge($ctx, [
            'title' => 'My Profile - Teacher Portal',
            'pageTitle' => 'My Profile',
            'activeNav' => 't_profile',
        ]));
    }

    /**
     * Update only personal/editable fields (HR fields stay read-only)
     */
    public function updateProfile(): void
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header('Location: /teacher-management-system/public/teacher/profile');
            exit;
        }

        $ctx = $this->resolveContext();
        $teacher = $ctx['teacher'];

        if (!$teacher) {
            Session::flash('error', 'No teacher profile is linked to update.');
            header('Location: /teacher-management-system/public/teacher/profile');
            exit;
        }

        $allowedUpdate = [
            'phone' => trim($_POST['phone'] ?? ''),
            'address' => trim($_POST['address'] ?? ''),
            'city' => trim($_POST['city'] ?? ''),
            'county' => trim($_POST['county'] ?? ''),
            'emergency_contact_name' => trim($_POST['emergency_contact_name'] ?? ''),
            'emergency_contact_phone' => trim($_POST['emergency_contact_phone'] ?? ''),
        ];

        if ($this->teacherModel->update((int)$teacher['id'], $allowedUpdate)) {
            Session::flash('success', 'Your contact and emergency details have been updated.');
        } else {
            Session::flash('error', 'Failed to update profile. Please try again.');
        }

        header('Location: /teacher-management-system/public/teacher/profile');
        exit;
    }

    // =========================================================================
    // Internal Context & Layout Helpers
    // =========================================================================

    private function resolveContext(): array
    {
        AuthController::requireAuth();

        $role = Session::get('role', 'user');
        $isPreviewMode = in_array($role, ['admin', 'manager'], true);
        $teacherList = [];
        $teacher = null;

        if ($isPreviewMode) {
            $teacherList = $this->portal->getAllTeachersForPicker();

            if (isset($_GET['teacher_id']) && (int)$_GET['teacher_id'] > 0) {
                $selectedId = (int)$_GET['teacher_id'];
                Session::set('preview_teacher_id', $selectedId);
            } else {
                $selectedId = (int)Session::get('preview_teacher_id', 0);
            }

            if ($selectedId > 0) {
                $teacher = $this->teacherModel->findById($selectedId);
            }

            if (!$teacher && !empty($teacherList)) {
                $teacher = $this->teacherModel->findById((int)$teacherList[0]['id']);
                if ($teacher) {
                    Session::set('preview_teacher_id', (int)$teacher['id']);
                }
            }
        } else {
            // Standard teacher login: prefer direct user_id link, fallback to email
            $userId = (int)Session::get('user_id');
            $teacher = $this->portal->findTeacherByUserId($userId);

            if (!$teacher) {
                $user = (new \App\Models\User())->findById($userId);
                if ($user && !empty($user['email'])) {
                    $teacher = $this->portal->findTeacherByEmail($user['email']);
                }
            }
        }

        $openRequests = 0;
        if ($teacher) {
            $leaveSummary = $this->portal->getLeaveSummary((int)$teacher['id']);
            $openRequests = $leaveSummary['pending_count'] + $this->portal->countPendingTransfers((int)$teacher['id']);
        }

        return [
            'teacher' => $teacher,
            'isPreviewMode' => $isPreviewMode,
            'teacherList' => $teacherList,
            'portalOpenRequests' => $openRequests,
            'activePortal' => 'teacher',
        ];
    }

    /**
     * Month-scoped attendance stats, rate, and latest records for a teacher
     */
    private function attendanceSnapshot(int $teacherId, int $year, int $month, int $recordLimit): array
    {
        $startDate = sprintf('%04d-%02d-01', $year, $month);
        $endDate = sprintf('%04d-%02d-%02d', $year, $month, (int)date('t', mktime(0, 0, 0, $month, 1, $year)));

        $stats = $this->attendanceModel->getTeacherStats($teacherId, $startDate, $endDate);
        $stats = [
            'total_days' => (int)($stats['total_days'] ?? 0),
            'present_days' => (int)($stats['present_days'] ?? 0),
            'absent_days' => (int)($stats['absent_days'] ?? 0),
            'late_days' => (int)($stats['late_days'] ?? 0),
            'half_days' => (int)($stats['half_days'] ?? 0),
            'leave_days' => (int)($stats['leave_days'] ?? 0),
            'sick_days' => (int)($stats['sick_days'] ?? 0),
            'authorized_days' => (int)($stats['authorized_days'] ?? 0),
        ];
        $rate = $this->attendanceModel->calculateAttendanceRate($teacherId, $startDate, $endDate);
        $records = $this->attendanceModel->findRecentByTeacher($teacherId, $recordLimit);

        return [$stats, $rate, $records];
    }

    private function renderPortal(string $view, array $data): void
    {
        View::renderWithLayout($view, $data);
    }

    private function isValidDate(string $date): bool
    {
        if (!preg_match('/^\d{4}-\d{2}-\d{2}$/', $date)) {
            return false;
        }
        $dt = \DateTime::createFromFormat('Y-m-d', $date);
        return $dt && $dt->format('Y-m-d') === $date;
    }

    private function safeReturnUrl(string $candidate, string $fallback): string
    {
        if ($candidate !== '' && str_starts_with($candidate, '/teacher-management-system/public/teacher/')) {
            return $candidate;
        }
        return $fallback;
    }
}
