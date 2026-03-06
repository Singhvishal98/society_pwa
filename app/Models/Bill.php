<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Bill extends Model
{
    use HasFactory;

    protected $fillable = ['flat_id', 'billing_month', 'due_date', 'status', 'total_amount', 'late_fee_applied', 'document_path'];

    protected $casts = [
        'billing_month' => 'date',
        'due_date' => 'date',
        'late_fee_applied' => 'boolean',
    ];

    public function flat()
    {
        return $this->belongsTo(Flat::class);
    }

    public function billItems()
    {
        return $this->hasMany(BillItem::class);
    }

    public function payments()
    {
        return $this->hasMany(Payment::class);
    }

    public function getDocumentUrlAttribute()
    {
        return $this->document_path ? asset('storage/' . $this->document_path) : null;
    }
}
