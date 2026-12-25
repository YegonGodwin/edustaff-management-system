<?php

namespace App\Controllers;

use App\Core\View;
use App\Core\Session;
use App\Models\Teacher;
use App\Models\Deployment;
use App\Models\User;
use App\Models\Promotion;

/**
 * Teacher Controller
 */
class TeacherController
{
    private Teacher $teacherModel;
    private Deployment $deploymentModel;

    public function __construct()
    {
        $this->teacherModel = new Teacher();
        $this->deploymentModel = new Deployment();
    }

    /**
     * List all teachers
     */
    public function index(): void
    {
        AuthController::requireAuth();

        // Get filters
        $page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
        $perPage = 10;
        
        $filters = [
            'search' => $_GET['search'] ?? '',
            'employment_status' => $_GET['status'] ?? '',
            'teaching_level' => $_GET['level'] ?? ''
        ];

        // Get teachers
        $teachers = $this->teacherModel->paginate($page, $perPage, $filters);
        $totalTeachers = $this->teacherModel->countWithFilters($filters);
        $totalPages = ceil($totalTeachers / $perPage);

        View::renderWithLayout('teachers/index', [
            'title' => 'Teachers - Teacher Management System',
            'teachers' => $teachers,
            'currentPage' => $page,
            'totalPages' => $totalPages,
            'totalTeachers' => $totalTeachers,
            'filters' => $filters
        ]);
    }

    /**
     * Show teacher details
     */
    public function show(string $id): void
    {
        AuthController::requireAuth();

        $teacher = $this->teacherModel->findWithDeployment((int)$id);

        if (!$teacher) {
            Session::flash('error', 'Teacher not found');
            header('Location: /teacher-management-system/public/teachers');
            exit;
        }

        // Get deployment history
        $deployments = $this->deploymentModel->findByTeacherId((int)$id);

        // Get promotion eligibility & history
        $promotionModel = new Promotion();
        $promotionEligibility = $promotionModel->evaluateEligibility((int)$id);
        $teacherPromotions = $promotionModel->findByTeacherId((int)$id, 5);

        View::renderWithLayout('teachers/show', [
            'title' => $teacher['first_name'] . ' ' . $teacher['last_name'] . ' - Teacher Details',
            'teacher' => $teacher,
            'deployments' => $deployments,
            'promotionEligibility' => $promotionEligibility,
            'teacherPromotions' => $teacherPromotions,
        ]);
    }

    /**
     * Show create form
     */
    public function create(): void
    {
        AuthController::requireAuth();

        View::renderWithLayout('teachers/create', [
            'title' => 'Add New Teacher',
            'teacher' => [] // Empty for new teacher
        ]);
    }

    /**
     * Store new teacher
     */
    public function store(): void
    {
        AuthController::requireAuth();

        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header('Location: /teacher-management-system/public/teachers/create');
            exit;
        }

        // Get form data
        $data = $this->getFormData();

        // Validate
        $errors = $this->teacherModel->validate($data);

        // Check whether admin wants to auto-provision a Teacher Portal login
        $createAccount = !empty($_POST['create_portal_account']);
        $portalUsername = strtolower(trim($_POST['portal_username'] ?? ''));
        $userModel = new User();

        if ($createAccount) {
            $usernameError = $userModel->validateUsername($portalUsername);
            if ($usernameError !== null) {
                $errors['portal_username'] = $usernameError;
            } elseif (!empty($data['email']) && $userModel->findByEmail($data['email'])) {
                $errors['email'] = 'A portal login account already exists with this email.';
            }
        }

        if (!empty($errors)) {
            $oldInput = $data;
            $oldInput['create_portal_account'] = $createAccount ? '1' : '0';
            $oldInput['portal_username'] = $portalUsername;
            Session::set('errors', $errors);
            Session::set('old_input', $oldInput);
            header('Location: /teacher-management-system/public/teachers/create');
            exit;
        }

        // Generate teacher number
        $data['teacher_number'] = $this->teacherModel->generateTeacherNumber();

        // Create teacher
        $teacherId = $this->teacherModel->create($data);

