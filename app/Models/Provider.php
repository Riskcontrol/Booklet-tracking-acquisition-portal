<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Provider extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'name',
        'details',
    ];

    public function bookletEntries()
    {
        return $this->hasMany(BookletEntry::class);
    }
}