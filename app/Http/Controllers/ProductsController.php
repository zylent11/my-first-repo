<?php
namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Category;
use App\Models\Book;

class ProductsController extends Controller
{
    public function index(Request $request)
    {
        // Step 2: Fetch all categories (for navigation)
        $categories = Category::all();  // You want all categories to show in the navigation.

        // Step 3: Get the category slug from the URL
        $slug = $request->category;  // Fetch the 'category' slug from the query parameter.

        // Step 4: Initialize the books query
        $booksQuery = Book::query();  // Start with the full set of books.

        // Step 5: Filter books if a category slug exists
        if ($slug) {

            // Get the category by slug
            $category = Category::where('slug', $slug)->first();

            // If the category exists, filter books by that category
            if ($category) {
                $booksQuery->where('category_id', $category->id);  // Filter by category ID
            }
        }

        // Step 6: Eager load the category relationship with books (avoid N+1 problem)
        $books = $booksQuery->with('category', 'author')->get();  // Fetch books with their categories.

        // Step 7: Pass data to the Blade view
        return view('products.product', compact('categories', 'books'));
    }

    public function show(Book $book)
    {
        $categories = Category::all();  // You want all categories to show in the navigation.

        return view('products.book-description', compact('categories','book'));
    }


    public function filter(Request $request)
    {
        $slug = $request->category;

        $books = Book::query()
            ->when($slug, function ($query, $slug) {
                $query->whereHas('category', function ($q) use ($slug) {
                    $q->where('slug', $slug);
                });
            })
            ->get();

        return response()->json($books);
    }

}
