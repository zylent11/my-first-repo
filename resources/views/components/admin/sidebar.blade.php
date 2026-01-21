<aside class="w-64 bg-card border-r border-border p-4">
    <h2 class="font-bold text-lg mb-6">Admin</h2>

    <nav class="space-y-2 text-sm">
        <a href="{{ route('dashboard') }}" class="block hover:text-primary">Dashboard</a>
        <a href="{{ route('books.index') }}" class="block hover:text-primary">Books</a>
        <a href="{{ route('authors.index') }}" class="block hover:text-primary">Authors</a>
        <a href="{{ route('categories.index') }}" class="block hover:text-primary">Categories</a>
        <a href="/admin/users" class="block hover:text-primary">Users</a>
    </nav>
</aside>
