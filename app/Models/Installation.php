<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Installation extends Model
{
    use HasFactory;

     protected $primaryKey = 'installation_id';

    public $timestamps = false;

    protected $fillable = [
        'client_id',
        'address',
        'user_id',
        'installation_date',
        'date_installed',
        'status',
        'date_created',
        'date_archived'
    ];

    public function client()
    {
        return $this->belongsTo(Clients::class, 'client_id');
    }

    public function technician()
    {
        return $this->belongsTo(User::class, 'user_id');
    }
}
