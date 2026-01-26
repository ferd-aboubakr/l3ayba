<?php

namespace App\Models;

use App\Core\EloquentManager;

class Annonce extends BaseModel
{
    protected $table = 'annonces';
    
    protected $fillable = [
        'titre',
        'entreprise',
        'entreprise_id',
        'type_contrat',
        'localisation',
        'image',
        'description',
        'competences',
        'deleted'
    ];
    
    protected $casts = [
        'id' => 'integer',
        'entreprise_id' => 'integer',
        'deleted' => 'boolean',
        'created_at' => 'datetime',
        'updated_at' => 'datetime'
    ];
    
    public function __construct(array $attributes = [])
    {
        parent::__construct($attributes);
    }
    
    public function entreprise()
    {
        return $this->belongsTo(Entreprise::class, 'entreprise_id');
    }
    
    public function scopeActive($query)
    {
        return $query->where('deleted', false);
    }
    
    public function scopeArchived($query)
    {
        return $query->where('deleted', true);
    }
    
    public function scopeSearch($query, $searchTerm = '', $entrepriseId = '', $contratType = '')
    {
        if (!empty($searchTerm)) {
            $query->where(function ($q) use ($searchTerm) {
                $q->where('titre', 'LIKE', "%{$searchTerm}%")
                  ->orWhere('description', 'LIKE', "%{$searchTerm}%")
                  ->orWhere('competences', 'LIKE', "%{$searchTerm}%")
                  ->orWhereHas('entreprise', function ($subQuery) use ($searchTerm) {
                      $subQuery->where('NAME', 'LIKE', "%{$searchTerm}%");
                  });
            });
        }
        
        if (!empty($entrepriseId)) {
            $query->where('entreprise_id', $entrepriseId);
        }
        
        if (!empty($contratType)) {
            $query->where('type_contrat', $contratType);
        }
        
        return $query;
    }
}