        if ($teacherId) {
            if ($createAccount) {
                try {
                    $createdTeacher = $this->teacherModel->findById((int)$teacherId);
                    $creds = $userModel->createTeacherAccount($createdTeacher, $portalUsername);
                    $this->teacherModel->linkUser((int)$teacherId, $creds['user_id']);
                    Session::set('provisioned_credentials', [
                        'teacher_id' => (int)$teacherId,
                        'teacher_name' => trim($data['first_name'] . ' ' . $data['last_name']),
                        'username' => $creds['username'],
                        'email' => $creds['email'],
                        'temp_password' => $creds['temp_password'],
                        'action' => 'created',
                    ]);
                    Session::flash('success', 'Teacher created and portal login credentials generated below.');
                } catch (\Throwable $e) {
                    Session::flash('warning', 'Teacher created, but portal login could not be created: ' . $e->getMessage());
                }
            } else {
                Session::flash('success', 'Teacher created successfully');
            }
            header('Location: /teacher-management-system/public/teachers/' . $teacherId);
        } else {
            Session::flash('error', 'Failed to create teacher');
            header('Location: /teacher-management-system/public/teachers/create');
        }
        exit;
    }

    /**
     * Show edit form
     */
    public function edit(string $id): void
    {
        AuthController::requireAuth();

        $teacher = $this->teacherModel->findById((int)$id);

        if (!$teacher) {
            Session::flash('error', 'Teacher not found');
            header('Location: /teacher-management-system/public/teachers');
            exit;
        }

        View::renderWithLayout('teachers/edit', [
            'title' => 'Edit Teacher - ' . $teacher['first_name'] . ' ' . $teacher['last_name'],
            'teacher' => $teacher
        ]);
    }

    /**
     * Update teacher
     */
    public function update(string $id): void
    {
        AuthController::requireAuth();

        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header('Location: /teacher-management-system/public/teachers/' . $id . '/edit');
            exit;
        }

        $teacher = $this->teacherModel->findById((int)$id);

        if (!$teacher) {
            Session::flash('error', 'Teacher not found');
            header('Location: /teacher-management-system/public/teachers');
            exit;
        }

        // Get form data
        $data = $this->getFormData();
        $data['id'] = (int)$id;

        // Validate
        $errors = $this->teacherModel->validate($data, true);

        if (!empty($errors)) {
            Session::set('errors', $errors);
            Session::set('old_input', $data);
            header('Location: /teacher-management-system/public/teachers/' . $id . '/edit');
            exit;
        }

        // Update teacher
        $success = $this->teacherModel->update((int)$id, $data);

        if ($success) {
            Session::flash('success', 'Teacher updated successfully');
            header('Location: /teacher-management-system/public/teachers/' . $id);
        } else {
            Session::flash('error', 'Failed to update teacher');
            header('Location: /teacher-management-system/public/teachers/' . $id . '/edit');
        }
        exit;
    }

    /**
     * Provision a Teacher Portal login account for an existing teacher
     */
    public function createAccount(string $id): void
    {
        AuthController::requireAuth();

        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header('Location: /teacher-management-system/public/teachers/' . $id);
            exit;
        }

        $teacher = $this->teacherModel->findById((int)$id);
        if (!$teacher) {
            Session::flash('error', 'Teacher not found');
            header('Location: /teacher-management-system/public/teachers');
            exit;
        }

        if (!empty($teacher['user_id'])) {
            Session::flash('info', 'This teacher already has a linked portal account.');
            header('Location: /teacher-management-system/public/teachers/' . $id);
            exit;
        }

        $portalUsername = strtolower(trim($_POST['portal_username'] ?? ''));

        try {
            $userModel = new User();
            $creds = $userModel->createTeacherAccount($teacher, $portalUsername);
            $this->teacherModel->linkUser((int)$id, $creds['user_id']);
            Session::set('provisioned_credentials', [
                'teacher_id' => (int)$id,
                'teacher_name' => trim($teacher['first_name'] . ' ' . $teacher['last_name']),
                'username' => $creds['username'],
                'email' => $creds['email'],
                'temp_password' => $creds['temp_password'],
                'action' => 'created',
            ]);
            Session::flash('success', 'Teacher Portal login account created.');
        } catch (\Throwable $e) {
            Session::flash('error', 'Could not create portal account: ' . $e->getMessage());
        }

        header('Location: /teacher-management-system/public/teachers/' . $id);
        exit;
    }

    /**
     * Reset a teacher's portal password to a new one-time temporary password
     */
    public function resetPassword(string $id): void
    {
        AuthController::requireAuth();

        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header('Location: /teacher-management-system/public/teachers/' . $id);
            exit;
        }

        $teacher = $this->teacherModel->findWithDeployment((int)$id);
        if (!$teacher) {
            Session::flash('error', 'Teacher not found');
            header('Location: /teacher-management-system/public/teachers');
            exit;
        }

        if (empty($teacher['user_id'])) {
            Session::flash('error', 'No portal account exists for this teacher yet. Create one first.');
            header('Location: /teacher-management-system/public/teachers/' . $id);
            exit;
        }

        try {
            $userModel = new User();
            $tempPassword = $userModel->resetTempPassword((int)$teacher['user_id']);
            Session::set('provisioned_credentials', [
                'teacher_id' => (int)$id,
                'teacher_name' => trim($teacher['first_name'] . ' ' . $teacher['last_name']),
                'username' => $teacher['portal_username'] ?? $teacher['teacher_number'],
                'email' => $teacher['portal_email'] ?? $teacher['email'],
                'temp_password' => $tempPassword,
                'action' => 'reset',
            ]);
            Session::flash('success', 'A new temporary password has been generated. The teacher will be required to change it on next login.');
        } catch (\Throwable $e) {
            Session::flash('error', 'Failed to reset password: ' . $e->getMessage());
        }

        header('Location: /teacher-management-system/public/teachers/' . $id);
        exit;
    }

    /**
     * Delete teacher
     */
    public function delete(string $id): void
    {
        AuthController::requireAuth();

        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header('Location: /teacher-management-system/public/teachers');
            exit;
        }

        $teacher = $this->teacherModel->findById((int)$id);

        if (!$teacher) {
            Session::flash('error', 'Teacher not found');
            header('Location: /teacher-management-system/public/teachers');
            exit;
        }

        $linkedUserId = !empty($teacher['user_id']) ? (int)$teacher['user_id'] : null;
        $success = $this->teacherModel->delete((int)$id);

        if ($success) {
            if ($linkedUserId) {
                $userModel = new User();
                $linkedUser = $userModel->findById($linkedUserId);
                if ($linkedUser && $linkedUser['role'] === 'teacher') {
                    $userModel->delete($linkedUserId);
                }
            }
            Session::flash('success', 'Teacher deleted successfully');
        } else {
            Session::flash('error', 'Failed to delete teacher');
        }

        header('Location: /teacher-management-system/public/teachers');
        exit;
    }

    /**
     * Get form data from POST
     */
    private function getFormData(): array
    {
        return [
            'first_name' => trim($_POST['first_name'] ?? ''),
            'last_name' => trim($_POST['last_name'] ?? ''),
            'email' => trim($_POST['email'] ?? ''),
            'phone' => trim($_POST['phone'] ?? ''),
            'national_id' => trim($_POST['national_id'] ?? ''),
            'date_of_birth' => $_POST['date_of_birth'] ?? null,
            'gender' => $_POST['gender'] ?? null,
            'qualification' => trim($_POST['qualification'] ?? ''),
            'specialization' => trim($_POST['specialization'] ?? ''),
            'teaching_level' => $_POST['teaching_level'] ?? '',
            'experience_years' => (int)($_POST['experience_years'] ?? 0),
            'hire_date' => $_POST['hire_date'] ?? '',
            'employment_status' => $_POST['employment_status'] ?? 'active',
            'address' => trim($_POST['address'] ?? ''),
            'city' => trim($_POST['city'] ?? ''),
            'county' => trim($_POST['county'] ?? ''),
            'emergency_contact_name' => trim($_POST['emergency_contact_name'] ?? ''),
            'emergency_contact_phone' => trim($_POST['emergency_contact_phone'] ?? ''),
            'notes' => trim($_POST['notes'] ?? '')
        ];
    }
}
