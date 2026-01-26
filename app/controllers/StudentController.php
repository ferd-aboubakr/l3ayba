<?php

namespace App\Controllers;

use App\Core\Controller;
use App\Core\Security;
use App\Models\User;
use App\Models\Annonce;
use App\Models\Entreprise;
use App\Models\Application;

class StudentController extends Controller
{
    protected $annonceModel;
    protected $entrepriseModel;

    public function __construct()
    {
        parent::__construct();
        $this->annonceModel = new Annonce();
        $this->entrepriseModel = new Entreprise();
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
        
        $annonces = Annonce::with('entreprise')
            ->active()
            ->orderBy('created_at', 'desc')
            ->get();
            
        $entreprises = Entreprise::orderBy('NAME', 'asc')->get();
        
        // Get student's application status
        $studentId = $this->session->get('student_user')['id'];
        $studentApplications = Application::byStudent($studentId)->get();
        
        // Add application status to each annonce
        $annoncesWithStatus = $annonces->map(function ($annonce) use ($studentApplications) {
            $application = $studentApplications->firstWhere('annonce_id', $annonce->id);
            
            $annonce->can_apply = !$annonce->deleted && !$application;
            $annonce->has_applied = (bool) $application;
            $annonce->application_status = $application ? $application->status : 'available';
            $annonce->applied_offer_title = $application ? $annonce->titre : '';
            
            return $annonce;
        });
        
        $this->view('student/annonces', [
            'annonces' => $annoncesWithStatus->toArray(),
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

            $annonces = Annonce::search($query, $entrepriseFilter, $contratFilter)
                ->with('entreprise')
                ->orderBy('created_at', 'desc')
                ->get();

            $this->json($annonces->toArray());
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
        $motivation = $this->security->sanitize($_POST['motivation'] ?? '');
        $studentId = $this->session->get('student_user')['id'];

        if (empty($annonceId) || !is_numeric($annonceId)) {
            $this->json(['error' => 'Invalid annonce ID'], 400);
            return;
        }

        if (empty($motivation)) {
            $this->json(['error' => 'Motivation message is required'], 400);
            return;
        }

        try {
            // Check if annonce exists and is not archived
            $annonce = Annonce::find($annonceId);
            if (!$annonce || $annonce->deleted) {
                $this->json(['error' => 'Job offer not available or has been archived'], 404);
                return;
            }

            // Check if student already applied to this offer
            if (Application::hasApplied($studentId, $annonceId)) {
                $this->json(['error' => 'You have already applied to this offer'], 400);
                return;
            }

            // Check if student has already been accepted for any offer
            $hasAcceptedApplication = Application::where('student_id', $studentId)
                ->where('status', 'accepted')
                ->exists();
                
            if ($hasAcceptedApplication) {
                $this->json(['error' => 'You have already been accepted for an offer and cannot apply to more offers'], 400);
                return;
            }

            // Handle CV upload (optional)
            $cvPath = null;
            if (isset($_FILES['cv']) && $_FILES['cv']['error'] === UPLOAD_ERR_OK) {
                $cvPath = $this->handleCvUpload($_FILES['cv']);
                if (!$cvPath) {
                    $this->json(['error' => 'Failed to upload CV'], 400);
                    return;
                }
            }

            // Create application
            $application = Application::create([
                'student_id' => $studentId,
                'annonce_id' => $annonceId,
                'motivation' => $motivation,
                'cv_path' => $cvPath,
                'status' => 'pending'
            ]);

            if ($application) {
                $this->json(['success' => true, 'message' => 'Application submitted successfully']);
            } else {
                $this->json(['error' => 'Failed to submit application'], 500);
            }
        } catch (\Throwable $e) {
            error_log('Postuler failed: ' . $e->getMessage());
            $this->json(['error' => 'Application failed', 'message' => $e->getMessage()], 500);
        }
    }

    private function handleCvUpload($file)
    {
        // Validate file type
        $allowedTypes = ['application/pdf'];
        $finfo = finfo_open(FILEINFO_MIME_TYPE);
        $mimeType = finfo_file($finfo, $file['tmp_name']);
        finfo_close($finfo);

        if (!in_array($mimeType, $allowedTypes)) {
            return null;
        }

        // Validate file size (5MB max)
        $maxSize = 5 * 1024 * 1024; // 5MB
        if ($file['size'] > $maxSize) {
            return null;
        }

        // Generate secure filename
        $extension = pathinfo($file['name'], PATHINFO_EXTENSION);
        $filename = 'cv_' . uniqid() . '_' . time() . '.' . $extension;
        $uploadDir = __DIR__ . '/../../public/uploads/cv/';
        
        // Create directory if it doesn't exist
        if (!is_dir($uploadDir)) {
            mkdir($uploadDir, 0755, true);
        }

        $uploadPath = $uploadDir . $filename;
        
        if (move_uploaded_file($file['tmp_name'], $uploadPath)) {
            return 'uploads/cv/' . $filename;
        }

        return null;
    }

    public function mesCandidatures()
    {
        if (!$this->session->get('student_user')) {
            header('Location: /student/login');
            exit;
        }
        
        $studentId = $this->session->get('student_user')['id'];
        
        $applications = Application::with(['annonce.entreprise'])
            ->byStudent($studentId)
            ->orderBy('created_at', 'desc')
            ->get();
        
        $this->view('student/mes-candidatures', [
            'applications' => $applications->toArray(),
            'csrfToken' => $this->security->generateCsrfToken()
        ]);
    }

    public function logout()
    {
        $this->session->destroy();
        header('Location: /student/login');
        exit;
    }
}
