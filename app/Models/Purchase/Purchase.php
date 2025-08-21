<?php

namespace App\Models\Purchase;

use Illuminate\Database\Eloquent\Model;
use App\Models\PurchaseDetail\PurchaseDetail;


class Purchase extends Model
{
     protected $primaryKey = 'purchase_id';

    protected $fillable = [
        'purchase_date',
        'supplier_name',
        'total_amount',
        'note',
    ];

    public $timestamps = true;

    public function details()
    {
        return $this->hasMany(PurchaseDetail::class, 'detail_id');
    }
}
