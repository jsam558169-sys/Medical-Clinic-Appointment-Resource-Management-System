<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Room extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'max_capacity',
        'is_available',
    ];

    public function appointments()
    {
        return $this->hasMany(Appointment::class);
    }

    public function currentAppointments()
    {
        return $this->hasMany(Appointment::class)
            ->where('status', 'Ongoing')
            ->with(['patient', 'doctor']);
    }
}
