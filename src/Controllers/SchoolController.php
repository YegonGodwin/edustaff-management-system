<?php

namespace App\Controllers;

use App\Core\View;
use App\Core\Session;
use App\Models\School;
use App\Models\Deployment;

/**
 * School Controller
 */
class SchoolController
{
    private School $schoolModel;
    private Deployment $deploymentModel;

    public function __construct()
    {
        $this->schoolModel = new School();
        $this->deploymentModel = new Deployment();
    }

    /**
     * List all schools
     */
    public function index(): void
    {
        AuthController::requireAuth();

        // Get filters
        $page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
        $perPage = 10;
        
        $filters = [
            'search' => $_GET['search'] ?? '',
            'county' => $_GET['county'] ?? '',
            'school_type' => $_GET['type'] ?? '',
            'status' => $_GET['status'] ?? ''
        ];

        // Get schools
        $schools = $this->schoolModel->paginate($page, $perPage, $filters);
        $totalSchools = $this->schoolModel->countWithFilters($filters);
        $totalPages = ceil($totalSchools / $perPage);

        // Get counties for filter
        $counties = $this->schoolModel->getCounties();

        // Aggregate KPI summary for the directory header
        $summary = $this->schoolModel->getCapacitySummary();

        View::renderWithLayout('schools/index', [
            'title' => 'Schools - Teacher Management System',
            'schools' => $schools,
            'currentPage' => $page,
            'totalPages' => max(1, $totalPages),
            'totalSchools' => $totalSchools,
            'filters' => $filters,
            'counties' => $counties,
            'summary' => $summary
        ]);
    }

    /**
     * Show school details
     */
    public function show(string $id): void
    {
        AuthController::requireAuth();

        $school = $this->schoolModel->findById((int)$id);

        if (!$school) {
            Session::flash('error', 'School not found');
            header('Location: /teacher-management-system/public/schools');
            exit;
        }

        // Get deployments for this school
        $deployments = $this->deploymentModel->findBySchoolId((int)$id);
        
        // Get active teachers count
        $activeTeachers = $this->deploymentModel->countActiveTeachersBySchool((int)$id);

        View::renderWithLayout('schools/show', [
            'title' => $school['school_name'] . ' - School Details',
            'school' => $school,
            'deployments' => $deployments,
            'activeTeachers' => $activeTeachers
        ]);
    }

    /**
     * Show create form
     */
    public function create(): void
    {
        AuthController::requireAuth();

        View::renderWithLayout('schools/create', [
            'title' => 'Add New School',
            'school' => []
        ]);
    }

    /**
     * Store new school
     */
    public function store(): void
    {
        AuthController::requireAuth();

        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header('Location: /teacher-management-system/public/schools/create');
            exit;
        }

        // Get form data
        $data = $this->getFormData();

        // Validate
        $errors = $this->schoolModel->validate($data);

        if (!empty($errors)) {
            Session::set('errors', $errors);
            Session::set('old_input', $data);
            header('Location: /teacher-management-system/public/schools/create');
            exit;
        }

        // Generate school code if not provided
        if (empty($data['school_code'])) {
            $data['school_code'] = $this->schoolModel->generateSchoolCode($data['county']);
        }

        // Create school
        $schoolId = $this->schoolModel->create($data);

        if ($schoolId) {
            Session::flash('success', 'School created successfully');
            header('Location: /teacher-management-system/public/schools/' . $schoolId);
        } else {
            Session::flash('error', 'Failed to create school');
            header('Location: /teacher-management-system/public/schools/create');
        }
        exit;
    }

    /**
     * Show edit form
     */
    public function edit(string $id): void
    {
        AuthController::requireAuth();

        $school = $this->schoolModel->findById((int)$id);

        if (!$school) {
            Session::flash('error', 'School not found');
            header('Location: /teacher-management-system/public/schools');
            exit;
        }

        View::renderWithLayout('schools/edit', [
            'title' => 'Edit School - ' . $school['school_name'],
            'school' => $school
        ]);
    }

    /**
     * Update school
     */
    public function update(string $id): void
    {
        AuthController::requireAuth();

        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header('Location: /teacher-management-system/public/schools/' . $id . '/edit');
            exit;
        }

        $school = $this->schoolModel->findById((int)$id);

        if (!$school) {
            Session::flash('error', 'School not found');
            header('Location: /teacher-management-system/public/schools');
            exit;
        }

        // Get form data
        $data = $this->getFormData();
        $data['id'] = (int)$id;

        // Validate
        $errors = $this->schoolModel->validate($data, true);

        if (!empty($errors)) {
            Session::set('errors', $errors);
            Session::set('old_input', $data);
            header('Location: /teacher-management-system/public/schools/' . $id . '/edit');
            exit;
        }

        // Update school
        $success = $this->schoolModel->update((int)$id, $data);

        if ($success) {
            Session::flash('success', 'School updated successfully');
            header('Location: /teacher-management-system/public/schools/' . $id);
        } else {
            Session::flash('error', 'Failed to update school');
            header('Location: /teacher-management-system/public/schools/' . $id . '/edit');
        }
        exit;
    }

    /**
     * Delete school
     */
    public function delete(string $id): void
    {
        AuthController::requireAuth();

        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header('Location: /teacher-management-system/public/schools');
            exit;
        }

        $school = $this->schoolModel->findById((int)$id);

        if (!$school) {
            Session::flash('error', 'School not found');
            header('Location: /teacher-management-system/public/schools');
            exit;
        }

        // Check if school has active deployments
        $activeDeployments = $this->deploymentModel->countActiveTeachersBySchool((int)$id);
        
        if ($activeDeployments > 0) {
            Session::flash('error', 'Cannot delete school with active teacher deployments');
            header('Location: /teacher-management-system/public/schools/' . $id);
            exit;
        }

        $success = $this->schoolModel->delete((int)$id);

        if ($success) {
            Session::flash('success', 'School deleted successfully');
        } else {
            Session::flash('error', 'Failed to delete school');
        }

        header('Location: /teacher-management-system/public/schools');
        exit;
    }

    /**
     * Get form data from POST
     */
    private function getFormData(): array
    {
        return [
            'school_code' => trim($_POST['school_code'] ?? ''),
            'school_name' => trim($_POST['school_name'] ?? ''),
            'school_type' => $_POST['school_type'] ?? '',
            'county' => trim($_POST['county'] ?? ''),
            'sub_county' => trim($_POST['sub_county'] ?? ''),
            'ward' => trim($_POST['ward'] ?? ''),
            'address' => trim($_POST['address'] ?? ''),
            'phone' => trim($_POST['phone'] ?? ''),
            'email' => trim($_POST['email'] ?? ''),
            'principal_name' => trim($_POST['principal_name'] ?? ''),
            'total_students' => (int)($_POST['total_students'] ?? 0),
            'teacher_capacity' => (int)($_POST['teacher_capacity'] ?? 0),
            'status' => $_POST['status'] ?? 'active'
        ];
    }
}
