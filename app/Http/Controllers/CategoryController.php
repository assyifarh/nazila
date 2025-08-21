<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Category\Category;
use Nuwave\Lighthouse\Support\Contracts\GraphQLContext;

class CategoryController extends Controller
{
    public function index()
    {
        $categories = Category::orderBy('created_at', 'desc')->get();
        return view('categories.index-categories', compact('categories'));
    }

    public function create()
    {
        return view('categories.create-categories');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'category_name' => 'required|string|max:255',
        ]);

        Category::create($validated);

        return redirect('categories')->with('success', 'Kategori berhasil ditambahkan.');
    }

    public function edit($id)
    {
        $category = Category::findOrFail($id);
        return view('categories.edit-categories', compact('category'));
    }

    public function update(Request $request, $id)
    {
        $category = Category::findOrFail($id);

        $validated = $request->validate([
            'category_name' => 'required|string|max:255',
        ]);

        $category->update($validated);

        return redirect('categories')->with('success', 'Kategori berhasil diperbarui.');
    }

    public function destroy($id)
    {
        $category = Category::findOrFail($id);
        $category->delete();

        return redirect('categories')->with('success', 'Kategori berhasil dihapus.');
    }

    public function categories($root, array $args, GraphQLContext $context)
    {
        $query = Category::query();

        if (!empty($args['search'])) {
            $query->where('category_name', 'like', '%' . $args['search'] . '%');
        }

        return $query->get();
    }
}
