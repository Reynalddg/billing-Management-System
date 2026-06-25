<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Payments extends Model
{
    protected $primaryKey = 'payment_id';
    public $timestamps = false;

    protected $fillable = [
        'payment_date',
        'payment_method',
        'reference_number',
        'user_id',
        'client_id',
        'bill_id',
        'date_archived'
    ];

    public function client()
    {
        return $this->belongsTo(Clients::class, 'client_id');
    }
    public function bill()
    {
        return $this->belongsTo(Bills::class, 'bill_id');
    }
    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }
    use HasFactory;
}
