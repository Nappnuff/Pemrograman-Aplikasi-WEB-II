<div x-data="sidebarMenu()" x-init="init()">
    <!-- Tombol Hamburger -->
    <button 
        @click.stop="toggle"
        class="md:hidden fixed top-4 left-4 z-50 w-10 h-10 bg-slate-700 rounded flex flex-col items-center justify-center gap-1.5 shadow-lg hover:bg-slate-600 transition-all duration-300 ease-in-out"
        :style="isOpen ? 'transform: translateX(256px)' : 'transform: translateX(0)'">
        <span 
            class="w-6 h-0.5 bg-white rounded transition-all duration-300 ease-in-out"
            :class="{ 'rotate-45 translate-y-2': isOpen }"></span>
        <span 
            class="w-6 h-0.5 bg-white rounded transition-all duration-300 ease-in-out"
            :class="{ 'opacity-0': isOpen }"></span>
        <span 
            class="w-6 h-0.5 bg-white rounded transition-all duration-300 ease-in-out"
            :class="{ '-rotate-45 -translate-y-2': isOpen }"></span>
    </button>

    <!-- Overlay untuk Mobile -->
    <div 
        @click="close"
        x-show="isOpen"
        x-transition:enter="transition ease-out duration-300"
        x-transition:enter-start="opacity-0"
        x-transition:enter-end="opacity-100"
        x-transition:leave="transition ease-in duration-200"
        x-transition:leave-start="opacity-100"
        x-transition:leave-end="opacity-0"
        class="fixed inset-0 bg-black/50 z-30 md:hidden"
        x-cloak>
    </div>

    <!-- Sidebar -->
    <aside     
        class="fixed md:sticky md:top-0 w-64 min-h-screen bg-slate-800 p-6 transition-transform duration-300 ease-in-out z-40 overflow-y-auto"
        :class="isOpen ? 'translate-x-0' : '-translate-x-full md:translate-x-0'"
        @click.stop>

        
        <!-- Logo dan Judul -->
        <div class="mb-8">
            <div class="flex items-center gap-3">
                <div class="w-10 h-10 bg-gradient-to-br from-blue-500 to-purple-500 rounded-lg flex items-center justify-center">
                    <svg class="w-6 h-6 text-white" viewBox="0 0 24 24" fill="none" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 14l9-5-9-5-9 5 9 5z"/>
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 19l9-5-9-5-9 5 9 5z"/>
                    </svg>
                </div>
                <div class="space-y-1">
                    <h1 class="text-xl font-bold bg-gradient-to-r from-blue-400 to-purple-400 bg-clip-text text-transparent">
                        SD Budiluhur
                    </h1>
                    <p class="text-xs text-gray-400">Website Management System</p>
                </div>
            </div>
        </div>

        <!-- Navigasi -->
        <div @click="closeOnMobile">
            <x-navbar></x-navbar>
        </div>

        <div class="fixed bottom-0 left-0 w-64 bg-slate-800 pb-6">
            <!-- Logout Button -->
            <div class="px-6 mb-4">
                <form action="{{ route('logout') }}" method="POST">
                    @csrf
                    <button type="submit" class="w-full flex items-center gap-3 text-gray-300 hover:bg-slate-700 rounded p-2 transition-colors">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/>
                        </svg>
                        <span>Logout</span>
                    </button>
                </form>
            </div>
            
            <!-- Profil -->
            <div class="px-6">
                <div class="flex items-center gap-3 text-gray-300">
                    <div class="w-10 h-10 rounded-full bg-gradient-to-br from-blue-500 to-purple-500 flex items-center justify-center text-white font-medium">
                        {{ substr(auth()->user()->name ?? 'G', 0, 1) }}
                    </div>
                    <div>
                        <div class="font-medium">{{ auth()->user()->name ?? 'Guest' }}</div>
                        <div class="text-sm text-gray-400">{{ auth()->user()->email ?? 'Not logged in' }}</div>
                    </div>
                </div>
            </div>
        </div>
    </aside>
</div>

<script>
    function sidebarMenu() {
        return {
            isOpen: false,
            
            toggle() {
                this.isOpen = !this.isOpen;
                this.updateBodyScroll();
            },
            
            close() {
                this.isOpen = false;
                this.updateBodyScroll();
            },
            
            closeOnMobile() {
                if (window.innerWidth < 768) {
                    this.close();
                }
            },
            
            updateBodyScroll() {
                if (this.isOpen && window.innerWidth < 768) {
                    document.body.classList.add('overflow-hidden');
                } else {
                    document.body.classList.remove('overflow-hidden');
                }
            },
            
            init() {
                window.addEventListener('resize', () => {
                    if (window.innerWidth >= 768) {
                        this.isOpen = false;
                        this.updateBodyScroll();
                    }
                });
            }
        }
    }
</script>
