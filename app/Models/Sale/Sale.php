<?php

namespace App\Models\Sale;

use Illuminate\Database\Eloquent\Model;
use App\Models\Customer\Customer;
use App\Models\User\User;
use App\Models\SaleDetail\SaleDetail;
use App\Models\ReturnModel\ReturnModel;

class Sale extends Model
{
    protected $table = 'sales';
    protected $primaryKey = 'sale_id';

    protected $fillable = [
        'customer_id',
        'user_id',
        'date',
        'total',
        'payment_status',
        'paid_amount',
        'due_date',
        'sale_type',
        'payment_method',
        'note',
    ];

    public function customer()
    {
        return $this->belongsTo(Customer::class, 'customer_id');
    }

    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function saleDetails()
    {
        return $this->hasMany(SaleDetail::class, 'detail_id',);
    }

}
