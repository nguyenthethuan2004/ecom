<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Thời trang') - {{ config('app.name') }}</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @stack('styles')
</head>
<body class="bg-gray-50 min-h-screen flex flex-col" x-data="{ mobileMenu: false, cartOpen: false }">

    {{-- Header --}}
    <header class="bg-white shadow-sm sticky top-0 z-50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex items-center justify-between h-16">
                {{-- Logo --}}
                <a href="{{ route('home') }}" class="flex items-center gap-2">
                    <div class="w-9 h-9 bg-gradient-to-br from-rose-500 to-indigo-600 rounded-lg flex items-center justify-center shadow-sm">
                        <span class="text-white font-bold text-lg">M</span>
                    </div>
                    <span class="text-xl font-bold text-gray-900 hidden sm:block">ModaVn</span>
                </a>

                {{-- Navigation --}}
                <nav class="hidden md:flex items-center gap-6">
                    @if(($headerMenus ?? collect())->isNotEmpty())
                        @foreach($headerMenus as $menu)
                            @php
                                $menuUrl = preg_match('#^https?://#i', $menu->url) ? $menu->url : url($menu->url);
                                $menuPath = ltrim(parse_url($menuUrl, PHP_URL_PATH) ?? '', '/');
                                $isActive = $menuPath && (request()->is($menuPath) || request()->is($menuPath.'/*'));
                            @endphp

                            @if($menu->children->isNotEmpty())
                                <div class="relative" x-data="{ open: false }" @mouseenter="open = true" @mouseleave="open = false">
                                    <a href="{{ $menuUrl }}"
                                       @if($menu->open_in_new_tab) target="_blank" rel="noopener noreferrer" @endif
                                       class="text-sm font-medium flex items-center gap-1 {{ $isActive ? 'text-blue-600' : 'text-gray-700 hover:text-blue-600' }} transition">
                                        {{ $menu->title }}
                                        <svg class="w-3.5 h-3.5 transition-transform" :class="open && 'rotate-180'" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/></svg>
                                    </a>
                                    <div x-show="open" x-transition:enter="transition ease-out duration-150"
                                         x-transition:enter-start="opacity-0 translate-y-1" x-transition:enter-end="opacity-100 translate-y-0"
                                         x-transition:leave="transition ease-in duration-100"
                                         x-transition:leave-start="opacity-100 translate-y-0" x-transition:leave-end="opacity-0 translate-y-1"
                                         class="absolute top-full left-0 mt-1 w-48 bg-white rounded-lg shadow-lg border border-gray-100 py-1 z-50">
                                        @foreach($menu->children as $child)
                                            @php $childUrl = preg_match('#^https?://#i', $child->url) ? $child->url : url($child->url); @endphp
                                            <a href="{{ $childUrl }}"
                                               @if($child->open_in_new_tab) target="_blank" rel="noopener noreferrer" @endif
                                               class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-50 hover:text-blue-600 transition">
                                                {{ $child->title }}
                                            </a>
                                        @endforeach
                                    </div>
                                </div>
                            @else
                                <a href="{{ $menuUrl }}"
                                   @if($menu->open_in_new_tab) target="_blank" rel="noopener noreferrer" @endif
                                   class="text-sm font-medium {{ $isActive ? 'text-blue-600' : 'text-gray-700 hover:text-blue-600' }} transition">
                                    {{ $menu->title }}
                                </a>
                            @endif
                        @endforeach
                    @else
                        <a href="{{ route('home') }}" class="text-sm font-medium {{ request()->routeIs('home') ? 'text-blue-600' : 'text-gray-700 hover:text-blue-600' }} transition">Trang chủ</a>
                        <a href="{{ route('shop.products') }}" class="text-sm font-medium {{ request()->routeIs('shop.products') ? 'text-blue-600' : 'text-gray-700 hover:text-blue-600' }} transition">Sản phẩm</a>
                    @endif
                </nav>

                {{-- Search + Actions --}}
                <div class="flex items-center gap-3">
                    <form action="{{ route('shop.products') }}" method="GET" class="hidden lg:flex items-center">
                        <div class="relative">
                            <input type="text" name="q" value="{{ request('q') }}" placeholder="Tìm áo, quần, giày, túi..."
                                   class="w-64 pl-10 pr-4 py-2 border border-gray-200 rounded-full text-sm focus:ring-2 focus:ring-blue-500 focus:border-transparent bg-gray-50">
                            <svg class="absolute left-3 top-2.5 w-4 h-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                            </svg>
                        </div>
                    </form>

                    <a href="{{ auth()->check() ? route('cart.index') : route('login') }}"
                       class="relative p-2 text-gray-600 hover:text-blue-600 transition" title="Giỏ hàng">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 100 4 2 2 0 000-4z"/></svg>
                        @if(($cartItemCount ?? 0) > 0)
                            <span class="absolute -top-1 -right-1 bg-red-600 text-white text-[10px] font-bold rounded-full min-w-[18px] h-[18px] px-1 flex items-center justify-center leading-none">
                                {{ $cartItemCount }}
                            </span>
                        @endif
                    </a>

                    @auth
                        <a href="{{ route('profile.edit') }}" class="p-2 text-gray-600 hover:text-blue-600 transition" title="Tài khoản">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/></svg>
                        </a>
                    @else
                        <a href="{{ route('login') }}" class="text-sm font-medium text-gray-700 hover:text-blue-600 transition">Đăng nhập</a>
                        <a href="{{ route('register') }}" class="text-sm font-medium bg-blue-600 text-white px-4 py-2 rounded-full hover:bg-blue-700 transition">Đăng ký</a>
                    @endauth

                    {{-- Mobile menu toggle --}}
                    <button @click="mobileMenu = !mobileMenu" class="md:hidden p-2 text-gray-600">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/></svg>
                    </button>
                </div>
            </div>
        </div>

        {{-- Mobile Menu --}}
        <div x-show="mobileMenu" x-transition class="md:hidden bg-white border-t">
            <div class="px-4 py-3 space-y-1">
                <form action="{{ route('shop.products') }}" method="GET" class="mb-3">
                    <input type="text" name="q" placeholder="Tìm kiếm..." class="w-full border-gray-200 rounded-lg text-sm px-4 py-2">
                </form>
                @if(($headerMenus ?? collect())->isNotEmpty())
                    @foreach($headerMenus as $menu)
                        @php $menuUrl = preg_match('#^https?://#i', $menu->url) ? $menu->url : url($menu->url); @endphp
                        <a href="{{ $menuUrl }}"
                           @if($menu->open_in_new_tab) target="_blank" rel="noopener noreferrer" @endif
                           class="block py-2 text-sm font-medium text-gray-700">{{ $menu->title }}</a>
                        @if($menu->children->isNotEmpty())
                            @foreach($menu->children as $child)
                                @php $childUrl = preg_match('#^https?://#i', $child->url) ? $child->url : url($child->url); @endphp
                                <a href="{{ $childUrl }}"
                                   @if($child->open_in_new_tab) target="_blank" rel="noopener noreferrer" @endif
                                   class="block py-2 pl-4 text-sm text-gray-500">{{ $child->title }}</a>
                            @endforeach
                        @endif
                    @endforeach
                @else
                    <a href="{{ route('home') }}" class="block py-2 text-sm text-gray-700">Trang chủ</a>
                    <a href="{{ route('shop.products') }}" class="block py-2 text-sm text-gray-700">Tất cả sản phẩm</a>
                @endif
            </div>
        </div>
    </header>

    {{-- Flash Messages --}}
    @if(session('success') && ! request()->routeIs('checkout.success'))
        <div class="max-w-7xl mx-auto px-4 mt-4">
            <div class="js-auto-dismiss-alert bg-green-50 border border-green-200 text-green-800 px-4 py-3 rounded-lg flex items-center gap-2 transition-opacity duration-500">
                <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/></svg>
                {{ session('success') }}
            </div>
        </div>
    @endif

    @if(session('error'))
        <div class="max-w-7xl mx-auto px-4 mt-4">
            <div class="js-auto-dismiss-alert bg-red-50 border border-red-200 text-red-800 px-4 py-3 rounded-lg flex items-center gap-2 transition-opacity duration-500">
                <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-8-4a1 1 0 00-1 1v3a1 1 0 002 0V7a1 1 0 00-1-1zm0 8a1 1 0 100 2 1 1 0 000-2z" clip-rule="evenodd"/></svg>
                {{ session('error') }}
            </div>
        </div>
    @endif

    @if(session('warning') && ! request()->routeIs('checkout.success'))
        <div class="max-w-7xl mx-auto px-4 mt-4">
            <div class="js-auto-dismiss-alert bg-amber-50 border border-amber-200 text-amber-900 px-4 py-3 rounded-lg flex items-center gap-2 transition-opacity duration-500">
                <svg class="w-5 h-5 shrink-0" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M8.257 3.099c.765-1.36 2.722-1.36 3.486 0l5.58 9.92c.75 1.334-.213 2.98-1.742 2.98H4.42c-1.53 0-2.493-1.646-1.743-2.98l5.58-9.92zM11 13a1 1 0 11-2 0 1 1 0 012 0zm-1-8a1 1 0 00-1 1v3a1 1 0 002 0V6a1 1 0 00-1-1z" clip-rule="evenodd"/></svg>
                {{ session('warning') }}
            </div>
        </div>
    @endif

    {{-- Content --}}
    <main class="flex-1">
        @yield('content')
    </main>

    {{-- Footer --}}
    <footer class="bg-gray-900 text-gray-300 mt-16">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
            <div class="grid grid-cols-1 md:grid-cols-4 gap-8">
                <div>
                    <div class="flex items-center gap-2 mb-4">
                        <div class="w-8 h-8 bg-gradient-to-br from-rose-500 to-indigo-600 rounded-lg flex items-center justify-center">
                            <span class="text-white font-bold">M</span>
                        </div>
                        <span class="text-lg font-bold text-white">ModaVn</span>
                    </div>
                    <p class="text-sm text-gray-400">Shop quần áo &amp; phụ kiện thời trang — chất liệu tốt, mẫu mới mỗi tuần, đổi size dễ dàng.</p>
                </div>
                @if(($footerMenus ?? collect())->isNotEmpty())
                    @foreach($footerMenus as $menu)
                        @php $menuUrl = preg_match('#^https?://#i', $menu->url) ? $menu->url : url($menu->url); @endphp
                        <div>
                            <h4 class="text-sm font-semibold text-white uppercase tracking-wider mb-4">
                                <a href="{{ $menuUrl }}"
                                   @if($menu->open_in_new_tab) target="_blank" rel="noopener noreferrer" @endif
                                   class="hover:text-gray-300 transition">{{ $menu->title }}</a>
                            </h4>
                            @if($menu->children->isNotEmpty())
                                <ul class="space-y-2">
                                    @foreach($menu->children as $child)
                                        @php $childUrl = preg_match('#^https?://#i', $child->url) ? $child->url : url($child->url); @endphp
                                        <li>
                                            <a href="{{ $childUrl }}"
                                               @if($child->open_in_new_tab) target="_blank" rel="noopener noreferrer" @endif
                                               class="text-sm hover:text-white transition">{{ $child->title }}</a>
                                        </li>
                                    @endforeach
                                </ul>
                            @endif
                        </div>
                    @endforeach
                @else
                    <div>
                        <h4 class="text-sm font-semibold text-white uppercase tracking-wider mb-4">Menu</h4>
                        <ul class="space-y-2">
                            <li><a href="{{ route('home') }}" class="text-sm hover:text-white transition">Trang chủ</a></li>
                            <li><a href="{{ route('shop.products') }}" class="text-sm hover:text-white transition">Sản phẩm</a></li>
                        </ul>
                    </div>
                    <div>
                        <h4 class="text-sm font-semibold text-white uppercase tracking-wider mb-4">Hỗ trợ</h4>
                        <ul class="space-y-2 text-sm">
                            <li><a href="#" class="hover:text-white transition">Hướng dẫn mua hàng</a></li>
                            <li><a href="#" class="hover:text-white transition">Chính sách đổi trả</a></li>
                            <li><a href="#" class="hover:text-white transition">Chính sách bảo mật</a></li>
                            <li><a href="#" class="hover:text-white transition">Liên hệ</a></li>
                        </ul>
                    </div>
                @endif
                <div>
                    <h4 class="text-sm font-semibold text-white uppercase tracking-wider mb-4">Liên hệ</h4>
                    <ul class="space-y-2 text-sm">
                        <li>Hotline: <span class="text-white font-medium">1900 0000</span></li>
                        <li>Email: <span class="text-white">hello@modavn.vn</span></li>
                        <li>Giờ làm việc: 8:00 - 22:00</li>
                    </ul>
                </div>
            </div>
            <div class="border-t border-gray-800 mt-8 pt-8 text-center text-sm text-gray-500">
                &copy; {{ date('Y') }} ModaVn. All rights reserved.
            </div>
        </div>
    </footer>

    <div id="ai-chat-widget-config"
         data-enabled="{{ ($aiChatSetting?->is_enabled ?? true) ? '1' : '0' }}"
         data-endpoint="{{ url('/api/chat') }}"
         data-history-endpoint="{{ url('/api/chat/history') }}"
         data-authenticated="{{ auth()->check() ? '1' : '0' }}"
         data-bot-name="{{ $aiChatSetting?->bot_name ?? ('Trợ lý '.config('app.name')) }}"
         data-greeting="{{ $aiChatSetting?->greeting ?? 'Xin chào! Mình có thể hỗ trợ thông tin sản phẩm, đơn hàng và giao hàng cho bạn.' }}"
         data-placeholder="{{ $aiChatSetting?->placeholder ?? 'Nhập nội dung… (Enter gửi, Shift+Enter xuống dòng)' }}"
         data-max-messages="{{ $aiChatSetting?->max_messages ?? 40 }}"
         data-enable-streaming="{{ ($aiChatSetting?->enable_streaming ?? true) ? '1' : '0' }}"></div>
    <script src="{{ asset('js/ai-chat-widget.js') }}" defer></script>
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            if (!window.AIChatWidget) return;
            var cfg = document.getElementById('ai-chat-widget-config');
            if (cfg && cfg.dataset.enabled !== '1') return;

            window.AIChatWidget.init({
                endpoint: cfg ? cfg.dataset.endpoint : '/api/chat',
                historyEndpoint: cfg ? cfg.dataset.historyEndpoint : '/api/chat/history',
                authenticated: cfg ? cfg.dataset.authenticated === '1' : false,
                botName: cfg ? cfg.dataset.botName : 'Trợ lý AI',
                greeting: cfg ? cfg.dataset.greeting : 'Xin chào! Mình có thể giúp gì cho bạn?',
                placeholder: cfg ? cfg.dataset.placeholder : 'Nhập nội dung…',
                maxMessages: cfg ? Number(cfg.dataset.maxMessages || 40) : 40,
                enableStreaming: cfg ? cfg.dataset.enableStreaming === '1' : true
            });
        });
    </script>
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            document.querySelectorAll('.js-auto-dismiss-alert').forEach(function (el) {
                setTimeout(function () {
                    el.classList.add('opacity-0');
                    setTimeout(function () {
                        el.remove();
                    }, 500);
                }, 5000);
            });
        });
    </script>

    @stack('scripts')
</body>
</html>
