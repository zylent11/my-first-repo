<x-layouts.admin title="Edit Category">
    <h1 class="text-2xl font-bold mb-6">Edit Category</h1>

    <form method="POST"
          action="{{ route('categories.update', $category) }}"
          class="bg-white p-6 rounded shadow max-w-lg space-y-4">
        @csrf
        @method('PUT')

        <div>
            <label class="block text-sm font-medium">Name</label>
            <input name="name"
                   class="w-full border border-gray-300 rounded p-2"
                   value="{{ old('name', $category->name) }}">
        </div>

        <div>
            <label class="block text-sm font-medium">Slug/URL</label>
            <input name="slug"
                   class="w-full border border-gray-300 rounded p-2"
                   value="{{ old('slug', $category->slug) }}">
        </div>

        <button class="bg-black text-white px-4 py-2 rounded">
            Update
        </button>
    </form>
</x-layouts.admin>
