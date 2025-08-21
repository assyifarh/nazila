<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\PurchaseDetail\PurchaseDetail;
use App\Models\Purchase\Purchase;
use App\Models\Product\Product;
use Nuwave\Lighthouse\Support\Contracts\GraphQLContext;

class PurchaseDetailController extends Controller
{
    public function index()
    {
        $details = PurchaseDetail::with(['purchase', 'product'])
            ->orderBy('created_at', 'desc')
            ->get();

        $purchases = Purchase::orderBy('created_at', 'desc')->get();
        $products = Product::orderBy('product_name')->get();

        return view('purdetail.index-purdetail', compact('details', 'purchases', 'products'));
    }

    public function create()
    {
        $purchases = Purchase::orderBy('created_at', 'desc')->get();
        $products = Product::orderBy('product_name')->get();

        return view('purdetail.create-purdetail', compact('purchases', 'products'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'purchase_id' => 'required|integer|exists:purchases,purchase_id',
            'product_id' => 'required|integer|exists:products,product_id',
            'quantity'   => 'required|integer|min:1',
            'price'      => 'required|numeric|min:0',
        ]);

        // subtotal otomatis dihitung oleh DB (STORED GENERATED)
        PurchaseDetail::create($validated);

        return redirect()->route('purchasedetail.index')->with('success', 'Detail pembelian berhasil ditambahkan.');
    }

    public function edit($id)
    {
        $detail = PurchaseDetail::findOrFail($id);
        $purchases = Purchase::orderBy('created_at', 'desc')->get();
        $products = Product::orderBy('product_name')->get();

        return view('purdetail.edit-purdetail', compact('detail', 'purchases', 'products'));
    }

    public function update(Request $request, $id)
    {
        $detail = PurchaseDetail::findOrFail($id);

        $validated = $request->validate([
            'purchase_id' => 'required|integer|exists:purchases,purchase_id',
            'product_id'  => 'required|integer|exists:products,product_id',
            'quantity'    => 'required|integer|min:1',
            'price'       => 'required|numeric|min:0',
        ]);

        $detail->update($validated);

        return redirect()->route('purchasedetail.index')->with('success', 'Detail pembelian berhasil diperbarui.');
    }

    public function destroy($id)
    {
        $detail = PurchaseDetail::findOrFail($id);
        $detail->delete();

        return redirect()->route('purchasedetail.index')->with('success', 'Detail pembelian berhasil dihapus.');
    }

    // GraphQL resolver
    public function purchaseDetails($root, array $args, GraphQLContext $context)
    {
        $query = PurchaseDetail::with(['purchase', 'product']);

    if (!empty($args['purchase_id'])) {
        $query->where('purchase_id', $args['purchase_id']);
    }

    if (!empty($args['product_id'])) {
        $query->where('product_id', $args['product_id']);
    }

    if (!empty($args['search'])) {
        $search = $args['search'];
        $query->whereHas('product', function($q) use ($search) {
            $q->where('product_name', 'like', "%$search%");
        })->orWhereHas('purchase', function($q) use ($search) {
            $q->where('supplier_name', 'like', "%$search%");
        });
    }

    return $query->get();
    }

}
