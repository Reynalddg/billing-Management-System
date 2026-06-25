<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;

class User extends Authenticatable
{
    use HasFactory;

    protected $primaryKey = 'user_id';
    public $timestamps = false;

    protected $fillable = [
        'first_name',
        'middle_name', 
        'last_name',
        'suffix',
        'contact_number',
        'email',
        'password',
        'role',
        'status',
        'date_archived'
    ];
    
      protected $hidden = [
        'password',
    ];

    public function payments() {
        return $this->hasMany(Payments::class, 'user_id');
    }

     public function installations()
    {
        return $this->hasMany(Installation::class, 'technician_id');
    }

    public function concerns()
    {
        return $this->hasMany(Concerns::class, 'technician_id');
    }

}