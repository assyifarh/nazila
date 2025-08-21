<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Sale\Sale;
use App\Models\Customer\Customer;
use App\Models\User\User;
use App\Models\SaleDetail\SaleDetail;
use Nuwave\Lighthouse\Support\Contracts\GraphQLContext;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;

class SaleController extends Controller
{
    public function index()
    {
        $sales = Sale::with(['customer', 'user'])->orderBy('created_at', 'desc')->get();
        $customers = Customer::orderBy('name')->get();
        $users = User::orderBy('username')->get();

        return view('sales.index-sales', compact('sales', 'customers', 'users'));
    }

    // Halaman create
    public function create()
    {
        $customers = Customer::orderBy('name')->get();
        $users = User::orderBy('username')->get();

        return view('sales.create-sales', compact('customers', 'users'));
    }

    // Simpan sale baru
    public function store(Request $request)
{
    $validated = $request->validate([
        'customer_id'     => 'nullable|integer|exists:customers,customer_id',
        'date'            => 'nullable|date',
        'payment_status'  => 'nullable|in:paid,partial,unpaid',
        'paid_amount'     => 'nullable|numeric|min:0',
        'due_date'        => 'nullable|date',
        'sale_type'       => 'nullable|in:eceran,grosir',
        'payment_method'  => 'nullable|in:cash,transfer',
        'note'            => 'nullable|string',
        'items'           => 'required|array|min:1',
        'items.*.product_id' => 'required|integer|exists:products,product_id',
        'items.*.quantity'   => 'required|numeric|min:1',
        'items.*.price'      => 'required|numeric|min:0',
    ]);

    $sale = DB::transaction(function() use ($request) {
        $total = collect($request->items)->sum(fn($i) => $i['quantity'] * $i['price']);

        $sale = Sale::create([
            'customer_id'     => $request->customer_id,
            'user_id'         => Auth::user()->user_id,
            'date'            => $request->date,
            'total'           => $total,
            'paid_amount'     => $request->paid_amount ?? 0,
            'payment_status'  => $request->payment_status ?? 'unpaid',
            'due_date'        => $request->due_date ?? null,
            'sale_type'       => $request->sale_type ?? 'eceran',
            'payment_method'  => $request->payment_method ?? 'cash',
            'note'            => $request->note ?? null,
        ]);

        foreach($request->items as $item) {
            SaleDetail::create([
                'sale_id'    => $sale->sale_id,
                'product_id' => $item['product_id'],
                'quantity'   => $item['quantity'],
                'price'      => $item['price'],
                'subtotal'   => $item['quantity'] * $item['price'],
            ]);
        }

        return redirect()->route('sales.index')->with('success', 'Sale berhasil diperbarui.');
    });

    return response()->json([
        'success' => true,
        'message' => 'Sale berhasil ditambahkan.',
        'sale'    => $sale
    ]);
}


    // Halaman edit
    public function edit($id)
    {
        $sale = Sale::with('saleDetails')->findOrFail($id);
        $customers = Customer::orderBy('name')->get();
        $users = User::orderBy('username')->get();

        return view('sales.edit-sales', compact('sale', 'customers', 'users'));
    }

    // Update sale
    public function update(Request $request, $id)
    {
        $sale = Sale::findOrFail($id);

        $validated = $request->validate([
            'customer_id'     => 'nullable|integer|exists:customers,customer_id',
            'date'            => 'nullable|date',
            'payment_status'  => 'nullable|in:paid,partial,unpaid',
            'paid_amount'     => 'nullable|numeric|min:0',
            'due_date'        => 'nullable|date',
            'sale_type'       => 'nullable|in:eceran,grosir',
            'payment_method'  => 'nullable|in:cash,transfer',
            'note'            => 'nullable|string',
        ]);

        $sale->update($validated);

        return redirect()->route('sales.index')->with('success', 'Sale berhasil diperbarui.');
    }

    public function show($id)
    {
        $sale = Sale::with(['customer', 'user', 'saleDetails.product'])->findOrFail($id);
        return view('sales.detail-sales', compact('sale'));
    }

    // Hapus sale
    public function destroy($id)
    {
        $sale = Sale::findOrFail($id);
        $sale->delete();

        return redirect()->route('sales.index')->with('success', 'Sale berhasil dihapus.');
    }

    // GraphQL resolver dengan search
    public function sales($root, array $args, GraphQLContext $context)
    {
        $query = Sale::with(['customer', 'user', 'saleDetails.product']);

        if (!empty($args['customer_id'])) {
            $query->where('customer_id', $args['customer_id']);
        }

        if (!empty($args['user_id'])) {
            $query->where('user_id', $args['user_id']);
        }

        if (!empty($args['search'])) {
            $search = $args['search'];
            $query->whereHas('customer', function($q) use ($search) {
                $q->where('name', 'like', "%$search%");
            })->orWhereHas('user', function($q) use ($search) {
                $q->where('username', 'like', "%$search%");
            });
        }

        return $query->get();
    }
}
