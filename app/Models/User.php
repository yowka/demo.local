<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class User extends Model
{
    protected $table = 'user';
    public $timestamps = false;
    protected $fillable = [
        'role_id',
        'login',
        'password',
    ];
    protected $primaryKey = 'role_id';
    public $incrementing = false;

    // Отношение к Role
    public function role()
    {
        return $this->belongsTo(Role::class, 'role_id', 'id');
    }
}
