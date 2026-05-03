<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Doctor extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'specialization',
        'clinic_schedule',
        'regular_rate',
        'specialized_rate',
        'status'
    ];

    public function appointments()
    {
        return $this->hasMany(Appointment::class);
    }
}
