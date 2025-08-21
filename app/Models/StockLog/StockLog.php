<?php

namespace App\Models\StockLog;

use Illuminate\Database\Eloquent\Model;
use App\Models\Product\Product;
use Illuminate\Support\Facades\DB;

class StockLog extends Model
{
    protected $table = 'stock_log';
    protected $primaryKey = 'log_id';
    // public $timestamps = true;

    protected $fillable = [
        'product_id',
        'change_type',
        'quantity_change',
        'date',
        'note',
        'activity_date',
    ];

    protected $casts = [
        'date' => 'datetime',
        'activity_date' => 'datetime',
    ];

    public function product()
    {
        return $this->belongsTo(Product::class, 'product_id');
    }

    public function handle($rootValue, array $args)
    {
        $input = $args['input'];

        // Pastikan quantity_change disesuaikan tanda nya
        if (isset($input['change_type']) && isset($input['quantity_change'])) {
            if (in_array(strtolower($input['change_type']), ['sale', 'return_out', 'adjustment_minus'])) {
                $input['quantity_change'] = -abs($input['quantity_change']); // pastikan minus
            } else {
                $input['quantity_change'] = abs($input['quantity_change']); // pastikan plus
            }
        }

        // Simpan log
        $stockLog = self::create($input);

        // Update stok di tabel products
        $product = Product::find($input['product_id']);
        if ($product) {
            $product->stock += $input['quantity_change']; // langsung + atau - sesuai tanda
            $product->save();
        }

        return $stockLog;
    }

    public function updateStockLog($rootValue, array $args)
    {
        return DB::transaction(function () use ($args) {
            $stockLog = self::findOrFail($args['log_id']);
            $product = Product::findOrFail($stockLog->product_id);

            // Balikkan stok lama
            $this->reverseStockChange($product, $stockLog->change_type, $stockLog->quantity_change);

            // Update log
            $stockLog->update($args['input']);

            // Terapkan stok baru
            $this->applyStockChange($product, $stockLog->change_type, $stockLog->quantity_change);
            $product->save();

            return $stockLog;
        });
    }

    public function deleteStockLog($rootValue, array $args)
    {
        return DB::transaction(function () use ($args) {
            $stockLog = self::findOrFail($args['log_id']);
            $product = Product::findOrFail($stockLog->product_id);

            // Balikkan stok saat log dihapus
            $this->reverseStockChange($product, $stockLog->change_type, $stockLog->quantity_change);
            $product->save();

            $stockLog->delete();

            return $stockLog;
        });
    }

    private function applyStockChange(Product $product, string $type, int $qty)
    {
        if ($type === 'purchase' || $type === 'return') {
            $product->stock += $qty;
        } elseif ($type === 'sale') {
            $product->stock -= $qty;
        }
    }

    private function reverseStockChange(Product $product, string $type, int $qty)
    {
        if ($type === 'purchase' || $type === 'return') {
            $product->stock -= $qty;
        } elseif ($type === 'sale') {
            $product->stock += $qty;
        }
    }

    public function scopeSearch($query, $search)
    {
        return $query->where(function($q) use ($search) {
            $q->where('note', 'like', "%$search%")
              ->orWhere('change_type', 'like', "%$search%")
              ->orWhereHas('product', function($q2) use ($search) {
                  $q2->where('product_name', 'like', "%$search%")
                     ->orWhere('product_code', 'like', "%$search%");
              });
        });
    }

}
