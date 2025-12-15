<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Address extends Model
{
    protected $fillable = [
        'city',
        'street',
        'neighborhood',
        'alley',
        'side_street',
        'house_number',
        'floor',
        'unit',
        'complex',
    ];
}

