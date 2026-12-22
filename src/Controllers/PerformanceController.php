<?php

namespace App\Controllers;

use App\Core\View;
use App\Core\Session;
use App\Models\PerformanceEvaluation;
use App\Models\Teacher;

/**
 * Performance Evaluation Controller
 */
class PerformanceController
{
    private PerformanceEvaluation $evaluationModel;
    private Teacher $teacherModel;

    public function __construct()
    {
        $this->evaluationModel = new PerformanceEvaluation();
        $this->teacherModel = new Teacher();
    }

    /**
     * Performance dashboard
     */
    public function index(): void
    {
        AuthController::requireAuth();

        // Get filters
        $page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
        $perPage = 10;

        $filters = [
            'teacher_id' => $_GET['teacher_id'] ?? null,
            'min_rating' => $_GET['min_rating'] ?? null,
            'date_from' => $_GET['date_from'] ?? null,
            'date_to' => $_GET['date_to'] ?? null
        ];

        // Get evaluations
        $evaluations = $this->evaluationModel->search($filters, $page, $perPage);
        $totalEvaluations = $this->evaluationModel->countWithFilters($filters);
        $totalPages = ceil($totalEvaluations / $perPage);

        // Get system statistics
        $stats = $this->evaluationModel->getSystemStats();

        // Get recent evaluations
        $recentEvaluations = $this->evaluationModel->findRecent(5);

        // Get all teachers for filter
        $teachers = $this->teacherModel->findAll(1000);

        View::renderWithLayout('performance/index', [
            'title' => 'Performance Management',
            'evaluations' => $evaluations,
            'currentPage' => $page,
            'totalPages' => $totalPages,
            'totalEvaluations' => $totalEvaluations,
            'stats' => $stats,
            'recentEvaluations' => $recentEvaluations,
            'teachers' => $teachers,
            'filters' => $filters
        ]);
    }

    /**
     * Show evaluation details
     */
    public function show(string $id): void
    {
        AuthController::requireAuth();

        $evaluation = $this->evaluationModel->findByIdWithDetails((int)$id);

        if (!$evaluation) {
            Session::flash('error', 'Evaluation not found');
            header('Location: /teacher-management-system/public/performance');
            exit;
        }

        View::renderWithLayout('performance/show', [
            'title' => 'Evaluation Details',
            'evaluation' => $evaluation
        ]);
    }

    /**
     * Create evaluation form
     */
    public function create(): void
    {
        AuthController::requireAuth();

        $preSelectedTeacherId = $_GET['teacher_id'] ?? null;
        $preSelectedTeacher = null;

        if ($preSelectedTeacherId) {
            $preSelectedTeacher = $this->teacherModel->findById((int)$preSelectedTeacherId);
        }

        $teachers = $this->teacherModel->findAll(1000);

        View::renderWithLayout('performance/create', [
            'title' => 'Create Performance Evaluation',
            'teachers' => $teachers,
            'preSelectedTeacher' => $preSelectedTeacher,
            'evaluation' => []
        ]);
    }

    /**
     * Store new evaluation
     */
    public function store(): void
    {
        AuthController::requireAuth();

        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header('Location: /teacher-management-system/public/performance/create');
            exit;
        }

        $data = $this->getFormData();
        $data['evaluator_id'] = Session::get('user_id');

        // Validate
        $errors = $this->evaluationModel->validate($data);

        if (!empty($errors)) {
            Session::set('errors', $errors);
            Session::set('old_input', $data);
            header('Location: /teacher-management-system/public/performance/create' . 
                   (!empty($data['teacher_id']) ? '?teacher_id=' . $data['teacher_id'] : ''));
            exit;
        }

        // Create evaluation
        $evaluationId = $this->evaluationModel->create($data);

