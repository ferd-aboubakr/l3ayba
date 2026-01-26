<?php
// config/routes.php

// Ensure $router is available from the scope where this is included
$router->get('', [App\Controllers\LoginController::class, 'login']);
$router->get('login', [App\Controllers\LoginController::class, 'login']);
$router->post('login', [App\Controllers\LoginController::class, 'authenticate']);
$router->get('logout', [App\Controllers\LoginController::class, 'logout']);

// Admin routes
$router->get('admin/dashboard', [App\Controllers\AdminController::class, 'dashboard']);
$router->get('admin/logout', [App\Controllers\LoginController::class, 'logout']);
$router->get('admin/annonces', [App\Controllers\AdminController::class, 'annonces']);
$router->get('admin/candidatures/{annonceId}', [App\Controllers\AdminController::class, 'voirCandidatures']);
$router->get('admin/download-cv/{id}', [App\Controllers\AdminController::class, 'downloadCv']);
$router->get('admin/edit-annonce/{id}', [App\Controllers\AdminController::class, 'editAnnonce']);
$router->post('admin/edit-annonce/{id}', [App\Controllers\AdminController::class, 'editAnnonce']);
$router->post('admin/archive-annonce/{id}', [App\Controllers\AdminController::class, 'archiveAnnonce']);
$router->get('admin/create-entreprise', [App\Controllers\AdminController::class, 'createEntreprise']);
$router->post('admin/create-entreprise', [App\Controllers\AdminController::class, 'createEntreprise']);
$router->get('admin/create-annonce', [App\Controllers\AdminController::class, 'createAnnonce']);
$router->post('admin/create-annonce', [App\Controllers\AdminController::class, 'createAnnonce']);
$router->get('admin/students', [App\Controllers\AdminController::class, 'students']);
$router->post('admin/update-statut-candidature', [App\Controllers\AdminController::class, 'updateStatutCandidature']);

// Student routes
$router->get('student/register', [App\Controllers\StudentController::class, 'register']);
$router->post('student/register', [App\Controllers\StudentController::class, 'register']);
$router->get('student/annonces', [App\Controllers\StudentController::class, 'annonces']);
$router->get('student/logout', [App\Controllers\LoginController::class, 'logout']);
$router->get('student/search', [App\Controllers\StudentController::class, 'search']);
$router->get('student/mes-candidatures', [App\Controllers\StudentController::class, 'mesCandidatures']);
$router->post('student/postuler', [App\Controllers\StudentController::class, 'postuler']);
?>