<?php

namespace App\Models\PurchaseDetail;

use Illuminate\Database\Eloquent\Model;
use App\Models\Purchase\Purchase;
use App\Models\Product\Product;

class PurchaseDetail extends Model
{
    protected $primaryKey = 'detail_id';

    protected $fillable = [
        'purchase_id',
        'product_id',
        'quantity',
        'price',
        'subtotal',
    ];

    public $timestamps = true;

    public function purchase()
    {
        return $this->belongsTo(Purchase::class, 'purchase_id', 'purchase_id');
    }

    public function product()
    {
        return $this->belongsTo(Product::class, 'product_id');
    }
}
