<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PartnerType extends Model
{
    protected $table = 'partnerType';
    protected $fillable = [
        'type',

    ];
    public $timestamps = false;

    public function partners()
    {
        return $this->hasMany(Partner::class, 'type_id', 'id');
    }
}
