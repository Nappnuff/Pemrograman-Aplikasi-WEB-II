{{-- resources/views/components/navbar.blade.php --}}
<nav class="bg-white shadow px-6 py-4 flex justify-between items-center">
    <h1 class="text-xl font-semibold">Admin Dashboard</h1>

    <div class="flex items-center space-x-4">
        <span class="text-gray-600">{{ auth()->user()->name ?? 'Admin' }}</span>
        <form action="/logout" method="POST">
            @csrf
            <button 
                class="text-white bg-red-500 hover:bg-red-600 px-3 py-1 rounded">
                Logout
            </button>
        </form>
    </div>
</nav>