        if ($evaluationId) {
            Session::flash('success', 'Performance evaluation created successfully');
            header('Location: /teacher-management-system/public/performance/' . $evaluationId);
        } else {
            Session::flash('error', 'Failed to create evaluation');
            header('Location: /teacher-management-system/public/performance/create');
        }
        exit;
    }

    /**
     * Edit evaluation
     */
    public function edit(string $id): void
    {
        AuthController::requireAuth();

        $evaluation = $this->evaluationModel->findByIdWithDetails((int)$id);

        if (!$evaluation) {
            Session::flash('error', 'Evaluation not found');
            header('Location: /teacher-management-system/public/performance');
            exit;
        }

        $teachers = $this->teacherModel->findAll(1000);

        View::renderWithLayout('performance/edit', [
            'title' => 'Edit Evaluation',
            'evaluation' => $evaluation,
            'teachers' => $teachers
        ]);
    }

    /**
     * Update evaluation
     */
    public function update(string $id): void
    {
        AuthController::requireAuth();

        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header('Location: /teacher-management-system/public/performance/' . $id . '/edit');
            exit;
        }

        $evaluation = $this->evaluationModel->findById((int)$id);

        if (!$evaluation) {
            Session::flash('error', 'Evaluation not found');
            header('Location: /teacher-management-system/public/performance');
            exit;
        }

        $data = $this->getFormData();

        // Validate
        $errors = $this->evaluationModel->validate($data);

        if (!empty($errors)) {
            Session::set('errors', $errors);
            Session::set('old_input', $data);
            header('Location: /teacher-management-system/public/performance/' . $id . '/edit');
            exit;
        }

        // Update evaluation
        $success = $this->evaluationModel->update((int)$id, $data);

        if ($success) {
            Session::flash('success', 'Evaluation updated successfully');
            header('Location: /teacher-management-system/public/performance/' . $id);
        } else {
            Session::flash('error', 'Failed to update evaluation');
            header('Location: /teacher-management-system/public/performance/' . $id . '/edit');
        }
        exit;
    }

    /**
     * Delete evaluation
     */
    public function delete(string $id): void
    {
        AuthController::requireAuth();

        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header('Location: /teacher-management-system/public/performance');
            exit;
        }

        $success = $this->evaluationModel->delete((int)$id);

        if ($success) {
            Session::flash('success', 'Evaluation deleted successfully');
        } else {
            Session::flash('error', 'Failed to delete evaluation');
        }

        header('Location: /teacher-management-system/public/performance');
        exit;
    }

    /**
     * Teacher performance history
     */
    public function teacherHistory(string $id): void
    {
        AuthController::requireAuth();

        $teacher = $this->teacherModel->findById((int)$id);

        if (!$teacher) {
            Session::flash('error', 'Teacher not found');
            header('Location: /teacher-management-system/public/performance');
            exit;
        }

        // Get all evaluations for this teacher
        $evaluations = $this->evaluationModel->findByTeacherId((int)$id);

        // Get statistics
        $stats = $this->evaluationModel->getTeacherStats((int)$id);

        // Get performance trend
        $trend = $this->evaluationModel->getPerformanceTrend((int)$id, 12);

        View::renderWithLayout('performance/teacher-history', [
            'title' => 'Performance History - ' . $teacher['first_name'] . ' ' . $teacher['last_name'],
            'teacher' => $teacher,
            'evaluations' => $evaluations,
            'stats' => $stats,
            'trend' => $trend
        ]);
    }

    /**
     * Get form data from POST
     */
    private function getFormData(): array
    {
        return [
            'teacher_id' => (int)($_POST['teacher_id'] ?? 0),
            'evaluation_date' => $_POST['evaluation_date'] ?? date('Y-m-d'),
            'academic_performance' => (float)($_POST['academic_performance'] ?? 0),
            'professionalism' => (float)($_POST['professionalism'] ?? 0),
            'student_engagement' => (float)($_POST['student_engagement'] ?? 0),
            'innovation' => (float)($_POST['innovation'] ?? 0),
            'overall_rating' => (float)($_POST['overall_rating'] ?? 0),
            'strengths' => trim($_POST['strengths'] ?? ''),
            'areas_for_improvement' => trim($_POST['areas_for_improvement'] ?? ''),
            'recommendations' => trim($_POST['recommendations'] ?? '')
        ];
    }
}
