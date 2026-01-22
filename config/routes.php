
<?php
// config/routes.php

// Ensure $router is available from the scope where this is included
$router->get('', [App\Controllers\AuthController::class, 'login']);
$router->get('annonces', [App\Controllers\StudentController::class, 'annonces']);

// Unified Authentication routes
$router->get('login', [App\Controllers\AuthController::class, 'login']);
$router->post('login', [App\Controllers\AuthController::class, 'authenticate']);
$router->get('register', [App\Controllers\StudentController::class, 'register']);
$router->post('register', [App\Controllers\StudentController::class, 'register']);
$router->get('logout', [App\Controllers\AuthController::class, 'logout']);

// Admin routes
$router->get('admin/login', [App\Controllers\AuthController::class, 'login']);
$router->get('admin/dashboard', [App\Controllers\AdminController::class, 'dashboard']);
$router->get('admin/annonces', [App\Controllers\AdminController::class, 'annonces']);
$router->get('admin/archived-annonces', [App\Controllers\AdminController::class, 'archivedAnnonces']);
$router->post('admin/archive-annonce/{id}', [App\Controllers\AdminController::class, 'archiveAnnonce']);
$router->post('admin/restore-annonce/{id}', [App\Controllers\AdminController::class, 'restoreAnnonce']);
$router->get('admin/edit-annonce/{id}', [App\Controllers\AdminController::class, 'editAnnonce']);
$router->post('admin/edit-annonce/{id}', [App\Controllers\AdminController::class, 'editAnnonce']);
$router->get('admin/create-entreprise', [App\Controllers\AdminController::class, 'createEntreprise']);
$router->post('admin/create-entreprise', [App\Controllers\AdminController::class, 'createEntreprise']);
$router->get('admin/create-annonce', [App\Controllers\AdminController::class, 'createAnnonce']);
$router->post('admin/create-annonce', [App\Controllers\AdminController::class, 'createAnnonce']);
$router->get('admin/students', [App\Controllers\AdminController::class, 'students']);
$router->get('admin/logout', [App\Controllers\AuthController::class, 'logout']);

// Student routes
$router->get('student/login', [App\Controllers\AuthController::class, 'login']);
$router->get('student/register', [App\Controllers\StudentController::class, 'register']);
$router->post('student/register', [App\Controllers\StudentController::class, 'register']);
$router->get('student/annonces', [App\Controllers\StudentController::class, 'annonces']);
$router->get('student/search', [App\Controllers\StudentController::class, 'search']);
$router->post('student/postuler', [App\Controllers\StudentController::class, 'postuler']);
$router->get('student/logout', [App\Controllers\AuthController::class, 'logout']);
?>