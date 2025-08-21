<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\StockLog\StockLog;
use App\Models\Product\Product;
use Nuwave\Lighthouse\Support\Contracts\GraphQLContext;
use Illuminate\Support\Facades\DB;

class StockLogController extends Controller
{
    public function index()
    {
        $logs = StockLog::with('product')->orderBy('created_at', 'desc')->get();
        $products = Product::orderBy('product_name')->get();
        return view('stocklogs.index-stocklogs', compact('logs', 'products'));
    }

    public function create()
    {
        $products = Product::orderBy('product_name')->get();
        return view('stocklogs.create-stocklogs', compact('products'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'product_id' => 'required|integer|exists:products,product_id',
            'change_type' => 'required|in:purchase,sale,return,adjustment',
            'quantity_change' => 'required|integer|min:1',
            'note' => 'nullable|string',
            'date' => 'nullable|date',
        ]);

        $stockLog = StockLog::create($validated);

        // Update product stock
        if ($stockLog->product_id && $stockLog->change_type) {
            $product = Product::find($stockLog->product_id);
            if ($product) {
                switch ($stockLog->change_type) {
                    case 'purchase':
                    case 'return':
                        $product->stock += $stockLog->quantity_change;
                        break;
                    case 'sale':
                    case 'adjustment':
                        $product->stock -= $stockLog->quantity_change;
                        break;
                }
                $product->save();
            }
        }

        return redirect()->route('stocklogs.index')->with('success', 'Stock log berhasil ditambahkan.');
    }

    public function edit($id)
    {
        $log = StockLog::findOrFail($id);
        $products = Product::orderBy('product_name')->get();
        return view('stocklogs.edit-stocklogs', compact('log', 'products'));
    }

    public function update(Request $request, $id)
    {
        $log = StockLog::findOrFail($id);

        $validated = $request->validate([
            'product_id' => 'required|integer|exists:products,product_id',
            'change_type' => 'required|in:purchase,sale,return,adjustment',
            'quantity_change' => 'required|integer|min:1',
            'note' => 'nullable|string',
            'date' => 'nullable|date',
        ]);

        DB::transaction(function() use ($log, $validated) {
            // Reverse stock from old log
            $oldProduct = Product::find($log->product_id);
            if ($log->change_type === 'purchase' || $log->change_type === 'return') {
                $oldProduct->stock -= $log->quantity_change;
            } elseif ($log->change_type === 'sale' || $log->change_type === 'adjustment') {
                $oldProduct->stock += $log->quantity_change;
            }
            $oldProduct->save();

            // Update log
            $log->update([
                'product_id' => $validated['product_id'],
                'change_type' => $validated['change_type'],
                'quantity_change' => $validated['quantity_change'],
                'date' => $validated['date'] ?? $log->date,
                'note' => $validated['note'] ?? $log->note,
                'activity_date' => now(),
            ]);

            // Update stock for new log
            $newProduct = Product::find($validated['product_id']);
            if ($validated['change_type'] === 'purchase' || $validated['change_type'] === 'return') {
                $newProduct->stock += $validated['quantity_change'];
            } elseif ($validated['change_type'] === 'sale' || $validated['change_type'] === 'adjustment') {
                $newProduct->stock -= $validated['quantity_change'];
            }
            $newProduct->save();
        });

        return redirect()->route('stocklogs.index')->with('success', 'Stock log berhasil diperbaharui.');
    }

    public function destroy($id)
    {
        $log = StockLog::findOrFail($id);

        DB::transaction(function() use ($log) {
            // Reverse stock change before deleting
            $product = Product::find($log->product_id);
            if ($log->change_type === 'purchase' || $log->change_type === 'return') {
                $product->stock -= $log->quantity_change;
            } elseif ($log->change_type === 'sale' || $log->change_type === 'adjustment') {
                $product->stock += $log->quantity_change;
            }
            $product->save();

            $log->delete();
        });

        return redirect()->route('stocklogs.index')->with('success', 'Stock log berhasil dihapus.');
    }

    // GraphQL resolver
public function stockLogs($root, array $args, GraphQLContext $context)
{
    $query = StockLog::with('product');

    // Filter by search
    if (!empty($args['search'])) {
        $query->where(function ($q) use ($args) {
            $q->where('note', 'like', '%' . $args['search'] . '%')
              ->orWhere('change_type', 'like', '%' . $args['search'] . '%')
              ->orWhereHas('product', function ($q2) use ($args) {
                  $q2->where('product_name', 'like', '%' . $args['search'] . '%')
                     ->orWhere('product_code', 'like', '%' . $args['search'] . '%');
              });
        });
    }

    // Filter by change_type if provided
    if (!empty($args['change_type']) && $args['change_type'] !== 'all') {
        $query->where('change_type', $args['change_type']);
    }

    // Order & paginate (misal 10 per page)
    $perPage = 10;
    $page = $args['page'] ?? 1;
    return $query->orderBy('created_at', 'desc')->paginate($perPage, ['*'], 'page', $page);
}

}
