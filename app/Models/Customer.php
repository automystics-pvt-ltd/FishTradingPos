<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Customer extends Model
{
    protected $fillable = [
        'name',
        'mobile',
        'aadhaar',
        'address',
        'reference',
        'place_id'
    ];

    public function place()
    {
        return $this->belongsTo(Place::class);
    }
}
