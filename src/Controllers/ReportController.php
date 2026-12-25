<?php

namespace App\Controllers;

use App\Core\View;
use App\Core\Session;
use App\Models\Teacher;
use App\Models\School;
use App\Models\Deployment;
use App\Models\Attendance;
use App\Models\PerformanceEvaluation;
use App\Models\Promotion;

/**
 * Report Controller
 */
class ReportController
{
    private Teacher $teacherModel;
    private School $schoolModel;
    private Deployment $deploymentModel;
    private Attendance $attendanceModel;
    private PerformanceEvaluation $evaluationModel;

    public function __construct()
    {
        $this->teacherModel = new Teacher();
        $this->schoolModel = new School();
        $this->deploymentModel = new Deployment();
        $this->attendanceModel = new Attendance();
        $this->evaluationModel = new PerformanceEvaluation();
    }

    /**
     * Reports dashboard
     */
    public function index(): void
    {
        AuthController::requireAuth();

        View::renderWithLayout('reports/index', [
            'title' => 'Reports & Analytics'
        ]);
    }

    /**
     * Teacher reports
     */
    public function teachers(): void
    {
        AuthController::requireAuth();

        $reportType = $_GET['type'] ?? 'directory';
        $format = $_GET['format'] ?? 'web';

        $data = [];

        switch ($reportType) {
            case 'directory':
                $data = $this->generateTeacherDirectory();
                break;
            case 'statistics':
                $data = $this->generateTeacherStatistics();
                break;
            case 'employment':
                $data = $this->generateEmploymentReport();
                break;
        }

        if ($format === 'csv') {
            $this->exportToCSV($data, 'teacher_report_' . $reportType);
            return;
        }

        View::renderWithLayout('reports/teachers', [
            'title' => 'Teacher Reports',
            'reportType' => $reportType,
            'data' => $data
        ]);
    }

    /**
     * School reports
     */
    public function schools(): void
    {
        AuthController::requireAuth();

        $reportType = $_GET['type'] ?? 'directory';
        $format = $_GET['format'] ?? 'web';

        $data = [];

        switch ($reportType) {
            case 'directory':
                $data = $this->generateSchoolDirectory();
                break;
            case 'staffing':
                $data = $this->generateStaffingReport();
                break;
            case 'capacity':
                $data = $this->generateCapacityReport();
                break;
        }

        if ($format === 'csv') {
            $this->exportToCSV($data, 'school_report_' . $reportType);
            return;
        }

        View::renderWithLayout('reports/schools', [
            'title' => 'School Reports',
            'reportType' => $reportType,
            'data' => $data
        ]);
    }

    /**
     * Deployment reports
     */
    public function deployments(): void
    {
        AuthController::requireAuth();

        $dateFrom = $_GET['date_from'] ?? date('Y-m-01');
        $dateTo = $_GET['date_to'] ?? date('Y-m-d');
        $format = $_GET['format'] ?? 'web';

        $data = $this->generateDeploymentReport($dateFrom, $dateTo);

        if ($format === 'csv') {
            $this->exportToCSV($data, 'deployment_report');
            return;
        }

        View::renderWithLayout('reports/deployments', [
            'title' => 'Deployment Reports',
            'dateFrom' => $dateFrom,
            'dateTo' => $dateTo,
            'data' => $data
        ]);
    }

    /**
     * Attendance reports
     */
    public function attendance(): void
    {
        AuthController::requireAuth();

        $dateFrom = $_GET['date_from'] ?? date('Y-m-01');
        $dateTo = $_GET['date_to'] ?? date('Y-m-d');
        $schoolId = $_GET['school_id'] ?? null;
        $format = $_GET['format'] ?? 'web';

        $data = $this->generateAttendanceReport($dateFrom, $dateTo, $schoolId);

        if ($format === 'csv') {
            $this->exportToCSV($data, 'attendance_report');
            return;
        }

        $schools = $this->schoolModel->findAllActive();

        View::renderWithLayout('reports/attendance', [
            'title' => 'Attendance Reports',
            'dateFrom' => $dateFrom,
            'dateTo' => $dateTo,
            'schoolId' => $schoolId,
            'schools' => $schools,
            'data' => $data
        ]);
    }

    /**
     * Performance reports
     */
    public function performance(): void
    {
        AuthController::requireAuth();

        $dateFrom = $_GET['date_from'] ?? date('Y-m-01');
        $dateTo = $_GET['date_to'] ?? date('Y-m-d');
        $format = $_GET['format'] ?? 'web';

        $data = $this->generatePerformanceReport($dateFrom, $dateTo);

        if ($format === 'csv') {
            $this->exportToCSV($data, 'performance_report');
            return;
        }

        View::renderWithLayout('reports/performance', [
            'title' => 'Performance Reports',
            'dateFrom' => $dateFrom,
            'dateTo' => $dateTo,
            'data' => $data
        ]);
    }

