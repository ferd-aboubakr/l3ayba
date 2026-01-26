<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model as EloquentModel;
use Illuminate\Database\Eloquent\Factories\HasFactory;

abstract class BaseModel extends EloquentModel
{
    use HasFactory;
    
    protected $connection = 'default';
    
    /**
     * Disable timestamps if not needed
     */
    public $timestamps = true;
    
    /**
     * The name of the "created at" column.
     */
    const CREATED_AT = 'created_at';
    
    /**
     * The name of the "updated at" column.
     */
    const UPDATED_AT = 'updated_at';
    
    /**
     * The attributes that aren't mass assignable.
     */
    protected $guarded = [];
    
    /**
     * The attributes that should be hidden for arrays.
     */
    protected $hidden = [];
    
    /**
     * The attributes that should be cast.
     */
    protected $casts = [];
    
    /**
     * Boot the model
     */
    protected static function boot()
    {
        parent::boot();
        
        // Set default string length
        static::saving(function ($model) {
            foreach ($model->attributes as $key => $value) {
                if (is_string($value) && strlen($value) > 65535) {
                    $model->$key = substr($value, 0, 65535);
                }
            }
        });
    }
}
