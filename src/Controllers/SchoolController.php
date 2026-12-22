<?php

namespace App\Controllers;

use App\Core\View;
use App\Core\Session;
use App\Models\School;

/**
 * School Controller
 */
class SchoolController
{
    private School $schoolModel;

    public function __construct()
    {
        $this->schoolModel = new School();
    }

    /**
     * List all schools with filters, summary stats, and pagination
     */
    public function index(): void
    {
        AuthController::requireAuth();

        $page = max(1, (int)($_GET['page'] ?? 1));
        $perPage = 10;

        $filters = [
            'search' => trim($_GET['search'] ?? ''),
            'county' => trim($_GET['county'] ?? ''),
            'school_type' => trim($_GET['type'] ?? ''),
            'status' => trim($_GET['status'] ?? ''),
        ];

        $schools = $this->schoolModel->paginate($page, $perPage, $filters);
        $totalSchools = $this->schoolModel->countWithFilters($filters);
        $totalPages = max(1, (int)ceil($totalSchools / $perPage));
        if ($page > $totalPages) {
            $page = $totalPages;
            $schools = $this->schoolModel->paginate($page, $perPage, $filters);
        }

        $summary = $this->schoolModel->getCapacitySummary();
        $summary['total_all'] = $this->schoolModel->count();
        $summary['active_teachers'] = $this->schoolModel->countTotalActiveDeployments();
        $summary['open_seats'] = max(0, $summary['total_capacity'] - $summary['active_teachers']);
        $summary['fill_rate'] = $summary['total_capacity'] > 0
            ? min(100, (int)round(($summary['active_teachers'] / $summary['total_capacity']) * 100))
            : 0;

        $counties = $this->schoolModel->getCounties();

        View::renderWithLayout('schools/index', [
            'title' => 'Schools - Teacher Management System',
            'pageTitle' => 'Schools',
            'activeNav' => 'schools',
            'schools' => $schools,
            'summary' => $summary,
            'counties' => $counties,
            'filters' => $filters,
            'currentPage' => $page,
            'totalPages' => $totalPages,
            'totalSchools' => $totalSchools,
        ]);
    }

    /**
     * Show school profile and deployed teachers
     */
    public function show(string $id): void
    {
        AuthController::requireAuth();

        $school = $this->schoolModel->findWithStats((int)$id);

        if (!$school) {
            Session::flash('error', 'School not found');
            header('Location: /teacher-management-system/public/schools');
            exit;
        }

        $deployments = $this->schoolModel->getDeploymentsBySchool((int)$id);

        View::renderWithLayout('schools/show', [
            'title' => $school['school_name'] . ' - Schools',
            'pageTitle' => $school['school_name'],
            'activeNav' => 'schools',
            'school' => $school,
            'deployments' => $deployments,
        ]);
    }

    /**
     * Show create school form
     */
    public function create(): void
    {
        AuthController::requireAuth();

        $suggestedCode = $this->schoolModel->generateSchoolCode();

        View::renderWithLayout('schools/create', [
            'title' => 'Add New School - Teacher Management System',
            'pageTitle' => 'Add School',
            'activeNav' => 'schools_create',
            'school' => [
                'school_code' => $suggestedCode,
                'status' => 'active',
                'total_students' => 0,
                'teacher_capacity' => 0,
            ],
            'suggestedCode' => $suggestedCode,
        ]);
    }

    /**
     * Store a new school
     */
    public function store(): void
    {
        AuthController::requireAuth();

        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header('Location: /teacher-management-system/public/schools/create');
            exit;
        }

        $data = $this->getFormData();
        $errors = $this->schoolModel->validate($data);

        if (!empty($errors)) {
            Session::set('errors', $errors);
            Session::set('old_input', $data);
            header('Location: /teacher-management-system/public/schools/create');
            exit;
        }

        $schoolId = $this->schoolModel->create($data);

        if ($schoolId) {
            Session::flash('success', 'School "' . $data['school_name'] . '" added successfully.');
            header('Location: /teacher-management-system/public/schools/' . $schoolId);
        } else {
            Session::flash('error', 'Failed to create school. Please try again.');
            Session::set('old_input', $data);
            header('Location: /teacher-management-system/public/schools/create');
        }
        exit;
    }

    /**
     * Show edit school form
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
            'title' => 'Edit ' . $school['school_name'] . ' - Schools',
            'pageTitle' => 'Edit School',
            'activeNav' => 'schools',
            'school' => $school,
        ]);
    }

    /**
     * Update an existing school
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

        $data = $this->getFormData();
        $dataForValidation = $data;
        $dataForValidation['id'] = (int)$id;

        $errors = $this->schoolModel->validate($dataForValidation, true);

        if (!empty($errors)) {
            Session::set('errors', $errors);
            Session::set('old_input', $data);
            header('Location: /teacher-management-system/public/schools/' . $id . '/edit');
            exit;
        }

        $success = $this->schoolModel->update((int)$id, $data);

        if ($success) {
            Session::flash('success', 'School "' . $data['school_name'] . '" updated successfully.');
            header('Location: /teacher-management-system/public/schools/' . $id);
        } else {
            Session::flash('error', 'Failed to update school. Please try again.');
            Session::set('old_input', $data);
            header('Location: /teacher-management-system/public/schools/' . $id . '/edit');
        }
        exit;
    }

    /**
     * Delete a school
     */
    public function delete(string $id): void
    {
        AuthController::requireAuth();

        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header('Location: /teacher-management-system/public/schools');
            exit;
        }

        $school = $this->schoolModel->findWithStats((int)$id);

        if (!$school) {
            Session::flash('error', 'School not found');
            header('Location: /teacher-management-system/public/schools');
            exit;
        }

        $activeCount = (int)($school['active_teachers'] ?? 0);
        if ($activeCount > 0) {
            Session::flash('error', 'Cannot delete "' . $school['school_name'] . '" while it has ' . $activeCount . ' active teacher deployment(s). Reassign or complete them first.');
            header('Location: /teacher-management-system/public/schools/' . $id);
            exit;
        }

        $success = $this->schoolModel->delete((int)$id);

        if ($success) {
            Session::flash('success', 'School "' . $school['school_name'] . '" deleted successfully.');
        } else {
            Session::flash('error', 'Failed to delete school.');
        }

        header('Location: /teacher-management-system/public/schools');
        exit;
    }

    /**
     * Extract and normalize school form data from POST
     */
    private function getFormData(): array
    {
        return [
            'school_code' => strtoupper(trim($_POST['school_code'] ?? '')),
            'school_name' => trim($_POST['school_name'] ?? ''),
            'school_type' => trim($_POST['school_type'] ?? ''),
            'county' => trim($_POST['county'] ?? ''),
            'sub_county' => trim($_POST['sub_county'] ?? ''),
            'ward' => trim($_POST['ward'] ?? ''),
            'address' => trim($_POST['address'] ?? ''),
            'phone' => trim($_POST['phone'] ?? ''),
            'email' => trim($_POST['email'] ?? ''),
            'principal_name' => trim($_POST['principal_name'] ?? ''),
            'total_students' => max(0, (int)($_POST['total_students'] ?? 0)),
            'teacher_capacity' => max(0, (int)($_POST['teacher_capacity'] ?? 0)),
            'status' => trim($_POST['status'] ?? 'active'),
        ];
    }
}
