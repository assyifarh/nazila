<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Product\Product;
use App\Models\Category\Category;
use Nuwave\Lighthouse\Support\Contracts\GraphQLContext;

class ProductController extends Controller
{
    public function index()
    {
        $products = Product::orderBy('created_at', 'desc')->get();
        $categories = Category::orderBy('category_name')->get(); // tambahin ini
        return view('products.index-products', compact('products', 'categories'));
    }

    public function create()
    {
        $categories = Category::orderBy('category_name')->get();
        return view('products.create-products', compact('categories'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'product_name' => 'nullable|string|max:255',
            'category_id' => 'nullable|integer|exists:categories,category_id',
            'stock' => 'nullable|integer|min:0',
            'purchase_price' => 'nullable|numeric|min:0',
            'selling_price' => 'nullable|numeric|min:0',
            'wholesale_price' => 'required|numeric|min:0',
            'wholesale_min_quantity' => 'required|integer|min:1',
        ]);

        // Generate kode produk otomatis
        $lastProduct = Product::orderBy('product_id', 'desc')->first();
        $lastNumber = 0;
        if ($lastProduct && preg_match('/PRD(\d+)/', $lastProduct->product_code, $matches)) {
            $lastNumber = (int)$matches[1];
        }
        $newNumber = $lastNumber + 1;
        $validated['product_code'] = 'PRD' . str_pad($newNumber, 3, '0', STR_PAD_LEFT);

        // Simpan produk dengan product_code otomatis
        Product::create($validated);

        return redirect()->route('products.index')->with('success', 'Produk berhasil ditambahkan.');
    }

    public function edit($id)
    {
        $product = Product::findOrFail($id);
        $categories = Category::orderBy('category_name')->get(); // ambil semua kategori
        return view('products.edit-products', compact('product', 'categories'));
    }

    public function update(Request $request, $id)
    {
         $product = Product::findOrFail($id);

        $validated = $request->validate([
            'product_name' => 'required|string|max:255',
            'category_id' => 'required|integer|exists:categories,category_id',
            'stock' => 'nullable|integer|min:0',
            'purchase_price' => 'nullable|numeric|min:0',
            'selling_price' => 'nullable|numeric|min:0',
            'wholesale_price' => 'required|numeric|min:0',
            'wholesale_min_quantity' => 'required|integer|min:1',
        ]);

        $product->update($validated);

        return redirect()->route('products.index')->with('success', 'Produk berhasil diperbaharui.');
    }

    public function destroy($id)
    {
        $product = Product::findOrFail($id);
        $product->delete();

        return redirect()->route('products.index')->with('success', 'Produk berhasil dihapus.');
    }

    // GraphQL resolver
    public function products($root, array $args, GraphQLContext $context)
    {
        $query = Product::query();

        if (!empty($args['search'])) {
            $query->where(function($q) use ($args) {
                $q->where('product_code', 'like', '%' . $args['search'] . '%')
                  ->orWhere('product_name', 'like', '%' . $args['search'] . '%');
            });
        }

        return $query->get();
    }
}
