<?php

namespace App\Controllers;

use App\Core\Controller;
use App\Core\Security;
use App\Models\UserEloquent;
use App\Models\AnnonceEloquent;
use App\Models\EntrepriseEloquent;

class StudentControllerEloquent extends Controller
{
    protected $userModel;
    protected $annonceModel;
    protected $entrepriseModel;

    public function __construct()
    {
        parent::__construct();
        $this->userModel = new UserEloquent();
        $this->annonceModel = new AnnonceEloquent();
        $this->entrepriseModel = new EntrepriseEloquent();
    }

    public function login()
    {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $email = $_POST['email'] ?? '';
            $password = $_POST['password'] ?? '';

            if ($user = $this->userModel->login($email, $password)) {
                $this->session->set('student_user', $user);
                header('Location: /student/annonces');
                exit;
            }

            $this->view('student/login', [
                'error' => 'Invalid credentials',
                'csrfToken' => $this->security->generateCsrfToken()
            ]);
        } else {
            $this->view('student/login', [
                'csrfToken' => $this->security->generateCsrfToken()
            ]);
        }
    }

    public function register()
    {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $data = [
                'name' => $_POST['name'] ?? '',
                'email' => $_POST['email'] ?? '',
                'password' => $_POST['password'] ?? '',
                'promotion' => $_POST['promotion'] ?? '',
                'specialisation' => $_POST['specialisation'] ?? ''
            ];

            try {
                $this->userModel->create($data);
                header('Location: /student/login');
                exit;
            } catch (\Exception $e) {
                $this->view('student/register', [
                    'error' => 'Registration failed',
                    'csrfToken' => $this->security->generateCsrfToken()
                ]);
            }
        } else {
            $this->view('student/register', [
                'csrfToken' => $this->security->generateCsrfToken()
            ]);
        }
    }

    public function annonces()
    {
        if (!$this->session->get('student_user')) {
            header('Location: /student/login');
            exit;
        }
        
        $annonces = AnnonceEloquent::with('entreprise')
            ->active()
            ->orderBy('created_at', 'desc')
            ->get();
            
        $entreprises = EntrepriseEloquent::orderBy('NAME', 'asc')->get();
        
        $this->view('student/annonces', [
            'annonces' => $annonces->toArray(),
            'entreprises' => $entreprises->toArray(),
            'csrfToken' => $this->security->generateCsrfToken()
        ]);
    }

    public function search()
    {
        if (!$this->session->get('student_user')) {
            $this->json(['error' => 'Unauthorized'], 401);
        }

        try {
            $query = $_GET['q'] ?? '';
            $entrepriseFilter = $_GET['entreprise'] ?? '';
            $contratFilter = $_GET['contrat'] ?? '';

            $annonces = AnnonceEloquent::with('entreprise')
                ->search($query, $entrepriseFilter, $contratFilter)
                ->orderBy('created_at', 'desc')
                ->get();

            $this->json($annonces->toArray());
        } catch (\Throwable $e) {
            error_log('Student search failed: ' . $e->getMessage());
            $this->json(['error' => 'Search failed', 'message' => $e->getMessage()], 500);
        }
    }

    public function logout()
    {
        $this->session->destroy();
        header('Location: /student/login');
        exit;
    }
}
