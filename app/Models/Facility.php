<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Facility extends Model
{
    use HasFactory;

    protected $fillable = [
        'society_id',
        'name',
        'description',
        'rules',
        'is_paid',
        'fee_amount',
    ];

    protected $casts = [
        'is_paid' => 'boolean',
        'fee_amount' => 'decimal:2',
    ];

    public function society()
    {
        return $this->belongsTo(Society::class);
    }

    public function bookings()
    {
        return $this->hasMany(FacilityBooking::class);
    }
}
