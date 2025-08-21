<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Customer\Customer;
use App\Models\User\User;
use App\Models\Product\Product;
use Nuwave\Lighthouse\Support\Contracts\GraphQLContext;

class MasterResolverController extends Controller
{
    public function customers($root, array $args, GraphQLContext $context) {
        return Customer::orderBy('name')->get();
    }

    public function users($root, array $args, GraphQLContext $context) {
        return User::orderBy('username')->get();
    }

    public function products($root, array $args, GraphQLContext $context) {
        return Product::orderBy('product_name')->get();
    }
}
