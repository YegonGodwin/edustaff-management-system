<?php

namespace App\Controllers;

use App\Core\View;
use App\Models\Teacher;
use App\Models\School;
use App\Models\Deployment;

/**
 * Home Controller
 */
class HomeController
{
    /**
     * Display dashboard
     */
    public function index(): void
    {
        AuthController::requireAuth();

        // Get statistics
        $teacherModel = new Teacher();
        $schoolModel = new School();
        $deploymentModel = new Deployment();

        $stats = [
            'total_teachers' => $teacherModel->count(),
            'active_teachers' => $teacherModel->countByStatus('active'),
            'total_schools' => $schoolModel->count(),
            'active_deployments' => $deploymentModel->countByStatus('active'),
            'pending_deployments' => $deploymentModel->countByStatus('pending')
        ];

        // Get recent activities
        $recentTeachers = $teacherModel->findRecent(5);
        $recentDeployments = $deploymentModel->findRecent(5);

        View::renderWithLayout('home/index', [
            'title' => 'Dashboard - Teacher Management System',
            'stats' => $stats,
            'recentTeachers' => $recentTeachers,
            'recentDeployments' => $recentDeployments
        ]);
    }
}
