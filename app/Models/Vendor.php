<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Vendor extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'name',
        'status',
    ];

    public function contacts()
    {
        return $this->hasMany(VendorContact::class);
    }

    public function bookletEntries()
    {
        return $this->hasMany(BookletEntry::class);
    }
}