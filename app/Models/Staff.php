<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Staff extends Model
{
    use HasFactory;

    protected $fillable = [
        'society_id', 'name', 'role', 'phone', 'salary', 'is_active'
    ];

    protected $casts = [
        'is_active' => 'boolean',
        'salary' => 'decimal:2',
    ];

    public function society()
    {
        return $this->belongsTo(Society::class);
    }

    public function attendances()
    {
        return $this->hasMany(StaffAttendance::class);
    }
}
