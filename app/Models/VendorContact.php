<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class VendorContact extends Model
{
    protected $fillable = [
        'vendor_id',
        'phone',
        'email',
    ];

    public function vendor()
    {
        return $this->belongsTo(Vendor::class);
    }
}