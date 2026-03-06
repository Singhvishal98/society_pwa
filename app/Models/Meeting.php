<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Meeting extends Model
{
    use HasFactory;

    protected $fillable = [
        'society_id',
        'title',
        'description',
        'meeting_date',
        'meeting_link',
        'status',
    ];

    protected $casts = [
        'meeting_date' => 'datetime',
    ];

    public function society()
    {
        return $this->belongsTo(Society::class);
    }
}
