<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>{{ $title ?? 'Admin Dashboard' }}</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="min-h-screen flex bg-muted">

{{-- Sidebar --}}
<x-admin.sidebar />

{{-- Main content --}}
<div class="flex-1 flex flex-col">
    <x-admin.topbar />

    <main class="p-6">
        {{ $slot }}
    </main>
</div>

</body>
</html>
