<?php
namespace App\Controllers;

use App\Core\Controller;
use App\Core\Session;
use App\Core\Security;
use App\Models\User;
use App\Models\Entreprise;
use App\Models\Annonce;
use App\Models\Application;

class AdminController extends Controller
{
    public function __construct()
    {
        parent::__construct();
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
            
            $user = $this->userModel->login($email, $password);
            
            if ($user) {
                $this->session->set('admin_user', $user);
                header('Location: /admin/dashboard');
                exit;
            } else {
                $this->view('admin/login', [
                    'error' => 'Invalid credentials',
                    'csrfToken' => $this->security->generateCsrfToken()
                ]);
            }
        } else {
            $this->view('admin/login', [
                'csrfToken' => $this->security->generateCsrfToken()
            ]);
        }
    }
    
    public function dashboard()
    {
        if (!$this->session->get('admin_user')) {
            header('Location: /admin/login');
            exit;
        }
        
        $entreprises = Entreprise::all();
        $annonces = Annonce::all();
        $students = User::students()->get();
        $recentAnnonces = Annonce::active()->orderBy('created_at', 'desc')->limit(3)->get();
        $annonceStats = $this->getAnnonceStats();
        
        $this->view('admin/dashboard', [
            'entreprises' => $entreprises,
            'annonces' => $annonces,
            'students' => $students,
            'recentAnnonces' => $recentAnnonces,
            'annonceStats' => $annonceStats,
            'csrfToken' => $this->security->generateCsrfToken()
        ]);
    }
    
    public function annonces()
    {
        if (!$this->session->get('admin_user')) {
            header('Location: /admin/login');
            exit;
        }
        
        $annonces = Annonce::all();
        
        $this->view('admin/annonces', [
            'annonces' => $annonces,
            'csrfToken' => $this->security->generateCsrfToken()
        ]);
    }
    
    public function archivedAnnonces()
    {
        if (!$this->session->get('admin_user')) {
            header('Location: /admin/login');
            exit;
        }
        
        $annonces = Annonce::archived()->get();
        
        $this->view('admin/archived-annonces', [
            'annonces' => $annonces,
            'csrfToken' => $this->security->generateCsrfToken()
        ]);
    }
    
    public function createEntreprise()
    {
        if (!$this->session->get('admin_user')) {
            header('Location: /admin/login');
            exit;
        }
        
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $csrfToken = $_POST['_csrf'] ?? '';
            if (!$this->security->verifyCsrfToken($csrfToken)) {
                die('CSRF token validation failed');
            }
            
            $data = [
                'NAME' => $this->security->sanitize($_POST['name'] ?? ''),
                'secteur' => $this->security->sanitize($_POST['secteur'] ?? ''),
                'localisation' => $this->security->sanitize($_POST['localisation'] ?? ''),
                'email' => $this->security->sanitizeEmail($_POST['email'] ?? ''),
                'telephone' => $this->security->sanitize($_POST['telephone'] ?? '')
            ];
            
            if (Entreprise::create($data)) {
                header('Location: /admin/dashboard?success=entreprise_created');
                exit;
            } else {
                $this->view('admin/create-entreprise', [
                    'error' => 'Failed to create entreprise',
                    'csrfToken' => $this->security->generateCsrfToken()
                ]);
            }
        } else {
            $this->view('admin/create-entreprise', [
                'csrfToken' => $this->security->generateCsrfToken()
            ]);
        }
    }
    
    public function createAnnonce()
    {
        if (!$this->session->get('admin_user')) {
            header('Location: /admin/login');
            exit;
        }
        
        $entreprises = Entreprise::all();
        
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $csrfToken = $_POST['_csrf'] ?? '';
            if (!$this->security->verifyCsrfToken($csrfToken)) {
                die('CSRF token validation failed');
            }
            
            $data = [
                'titre' => $this->security->sanitize($_POST['titre'] ?? ''),
                'entreprise' => $this->security->sanitize($_POST['entreprise'] ?? ''),
                'type_contrat' => $this->security->sanitize($_POST['type_contrat'] ?? ''),
                'localisation' => $this->security->sanitize($_POST['localisation'] ?? ''),
                'description' => $this->security->sanitize($_POST['description'] ?? ''),
                'competences' => $this->security->sanitize($_POST['competences'] ?? ''),
                'entreprise_id' => $_POST['entreprise_id'] ?? ''
            ];
            
            if (Annonce::create($data)) {
                header('Location: /admin/dashboard?success=annonce_created');
                exit;
            } else {
                $this->view('admin/create-annonce', [
                    'error' => 'Failed to create annonce',
                    'entreprises' => $entreprises,
                    'csrfToken' => $this->security->generateCsrfToken()
                ]);
            }
        } else {
            $this->view('admin/create-annonce', [
                'entreprises' => $entreprises,
                'csrfToken' => $this->security->generateCsrfToken()
            ]);
        }
    }
    
    public function editAnnonce($id)
    {
        if (!$this->session->get('admin_user')) {
            header('Location: /admin/login');
            exit;
        }
        
        $annonce = Annonce::find($id);
        $entreprises = Entreprise::all();
        
        if (!$annonce) {
            header('Location: /admin/annonces');
            exit;
        }
        
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $csrfToken = $_POST['_csrf'] ?? '';
            if (!$this->security->verifyCsrfToken($csrfToken)) {
                die('CSRF token validation failed');
            }
            
            $data = [
                'titre' => $this->security->sanitize($_POST['titre'] ?? ''),
                'entreprise' => $this->security->sanitize($_POST['entreprise'] ?? ''),
                'type_contrat' => $this->security->sanitize($_POST['type_contrat'] ?? ''),
                'localisation' => $this->security->sanitize($_POST['localisation'] ?? ''),
                'description' => $this->security->sanitize($_POST['description'] ?? ''),
                'competences' => $this->security->sanitize($_POST['competences'] ?? '')
            ];
            
            $annonce = Annonce::find($id);
            if ($annonce) {
                $annonce->update($data);
                header('Location: /admin/annonces?success=annonce_updated');
                exit;
            } else {
                $this->view('admin/edit-annonce', [
                    'error' => 'Failed to update annonce',
                    'annonce' => $annonce,
                    'entreprises' => $entreprises,
                    'csrfToken' => $this->security->generateCsrfToken()
                ]);
            }
        } else {
            $this->view('admin/edit-annonce', [
                'annonce' => $annonce,
                'entreprises' => $entreprises,
                'csrfToken' => $this->security->generateCsrfToken()
            ]);
        }
    }
    
    public function archiveAnnonce($id)
    {
        if (!$this->session->get('admin_user')) {
            header('Location: /admin/login');
            exit;
        }
        
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $csrfToken = $_POST['_csrf'] ?? '';
            if (!$this->security->verifyCsrfToken($csrfToken)) {
                die('CSRF token validation failed');
            }
            
            $annonce = Annonce::find($id);
            if ($annonce) {
                $annonce->update(['deleted' => true]);
                header('Location: /admin/annonces?success=annonce_archived');
                exit;
            }
        }
        
        header('Location: /admin/annonces');
    }
    
    public function restoreAnnonce($id)
    {
        if (!$this->session->get('admin_user')) {
            header('Location: /admin/login');
            exit;
        }
        
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $csrfToken = $_POST['_csrf'] ?? '';
            if (!$this->security->verifyCsrfToken($csrfToken)) {
                die('CSRF token validation failed');
            }
            
            $annonce = Annonce::find($id);
            if ($annonce) {
                $annonce->update(['deleted' => false]);
                header('Location: /admin/archived-annonces?success=annonce_restored');
                exit;
            }
        }
        
        header('Location: /admin/archived-annonces');
    }
    
    public function students()
    {
        if (!$this->session->get('admin_user')) {
            header('Location: /admin/login');
            exit;
        }
        
        $students = User::students()->get();
        
        // Calculate statistics
        $totalStudents = $students->count();
        $promotions = $students->pluck('promotion')->unique()->count();
        $specializations = $students->pluck('specialisation')->unique()->count();
        
        $this->view('admin/students', [
            'students' => $students,
            'totalStudents' => $totalStudents,
            'promotions' => $promotions,
            'specializations' => $specializations,
            'csrfToken' => $this->security->generateCsrfToken()
        ]);
    }
    
    public function voirCandidatures($annonceId)
    {
        if (!$this->session->get('admin_user')) {
            header('Location: /admin/login');
            exit;
        }
        
        $annonce = Annonce::with('entreprise')->find($annonceId);
        if (!$annonce) {
            header('Location: /admin/annonces');
            exit;
        }
        
        $applications = Application::with('student')
            ->byAnnonce($annonceId)
            ->orderBy('created_at', 'desc')
            ->get();
        
        $this->view('admin/candidatures', [
            'annonce' => $annonce->toArray(),
            'applications' => $applications->toArray(),
            'csrfToken' => $this->security->generateCsrfToken()
        ]);
    }
    
    public function updateStatutCandidature()
    {
        if (!$this->session->get('admin_user')) {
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
        
        $applicationId = $this->security->sanitize($_POST['application_id'] ?? '');
        $status = $this->security->sanitize($_POST['status'] ?? '');
        
        if (empty($applicationId) || !is_numeric($applicationId)) {
            $this->json(['error' => 'Invalid application ID'], 400);
            return;
        }
        
        if (!in_array($status, ['pending', 'accepted', 'rejected'])) {
            $this->json(['error' => 'Invalid status'], 400);
            return;
        }
        
        try {
            $application = Application::find($applicationId);
            if (!$application) {
                $this->json(['error' => 'Application not found'], 404);
                return;
            }
            
            $application->update(['status' => $status]);
            
            $this->json(['success' => true, 'message' => 'Application status updated successfully']);
        } catch (\Throwable $e) {
            error_log('Update application status failed: ' . $e->getMessage());
            $this->json(['error' => 'Failed to update status', 'message' => $e->getMessage()], 500);
        }
    }
    
    public function downloadCv($applicationId)
    {
        if (!$this->session->get('admin_user')) {
            header('Location: /admin/login');
            exit;
        }
        
        $application = Application::find($applicationId);
        if (!$application || !$application->cv_path) {
            http_response_code(404);
            echo 'CV not found';
            exit;
        }
        
        $cvPath = __DIR__ . '/../../public/' . $application->cv_path;
        if (!file_exists($cvPath)) {
            http_response_code(404);
            echo 'CV file not found';
            exit;
        }
        
        header('Content-Type: application/pdf');
        header('Content-Disposition: attachment; filename="CV_' . $application->student->name . '.pdf"');
        header('Content-Length: ' . filesize($cvPath));
        readfile($cvPath);
        exit;
    }

    private function getAnnonceStats()
    {
        $activeCount = Annonce::active()->count();
        $archivedCount = Annonce::archived()->count();
        
        return [
            'active' => $activeCount,
            'archived' => $archivedCount,
            'total' => $activeCount + $archivedCount
        ];
    }
    
    public function logout()
    {
        $this->session->destroy();
        header('Location: /admin/login');
        exit;
    }
}
