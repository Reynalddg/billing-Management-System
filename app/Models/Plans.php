<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Plans extends Model
{
    protected $primaryKey = 'plan_id';
    public $timestamps = false;

    protected $fillable = [
        'plan_name',
        'speed',
        'price',
        'installation_fee',
        'description',
        'status',
        'date_archived'
    ];

    public function client() {
        return $this->belongsTo(Clients::class, 'client_id');
    }

    use HasFactory;
}
