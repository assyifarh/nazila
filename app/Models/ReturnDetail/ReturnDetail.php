<?php

namespace App\Models\ReturnDetail;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use App\Models\Return\ReturnModel as Returns;
use App\Models\Product\Product;

class ReturnDetail extends Model
{
    protected $table = 'return_details';
    protected $primaryKey = 'detail_id';

    protected $fillable = [
        'return_id',
        'product_id',
        'quantity',
        'price',
        'subtotal',
    ];

    public function retur()
    {
        return $this->belongsTo(Returns::class, 'return_id');
    }

    public function product()
    {
        return $this->belongsTo(Product::class, 'product_id');
    }
}
