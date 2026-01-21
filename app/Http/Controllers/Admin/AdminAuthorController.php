<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Author;
use Illuminate\Http\Request;

class AdminAuthorController extends Controller
{
    public function index(){
        $authors = Author::latest()->paginate(10);
        return view('admin.authors.index', compact('authors'));
    }

    public function create(){
        return view('admin.authors.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => 'required',
        ]);

        Author::create($data);

        return redirect()->route('authors.index');
    }

    public function edit(Author $author){
        return view('admin.authors.edit', compact('author'));
    }

    public function update(Request $request, Author $author)
    {
        $author->update(
            $request->validate([
                'name' => 'required',
               ])
        );

        return redirect()->route('authors.index')->with('success', 'Author updated');
    }

    public function destroy(Author $author){
        $author->delete();
        return back();
    }

}
