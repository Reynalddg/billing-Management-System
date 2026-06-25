<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Concerns extends Model
{
    use HasFactory;

     protected $primaryKey = 'concern_id';

        public $timestamps = false;

    protected $fillable = [
        'concerns',
        'status',
        'client_id',
        'user_id',
        'date_archived'
    ];

    // 🔗 Relationships
    public function client()
    {
        return $this->belongsTo(Clients::class, 'client_id');
    }

    public function technician()
    {
        return $this->belongsTo(User::class, 'user_id');
    }
}
