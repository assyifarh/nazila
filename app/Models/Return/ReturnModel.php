<?php

namespace App\Models\Return;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use App\Models\Customer\Customer;
use App\Models\Sale\Sale;
use App\Models\ReturnDetail\ReturnDetail;

class ReturnModel extends Model
{
    use HasFactory;

    protected $table = 'returns';
    protected $primaryKey = 'return_id';

    protected $fillable = [
        'sale_id',
        'customer_id',
        'return_date',
        'reason',
        'status',
    ];

    public function customer()
    {
        return $this->belongsTo(Customer::class, 'customer_id');
    }

    public function sale()
    {
        return $this->belongsTo(Sale::class, 'sale_id');
    }

    public function redetails()
    {
        return $this->hasMany(ReturnDetail::class, 'return_id');
    }
}
