<?php

namespace App\Controllers;

use App\Core\View;
use App\Core\Session;
use App\Models\Attendance;
use App\Models\Teacher;
use App\Models\School;
use App\Models\Deployment;

/**
 * Attendance Controller
 */
class AttendanceController
{
    private Attendance $attendanceModel;
    private Teacher $teacherModel;
    private School $schoolModel;
    private Deployment $deploymentModel;

    public function __construct()
    {
        $this->attendanceModel = new Attendance();
        $this->teacherModel = new Teacher();
        $this->schoolModel = new School();
        $this->deploymentModel = new Deployment();
    }

    /**
     * Attendance dashboard
     */
    public function index(): void
    {
        AuthController::requireAuth();

        $date = $_GET['date'] ?? date('Y-m-d');
        $schoolId = $_GET['school_id'] ?? null;

        // Get daily summary
        $summary = $this->attendanceModel->getDailySummary($date, $schoolId);
        
        // Get teachers without attendance
        $missingAttendance = $this->attendanceModel->getTeachersWithoutAttendance($date, $schoolId);
        
        // Get attendance records for the day
        $attendanceRecords = $this->attendanceModel->findByDateRange($date, $date, [
            'school_id' => $schoolId
        ]);

        // Get schools for filter
        $schools = $this->schoolModel->findAllActive();

        View::renderWithLayout('attendance/index', [
            'title' => 'Attendance Management',
            'date' => $date,
            'selectedSchoolId' => $schoolId,
            'summary' => $summary,
            'missingAttendance' => $missingAttendance,
            'attendanceRecords' => $attendanceRecords,
            'schools' => $schools
        ]);
    }

    /**
     * Mark attendance page
     */
    public function mark(): void
    {
        AuthController::requireAuth();

        $date = $_GET['date'] ?? date('Y-m-d');
        $schoolId = $_GET['school_id'] ?? null;

        // Get teachers needing attendance
        $teachers = $this->attendanceModel->getTeachersWithoutAttendance($date, $schoolId);
        
        // Get schools
        $schools = $this->schoolModel->findAllActive();

        View::renderWithLayout('attendance/mark', [
            'title' => 'Mark Attendance',
            'date' => $date,
            'selectedSchoolId' => $schoolId,
            'teachers' => $teachers,
            'schools' => $schools
        ]);
    }

    /**
     * Store attendance records
     */
    public function store(): void
    {
        AuthController::requireAuth();

        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header('Location: /teacher-management-system/public/attendance');
            exit;
        }

        $attendanceData = $_POST['attendance'] ?? [];
        $date = $_POST['attendance_date'] ?? date('Y-m-d');
        $recordedBy = Session::get('user_id');

        if (empty($attendanceData)) {
            Session::flash('error', 'No attendance data provided');
            header('Location: /teacher-management-system/public/attendance/mark?date=' . $date);
            exit;
        }

        $records = [];
        foreach ($attendanceData as $teacherId => $data) {
            if (!empty($data['status'])) {
                $records[] = [
                    'teacher_id' => (int)$teacherId,
                    'school_id' => (int)$data['school_id'],
                    'attendance_date' => $date,
                    'status' => $data['status'],
                    'check_in_time' => $data['check_in_time'] ?? null,
                    'check_out_time' => $data['check_out_time'] ?? null,
                    'notes' => $data['notes'] ?? '',
                    'recorded_by' => $recordedBy
                ];
            }
        }

        $result = $this->attendanceModel->bulkRecord($records, $recordedBy);

        if ($result['success'] > 0) {
            Session::flash('success', "Attendance recorded for {$result['success']} teacher(s)");
        }

        if ($result['failed'] > 0) {
            Session::flash('error', "Failed to record {$result['failed']} attendance record(s)");
        }

