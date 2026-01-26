<?php
namespace App\Controllers;

use App\Core\Controller;
use App\Core\Session;
use App\Core\Security;
use App\Models\User;

class AuthController extends Controller
{
    public function __construct()
    {
        parent::__construct();
    }
    
    public function login()
    {
        // If already logged in, redirect to appropriate dashboard
        if ($this->session->get('admin_user')) {
            header('Location: /admin/dashboard');
            exit;
        }
        
        if ($this->session->get('student_user')) {
            header('Location: /student/annonces');
            exit;
        }
        
        // Show unified login form
        $this->view('auth/login', [
            'csrfToken' => $this->security->generateCsrfToken(),
            'errors' => $_GET['error'] ?? null
        ]);
    }
    
    public function authenticate()
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header('Location: /login');
            exit;
        }
        
        $csrfToken = $_POST['_csrf'] ?? '';
        if (!$this->security->verifyCsrfToken($csrfToken)) {
            header('Location: /login?error=csrf');
            exit;
        }
        
        $email = $this->security->sanitize($_POST['email'] ?? '');
        $password = $_POST['password'] ?? '';
        
        if (empty($email) || empty($password)) {
            header('Location: /login?error=empty');
            exit;
        }
        
        try {
            // Use Eloquent User model directly
            $user = User::where('email', $email)->first();
            
            if (!$user || !password_verify($password, $user->password_hash)) {
                header('Location: /login?error=invalid');
                exit;
            }
            
            // Set session based on role
            if ($user->ROLE === 'admin') {
                $this->session->set('admin_user', [
                    'id' => $user->id,
                    'name' => $user->name,
                    'email' => $user->email
                ]);
                header('Location: /admin/dashboard');
            } elseif ($user->ROLE === 'apprenant') {
                $this->session->set('student_user', [
                    'id' => $user->id,
                    'name' => $user->name,
                    'email' => $user->email,
                    'promotion' => $user->promotion ?? null,
                    'specialisation' => $user->specialisation ?? null
                ]);
                header('Location: /student/annonces');
            } else {
                header('Location: /login?error=role');
                exit;
            }
            exit;
        } catch (\Throwable $e) {
            error_log('Authentication failed: ' . $e->getMessage());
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
