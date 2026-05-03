<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Appointment extends Model
{
    use HasFactory;

    protected $fillable = [
        'patient_id',
        'doctor_id',
        'room_id',
        'appointment_date',
        'start_time',
        'end_time',
        'status',
        'total_fee'
    ];

    public function patient()
    {
        return $this->belongsTo(Patient::class);
    }
    public function doctor()
    {
        return $this->belongsTo(Doctor::class);
    }
    public function room()
    {
        return $this->belongsTo(Room::class);
    }
    public function transaction()
    {
        return $this->hasOne(Transaction::class);
    }

    public function items()
    {
        return $this->belongsToMany(Inventory::class, 'appointment_inventory')
            ->withPivot('quantity')
            ->withTimestamps();
    }
}
