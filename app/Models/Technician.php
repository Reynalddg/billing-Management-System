<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Technician extends Model
{
    use HasFactory;

    protected $primaryKey = 'technician_id';

    public $timestamps = false;

    protected $fillable = [
        'first_name',
        'middle_name',
        'last_name',
        'suffix',
        'contact_number',
        'status',
        'date_created',
        'date_archived'
    ];

    public function installations()
    {
        return $this->hasMany(Installation::class, 'technician_id');
    }

    public function concerns()
    {
        return $this->hasMany(User::class, 'user_id');
    }
}
