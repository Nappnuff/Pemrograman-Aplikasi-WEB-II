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

    {{-- resources/views/components/sidebar.blade.php --}}
<aside class="w-64 bg-gray-800 text-white min-h-screen p-4 space-y-4">

    <h2 class="text-2xl font-bold mb-4">Menu</h2>

    {{-- Link dashboard --}}
    <x-nav-link 
        href="/admin/dashboard" 
        :active="request()->is('admin/dashboard')">
        Dashboard
    </x-nav-link>

    {{-- Link news --}}
    <x-nav-link 
        href="/admin/news" 
        :active="request()->is('admin/news*')">
        News
    </x-nav-link>

    {{-- Link teacher --}}
    <x-nav-link 
        href="/admin/teachers" 
        :active="request()->is('admin/teachers*')">
        Teachers
    </x-nav-link>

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
