<style>
    .sidebar-scroll {
        -ms-overflow-style: none;
        scrollbar-width: none;
    }
    .sidebar-scroll::-webkit-scrollbar {
        width: 0;
        height: 0;
        display: none;
    }
</style>

<aside class="fixed left-0 top-0 h-full bg-gray-900 text-white transition-all duration-300 z-50 overflow-visible"
       :class="[
           mobileSidebarOpen ? 'translate-x-0' : '-translate-x-full lg:translate-x-0',
           sidebarOpen ? 'lg:w-64' : 'lg:w-16',
           'w-64'
       ]">

    {{-- Logo --}}
    <div class="flex items-center px-4 py-4 border-b border-gray-700">
        <div class="w-8 h-8 bg-blue-600 rounded-lg flex items-center justify-center flex-shrink-0">
            <span class="text-white font-bold text-sm">E</span>
        </div>
        <span class="ml-3 text-lg font-bold text-white transition-opacity duration-200"
              x-show="sidebarOpen" x-transition:enter="transition-opacity duration-200"
              x-transition:leave="transition-opacity duration-100">
            ModaVn
        </span>
    </div>

    {{-- Navigation --}}
    <nav class="sidebar-scroll mt-4 px-2 space-y-1 h-[calc(100vh-72px)] overflow-y-auto overflow-x-visible">
        @php
        $mainNavItems = [
            ['route' => 'admin.dashboard', 'active' => 'admin.dashboard', 'label' => 'Dashboard', 'icon' => '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 7a1 1 0 011-1h5a1 1 0 011 1v5a1 1 0 01-1 1H4a1 1 0 01-1-1V7zM13 7a1 1 0 011-1h3a1 1 0 011 1v2a1 1 0 01-1 1h-3a1 1 0 01-1-1V7zM13 14a1 1 0 011-1h3a1 1 0 011 1v2a1 1 0 01-1 1h-3a1 1 0 01-1-1v-2zM3 14a1 1 0 011-1h5a1 1 0 011 1v2a1 1 0 01-1 1H4a1 1 0 01-1-1v-2z"/>'],
            ['route' => 'admin.products.index', 'active' => 'admin.products.*', 'label' => 'Sản phẩm', 'icon' => '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/>'],
            ['route' => 'admin.categories.index', 'active' => 'admin.categories.*', 'label' => 'Danh mục', 'icon' => '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 7v10a2 2 0 002 2h14a2 2 0 002-2V9a2 2 0 00-2-2h-6l-2-2H5a2 2 0 00-2 2z"/>'],
            ['route' => 'admin.brands.index', 'active' => 'admin.brands.*', 'label' => 'Thương hiệu', 'icon' => '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z"/>'],
            ['route' => 'admin.orders.index', 'active' => 'admin.orders.*', 'label' => 'Đơn hàng', 'icon' => '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"/>'],
            ['route' => 'admin.inventory.index', 'active' => 'admin.inventory.index|admin.inventory.show|admin.inventory.add-stock', 'label' => 'Kho hàng', 'icon' => '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 14v3m4-3v3m4-3v3M3 21h18M3 10h18M3 7l9-4 9 4M4 10h16v11H4V10z"/>'],
            ['route' => 'admin.inventory.suppliers', 'active' => 'admin.inventory.suppliers*', 'label' => 'Nhà cung cấp', 'icon' => '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/>'],
            ['route' => 'admin.coupons.index', 'active' => 'admin.coupons.*', 'label' => 'Khuyến mãi', 'icon' => '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 7h.01M17 17h.01M3 3l18 18M3.635 3.635A9 9 0 0121 12a9 9 0 01-9 9A9 9 0 013 12c0-1.11.202-2.173.565-3.155"/>'],
            ['route' => 'admin.reports.index', 'active' => 'admin.reports.*', 'label' => 'Báo cáo', 'icon' => '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/>'],
            ['route' => 'admin.reviews.index', 'active' => 'admin.reviews.*', 'label' => 'Đánh giá', 'icon' => '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11.049 2.927c.3-.921 1.603-.921 1.902 0l1.519 4.674a1 1 0 00.95.69h4.915c.969 0 1.371 1.24.588 1.81l-3.976 2.888a1 1 0 00-.363 1.118l1.518 4.674c.3.922-.755 1.688-1.538 1.118l-3.976-2.888a1 1 0 00-1.176 0l-3.976 2.888c-.783.57-1.838-.197-1.538-1.118l1.518-4.674a1 1 0 00-.363-1.118l-3.976-2.888c-.784-.57-.38-1.81.588-1.81h4.914a1 1 0 00.951-.69l1.519-4.674z"/>'],
        ];

        $systemNavItems = [
            ['route' => 'admin.taxes.index', 'active' => 'admin.taxes.*', 'label' => 'Thuế', 'icon' => '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 7h6m0 10v-3m-3 3h.01M9 17h.01M9 14h.01M12 14h.01M15 11h.01M12 11h.01M9 11h.01M7 21h10a2 2 0 002-2V5a2 2 0 00-2-2H7a2 2 0 00-2 2v14a2 2 0 002 2z"/>'],
            ['route' => 'admin.shipping.index', 'active' => 'admin.shipping.*', 'label' => 'Vận chuyển', 'icon' => '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 17a2 2 0 100-4 2 2 0 000 4zm12 0a2 2 0 100-4 2 2 0 000 4zm-9-4h-1v-3H4l-1-4h13l-1 4h-1v3z"/>'],
            ['route' => 'admin.menus.index', 'active' => 'admin.menus.*', 'label' => 'Quản lý menu', 'icon' => '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/>'],
            ['route' => 'admin.ai-chat.index', 'active' => 'admin.ai-chat.*', 'label' => 'AI Chatbox', 'icon' => '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 10h.01M12 10h.01M16 10h.01M9 16H5a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v8a2 2 0 01-2 2h-5l-5 4v-4z"/>'],
            ['route' => 'admin.users.index', 'active' => 'admin.users.*', 'label' => 'Người dùng', 'icon' => '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"/>'],
            ['route' => 'admin.activity-logs.index', 'active' => 'admin.activity-logs.*', 'label' => 'Theo dõi', 'icon' => '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.477 0 8.268 2.943 9.542 7-1.274 4.057-5.065 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>'],
        ];

        $systemActivePatterns = [];
        foreach ($systemNavItems as $item) {
            $systemActivePatterns = array_merge($systemActivePatterns, explode('|', $item['active']));
        }

        $systemIsActive = !empty($systemActivePatterns) && request()->routeIs(...$systemActivePatterns);

        $systemHasAny = false;
        foreach ($systemNavItems as $item) {
            if (Route::has($item['route'])) {
                $systemHasAny = true;
                break;
            }
        }
        @endphp

        @foreach($mainNavItems as $item)
            @if(Route::has($item['route']))
            <a href="{{ route($item['route']) }}"
               @click="if (window.innerWidth < 1024) mobileSidebarOpen = false"
               class="flex items-center px-3 py-2.5 rounded-lg transition-colors duration-150 group
                      {{ request()->routeIs(...explode('|', $item['active'])) ? 'bg-blue-600 text-white' : 'text-gray-300 hover:bg-gray-800 hover:text-white' }}">
                <svg class="w-5 h-5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    {!! $item['icon'] !!}
                </svg>
                <span class="ml-3 text-sm font-medium transition-opacity duration-200"
                      x-show="sidebarOpen">{{ $item['label'] }}</span>
            </a>
            @endif
        @endforeach

        @if($systemHasAny)
            <div class="pt-3 mt-3 border-t border-gray-800 relative" x-data="{ systemOpen: {{ $systemIsActive ? 'true' : 'false' }} }">
                <button type="button"
                        class="flex items-center w-full px-3 py-2.5 rounded-lg transition-colors duration-150 group
                               {{ $systemIsActive ? 'bg-gray-800 text-white' : 'text-gray-300 hover:bg-gray-800 hover:text-white' }}"
                        @click="systemOpen = !systemOpen">
                    <svg class="w-5 h-5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11.983 1.793a1.5 1.5 0 012.034 0l.346.31a1.5 1.5 0 002.13-.09l.207-.225a1.5 1.5 0 012.188-.109l.286.28a1.5 1.5 0 01.11 2.189l-.226.207a1.5 1.5 0 00-.09 2.13l.31.346a1.5 1.5 0 010 2.034l-.31.346a1.5 1.5 0 00.09 2.13l.225.207a1.5 1.5 0 01.109 2.188l-.28.286a1.5 1.5 0 01-2.189.11l-.207-.226a1.5 1.5 0 00-2.13-.09l-.346.31a1.5 1.5 0 01-2.034 0l-.346-.31a1.5 1.5 0 00-2.13.09l-.207.225a1.5 1.5 0 01-2.188.109l-.286-.28a1.5 1.5 0 01-.11-2.189l.226-.207a1.5 1.5 0 00.09-2.13l-.31-.346a1.5 1.5 0 010-2.034l.31-.346a1.5 1.5 0 00-.09-2.13l-.225-.207a1.5 1.5 0 01-.109-2.188l.28-.286a1.5 1.5 0 012.189-.11l.207.226a1.5 1.5 0 002.13.09l.346-.31z"/>
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                    </svg>

                    <span class="ml-3 text-sm font-medium transition-opacity duration-200"
                          x-show="sidebarOpen">Hệ thống</span>

                    <svg class="w-4 h-4 ml-auto transition-transform duration-150"
                         x-show="sidebarOpen"
                         :class="systemOpen ? 'rotate-90' : ''"
                         fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                    </svg>
                </button>

                <div x-show="systemOpen"
                     x-transition
                     x-cloak
                     :class="sidebarOpen
                        ? 'mt-1 space-y-1'
                        : 'absolute left-full top-3 ml-2 w-56 space-y-1 rounded-lg border border-gray-700 bg-gray-900 p-2 shadow-xl z-50'">
                    @foreach($systemNavItems as $item)
                        @if(Route::has($item['route']))
                        <a href="{{ route($item['route']) }}"
                           @click="if (window.innerWidth < 1024) mobileSidebarOpen = false"
                           :class="sidebarOpen ? 'pl-6 pr-3' : 'px-3'"
                           class="flex items-center py-2 rounded-lg transition-colors duration-150 group
                                  {{ request()->routeIs(...explode('|', $item['active'])) ? 'bg-blue-600 text-white' : 'text-gray-300 hover:bg-gray-800 hover:text-white' }}">
                            <svg class="w-5 h-5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                {!! $item['icon'] !!}
                            </svg>
                            <span class="ml-3 text-sm font-medium transition-opacity duration-200"
                                  x-show="sidebarOpen">{{ $item['label'] }}</span>
                        </a>
                        @endif
                    @endforeach
                </div>
            </div>
        @endif
    </nav>
</aside>
