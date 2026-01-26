<?php

namespace App\Models;

use App\Core\EloquentManager;

class Application extends BaseModel
{
    protected $table = 'applications';
    
    protected $fillable = [
        'student_id',
        'annonce_id',
        'motivation',
        'cv_path',
        'status'
    ];
    
    protected $casts = [
        'id' => 'integer',
        'student_id' => 'integer',
        'annonce_id' => 'integer',
        'created_at' => 'datetime',
        'updated_at' => 'datetime'
    ];
    
    public function __construct(array $attributes = [])
    {
        parent::__construct($attributes);
    }
    
    public function student()
    {
        return $this->belongsTo(User::class, 'student_id');
    }
    
    public function annonce()
    {
        return $this->belongsTo(Annonce::class, 'annonce_id');
    }
    
    public function scopeByStudent($query, $studentId)
    {
        return $query->where('student_id', $studentId);
    }
    
    public function scopeByAnnonce($query, $annonceId)
    {
        return $query->where('annonce_id', $annonceId);
    }
    
    public function scopePending($query)
    {
        return $query->where('status', 'pending');
    }
    
    public function scopeAccepted($query)
    {
        return $query->where('status', 'accepted');
    }
    
    public function scopeRejected($query)
    {
        return $query->where('status', 'rejected');
    }
    
    public static function hasApplied($studentId, $annonceId)
    {
        return static::where('student_id', $studentId)
                    ->where('annonce_id', $annonceId)
                    ->exists();
    }
    
    public static function hasAnyApplication($studentId)
    {
        return static::where('student_id', $studentId)->exists();
    }
}
