<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Bills extends Model
{
    protected $primaryKey = 'bill_id';
    public $timestamps = false;

    protected $fillable = [
        'payment_date',
        'billing_date',
        'due_date',
        'amount',
        'status',
        'payment_method',
        'reference_number',
        'client_id',
        'date_archived'
    ];

    public function client() {
        return $this->belongsTo(Clients::class, 'client_id');
    }
    public function payments() {
        return $this->hasMany(Payments::class, 'bill_id');
    }

    use HasFactory;
}
