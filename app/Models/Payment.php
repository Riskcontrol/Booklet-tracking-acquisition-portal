<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Payment extends Model
{
    protected $fillable = [
        'booklet_entry_id',
        'status',
        'requested_by',
        'requested_at',
        'paid_by',
        'paid_at',
    ];

    protected $casts = [
        'requested_at' => 'datetime',
        'paid_at'      => 'datetime',
    ];

    public function bookletEntry()
    {
        return $this->belongsTo(BookletEntry::class);
    }

    public function requestedBy()
    {
        return $this->belongsTo(User::class, 'requested_by');
    }

    public function paidBy()
    {
        return $this->belongsTo(User::class, 'paid_by');
    }
}