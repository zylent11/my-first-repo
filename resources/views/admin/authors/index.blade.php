<x-layouts.admin title="Authors">
    <div class="flex justify-between items-center mb-6">
        <h1 class="text-2xl font-bold">Authors</h1>

        <a href="{{ route('authors.create') }}"
           class="px-4 py-2 bg-black text-white rounded">
            + Add Author
        </a>
    </div>

    <table class="w-full bg-white shadow rounded text-sm">
        <thead class="bg-gray-100">
        <tr>
            <th class="p-3 text-left">Name</th>
            <th class="p-3">Actions</th>
        </tr>
        </thead>
        <tbody>
        @foreach($authors as $author)
            <tr class="border-t">
                <td class="p-3">{{ $author->name }}</td>
                {{-- Action Column --}}
                <td class="p-3 flex gap-2 justify-center">
                    <a href="{{ route('authors.edit', $author) }}"
                       class="text-blue-600 hover:underline">
                        Edit
                    </a>

                    <form method="POST"
                          action="{{ route('authors.destroy', $author) }}"
                          onsubmit="return confirm('Are you sure you want to delete this author?')"  >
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
        {{ $authors->links() }}
    </div>
</x-layouts.admin>
