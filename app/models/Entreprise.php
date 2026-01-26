<?php

namespace App\Models;

use App\Core\EloquentManager;

class Entreprise extends BaseModel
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
    }
    
    public function annonces()
    {
        return $this->hasMany(Annonce::class, 'entreprise_id');
    }
}
