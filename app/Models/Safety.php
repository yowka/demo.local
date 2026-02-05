<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Safety extends Model
{
    protected $table = 'safety';
    public $timestamps = false;
    protected $fillable = [
        'safety',

    ];
    public function partners()
    {
        return $this->hasMany(Partner::class, 'safety_id', 'id');
    }
}
