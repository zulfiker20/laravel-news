<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Category;
use Illuminate\Support\Str;

class CategoryController extends Controller
{
    // Category List
    public function index()
    {
        $categories = Category::latest()->get();

        return view('admin.category.index', compact('categories'));
    }

    // Create Form
    public function create()
    {
        return view('admin.category.create');
    }

    // Store Category
    public function store(Request $request)
    {
        $validated = $request->validate([
            'category_name' => 'required|string|max:255',
        ]);
        $slug = Str::slug($request->category_name);
        $validated['category_slug'] = $slug;

        $category = new Category();
        $category->fill($validated);
        $category->save();

        return redirect()
            ->route('admin.category.index')
            ->with('success', 'Category created successfully.');
    }

    // Edit Form
    public function edit(string $id)
    {
        $category = Category::findOrFail($id);

        return view('admin.category.edit', compact('category'));
    }

    // Update Category
    public function update(Request $request, $id)
    {
        $category = Category::findOrFail($id);
        $validated = $request->validate([
            'category_name' => 'required|string|max:255',

        ]);
        $slug = Str::slug($request->category_name);
        $validated['category_slug'] = $slug;


        $category->fill($validated);
        $category->save();

        return redirect()
            ->route('admin.category.index')
            ->with('success', 'Category updated successfully.');
    }

    // Delete Category
    public function destroy(string $id)
    {
        $category = Category::findOrFail($id);

        $category->delete();

        return redirect()
            ->route('admin.category.index')
            ->with('success', 'Category deleted successfully.');
    }
    
}