    /**
     * Promotion reports
     */
    public function promotions(): void
    {
        AuthController::requireAuth();

        $dateFrom = $_GET['date_from'] ?? date('Y-01-01');
        $dateTo = $_GET['date_to'] ?? date('Y-m-d');
        $status = trim($_GET['status'] ?? '');
        $format = $_GET['format'] ?? 'web';

        $validStatuses = ['', 'pending', 'under_review', 'approved', 'rejected', 'withdrawn'];
        if (!in_array($status, $validStatuses, true)) {
            $status = '';
        }

        $promotionModel = new Promotion();
        $data = $promotionModel->findForReport($dateFrom, $dateTo, $status !== '' ? $status : null);

        if ($format === 'csv') {
            $this->exportToCSV($data, 'promotion_report');
            return;
        }

        View::renderWithLayout('reports/promotions', [
            'title' => 'Promotion Reports',
            'pageTitle' => 'Promotion Reports',
            'activeNav' => 'reports',
            'tableReady' => $promotionModel->tableExists(),
            'dateFrom' => $dateFrom,
            'dateTo' => $dateTo,
            'status' => $status,
            'data' => $data,
            'summary' => $promotionModel->getStats(),
        ]);
    }

    /**
     * Generate teacher directory
     */
    private function generateTeacherDirectory(): array
    {
        return $this->teacherModel->findAll(5000);
    }

    /**
     * Generate teacher statistics
     */
    private function generateTeacherStatistics(): array
    {
        $stats = [
            'total' => $this->teacherModel->count(),
            'by_level' => [],
            'by_status' => []
        ];

        // Group by teaching level
        $levels = ['primary', 'secondary', 'high_school', 'college'];
        foreach ($levels as $level) {
            $count = $this->teacherModel->countByLevel($level);
            $stats['by_level'][$level] = $count;
        }

        // Group by employment status
        $statuses = ['active', 'on_leave', 'transferred', 'retired', 'terminated'];
        foreach ($statuses as $status) {
            $count = $this->teacherModel->countByStatus($status);
            $stats['by_status'][$status] = $count;
        }

        return $stats;
    }

    /**
     * Generate employment report
     */
    private function generateEmploymentReport(): array
    {
        return $this->teacherModel->findAll(5000);
    }

    /**
     * Generate school directory
     */
    private function generateSchoolDirectory(): array
    {
        return $this->schoolModel->findAll(5000);
    }

    /**
     * Generate staffing report
     */
    private function generateStaffingReport(): array
    {
        return $this->schoolModel->getStaffingSnapshot(1000);
    }

    /**
     * Generate capacity report
     */
    private function generateCapacityReport(): array
    {
        $schools = $this->schoolModel->findAll(5000);
        $summary = $this->schoolModel->getCapacitySummary();
        
        return [
            'schools' => $schools,
            'summary' => $summary
        ];
    }

    /**
     * Generate deployment report
     */
    private function generateDeploymentReport(string $dateFrom, string $dateTo): array
    {
        return $this->deploymentModel->findByDateRange($dateFrom, $dateTo);
    }

    /**
     * Generate attendance report
     */
    private function generateAttendanceReport(string $dateFrom, string $dateTo, ?int $schoolId): array
    {
        $filters = $schoolId ? ['school_id' => $schoolId] : [];
        return $this->attendanceModel->findByDateRange($dateFrom, $dateTo, $filters);
    }

    /**
     * Generate performance report
     */
    private function generatePerformanceReport(string $dateFrom, string $dateTo): array
    {
        return $this->evaluationModel->search([
            'date_from' => $dateFrom,
            'date_to' => $dateTo
        ], 1, 5000);
    }

    /**
     * Export data to CSV
     */
    private function exportToCSV(array $data, string $filename): void
    {
        header('Content-Type: text/csv');
        header('Content-Disposition: attachment; filename="' . $filename . '_' . date('Y-m-d') . '.csv"');

        $output = fopen('php://output', 'w');

        // Write headers
        if (!empty($data)) {
            if (isset($data[0]) && is_array($data[0])) {
                fputcsv($output, array_keys($data[0]));
            }

            // Write data
            foreach ($data as $row) {
                if (is_array($row)) {
                    fputcsv($output, $row);
                }
            }
        }

        fclose($output);
        exit;
    }

    /**
     * Dashboard analytics
     */
    public function analytics(): void
    {
        AuthController::requireAuth();

        // Gather comprehensive analytics
        $analytics = [
            'teachers' => [
                'total' => $this->teacherModel->count(),
                'active' => $this->teacherModel->countByStatus('active'),
                'by_level' => $this->getTeachersByLevel()
            ],
            'schools' => [
                'total' => $this->schoolModel->count(),
                'active' => $this->schoolModel->countByStatus('active'),
                'by_type' => $this->schoolModel->countByType()
            ],
            'deployments' => [
                'active' => $this->deploymentModel->countByStatus('active'),
                'pending' => $this->deploymentModel->countByStatus('pending')
            ],
            'performance' => $this->evaluationModel->getSystemStats()
        ];

        View::renderWithLayout('reports/analytics', [
            'title' => 'System Analytics',
            'analytics' => $analytics
        ]);
    }

    /**
     * Get teachers grouped by level
     */
    private function getTeachersByLevel(): array
    {
        $levels = ['primary', 'secondary', 'high_school', 'college'];
        $result = [];
        
        foreach ($levels as $level) {
            $result[$level] = $this->teacherModel->countByLevel($level);
        }
        
        return $result;
    }
}
