<?php

namespace App\Models;

use App\Core\EloquentManager;

class EntrepriseEloquent extends BaseModel
{
    protected $table = 'entreprises';
    
    protected $fillable = [
        'NAME',
        'secteur',
        'localisation',
        'email',
        'telephone'
    ];
    
    protected $casts = [
        'id' => 'integer',
        'created_at' => 'datetime',
        'updated_at' => 'datetime'
    ];
    
    public function __construct(array $attributes = [])
    {
        parent::__construct($attributes);
        EloquentManager::getInstance();
    }
    
    public function annonces()
    {
        return $this->hasMany(AnnonceEloquent::class, 'entreprise_id');
    }
}
