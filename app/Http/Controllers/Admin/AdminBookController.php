<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Author;
use App\Models\Book;
use App\Models\Category;
use Illuminate\Http\Request;

class AdminBookController extends Controller
{
    public function index()
    {
        $books = Book::latest()->paginate(10);
        return view('admin.books.index', compact('books'));
    }

    public function create()
    {
        return view('admin.books.create', [
            'authors' => Author::orderBy('name')->get(),
            'categories' => Category::where('id', '!=', '1')->orderBy('name')->get(),
        ]);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'title'       => 'required|string|max:255',
            'price'       => 'required|numeric|min:0',
            'stock'       => 'required|integer|min:0',
            'description' => 'nullable|string',
            'author_id'   => 'required|exists:authors,id',
            'category_id' => 'required|exists:categories,id',
        ]);

        Book::create($data);

        return redirect()
            ->route('books.index')
            ->with('success', 'Book created');
    }

    public function edit(Book $book)
    {
        return view('admin.books.edit', compact('book'));
    }

    public function update(Request $request, Book $book)
    {
        $book->update(
            $request->validate([
                'title'         => 'required',
                'price'         => 'required|numeric',
                'stock'         => 'required|numeric',
                'description'   => 'required',
            ])
        );

        return redirect()->route('books.index');
    }

    public function destroy(Book $book)
    {
        $book->delete();
        return back();
    }
}
