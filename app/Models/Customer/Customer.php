<?php

namespace App\Models\Customer;

use Illuminate\Database\Eloquent\Model;
use App\Models\User\User;

class Customer extends Model
{
    protected $primaryKey = 'customer_id';
    // protected $table = 'customers';

    protected $fillable = [
        'user_id',
        'name',
        'phone',
        'address',
    ];

    protected $casts = [
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    public $timestamps = true;

    public function user()
    {
        return $this->belongsTo(User::class, 'user_id', 'user_id');
    }

}
