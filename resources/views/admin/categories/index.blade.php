<x-layouts.admin title="Categories">
    <div class="flex justify-between items-center mb-6">
        <h1 class="text-2xl font-bold">Categories</h1>

        <a href="{{ route('categories.create') }}"
           class="px-4 py-2 bg-black text-white rounded">
            + Add Category
        </a>
    </div>

    <table class="w-full bg-white shadow rounded text-sm">
        <thead class="bg-gray-100">
        <tr>
            <th class="p-3 text-left">Category Name</th>
            <th class="p-3 text-left">Slug/URL</th>
            <th class="p-3">Actions</th>
        </tr>
        </thead>
        <tbody>
        @foreach($categories as $category)
            <tr class="border-t">
                <td class="p-3">{{ $category->name }}</td>
                <td class="p-3">{{ $category->slug }} </td>
                {{-- Action Column --}}
                <td class="p-3 flex gap-2 justify-center">
                    <a href="{{ route('categories.edit', $category) }}"
                       class="text-blue-600 hover:underline">
                        Edit
                    </a>

                    <form method="POST"
                          action="{{ route('categories.destroy', $category) }}"
                          onsubmit="return confirm('Are you sure you want to delete this category?')"  >
                    >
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
        {{ $categories->links() }}
    </div>
</x-layouts.admin>
