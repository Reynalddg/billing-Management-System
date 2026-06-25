<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Areas extends Model
{
    protected $primaryKey = 'area_id';
    public $timestamps = false;


    protected $fillable = [
        'area_name',
        'date_archived'
    ];

    public function client() {
        return $this->belongsTo(Clients::class, 'client_id');
    }

    use HasFactory;
}
