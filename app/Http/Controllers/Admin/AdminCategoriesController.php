<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use Illuminate\Http\Request;

class AdminCategoriesController extends Controller
{
    public function index(){
        $categories = Category::where('id', '!=', '1')->latest()->paginate(10);
        return view('admin.categories.index', compact('categories'));
    }

    public function create(){
        return view('admin.categories.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => 'required',
            'slug' => 'required',
        ]);

        Category::create($data);

        return redirect()->route('categories.index');
    }

    public function edit(Category $category){
        return view('admin.categories.edit', compact('category'));
    }

    public function update(Request $request, Category $category)
    {
        $category->update(
            $request->validate([
                'name' => 'required',
                'slug' => 'required',
            ])
        );

        return redirect()->route('categories.index')->with('success', 'Category updated');
    }

    public function destroy(Category $category){
        $category->delete();
        return back();
    }

}
