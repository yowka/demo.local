<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ProductCategory extends Model
{
    protected $table = 'productCategory';
    public $timestamps = false;
    protected $fillable = [
        'category',
        'ratio',
    ];
    public function products()
    {
        return $this->hasMany(Product::class, 'category_id', 'id');
    }
}
