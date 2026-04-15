<header class="bg-white shadow-sm sticky top-0 z-30 flex items-center justify-between px-4 sm:px-6 py-3">
    {{-- Toggle + Breadcrumb --}}
    <div class="flex items-center gap-4">
        <button @click="if (window.innerWidth < 1024) { mobileSidebarOpen = !mobileSidebarOpen } else { sidebarOpen = !sidebarOpen }"
                class="p-1.5 rounded-lg text-gray-500 hover:bg-gray-100 transition">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/>
            </svg>
        </button>
        <h1 class="text-base sm:text-lg font-semibold text-gray-700 truncate">@yield('title', 'Dashboard')</h1>
    </div>

    {{-- Right side --}}
    <div class="flex items-center gap-3">
        {{-- View site --}}
        <a href="{{ url('/') }}" target="_blank"
           class="hidden sm:flex text-sm text-gray-500 hover:text-gray-700 items-center gap-1">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"/>
            </svg>
            Xem website
        </a>

        {{-- User dropdown --}}
        <div class="relative" x-data="{ open: false }">
            <button @click="open = !open"
                    class="flex items-center gap-2 text-sm text-gray-700 hover:text-gray-900">
                <div class="w-8 h-8 bg-blue-600 rounded-full flex items-center justify-center text-white font-semibold text-xs">
                    {{ substr(auth()->user()->name ?? 'A', 0, 1) }}
                </div>
                <span class="hidden md:block">{{ auth()->user()->name ?? 'Admin' }}</span>
                <svg class="w-4 h-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
                </svg>
            </button>

            <div x-show="open" @click.away="open = false"
                 class="absolute right-0 mt-2 w-48 bg-white rounded-lg shadow-lg border border-gray-100 py-1 z-50">
                <a href="{{ route('profile.edit') }}"
                   class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-50">Hồ sơ cá nhân</a>
                <hr class="my-1">
                <form action="{{ route('logout') }}" method="POST">
                    @csrf
                    <button type="submit"
                            class="block w-full text-left px-4 py-2 text-sm text-red-600 hover:bg-red-50">
                        Đăng xuất
                    </button>
                </form>
            </div>
        </div>
    </div>
</header>
