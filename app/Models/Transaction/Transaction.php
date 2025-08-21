<?php

namespace App\Models\Transaction;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\MorphTo;
use App\Models\User\User;
use Illuminate\Support\Facades\DB;

use Illuminate\Support\Facades\Log;

class Transaction extends Model
{
    protected $table = 'transactions';
    protected $primaryKey = 'transaction_id';

    protected $fillable = [
        'transaction_date',
        'user_id',
        'type',
        'amount',
        'description',
        'reference_id',
        'reference_type',
    ];

     protected $casts = [
        'transaction_date' => 'datetime',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    public $timestamps = true;

    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function reference()
    {
        return $this->morphTo(__FUNCTION__, 'reference_type', 'reference_id');
    }

    // protected static function booted()
    // {
    //     static::creating(function ($transaction) {
    //         Log::info('Creating Transaction input', $transaction->getAttributes());
    //     });
    // }

    public function handle($_, array $args): Transaction
{
    return DB::transaction(function () use ($args) {
        return Transaction::create($args['input']);
    });
}

public function updateTransaction($_, array $args): Transaction
{
    return DB::transaction(function () use ($args) {
        $transaction = Transaction::findOrFail($args['transaction_id']);
        $transaction->update($args['input']);
        return $transaction;
    });
}

public function deleteTransaction($_, array $args): Transaction
{
    return DB::transaction(function () use ($args) {
        $transaction = Transaction::findOrFail($args['transaction_id']);
        $transaction->delete();
        return $transaction;
    });
}
public function stats(): array {
    return [
        'totalIncome' => Transaction::where('type', 'income')->sum('amount'),
        'incomeToday' => Transaction::where('type', 'income')->whereDate('transaction_date', now())->sum('amount'),
    ];
}


}
