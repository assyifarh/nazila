<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Customer\Customer;
use App\Models\User\User;
use Nuwave\Lighthouse\Support\Contracts\GraphQLContext;


class CustomerController extends Controller
{
    public function index()
    {
        $customers = Customer::orderBy('created_at', 'desc')->get();
        $users = User::orderBy('username')->get();
        return view('customers.index-customers', compact('customers', 'users'));
    }

    // Halaman create customer
    public function create()
    {
        $users = User::orderBy('username')->get();
        return view('customers.create-customers', compact('users'));
    }

    // Simpan customer baru
    public function store(Request $request)
    {
        $validated = $request->validate([
            'user_id' => 'nullable|integer',
            'name' => 'required|string|max:100',
            'phone' => 'nullable|string|max:50',
            'address' => 'nullable|string',
        ]);

        Customer::create($validated);

        return redirect('customers')->with('success', 'Customer berhasil ditambahkan.');
    }

    // Halaman edit customer
    public function edit($id)
    {
        $customer = Customer::findOrFail($id);
        $users = User::orderBy('username')->get();
        return view('customers.edit-customers', compact('customer', 'users'));
    }

    // Update customer
    public function update(Request $request, $id)
    {
        $customer = Customer::findOrFail($id);

        $validated = $request->validate([
            'user_id' => 'nullable|integer',
            'name' => 'required|string|max:100',
            'phone' => 'nullable|string|max:50',
            'address' => 'nullable|string',
        ]);

        $customer->update($validated);

        return redirect('customers')->with('success', 'Customer berhasil diperbarui.');
    }

    // Hapus customer
    public function destroy($id)
    {
        $customer = Customer::findOrFail($id);
        $customer->delete();

        return redirect('customers')->with('success', 'Customer berhasil dihapus.');
    }

    // Query GraphQL untuk customer
    public function customers($root, array $args)
    {
        $query = Customer::query();

        if (!empty($args['search'])) {
            $search = $args['search'];
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%$search%")
                  ->orWhere('phone', 'like', "%$search%")
                  ->orWhere('address', 'like', "%$search%");
            });
        }

        return $query->with('user')->get();
    }
}
