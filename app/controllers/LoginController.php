<?php
namespace App\Controllers;

use App\Core\Controller;
use App\Core\Session;
use App\Core\Security;

class LoginController extends Controller
{
    public function __construct()
    {
        parent::__construct();
    }
    
    public function login()
    {
        error_log("LoginController::login() called");
        
        // If already logged in, redirect to appropriate dashboard
        if ($this->session->get('admin_user')) {
            error_log("Admin user found, redirecting to dashboard");
            header('Location: /admin/dashboard');
            exit;
        }
        
        if ($this->session->get('student_user')) {
            error_log("Student user found, redirecting to annonces");
            header('Location: /student/annonces');
            exit;
        }
        
        error_log("Showing login form");
        
        // Show unified login form
        $this->view('auth/login', [
            'csrfToken' => $this->security->generateCsrfToken(),
            'errors' => $_GET['error'] ?? null
        ]);
        
        error_log("Login form rendered");
    }
    
    public function authenticate()
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header('Location: /login');
            exit;
        }
        
        error_log("Authentication attempt started");
        
        $csrfToken = $_POST['_csrf'] ?? '';
        error_log("CSRF token received: " . $csrfToken);
        
        if (!$this->security->verifyCsrfToken($csrfToken)) {
            error_log("CSRF token validation failed");
            header('Location: /login?error=csrf');
            exit;
        }
        
        $email = $this->security->sanitize($_POST['email'] ?? '');
        $password = $_POST['password'] ?? '';
        
        error_log("Email: " . $email);
        error_log("Password length: " . strlen($password));
        
        if (empty($email) || empty($password)) {
            error_log("Empty email or password");
            header('Location: /login?error=empty');
            exit;
        }
        
        try {
            error_log("Starting database query");
            
            // Use Eloquent to find user
            $user = \App\Models\User::where('email', $email)->first();
            error_log("Database connection obtained");
            
            $userData = $user ? $user->toArray() : null;
            
            error_log("User found: " . ($userData ? 'YES' : 'NO'));
            
            if ($userData) {
                error_log("User data: " . json_encode([
                    'id' => $userData['id'],
                    'email' => $userData['email'],
                    'ROLE' => $userData['ROLE']
                ]));
                
                error_log("Password verification starting");
                // Access password_hash directly from the user object
                $passwordValid = password_verify($password, $user->password_hash);
                error_log("Password valid: " . ($passwordValid ? 'YES' : 'NO'));
                
                if (!$passwordValid) {
                    error_log("Password verification failed");
                    header('Location: /login?error=invalid');
                    exit;
                }
            }
            
            if (!$userData || !password_verify($password, $user->password_hash)) {
                error_log("Authentication failed - invalid credentials");
                header('Location: /login?error=invalid');
                exit;
            }
            
            error_log("Authentication successful, setting session");
            
            // Set session based on role
            if ($userData['ROLE'] === 'admin') {
                $this->session->set('admin_user', [
                    'id' => $userData['id'],
                    'name' => $userData['name'],
                    'email' => $userData['email']
                ]);
                error_log("Admin session set, redirecting to dashboard");
                header('Location: /admin/dashboard');
            } elseif ($userData['ROLE'] === 'apprenant') {
                $this->session->set('student_user', [
                    'id' => $userData['id'],
                    'name' => $userData['name'],
                    'email' => $userData['email'],
                    'promotion' => $userData['promotion'] ?? null,
                    'specialisation' => $userData['specialisation'] ?? null
                ]);
                error_log("Student session set, redirecting to annonces");
                header('Location: /student/annonces');
            } else {
                error_log("Unknown role: " . $userData['ROLE']);
                header('Location: /login?error=role');
                exit;
            }
            exit;
        } catch (\Throwable $e) {
            error_log('Authentication failed: ' . $e->getMessage());
            error_log('Stack trace: ' . $e->getTraceAsString());
            header('Location: /login?error=server');
            exit;
        }
    }
    
    public function logout()
    {
        // Clear all sessions
        $this->session->destroy();
        
        header('Location: /login');
        exit;
    }
}
