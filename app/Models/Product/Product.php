<?php

namespace App\Models\Product;

use Illuminate\Database\Eloquent\Model;
use App\Models\Category\Category;
use App\Models\SaleDetail\SaleDetail;
use Nuwave\Lighthouse\Support\Contracts\GraphQLContext;

class Product extends Model
{
    protected $table = 'products';
    protected $primaryKey = 'product_id';

    protected $fillable = [
        'category_id',
        'product_name',
        'product_code',
        'stock',
        'purchase_price',
        'selling_price',
        'wholesale_price',
        'wholesale_min_quantity',
    ];

    protected $casts = [
        'stock' => 'integer',
        'purchase_price' => 'float',
        'selling_price' => 'float',
        'wholesale_price' => 'float',
        'wholesale_min_quantity' => 'integer',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    public function category()
    {
        return $this->belongsTo('App\Models\Category\Category', 'category_id', 'category_id');
    }

    // public function saleDetails()
    // {
    //     return $this->hasMany(\App\Models\SaleDetail\SaleDetail::class, 'product_id', 'product_id');
    // }

    public function scopeSearch($query, $term = null)
    {
        if ($term) {
        $query->where(function($q) use ($term) {
            $q->where('product_name', 'like', "%$term%")
              ->orWhere('product_code', 'like', "%$term%");
        });
        }
        return $query;
    }

     public function products($root, array $args)
    {
        $search = $args['search'] ?? null;
        return Product::with('category')->search($search)->get();
    }
}
