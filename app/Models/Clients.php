<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Clients extends Model
{
    protected $primaryKey = 'client_id';
        public $timestamps = false;

    protected $fillable = [
        'fullname',
        'contact_number',
        'port',
        'address',
        'area_id',
        'plan_id',
        'status',
        'balance',
        'reconnection_date',
        'date_registered',
        'date_archived'
    ];

    public function area()
    {
        return $this->belongsTo(Areas::class, 'area_id');
    }
    public function plan()
    {
        return $this->belongsTo(Plans::class, 'plan_id');
    }
    public function bills()
    {
        return $this->hasMany(Bills::class, 'client_id');
    }
    public function payments()
    {
        return $this->hasMany(Payments::class, 'client_id');
    }


    public function installations()
{
    return $this->hasMany(Installation::class, 'client_id');
}

public function concerns()
{
    return $this->hasMany(Concerns::class, 'client_id');
}

    use HasFactory;
}
