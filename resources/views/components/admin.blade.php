<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
     @vite('resources/css/app.css')
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
    <title>Dashboard</title>
</head>
<body>
    <div class="min-h-screen bg-slate-900">
        <div class="flex">
        <x-sidebar></x-sidebar>

            <!-- Main Content wrapper -->
            <main class="flex-1 p-8 md:ml-0">
                <x-header>{{ $title }}</x-header>
                 
                    
                    <!-- Main Content -->
                <div class="max-w-6xl mx-auto">
                    <div class="h-max rounded-lg border border-dashed border-slate-700 bg-slate-800/50 p-6">
                        {{ $slot }}
                    </div>
                </div>
            </main>
        </div>
    </div>

    
</body>
</html>