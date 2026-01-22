<?php
namespace App\Models;

use App\Core\Model;

class Application extends Model
{
    protected $table = 'applications';
    
    public function create($data)
    {
        $sql = "INSERT INTO {$this->table} (student_id, annonce_id, status, created_at) 
                VALUES (:student_id, :annonce_id, :status, CURRENT_TIMESTAMP)";
        
        $params = [
            'student_id' => $data['student_id'],
            'annonce_id' => $data['annonce_id'],
            'status' => $data['status'] ?? 'pending'
        ];
        
        return $this->db->query($sql, $params);
    }
    
    public function hasApplied($studentId, $annonceId)
    {
        $sql = "SELECT COUNT(*) as count FROM {$this->table} 
                WHERE student_id = :student_id AND annonce_id = :annonce_id";
        $stmt = $this->db->query($sql, ['student_id' => $studentId, 'annonce_id' => $annonceId]);
        $result = $stmt->fetch();
        return $result['count'] > 0;
    }
    
    public function hasAnyApplication($studentId)
    {
        $sql = "SELECT COUNT(*) as count FROM {$this->table} 
                WHERE student_id = :student_id";
        $stmt = $this->db->query($sql, ['student_id' => $studentId]);
        $result = $stmt->fetch();
        return $result['count'] > 0;
    }
    
    public function getStudentApplication($studentId)
    {
        $sql = "SELECT a.*, an.titre, e.NAME as entreprise_name 
                FROM {$this->table} a
                LEFT JOIN annonces an ON a.annonce_id = an.id
                LEFT JOIN entreprises e ON an.entreprise_id = e.id
                WHERE a.student_id = :student_id
                ORDER BY a.created_at DESC
                LIMIT 1";
        $stmt = $this->db->query($sql, ['student_id' => $studentId]);
        return $stmt->fetch();
    }
    
    public function getByStudent($studentId)
    {
        $sql = "SELECT a.*, an.titre, e.NAME as entreprise_name 
                FROM {$this->table} a
                LEFT JOIN annonces an ON a.annonce_id = an.id
                LEFT JOIN entreprises e ON an.entreprise_id = e.id
                WHERE a.student_id = :student_id
                ORDER BY a.created_at DESC";
        $stmt = $this->db->query($sql, ['student_id' => $studentId]);
        return $stmt->fetchAll();
    }
    
    public function getByAnnonce($annonceId)
    {
        $sql = "SELECT a.*, u.name as student_name, u.email as student_email, u.promotion
                FROM {$this->table} a
                LEFT JOIN users u ON a.student_id = u.id
                WHERE a.annonce_id = :annonce_id
                ORDER BY a.created_at DESC";
        $stmt = $this->db->query($sql, ['annonce_id' => $annonceId]);
        return $stmt->fetchAll();
    }
}
