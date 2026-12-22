<?php

/**
 * Web Routes
 */

use App\Controllers\HomeController;
use App\Controllers\TeacherController;
use App\Controllers\SchoolController;
use App\Controllers\DeploymentController;
use App\Controllers\AuthController;

// Home
$router->get('/', [HomeController::class, 'index']);

// Authentication
$router->get('/login', [AuthController::class, 'showLogin']);
$router->post('/login', [AuthController::class, 'login']);
$router->get('/logout', [AuthController::class, 'logout']);

// Teachers
$router->get('/teachers', [TeacherController::class, 'index']);
$router->get('/teachers/create', [TeacherController::class, 'create']);
$router->post('/teachers/store', [TeacherController::class, 'store']);
$router->get('/teachers/{id}', [TeacherController::class, 'show']);
$router->get('/teachers/{id}/edit', [TeacherController::class, 'edit']);
$router->post('/teachers/{id}/update', [TeacherController::class, 'update']);
$router->post('/teachers/{id}/delete', [TeacherController::class, 'delete']);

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
