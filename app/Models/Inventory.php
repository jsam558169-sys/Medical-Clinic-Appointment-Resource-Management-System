<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Inventory extends Model
{
    use HasFactory;

    protected $fillable = [
        'item_name',
        'stock_level'
    ];

    public function appointments()
    {
        return $this->belongsToMany(Appointment::class, 'appointment_inventory')
            ->withPivot('quantity')
            ->withTimestamps();
    }
}
