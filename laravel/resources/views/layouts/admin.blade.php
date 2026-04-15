<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Admin') - {{ config('app.name') }}</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @stack('styles')
</head>
<body class="bg-gray-100 min-h-screen" x-data="{ sidebarOpen: true, mobileSidebarOpen: false }">
    <div class="flex">
        <div x-show="mobileSidebarOpen"
             @click="mobileSidebarOpen = false"
             class="fixed inset-0 z-40 bg-black/40 lg:hidden"
             x-cloak></div>
        {{-- Sidebar --}}
        @include('admin.partials.sidebar')

        {{-- Main area --}}
        <div class="flex-1 flex flex-col min-h-screen transition-all duration-300"
             :class="sidebarOpen ? 'lg:ml-64' : 'lg:ml-16'">

            {{-- Topbar --}}
            @include('admin.partials.topbar')

            {{-- Content --}}
            <main class="flex-1 p-4 sm:p-6">
                <div id="global-ajax-toast" class="hidden fixed top-5 left-1/2 -translate-x-1/2 z-50 max-w-md px-4 py-3 rounded-lg shadow-lg text-sm font-medium"></div>
                @if(session('success'))
                    <div class="js-auto-dismiss-alert bg-green-50 border border-green-200 text-green-800 px-4 py-3 rounded-lg mb-5 flex items-center gap-2 transition-opacity duration-500">
                        <svg class="w-5 h-5 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/>
                        </svg>
                        {{ session('success') }}
                    </div>
                @endif

                @if(session('error'))
                    <div class="js-auto-dismiss-alert bg-red-50 border border-red-200 text-red-800 px-4 py-3 rounded-lg mb-5 flex items-center gap-2 transition-opacity duration-500">
                        <svg class="w-5 h-5 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z" clip-rule="evenodd"/>
                        </svg>
                        {{ session('error') }}
                    </div>
                @endif

                @yield('content')
            </main>
        </div>
    </div>

    @stack('scripts')
    <script>
    (function () {
        const csrf = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content');
        const toastEl = document.getElementById('global-ajax-toast');
        let toastTimer = null;

        function showToast(message, isError = false) {
            if (!toastEl) return;
            toastEl.textContent = message;
            toastEl.className = `fixed top-5 left-1/2 -translate-x-1/2 z-50 max-w-md px-4 py-3 rounded-lg shadow-lg text-sm font-medium ${
                isError ? 'bg-red-600 text-white' : 'bg-green-600 text-white'
            }`;
            toastEl.classList.remove('hidden');

            if (toastTimer) clearTimeout(toastTimer);
            toastTimer = setTimeout(() => toastEl.classList.add('hidden'), 5000);
        }

        async function submitAjaxDelete(form) {
            const confirmText = form.dataset.confirm || 'Bạn có chắc muốn xóa?';
            if (!window.confirm(confirmText)) return;

            const row = form.closest('[data-delete-row]') || form.closest('tr') || form.closest('.bg-white');
            const button = form.querySelector('button[type="submit"]');
            if (button) button.disabled = true;

            try {
                const response = await fetch(form.action, {
                    method: 'POST',
                    headers: {
                        'X-CSRF-TOKEN': csrf || '',
                        'X-Requested-With': 'XMLHttpRequest',
                        'Accept': 'application/json',
                    },
                    body: new URLSearchParams({ _method: 'DELETE' }),
                });

                const contentType = response.headers.get('content-type') || '';
                let payload = null;
                if (contentType.includes('application/json')) {
                    payload = await response.json();
                }

                if (!response.ok || (payload && payload.success === false)) {
                    throw new Error(payload?.message || 'Xóa thất bại.');
                }

                if (row) {
                    row.remove();
                }

                const countEl = document.getElementById('menu-total-count');
                if (countEl) {
                    const next = Math.max(0, Number(countEl.textContent || '0') - 1);
                    countEl.textContent = String(next);
                }

                showToast(payload?.message || 'Đã xóa thành công.');
            } catch (error) {
                showToast(error.message || 'Có lỗi xảy ra, vui lòng thử lại.', true);
            } finally {
                if (button) button.disabled = false;
            }
        }

        document.addEventListener('submit', function (e) {
            const form = e.target;
            if (!(form instanceof HTMLFormElement)) return;
            if (!form.classList.contains('js-ajax-delete')) return;
            e.preventDefault();
            submitAjaxDelete(form);
        });

        document.querySelectorAll('.js-auto-dismiss-alert').forEach((el) => {
            setTimeout(() => {
                el.classList.add('opacity-0');
                setTimeout(() => el.remove(), 500);
            }, 5000);
        });
    })();
    </script>
</body>
</html>
