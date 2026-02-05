<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Partner extends Model
{
    protected $table = 'partners';
    protected $fillable = [
        'name',
        'contact',
        'email',
        'number',
        'adress',
        'INN',
        'safety_id',
        'type_id',
    ];
    public $timestamps = false;

    public function safety()
    {
        return $this->belongsTo(Safety::class, 'safety_id', 'id');
    }

    public function type()
    {
        return $this->belongsTo(PartnerType::class, 'type_id', 'id');
    }
}