        header('Location: /teacher-management-system/public/attendance?date=' . $date);
        exit;
    }

    /**
     * View teacher attendance history
     */
    public function teacherHistory(string $id): void
    {
        AuthController::requireAuth();

        $teacher = $this->teacherModel->findById((int)$id);

        if (!$teacher) {
            Session::flash('error', 'Teacher not found');
            header('Location: /teacher-management-system/public/attendance');
            exit;
        }

        // Get date range (default: current month)
        $month = $_GET['month'] ?? date('m');
        $year = $_GET['year'] ?? date('Y');

        $startDate = date('Y-m-01', strtotime("$year-$month-01"));
        $endDate = date('Y-m-t', strtotime("$year-$month-01"));

        // Get attendance records
        $records = $this->attendanceModel->findByDateRange($startDate, $endDate, [
            'teacher_id' => (int)$id
        ]);

        // Get statistics
        $stats = $this->attendanceModel->getTeacherStats((int)$id, $startDate, $endDate);
        $attendanceRate = $this->attendanceModel->calculateAttendanceRate((int)$id, $startDate, $endDate);

        // Get calendar data
        $calendar = $this->attendanceModel->getMonthlyCalendar((int)$id, (int)$year, (int)$month);

        View::renderWithLayout('attendance/teacher-history', [
            'title' => 'Attendance History - ' . $teacher['first_name'] . ' ' . $teacher['last_name'],
            'teacher' => $teacher,
            'records' => $records,
            'stats' => $stats,
            'attendanceRate' => $attendanceRate,
            'calendar' => $calendar,
            'month' => $month,
            'year' => $year,
            'startDate' => $startDate,
            'endDate' => $endDate
        ]);
    }

    /**
     * Reports page
     */
    public function reports(): void
    {
        AuthController::requireAuth();

        $reportType = $_GET['type'] ?? 'summary';
        $startDate = $_GET['start_date'] ?? date('Y-m-01');
        $endDate = $_GET['end_date'] ?? date('Y-m-d');
        $schoolId = $_GET['school_id'] ?? null;

        $reportData = [];

        switch ($reportType) {
            case 'summary':
                $reportData = $this->generateSummaryReport($startDate, $endDate, $schoolId);
                break;
            case 'detailed':
                $reportData = $this->generateDetailedReport($startDate, $endDate, $schoolId);
                break;
            case 'absenteeism':
                $reportData = $this->generateAbsenteeismReport($startDate, $endDate, $schoolId);
                break;
        }

        $schools = $this->schoolModel->findAllActive();

        View::renderWithLayout('attendance/reports', [
            'title' => 'Attendance Reports',
            'reportType' => $reportType,
            'startDate' => $startDate,
            'endDate' => $endDate,
            'selectedSchoolId' => $schoolId,
            'reportData' => $reportData,
            'schools' => $schools
        ]);
    }

    /**
     * Generate summary report
     */
    private function generateSummaryReport(string $startDate, string $endDate, ?int $schoolId): array
    {
        return $this->attendanceModel->getRangeSummary($startDate, $endDate, $schoolId);
    }

    /**
     * Generate detailed report
     */
    private function generateDetailedReport(string $startDate, string $endDate, ?int $schoolId): array
    {
        return $this->attendanceModel->findByDateRange($startDate, $endDate, [
            'school_id' => $schoolId
        ]);
    }

    /**
     * Generate absenteeism report
     */
    private function generateAbsenteeismReport(string $startDate, string $endDate, ?int $schoolId): array
    {
        return $this->attendanceModel->getAbsenteeismLeaders($startDate, $endDate, $schoolId);
    }

    /**
     * Edit attendance record
     */
    public function edit(string $id): void
    {
        AuthController::requireAuth();

        $attendance = $this->attendanceModel->findByIdWithDetails((int)$id);

        if (!$attendance) {
            Session::flash('error', 'Attendance record not found');
            header('Location: /teacher-management-system/public/attendance');
            exit;
        }

        View::renderWithLayout('attendance/edit', [
            'title' => 'Edit Attendance',
            'pageTitle' => 'Edit Attendance',
            'attendance' => $attendance,
            'attendanceDate' => $attendance['attendance_date'],
        ]);
    }

    /**
     * Update attendance record
     */
    public function update(string $id): void
    {
        AuthController::requireAuth();

        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header('Location: /teacher-management-system/public/attendance');
            exit;
        }

        $data = [
            'status' => $_POST['status'] ?? '',
            'check_in_time' => $_POST['check_in_time'] ?? null,
            'check_out_time' => $_POST['check_out_time'] ?? null,
            'notes' => trim($_POST['notes'] ?? '')
        ];

        $success = $this->attendanceModel->update((int)$id, $data);

        if ($success) {
            Session::flash('success', 'Attendance record updated successfully');
        } else {
            Session::flash('error', 'Failed to update attendance record');
        }

        $date = $this->attendanceModel->findById((int)$id);
        $backDate = $date ? $date['attendance_date'] : date('Y-m-d');

        header('Location: /teacher-management-system/public/attendance?date=' . $backDate);
        exit;
    }
}
