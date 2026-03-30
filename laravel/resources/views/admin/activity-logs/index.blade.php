@extends('layouts.admin')
@section('title', 'Theo dõi hoạt động')

@section('content')
<div class="flex justify-between items-center mb-6">
    <div>
        <h2 class="text-xl font-bold text-gray-800">Theo dõi hoạt động</h2>
        <p class="text-sm text-gray-500 mt-1">Ghi lại thao tác của tài khoản truy cập Admin Panel</p>
    </div>
</div>

<div class="bg-white rounded-xl shadow-sm border border-gray-100 p-4 mb-5">
    <form method="GET" class="grid grid-cols-1 md:grid-cols-6 gap-3 items-end">
        <div class="md:col-span-2">
            <label class="block text-xs font-medium text-gray-600 mb-1">Tìm kiếm</label>
            <input type="text" name="q" value="{{ request('q') }}"
                   placeholder="route, mô tả, url, ip..."
                   class="w-full rounded-lg border-gray-200 focus:border-blue-500 focus:ring-blue-500 text-sm" />
        </div>

        <div>
            <label class="block text-xs font-medium text-gray-600 mb-1">Tài khoản</label>
            <select name="user_id" class="w-full rounded-lg border-gray-200 focus:border-blue-500 focus:ring-blue-500 text-sm">
                <option value="">-- Tất cả --</option>
                @foreach($users as $u)
                    <option value="{{ $u->id }}" @selected((string)request('user_id') === (string)$u->id)>
                        {{ $u->name }} ({{ $u->role->label() }})
                    </option>
                @endforeach
            </select>
        </div>

        <div>
            <label class="block text-xs font-medium text-gray-600 mb-1">Hành động</label>
            <select name="action" class="w-full rounded-lg border-gray-200 focus:border-blue-500 focus:ring-blue-500 text-sm">
                <option value="">-- Tất cả --</option>
                @foreach($actions as $a)
                    <option value="{{ $a }}" @selected((string)request('action') === (string)$a)>{{ $a }}</option>
                @endforeach
            </select>
        </div>

        <div>
            <label class="block text-xs font-medium text-gray-600 mb-1">Từ ngày</label>
            <input type="date" name="from" value="{{ request('from') }}"
                   class="w-full rounded-lg border-gray-200 focus:border-blue-500 focus:ring-blue-500 text-sm" />
        </div>

        <div>
            <label class="block text-xs font-medium text-gray-600 mb-1">Đến ngày</label>
            <input type="date" name="to" value="{{ request('to') }}"
                   class="w-full rounded-lg border-gray-200 focus:border-blue-500 focus:ring-blue-500 text-sm" />
        </div>

        <div class="flex gap-2">
            <button class="px-4 py-2 rounded-lg bg-blue-600 text-white text-sm font-medium hover:bg-blue-700 transition">
                Lọc
            </button>
            <a href="{{ route('admin.activity-logs.index') }}"
               class="px-4 py-2 rounded-lg bg-gray-100 text-gray-700 text-sm font-medium hover:bg-gray-200 transition">
                Reset
            </a>
        </div>
    </form>
</div>

<div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
    <div class="overflow-x-auto">
        <table class="min-w-full divide-y divide-gray-100 text-sm">
            <thead class="bg-gray-50">
                <tr>
                    <th class="px-4 py-3 text-left text-xs font-semibold text-gray-600">Thời gian</th>
                    <th class="px-4 py-3 text-left text-xs font-semibold text-gray-600">Tài khoản</th>
                    <th class="px-4 py-3 text-left text-xs font-semibold text-gray-600">Hành động</th>
                    <th class="px-4 py-3 text-left text-xs font-semibold text-gray-600">Mô tả</th>
                    <th class="px-4 py-3 text-left text-xs font-semibold text-gray-600">Request</th>
                    <th class="px-4 py-3 text-left text-xs font-semibold text-gray-600">IP</th>
                    <th class="px-4 py-3 text-right text-xs font-semibold text-gray-600">&nbsp;</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-50">
                @forelse($logs as $log)
                    @php
                        $action = $log->action ?? 'action';
                        $badge = match($action) {
                            'create' => 'bg-green-100 text-green-800',
                            'update' => 'bg-blue-100 text-blue-800',
                            'delete' => 'bg-red-100 text-red-800',
                            'view'   => 'bg-gray-100 text-gray-800',
                            default  => 'bg-yellow-100 text-yellow-800',
                        };
                    @endphp
                    <tr class="hover:bg-gray-50/50">
                        <td class="px-4 py-3 whitespace-nowrap text-gray-600">
                            {{ $log->created_at?->format('d/m/Y H:i:s') }}
                        </td>
                        <td class="px-4 py-3">
                            <div class="font-medium text-gray-900">
                                {{ $log->user_name ?? $log->user?->name ?? 'N/A' }}
                            </div>
                            <div class="text-xs text-gray-500">
                                {{ $log->user_role ?? ($log->user?->role?->label() ?? '') }}
                            </div>
                        </td>
                        <td class="px-4 py-3 whitespace-nowrap">
                            <span class="px-2.5 py-1 rounded-full text-xs font-semibold {{ $badge }}">{{ $action }}</span>
                        </td>
                        <td class="px-4 py-3">
                            <div class="text-gray-900 font-medium">{{ $log->description }}</div>
                            <div class="text-xs text-gray-500 mt-0.5">{{ $log->route_name }}</div>
                        </td>
                        <td class="px-4 py-3 whitespace-nowrap">
                            <span class="px-2 py-1 rounded-lg bg-gray-100 text-gray-700 text-xs font-semibold">{{ $log->method }}</span>
                            @if($log->response_status)
                                <span class="ml-1 px-2 py-1 rounded-lg bg-gray-100 text-gray-700 text-xs font-semibold">{{ $log->response_status }}</span>
                            @endif
                        </td>
                        <td class="px-4 py-3 whitespace-nowrap text-gray-600">{{ $log->ip_address }}</td>
                        <td class="px-4 py-3 whitespace-nowrap text-right">
                            <a href="{{ route('admin.activity-logs.show', $log) }}" class="text-blue-600 hover:text-blue-800 font-medium">Chi tiết</a>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="px-4 py-10 text-center text-gray-400">
                            Chưa có log nào.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    @if($logs->hasPages())
        <div class="p-4 border-t border-gray-100">
            {{ $logs->links() }}
        </div>
    @endif
</div>
@endsection
