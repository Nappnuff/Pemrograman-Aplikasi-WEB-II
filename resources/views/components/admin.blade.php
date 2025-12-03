{{-- resources/views/components/admin.blade.php --}}
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $title ?? 'Admin Dashboard' }}</title>
    @vite('resources/css/app.css')
</head>
<body class="flex bg-gray-100">

    {{-- Sidebar --}}
    <x-sidebar />

    <div class="flex-1 flex flex-col min-h-screen">

        {{-- Navbar/Header --}}
        <x-navbar />

        {{-- Content --}}
        <main class="p-6">
            {{ $slot }}
        </main>

    </div>

</body>
</html>
