<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Payment extends Model
{
    protected $fillable = [
        'booklet_entry_id',
        'status',
        'amount',
        'reference_number',
        'payment_date',
        'confirmed_by',
    ];

    protected $casts = [
        'payment_date' => 'date',
    ];

    public function bookletEntry()
    {
        return $this->belongsTo(BookletEntry::class);
    }

    public function confirmedBy()
    {
        return $this->belongsTo(User::class, 'confirmed_by');
    }
}