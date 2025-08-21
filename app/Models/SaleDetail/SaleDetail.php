<?php

namespace App\Models\SaleDetail;

use Illuminate\Database\Eloquent\Model;
use App\Models\Sale\Sale;
use App\Models\Product\Product;

class SaleDetail extends Model
{
    protected $table = 'sales_details';
    protected $primaryKey = 'detail_id';

    protected $fillable = [
        'sale_id',
        'product_id',
        'quantity',
        'price',
        // 'subtotal',
    ];

    protected $casts = [
        'quantity' => 'integer',
        'price' => 'float',
        'subtotal' => 'float',
    ];

    public function sale()
    {
        return $this->belongsTo(Sale::class, 'sale_id');
    }

    public function product()
    {
        return $this->belongsTo(Product::class, 'product_id');
    }

    // CREATE
    public function handle($_, array $args): SaleDetail
    {
        $input = $args['input'];

        // Pastikan numeric
        $quantity = (float) ($input['quantity'] ?? 0);
        $price = (float) ($input['price'] ?? 0);
        $input['subtotal'] = $quantity * $price;

        $saleDetail = self::create($input);

        // Refresh biar casts & value terbaru langsung terbaca
        return $saleDetail->refresh();
    }

    // UPDATE
    public function updateSaleDetail($_, array $args)
    {
        $saleDetail = SaleDetail::findOrFail($args['detail_id']);
        $input = $args['input'];

        $quantity = isset($input['quantity']) ? (float) $input['quantity'] : $saleDetail->quantity;
        $price = isset($input['price']) ? (float) $input['price'] : $saleDetail->price;
        $input['subtotal'] = $quantity * $price;

        $saleDetail->update($input);

        return $saleDetail->refresh();
    }

    // DELETE
    public function deleteSaleDetail($_, array $args)
    {
        $saleDetail = SaleDetail::findOrFail($args['detail_id']);
        $saleDetail->delete();
        return $saleDetail;
    }


}
