<?php
namespace App\Controllers;

use App\Core\Controller;
use App\Core\Session;
use App\Core\Security;
use App\Models\Student;
use App\Models\Annonce;
use App\Models\Entreprise;
use App\Models\Application;

class StudentController extends Controller
{
    private $studentModel;
    private $annonceModel;
    private $entrepriseModel;
    private $applicationModel;
    
    public function __construct()
    {
        parent::__construct();
        $this->studentModel = new Student();
        $this->annonceModel = new Annonce();
        $this->entrepriseModel = new Entreprise();
        $this->applicationModel = new Application();
    }
    
    public function login()
    {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $csrfToken = $_POST['_csrf'] ?? '';
            if (!$this->security->verifyCsrfToken($csrfToken)) {
                die('CSRF token validation failed');
            }
            
            $email = $this->security->sanitizeEmail($_POST['email'] ?? '');
            $password = $_POST['password'] ?? '';
            
            $student = $this->studentModel->login($email, $password);
            
            if ($student) {
                $this->session->set('student_user', $student);
                header('Location: /student/annonces');
                exit;
            } else {
                $this->view('student/login', [
                    'error' => 'Invalid credentials',
                    'csrfToken' => $this->security->generateCsrfToken()
                ]);
            }
        } else {
            $this->view('student/login', [
                'csrfToken' => $this->security->generateCsrfToken()
            ]);
        }
    }
    
    public function register()
    {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $csrfToken = $_POST['_csrf'] ?? '';
            if (!$this->security->verifyCsrfToken($csrfToken)) {
                die('CSRF token validation failed');
            }
            
            $data = [
                'name' => $this->security->sanitize($_POST['name'] ?? ''),
                'email' => $this->security->sanitizeEmail($_POST['email'] ?? ''),
                'password' => $_POST['password'] ?? '',
                'promotion' => $this->security->sanitize($_POST['promotion'] ?? ''),
                'specialisation' => $this->security->sanitize($_POST['specialisation'] ?? '')
            ];
            
            if ($this->studentModel->create($data)) {
                header('Location: /student/login?success=registered');
                exit;
            } else {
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
        
        $annonces = $this->annonceModel->getActive();
        $entreprises = $this->entrepriseModel->getAll();
        
        $this->view('student/annonces', [
            'annonces' => $annonces,
            'entreprises' => $entreprises,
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

            $annonces = $this->annonceModel->search($query, $entrepriseFilter, $contratFilter);
            
            // Get student's application status
            $studentId = $this->session->get('student_user')['id'];
            $hasAnyApplication = $this->applicationModel->hasAnyApplication($studentId);
            $studentApplication = null;
            
            if ($hasAnyApplication) {
                $studentApplication = $this->applicationModel->getStudentApplication($studentId);
            }
            
            // Add application status to each annonce
            foreach ($annonces as &$annonce) {
                $annonce['can_apply'] = !$annonce['deleted'] && !$hasAnyApplication;
                $annonce['has_applied'] = $this->applicationModel->hasApplied($studentId, $annonce['id']);
                
                if ($hasAnyApplication) {
                    $annonce['application_status'] = 'other_applied';
                    $annonce['applied_offer_title'] = $studentApplication['titre'] ?? '';
                } elseif ($annonce['has_applied']) {
                    $annonce['application_status'] = 'applied';
                } else {
                    $annonce['application_status'] = 'available';
                }
            }

            $this->json($annonces);
        } catch (\Throwable $e) {
            error_log('Student search failed: ' . $e->getMessage());
            $this->json(['error' => 'Search failed', 'message' => $e->getMessage()], 500);
        }
    }
    
    public function postuler()
    {
        if (!$this->session->get('student_user')) {
            $this->json(['error' => 'Unauthorized'], 401);
            return;
        }

        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->json(['error' => 'Method not allowed'], 405);
            return;
        }

        $csrfToken = $_POST['_csrf'] ?? '';
        if (!$this->security->verifyCsrfToken($csrfToken)) {
            $this->json(['error' => 'CSRF token validation failed'], 403);
            return;
        }

        $annonceId = $this->security->sanitize($_POST['annonce_id'] ?? '');
        $studentId = $this->session->get('student_user')['id'];

        if (empty($annonceId) || !is_numeric($annonceId)) {
            $this->json(['error' => 'Invalid annonce ID'], 400);
            return;
        }

        try {
            // Check if annonce exists and is not archived
            $annonce = $this->annonceModel->findById($annonceId);
            if (!$annonce || $annonce['deleted']) {
                $this->json(['error' => 'Job offer not available or has been archived'], 404);
                return;
            }

            // Check if student already has any application
            if ($this->applicationModel->hasAnyApplication($studentId)) {
                $this->json(['error' => 'You have already applied to another offer. You can only apply to one offer at a time.'], 400);
                return;
            }

            // Check if already applied to this specific offer
            if ($this->applicationModel->hasApplied($studentId, $annonceId)) {
                $this->json(['error' => 'You have already applied to this offer'], 400);
                return;
            }

            // Create application
            $result = $this->applicationModel->create([
                'student_id' => $studentId,
                'annonce_id' => $annonceId,
                'status' => 'pending'
            ]);

            if ($result) {
                $this->json(['success' => true, 'message' => 'Application submitted successfully']);
            } else {
                $this->json(['error' => 'Failed to submit application'], 500);
            }
        } catch (\Throwable $e) {
            error_log('Postuler failed: ' . $e->getMessage());
            $this->json(['error' => 'Application failed', 'message' => $e->getMessage()], 500);
        }
    }
    
    public function logout()
    {
        $this->session->destroy();
        header('Location: /student/login');
        exit;
    }
}
