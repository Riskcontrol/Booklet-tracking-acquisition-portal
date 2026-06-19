<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class University extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'name',
        'abbreviation',
        'zone',
        'category',
    ];

    public function bookletEntries()
    {
        return $this->hasMany(BookletEntry::class);
    }
}