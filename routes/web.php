<?php

/**
 * Web Routes
 */

use App\Controllers\HomeController;
use App\Controllers\TeacherController;
use App\Controllers\TeacherPortalController;
use App\Controllers\SchoolController;
use App\Controllers\DeploymentController;
use App\Controllers\RequestController;
use App\Controllers\PromotionController;
use App\Controllers\AttendanceController;
use App\Controllers\PerformanceController;
use App\Controllers\ReportController;
use App\Controllers\AuthController;

// Home
$router->get('/', [HomeController::class, 'index']);

// Authentication
$router->get('/login', [AuthController::class, 'showLogin']);
$router->post('/login', [AuthController::class, 'login']);
$router->get('/logout', [AuthController::class, 'logout']);
$router->get('/account/change-password', [AuthController::class, 'showChangePassword']);
$router->post('/account/change-password', [AuthController::class, 'changePassword']);

// Teachers
$router->get('/teachers', [TeacherController::class, 'index']);
$router->get('/teachers/create', [TeacherController::class, 'create']);
$router->post('/teachers/store', [TeacherController::class, 'store']);
$router->get('/teachers/{id}', [TeacherController::class, 'show']);
$router->get('/teachers/{id}/edit', [TeacherController::class, 'edit']);
$router->post('/teachers/{id}/update', [TeacherController::class, 'update']);
$router->post('/teachers/{id}/delete', [TeacherController::class, 'delete']);
$router->post('/teachers/{id}/create-account', [TeacherController::class, 'createAccount']);
$router->post('/teachers/{id}/reset-password', [TeacherController::class, 'resetPassword']);

// Schools
$router->get('/schools', [SchoolController::class, 'index']);
$router->get('/schools/create', [SchoolController::class, 'create']);
$router->post('/schools/store', [SchoolController::class, 'store']);
$router->get('/schools/{id}', [SchoolController::class, 'show']);
$router->get('/schools/{id}/edit', [SchoolController::class, 'edit']);
$router->post('/schools/{id}/update', [SchoolController::class, 'update']);
$router->post('/schools/{id}/delete', [SchoolController::class, 'delete']);

// Deployments
$router->get('/deployments', [DeploymentController::class, 'index']);
$router->get('/deployments/create', [DeploymentController::class, 'create']);
$router->post('/deployments/store', [DeploymentController::class, 'store']);
$router->get('/deployments/{id}', [DeploymentController::class, 'show']);
$router->post('/deployments/{id}/update-status', [DeploymentController::class, 'updateStatus']);

// Request Approvals (admin queue for teacher leave & transfer requests)
$router->get('/requests', [RequestController::class, 'index']);
$router->post('/requests/leave/{id}/decision', [RequestController::class, 'decideLeave']);
$router->post('/requests/transfer/{id}/decision', [RequestController::class, 'decideTransfer']);

// Promotions (career progression, eligibility & approvals)
$router->get('/promotions', [PromotionController::class, 'index']);
$router->get('/promotions/eligible', [PromotionController::class, 'eligible']);
$router->get('/promotions/create', [PromotionController::class, 'create']);
$router->post('/promotions/store', [PromotionController::class, 'store']);
$router->get('/promotions/eligibility/{id}', [PromotionController::class, 'eligibilityJson']);
$router->get('/promotions/{id}', [PromotionController::class, 'show']);
$router->post('/promotions/{id}/decide', [PromotionController::class, 'decide']);
$router->post('/promotions/{id}/delete', [PromotionController::class, 'delete']);

// Attendance
$router->get('/attendance', [AttendanceController::class, 'index']);
$router->get('/attendance/mark', [AttendanceController::class, 'mark']);
$router->post('/attendance/store', [AttendanceController::class, 'store']);
$router->get('/attendance/teacher/{id}', [AttendanceController::class, 'teacherHistory']);
$router->get('/attendance/reports', [AttendanceController::class, 'reports']);
$router->get('/attendance/{id}/edit', [AttendanceController::class, 'edit']);
$router->post('/attendance/{id}/update', [AttendanceController::class, 'update']);

// Performance Evaluations
$router->get('/performance', [PerformanceController::class, 'index']);
$router->get('/performance/create', [PerformanceController::class, 'create']);
$router->post('/performance/store', [PerformanceController::class, 'store']);
$router->get('/performance/teacher/{id}', [PerformanceController::class, 'teacherHistory']);
$router->get('/performance/{id}', [PerformanceController::class, 'show']);
$router->get('/performance/{id}/edit', [PerformanceController::class, 'edit']);
$router->post('/performance/{id}/update', [PerformanceController::class, 'update']);
$router->post('/performance/{id}/delete', [PerformanceController::class, 'delete']);

// Reports & Analytics
$router->get('/reports', [ReportController::class, 'index']);
$router->get('/reports/teachers', [ReportController::class, 'teachers']);
$router->get('/reports/schools', [ReportController::class, 'schools']);
$router->get('/reports/deployments', [ReportController::class, 'deployments']);
$router->get('/reports/attendance', [ReportController::class, 'attendance']);
$router->get('/reports/performance', [ReportController::class, 'performance']);
$router->get('/reports/promotions', [ReportController::class, 'promotions']);
$router->get('/reports/analytics', [ReportController::class, 'analytics']);

// Schools
$router->get('/schools', [SchoolController::class, 'index']);
$router->get('/schools/create', [SchoolController::class, 'create']);
$router->post('/schools/store', [SchoolController::class, 'store']);
$router->get('/schools/{id}', [SchoolController::class, 'show']);
$router->get('/schools/{id}/edit', [SchoolController::class, 'edit']);
$router->post('/schools/{id}/update', [SchoolController::class, 'update']);
$router->post('/schools/{id}/delete', [SchoolController::class, 'delete']);

// Teacher Self-Service Portal
$router->get('/teacher/dashboard', [TeacherPortalController::class, 'dashboard']);
$router->get('/teacher/leave', [TeacherPortalController::class, 'leave']);
$router->post('/teacher/leave/store', [TeacherPortalController::class, 'storeLeave']);
$router->post('/teacher/leave/{id}/cancel', [TeacherPortalController::class, 'cancelLeave']);
$router->get('/teacher/transfers', [TeacherPortalController::class, 'transfers']);
$router->post('/teacher/transfers/store', [TeacherPortalController::class, 'storeTransfer']);
$router->post('/teacher/transfers/{id}/withdraw', [TeacherPortalController::class, 'withdrawTransfer']);
$router->get('/teacher/deployment', [TeacherPortalController::class, 'deployment']);
$router->get('/teacher/attendance', [TeacherPortalController::class, 'attendance']);
$router->get('/teacher/evaluations', [TeacherPortalController::class, 'evaluations']);
$router->get('/teacher/promotions', [TeacherPortalController::class, 'promotions']);
$router->post('/teacher/promotions/store', [TeacherPortalController::class, 'storePromotion']);
$router->post('/teacher/promotions/{id}/withdraw', [TeacherPortalController::class, 'withdrawPromotion']);
$router->get('/teacher/profile', [TeacherPortalController::class, 'profile']);
$router->post('/teacher/profile/update', [TeacherPortalController::class, 'updateProfile']);
