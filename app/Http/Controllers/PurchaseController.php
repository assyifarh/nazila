<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Purchase\Purchase;
use App\Models\PurchaseDetail\PurchaseDetail;

class PurchaseController extends Controller
{
    public function index()
    {
        $purchases = Purchase::orderBy('created_at', 'desc')->get();
        return view('purchase.index-purchases', compact('purchases'));
    }

    public function create()
    {
        return view('purchase.create-purchases');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'purchase_date' => 'nullable|date',
            'supplier_name' => 'nullable|string|max:100',
            'total_amount' => 'nullable|numeric',
            'note' => 'nullable|string',
        ]);

        Purchase::create($validated);
        return redirect('purchases')->with('success', 'Purchase berhasil ditambahkan.');
    }

    public function edit($id)
    {
        $purchase = Purchase::findOrFail($id);
        return view('purchase.edit-purchases', compact('purchase'));
    }

    public function update(Request $request, $id)
    {
        $purchase = Purchase::findOrFail($id);
        $validated = $request->validate([
            'purchase_date' => 'nullable|date',
            'supplier_name' => 'nullable|string|max:100',
            'total_amount' => 'nullable|numeric',
            'note' => 'nullable|string',
        ]);
        $purchase->update($validated);
        return redirect('purchases')->with('success', 'Purchase berhasil diperbarui.');
    }

    public function destroy($id)
    {
        $purchase = Purchase::findOrFail($id);
        $purchase->delete();
        return redirect('purchases')->with('success', 'Purchase berhasil dihapus.');
    }

    // GraphQL resolver
    public function resolve($root, array $args)
    {
        $query = Purchase::query();

        if (!empty($args['search'])) {
            $query->where('supplier_name', 'like', "%{$args['search']}%");
        }

        return $query->orderBy('created_at', 'asc')->get();
    }
}
