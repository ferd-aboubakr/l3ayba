<?php
namespace App\Controllers;

use App\Core\Controller;
use App\Core\Session;
use App\Core\Security;
use App\Models\User;

class AuthController extends Controller
{
    private $userModel;
    
    public function __construct()
    {
        parent::__construct();
        $this->userModel = new User();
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
        
        // Show login form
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
        
        $csrfToken = $_POST['_token'] ?? '';
        if (!$this->security->verifyCsrfToken($csrfToken)) {
            header('Location: /login?error=csrf');
            exit;
        }
        
        $email = $_POST['email'] ?? '';
        $password = $_POST['password'] ?? '';
        
        if (empty($email) || empty($password)) {
            header('Location: /login?error=empty');
            exit;
        }
        
        // Try to authenticate user
        $user = $this->userModel->findByEmail($email);
        
        if (!$user || !password_verify($password, $user['password_hash'])) {
            header('Location: /login?error=invalid');
            exit;
        }
        
        // Set session based on role
        if ($user['ROLE'] === 'admin') {
            $this->session->set('admin_user', [
                'id' => $user['id'],
                'name' => $user['name'],
                'email' => $user['email']
            ]);
            header('Location: /admin/dashboard');
        } elseif ($user['ROLE'] === 'apprenant') {
            $this->session->set('student_user', [
                'id' => $user['id'],
                'name' => $user['name'],
                'email' => $user['email'],
                'promotion' => $user['promotion'],
                'specialisation' => $user['specialisation']
            ]);
            header('Location: /student/annonces');
        } else {
            header('Location: /login?error=role');
            exit;
        }
        exit;
    }
    
    public function logout()
    {
        // Clear all sessions
        $this->session->destroy();
        
        header('Location: /login');
        exit;
    }
}
