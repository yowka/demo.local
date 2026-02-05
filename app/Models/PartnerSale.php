<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PartnerSale extends Model
{
    protected $table = 'partnerSales';
    protected $fillable = [
        'partner_id',
        'product_id',
        'amount',
        'dateDelivery',

    ];
    public $timestamps = false;

    public function partner()
    {
        return $this->belongsTo(Partner::class, 'partner_id', 'id');
    }

    public function product()
    {
        return $this->belongsTo(Product::class, 'product_id', 'id');
    }
}
