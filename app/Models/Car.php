<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Car extends Model
{
    use HasFactory;

    protected $fillable = [
        'brand',
        'model',
        'year',
        'license_plate',
        'seats',
        'color',
        'daily_price',
        'image',
        'status',
        'location',
        'description',
        'transmission_id',
        'fuel_id',
    ];

    protected $casts = [
        'year' => 'integer',
        'seats' => 'integer',
        'daily_price' => 'integer',
        'transmission_id' => 'integer',
        'fuel_id' => 'integer',
    ];

    public function reservations()
    {
        return $this->hasMany(Reservation::class);
    }

    public function transmission()
    {
        return $this->belongsTo(Transmission::class);
    }

    public function fuel()
    {
        return $this->belongsTo(Fuel::class);
    }
}
