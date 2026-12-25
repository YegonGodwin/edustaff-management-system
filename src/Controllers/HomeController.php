<?php

namespace App\Controllers;

use App\Core\View;
use App\Models\Teacher;
use App\Models\School;
use App\Models\Deployment;
use App\Models\Promotion;

/**
 * Home Controller
 */
class HomeController
{
    /**
     * Display admin dashboard
     */
    public function index(): void
    {
        AuthController::requireAuth();

        $teacherModel = new Teacher();
        $schoolModel = new School();
        $deploymentModel = new Deployment();

        // Core counts & breakdowns
        $teacherBreakdown = $teacherModel->countByStatusBreakdown();
        $teacherLevels = $teacherModel->countByLevel();
        $totalTeachers = array_sum($teacherBreakdown);
        $activeTeachers = $teacherBreakdown['active'];
        $unassignedTeachers = $teacherModel->countUnassignedActive();

        $schoolSummary = $schoolModel->getCapacitySummary();
        $schoolsByType = $schoolModel->countByType();
        $schoolStaffing = $schoolModel->getStaffingSnapshot(6);

        $deploymentBreakdown = $deploymentModel->countByStatusBreakdown();
        $totalDeployments = array_sum($deploymentBreakdown);
        $activeDeployments = $deploymentBreakdown['active'];
        $pendingDeployments = $deploymentBreakdown['pending'];
        $monthlyTrend = $deploymentModel->getMonthlyTrend(6);

        $pendingTransfers = $deploymentModel->countRelatedPending('transfer_requests');
        $pendingLeaves = $deploymentModel->countRelatedPending('leave_records');
        $pendingPromotions = (new Promotion())->countPending();
        $totalPendingActions = $pendingDeployments + $pendingTransfers + $pendingLeaves + $pendingPromotions;

        // Derived executive KPIs
        $deploymentRate = $activeTeachers > 0
            ? min(100, (int)round(($activeDeployments / $activeTeachers) * 100))
            : 0;
        $capacityUtilization = $schoolSummary['total_capacity'] > 0
            ? min(100, (int)round(($activeDeployments / $schoolSummary['total_capacity']) * 100))
            : 0;
        $activeTeacherRate = $totalTeachers > 0
            ? (int)round(($activeTeachers / $totalTeachers) * 100)
            : 0;
        $studentCapacityRatio = $schoolSummary['total_capacity'] > 0
            ? round($schoolSummary['total_students'] / $schoolSummary['total_capacity'], 1)
            : 0;

        $stats = [
            'total_teachers' => $totalTeachers,
            'active_teachers' => $activeTeachers,
            'on_leave_teachers' => $teacherBreakdown['on_leave'],
            'unassigned_teachers' => $unassignedTeachers,
            'total_schools' => $schoolSummary['active_schools'],
            'counties_count' => $schoolSummary['counties_count'],
            'total_students' => $schoolSummary['total_students'],
            'total_capacity' => $schoolSummary['total_capacity'],
            'total_deployments' => $totalDeployments,
            'active_deployments' => $activeDeployments,
            'pending_deployments' => $pendingDeployments,
            'pending_transfers' => $pendingTransfers,
            'pending_leaves' => $pendingLeaves,
            'pending_promotions' => $pendingPromotions,
            'total_pending_actions' => $totalPendingActions,
            'deployment_rate' => $deploymentRate,
            'capacity_utilization' => $capacityUtilization,
            'active_teacher_rate' => $activeTeacherRate,
            'student_capacity_ratio' => $studentCapacityRatio,
        ];

        $recentTeachers = $teacherModel->findRecent(6);
        $recentDeployments = $deploymentModel->findRecent(6);

        // Structured datasets for interactive charts
        $chartData = [
            'schoolsByType' => [
                'labels' => ['Primary', 'Secondary', 'High School', 'College', 'Mixed'],
                'counts' => [
                    $schoolsByType['primary']['count'],
                    $schoolsByType['secondary']['count'],
                    $schoolsByType['high_school']['count'],
                    $schoolsByType['college']['count'],
                    $schoolsByType['mixed']['count'],
                ],
                'capacity' => [
                    $schoolsByType['primary']['capacity'],
                    $schoolsByType['secondary']['capacity'],
                    $schoolsByType['high_school']['capacity'],
                    $schoolsByType['college']['capacity'],
                    $schoolsByType['mixed']['capacity'],
                ],
                'students' => [
                    $schoolsByType['primary']['students'],
                    $schoolsByType['secondary']['students'],
                    $schoolsByType['high_school']['students'],
                    $schoolsByType['college']['students'],
                    $schoolsByType['mixed']['students'],
                ],
            ],
            'monthlyTrend' => [
                'labels' => array_column($monthlyTrend, 'short'),
                'fullLabels' => array_column($monthlyTrend, 'label'),
                'values' => array_column($monthlyTrend, 'total'),
            ],
            'teacherLevels' => [
                'labels' => ['Primary', 'Secondary', 'High School', 'College'],
                'values' => [
                    $teacherLevels['primary'],
                    $teacherLevels['secondary'],
                    $teacherLevels['high_school'],
                    $teacherLevels['college'],
                ],
            ],
            'deploymentStatus' => [
                'labels' => ['Active', 'Pending', 'Completed', 'Cancelled'],
                'values' => [
                    $deploymentBreakdown['active'],
                    $deploymentBreakdown['pending'],
                    $deploymentBreakdown['completed'],
                    $deploymentBreakdown['cancelled'],
                ],
            ],
        ];

        // Hour-aware greeting
        $hour = (int)date('G');
        $greeting = $hour < 12 ? 'Good morning' : ($hour < 17 ? 'Good afternoon' : 'Good evening');

        View::renderWithLayout('home/index', [
            'title' => 'Dashboard - Teacher Management System',
            'pageTitle' => 'Dashboard',
            'activeNav' => 'dashboard',
            'useCharts' => true,
            'greeting' => $greeting,
            'stats' => $stats,
            'recentTeachers' => $recentTeachers,
            'recentDeployments' => $recentDeployments,
            'schoolStaffing' => $schoolStaffing,
            'chartData' => $chartData,
        ]);
    }
}
