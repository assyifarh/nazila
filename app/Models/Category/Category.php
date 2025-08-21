<?php

namespace App\Models\Category;

use Illuminate\Database\Eloquent\Model;

class Category extends Model
{
    protected $table = 'categories';
    protected $primaryKey = 'category_id';
    public $incrementing = true;

    protected $fillable = [
        'category_name',
    ];

    protected $casts = [
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    public function categories($root, array $args)
    {
        $query = Category::query();

        if (!empty($args['search'])) {
            $query->where('category_name', 'like', '%' . $args['search'] . '%');
        }

        return $query->orderBy('created_at')->get();
    }
}
