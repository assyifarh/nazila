<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Transaction\Transaction;
use App\Models\User\User;
use Nuwave\Lighthouse\Support\Contracts\GraphQLContext;
use Illuminate\Support\Facades\DB;

class TransactionController extends Controller
{
    public function index()
    {
        $transactions = Transaction::with('user')
            ->orderBy('transaction_date', 'desc')
            ->get();
        $users = User::orderBy('username')->get();

        return view('transactions.index-transactions', compact('transactions', 'users'));
    }

    public function create()
    {
        $users = User::orderBy('username')->get();
        return view('transactions.create-transactions', compact('users'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'transaction_date' => 'required|date',
            'user_id'          => 'nullable|integer|exists:users,user_id',
            'type'             => 'required|in:income,expense',
            'amount'           => 'required|numeric|min:0',
            'description'      => 'required|string|max:255',
            'reference_id'     => 'nullable|integer',
            'reference_type'   => 'nullable|string|max:50',
        ]);

        Transaction::create($validated);

        return redirect()->route('transactions.index')
            ->with('success', 'Transaction berhasil ditambahkan.');
    }

    public function edit($id)
    {
        $transaction = Transaction::findOrFail($id);
        $users = User::orderBy('username')->get();
        return view('transactions.edit-transactions', compact('transaction', 'users'));
    }

    public function update(Request $request, $id)
    {
        $transaction = Transaction::findOrFail($id);

        $validated = $request->validate([
            'transaction_date' => 'required|date',
            'user_id'          => 'nullable|integer|exists:users,user_id',
            'type'             => 'required|in:income,expense',
            'amount'           => 'required|numeric|min:0',
            'description'      => 'required|string|max:255',
            'reference_id'     => 'nullable|integer',
            'reference_type'   => 'nullable|string|max:50',
        ]);

        $transaction->update($validated);

        return redirect()->route('transactions.index')
            ->with('success', 'Transaction berhasil diperbaharui.');
    }

    public function destroy($id)
    {
        $transaction = Transaction::findOrFail($id);
        $transaction->delete();

        return redirect()->route('transactions.index')
            ->with('success', 'Transaction berhasil dihapus.');
    }

    // GraphQL resolver
    public function transactions($root, array $args, GraphQLContext $context)
{
    $query = Transaction::with('user'); // relasi user

    if (!empty($args['search'])) {
        $query->where(function ($q) use ($args) {
            $q->where('description', 'like', '%' . $args['search'] . '%')
              ->orWhere('type', 'like', '%' . $args['search'] . '%');
        });
    }

    if (!empty($args['type']) && $args['type'] !== 'all') {
        $query->where('type', $args['type']);
    }

    $perPage = $args['count'] ?? 10;
    $page = $args['page'] ?? 1;

    // hitung total transaksi seluruh dataset
    $totalTransactions = $query->count();

    // urut berdasarkan tanggal terbaru
    $paginator = $query->orderBy('transaction_date', 'desc')
                       ->paginate($perPage, ['*'], 'page', $page);

    // tambahkan total global ke paginatorInfo supaya bisa nomor global
    $paginator->total_global = $query->count();

    return $paginator;
}

    public function stats(): array {
    return [
        'totalIncome' => Transaction::where('type', 'income')->sum('amount'),
        'incomeToday' => Transaction::where('type', 'income')->whereDate('transaction_date', now())->sum('amount'),
    ];
}

}
