<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class BookletEntry extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'university_id',
        'session',
        'session_year',
        'convocation',
        'degree_level',
        'booklet_link',
        'vendor_id',
        'upload_status',
        'date_acquired',
        'remarks',
        'created_by',
        'updated_by',
    ];

    protected $casts = [
        'date_acquired' => 'date',
    ];

    public function university()
    {
        return $this->belongsTo(University::class);
    }

    public function vendor()
    {
        return $this->belongsTo(Vendor::class);
    }

    public function payment()
    {
        return $this->hasOne(Payment::class);
    }

    public function createdBy()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function updatedBy()
    {
        return $this->belongsTo(User::class, 'updated_by');
    }
}