<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Care extends Model
{
    protected $table = 'care';
    protected $fillable = [
        'levelHarder',
        'percentage',

    ];
    public $timestamps = false;
}
