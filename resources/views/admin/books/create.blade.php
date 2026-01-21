<x-layouts.admin title="Create Book">
    <h1 class="text-2xl font-bold mb-6">Add Book</h1>

    <form method="POST" action="{{ route('books.index') }}"
          class="bg-white p-6 rounded shadow max-w-lg space-y-4">
        @csrf
        <div>
            <label class="block text-sm font-medium">Category</label>
            <select name="category_id" class="w-full border rounded p-2">
                <option value="">Select a category</option>
                @foreach ($categories as $category)
                    <option value="{{ $category->id }}"
                        @selected(old('category_id') == $category->id)>
                        {{ $category->name }}
                    </option>
                @endforeach
            </select>
            @error('category_id')
            <p class="text-red-500 text-xs">{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label class="block text-sm font-medium">Author</label>
            <select name="author_id" class="w-full border rounded p-2">
                <option value="">Select an author</option>
                @foreach ($authors as $author)
                    <option value="{{ $author->id }}"
                        @selected(old('author_id') == $author->id)>
                        {{ $author->name }}
                    </option>
                @endforeach
            </select>
            @error('author_id')
            <p class="text-red-500 text-xs">{{ $message }}</p>
            @enderror
        </div>


        <div>
            <label class="block text-sm font-medium">Title</label>
            <input name="title"
                   class="w-full border border-gray-300 rounded p-2"
                   value="{{ old('title') }}" required>
            @error('title') <p class="text-red-500 text-xs">{{ $message }}</p> @enderror
        </div>

        <div>
            <label class="block text-sm font-medium">Price</label>
            <input name="price" type="number" step="0.10"
                   class="w-full border border-gray-300 rounded p-2"
                   value="{{ old('price') }}" required>
            @error('price') <p class="text-red-500 text-xs">{{ $message }}</p> @enderror
        </div>

        <div>
            <label class="block text-sm font-medium">Stock</label>
            <input name="stock" type="number" step="1"
                   class="w-full border border-gray-300 rounded p-2"
                   value="{{ old('stock') }}" required>
            @error('stock') <p class="text-red-500 text-xs">{{ $message }}</p> @enderror
        </div>

        <div>
            <label class="block text-sm font-medium">Description</label>
            <input name="description"
                   class="w-full border border-gray-300 rounded p-2"
                   value="{{ old('description') }}">
            @error('description') <p class="text-red-500 text-xs">{{ $message }}</p> @enderror
        </div>

        <button class="bg-black text-white px-4 py-2 rounded">
            Save
        </button>
    </form>
</x-layouts.admin>
