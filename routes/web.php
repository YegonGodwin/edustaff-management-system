<?php

/**
 * Web Routes
 */

use App\Controllers\HomeController;
use App\Controllers\TeacherController;
use App\Controllers\TeacherPortalController;
use App\Controllers\SchoolController;
use App\Controllers\DeploymentController;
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

// Teacher Self-Service Portal
$router->get('/teacher/dashboard', [TeacherPortalController::class, 'dashboard']);
$router->get('/teacher/leave', [TeacherPortalController::class, 'leave']);
$router->post('/teacher/leave/store', [TeacherPortalController::class, 'storeLeave']);
$router->post('/teacher/leave/{id}/cancel', [TeacherPortalController::class, 'cancelLeave']);
$router->get('/teacher/transfers', [TeacherPortalController::class, 'transfers']);
$router->post('/teacher/transfers/store', [TeacherPortalController::class, 'storeTransfer']);
$router->post('/teacher/transfers/{id}/withdraw', [TeacherPortalController::class, 'withdrawTransfer']);
$router->get('/teacher/deployment', [TeacherPortalController::class, 'deployment']);
$router->get('/teacher/evaluations', [TeacherPortalController::class, 'evaluations']);
$router->get('/teacher/profile', [TeacherPortalController::class, 'profile']);
$router->post('/teacher/profile/update', [TeacherPortalController::class, 'updateProfile']);
