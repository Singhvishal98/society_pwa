<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Society extends Model
{
    use HasFactory;

    protected $fillable = ['name', 'address', 'registration_number'];

    public function wings()
    {
        return $this->hasMany(Wing::class);
    }
}
