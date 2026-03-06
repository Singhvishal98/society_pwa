<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Visitor extends Model
{
    use HasFactory;

    protected $fillable = [
        'society_id',
        'flat_id',
        'name',
        'phone',
        'purpose',
        'vehicle_no',
        'in_time',
        'out_time',
        'status',
    ];

    protected $casts = [
        'in_time' => 'datetime',
        'out_time' => 'datetime',
    ];

    public function society()
    {
        return $this->belongsTo(Society::class);
    }

    public function flat()
    {
        return $this->belongsTo(Flat::class);
    }
}
