<x-layouts.admin title="Edit">
    <h1 class="text-2xl font-bold mb-6">Edit Book</h1>

    <form method="POST"
          action="{{ route('books.update', $book) }}"
          class="bg-white p-6 rounded shadow max-w-lg space-y-4">
        @csrf
        @method('PUT')

        <div>
            <label class="block text-sm font-medium">Title</label>
            <input name="title"
                   class="w-full border border-gray-300 rounded p-2"
                   value="{{ old('title', $book->title) }}">
        </div>

        <div>
            <label class="block text-sm font-medium">Price</label>
            <input name="price" type="number" step="0.01"
                   class="w-full border border-gray-300 rounded p-2"
                   value="{{ old('price', $book->price) }}">
        </div>

        <div>
            <label class="block text-sm font-medium">Stock</label>
            <input name="stock" type="number" step="0.01"
                   class="w-full border border-gray-300 rounded p-2"
                   value="{{ old('stock', $book->stock) }}">
        </div>

        <div>
            <label class="block text-sm font-medium">Description</label>
            <textarea
                name="description"
                class="w-full border border-gray-300 rounded p-2 resize-none max-h-48"
                oninput="this.style.height = 'auto'; this.style.height = this.scrollHeight + 'px';"
            >{{ old('description', $book->description) }}</textarea>

        </div>
        <button class="bg-black text-white px-4 py-2 rounded">
            Update
        </button>
    </form>
</x-layouts.admin>
