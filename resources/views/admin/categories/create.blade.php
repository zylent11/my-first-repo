<x-layouts.admin title="Create Category">
    <h1 class="text-2xl font-bold mb-6">Add Category</h1>

    <form method="POST" action="{{ route('categories.index') }}"
          class="bg-white p-6 rounded shadow max-w-lg space-y-4">
        @csrf
        <div>
            <label class="block text-sm font-medium">Category Name</label>
            <input name="name"
                   class="w-full border border-gray-300 rounded p-2"
                   value="{{ old('name') }}" required>
            @error('name') <p class="text-red-500 text-xs">{{ $message }}</p> @enderror
        </div>

        <div>
            <label class="block text-sm font-medium">Slug/URL</label>
            <input name="slug"
                   class="w-full border border-gray-300 rounded p-2"
                   value="{{ old('slug') }}" required>
            @error('slug') <p class="text-red-500 text-xs">{{ $message }}</p> @enderror
        </div>
        <button class="bg-black text-white px-4 py-2 rounded">
            Save
        </button>
    </form>
</x-layouts.admin>
