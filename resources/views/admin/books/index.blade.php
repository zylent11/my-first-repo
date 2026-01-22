<x-layouts.admin title="Books">
    <div class="flex justify-between items-center mb-6">
        <h1 class="text-2xl font-bold">Books</h1>

        <a href="{{ route('books.create') }}"
           class="px-4 py-2 bg-black text-white rounded">
            + Add Book
        </a>
    </div>

    <table class="w-full bg-white shadow rounded text-sm">
        <thead class="bg-gray-100">
        <tr>
            <th class="p-3 text-left">Title</th>
            <th class="p-3 text-right">Price</th>
            <th class="p-3">Stock</th>
            <th class="p-3">Actions</th>
        </tr>
        </thead>
        <tbody>
        @foreach($books as $book)
            <tr class="border-t">
                <td class="p-3">{{ $book->title }}</td>
                <td class="p-3 text-right">₱{{ number_format($book->price, 2) }}</td>
                <td class="p-3 text-center">{{ number_format($book->stock) }}</td>
                {{-- Action Column --}}
                <td class="p-3 flex gap-2 justify-center">
                    <a href="{{ route('books.edit', $book) }}"
                       class="text-blue-600 hover:underline">
                        Edit
                    </a>

                    <form method="POST"
                          action="{{ route('books.destroy', $book) }}"
                          onsubmit="return confirm('Are you sure you want to delete this book?')"  >
                        @csrf
                        @method('DELETE')
                        <button class="text-red-600 hover:underline">
                            Delete
                        </button>
                    </form>
                </td>
            </tr>

        @endforeach
        </tbody>
    </table>

    <div class="mt-6">
        {{ $books->links() }}
    </div>
</x-layouts.admin>
