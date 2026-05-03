<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Transaction extends Model
{
    use HasFactory;

    protected $fillable = [
        'appointment_id',
        'amount',
        'payment_status',
        'payment_method'
    ];

    public function appointment()
    {
        return $this->belongsTo(Appointment::class);
    }
}
