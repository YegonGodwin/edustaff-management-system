<?php

namespace App\Controllers;

use App\Core\View;
use App\Core\Session;
use App\Models\Deployment;
use App\Models\Teacher;
use App\Models\School;

/**
 * Deployment Controller
 */
class DeploymentController
{
    private Deployment $deploymentModel;
    private Teacher $teacherModel;
    private School $schoolModel;

    public function __construct()
    {
        $this->deploymentModel = new Deployment();
        $this->teacherModel = new Teacher();
        $this->schoolModel = new School();
    }

    /**
     * List all deployments
     */
    public function index(): void
    {
        AuthController::requireAuth();

        $page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
        $perPage = 10;
        $offset = ($page - 1) * $perPage;

        $deployments = $this->deploymentModel->findAllWithDetails($perPage, $offset);
        $totalDeployments = $this->deploymentModel->count();
        $totalPages = ceil($totalDeployments / $perPage);

        View::renderWithLayout('deployments/index', [
            'title' => 'Deployments - Teacher Management System',
            'deployments' => $deployments,
            'currentPage' => $page,
            'totalPages' => $totalPages,
            'totalDeployments' => $totalDeployments
        ]);
    }

    /**
     * Show deployment details
     */
    public function show(string $id): void
    {
        AuthController::requireAuth();

        $deployment = $this->deploymentModel->findByIdWithDetails((int)$id);

        if (!$deployment) {
            Session::flash('error', 'Deployment not found');
            header('Location: /teacher-management-system/public/deployments');
            exit;
        }

        View::renderWithLayout('deployments/show', [
            'title' => 'Deployment Details',
            'deployment' => $deployment
        ]);
    }

    /**
     * Show create deployment form
     */
    public function create(): void
    {
        AuthController::requireAuth();

        // Get pre-selected teacher or school if provided
        $preSelectedTeacherId = $_GET['teacher_id'] ?? null;
        $preSelectedTeacher = null;

        if ($preSelectedTeacherId) {
            $preSelectedTeacher = $this->teacherModel->findById((int)$preSelectedTeacherId);
        }

        $preSelectedSchoolId = $_GET['school_id'] ?? null;
        $preSelectedSchool = null;

        if ($preSelectedSchoolId) {
            $preSelectedSchool = $this->schoolModel->findById((int)$preSelectedSchoolId);
        }

        // Get all active teachers and schools
        $teachers = $this->teacherModel->findAll(1000);
        $schools = $this->schoolModel->findAllActive();

        View::renderWithLayout('deployments/create', [
            'title' => 'Create New Deployment',
            'teachers' => $teachers,
            'schools' => $schools,
            'preSelectedTeacher' => $preSelectedTeacher,
            'preSelectedSchool' => $preSelectedSchool,
            'deployment' => []
        ]);
    }

    /**
     * Store new deployment
     */
    public function store(): void
    {
        AuthController::requireAuth();

        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header('Location: /teacher-management-system/public/deployments/create');
            exit;
        }

        // Get form data
        $data = $this->getFormData();

        // Validate
        $errors = $this->validateDeployment($data);

        if (!empty($errors)) {
            Session::set('errors', $errors);
            Session::set('old_input', $data);
            header('Location: /teacher-management-system/public/deployments/create');
            exit;
        }

        // Add approval information
        $data['approved_by'] = Session::get('user_id');
        $data['approval_date'] = date('Y-m-d');

        // Create deployment
        $deploymentId = $this->deploymentModel->create($data);

        if ($deploymentId) {
            // Update teacher employment status if deployment is active
            if ($data['deployment_status'] === 'active') {
                $this->teacherModel->update((int)$data['teacher_id'], [
                    'employment_status' => 'active'
                ]);
            }

            Session::flash('success', 'Deployment created successfully');
            header('Location: /teacher-management-system/public/deployments/' . $deploymentId);
        } else {
            Session::flash('error', 'Failed to create deployment');
            header('Location: /teacher-management-system/public/deployments/create');
        }
        exit;
    }

    /**
     * Update deployment status
     */
    public function updateStatus(string $id): void
    {
        AuthController::requireAuth();

        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header('Location: /teacher-management-system/public/deployments/' . $id);
            exit;
        }

        $deployment = $this->deploymentModel->findById((int)$id);

        if (!$deployment) {
            Session::flash('error', 'Deployment not found');
            header('Location: /teacher-management-system/public/deployments');
            exit;
        }

        $newStatus = $_POST['status'] ?? '';
        $endDate = $_POST['end_date'] ?? null;

        $updateData = ['deployment_status' => $newStatus];

        if ($endDate) {
            $updateData['end_date'] = $endDate;
        }

        // If completing deployment, set end date to today if not provided
        if ($newStatus === 'completed' && !$endDate) {
            $updateData['end_date'] = date('Y-m-d');
        }

        $success = $this->deploymentModel->update((int)$id, $updateData);

        if ($success) {
            Session::flash('success', 'Deployment status updated successfully');
        } else {
            Session::flash('error', 'Failed to update deployment status');
        }

        header('Location: /teacher-management-system/public/deployments/' . $id);
        exit;
    }

    /**
     * Get form data from POST
     */
    private function getFormData(): array
    {
        return [
            'teacher_id' => (int)($_POST['teacher_id'] ?? 0),
            'school_id' => (int)($_POST['school_id'] ?? 0),
            'deployment_date' => $_POST['deployment_date'] ?? '',
            'end_date' => !empty($_POST['end_date']) ? $_POST['end_date'] : null,
            'position' => trim($_POST['position'] ?? ''),
            'subject' => trim($_POST['subject'] ?? ''),
            'deployment_type' => $_POST['deployment_type'] ?? 'permanent',
            'deployment_status' => $_POST['deployment_status'] ?? 'pending',
            'deployment_reason' => trim($_POST['deployment_reason'] ?? ''),
            'deployment_order_number' => trim($_POST['deployment_order_number'] ?? ''),
            'notes' => trim($_POST['notes'] ?? '')
        ];
    }

    /**
     * Validate deployment data
     */
    private function validateDeployment(array $data): array
    {
        $errors = [];

        if (empty($data['teacher_id'])) {
            $errors['teacher_id'] = 'Please select a teacher';
        }

        if (empty($data['school_id'])) {
            $errors['school_id'] = 'Please select a school';
        }

        if (empty($data['deployment_date'])) {
            $errors['deployment_date'] = 'Deployment date is required';
        }

        if (empty($data['position'])) {
            $errors['position'] = 'Position is required';
        }

        // Check if teacher already has an active deployment
        if (!empty($data['teacher_id']) && $data['deployment_status'] === 'active') {
            $existingDeployment = $this->deploymentModel->getActiveDeployment((int)$data['teacher_id']);
            if ($existingDeployment) {
                $errors['teacher_id'] = 'Teacher already has an active deployment';
            }
        }

        // Validate end date is after start date
        if (!empty($data['end_date']) && !empty($data['deployment_date'])) {
            if (strtotime($data['end_date']) < strtotime($data['deployment_date'])) {
                $errors['end_date'] = 'End date must be after deployment date';
            }
        }

        return $errors;
    }
}
