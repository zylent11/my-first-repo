<x-layouts.admin title="Dashboard">
    <h1 class="text-2xl font-bold mb-4">Dashboard</h1>

    <div class="grid grid-cols-3 gap-4">
        <div class="p-4 bg-card border rounded">Books: {{ $booksCount }}</div>
        <div class="p-4 bg-card border rounded">Users: {{ $usersCount }}</div>
        <div class="p-4 bg-card border rounded">Categories: {{ $categoriesCount }}</div>
    </div>
</x-layouts.admin>
