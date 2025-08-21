<?php

namespace App\GraphQL\Mutations;

use App\Models\Transaction\Transaction;
use Illuminate\Support\Facades\Log;

class TransactionResolver
{
    public function create($_, array $args)
    {
        Log::info('DATA INPUT:', $args['input']);

        return Transaction::create($args['input']);
    }

    public function update($_, array $args)
    {
        $transaction = Transaction::findOrFail($args['transaction_id']);
        $transaction->update($args['input']);
        return $transaction;
    }

    public function delete($_, array $args)
    {
        $transaction = Transaction::findOrFail($args['transaction_id']);
        $transaction->delete();
        return $transaction;
    }
}
