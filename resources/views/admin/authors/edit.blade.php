<x-layouts.admin title="Edit Author">
    <h1 class="text-2xl font-bold mb-6">Edit Author</h1>

    <form method="POST"
          action="{{ route('authors.update', $author) }}"
          class="bg-white p-6 rounded shadow max-w-lg space-y-4">
        @csrf
        @method('PUT')

        <div>
            <label class="block text-sm font-medium">Title</label>
            <input name="name"
                   class="w-full border border-gray-300 rounded p-2"
                   value="{{ old('title', $author->name) }}">
        </div>

        <button class="bg-black text-white px-4 py-2 rounded">
            Update
        </button>
    </form>
</x-layouts.admin>
