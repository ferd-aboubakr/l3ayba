<?php

namespace App\Models;

use App\Core\EloquentManager;

class User extends BaseModel
{
    protected $table = 'users';
    
    protected $fillable = [
        'name',
        'email',
        'password_hash',
        'promotion',
        'specialisation',
        'ROLE'
    ];
    
    protected $hidden = [
        'password_hash'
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
    
    public function findByEmail($email)
    {
        return static::where('email', $email)->first();
    }
    
    public function verifyPassword($password, $hash)
    {
        return password_verify($password, $hash);
    }
    
    public function login($email, $password)
    {
        $user = $this->findByEmail($email);
        
        if ($user && $this->verifyPassword($password, $user->password_hash) && $user->ROLE === 'apprenant') {
            return $user;
        }
        
        return false;
    }
    
    public function scopeStudents($query)
    {
        return $query->where('ROLE', 'apprenant');
    }
    
    public function scopeAdmins($query)
    {
        return $query->where('ROLE', 'admin');
    }
}
