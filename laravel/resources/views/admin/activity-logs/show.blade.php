@extends('layouts.admin')
@section('title', 'Chi tiết log')

@section('content')
<div class="flex items-center justify-between mb-6">
    <div>
        <h2 class="text-xl font-bold text-gray-800">Chi tiết log</h2>
        <p class="text-sm text-gray-500 mt-1">{{ $log->description }}</p>
    </div>
    <a href="{{ url()->previous() }}" class="px-4 py-2 rounded-lg bg-gray-100 text-gray-700 text-sm font-medium hover:bg-gray-200 transition">
        ← Quay lại
    </a>
</div>

<div class="grid grid-cols-1 lg:grid-cols-2 gap-5">
    <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-5">
        <h3 class="text-sm font-bold text-gray-800 mb-4">Thông tin</h3>
        <dl class="space-y-2 text-sm">
            <div class="flex justify-between gap-4">
                <dt class="text-gray-500">Thời gian</dt>
                <dd class="text-gray-900 font-medium">{{ $log->created_at?->format('d/m/Y H:i:s') }}</dd>
            </div>
            <div class="flex justify-between gap-4">
                <dt class="text-gray-500">Tài khoản</dt>
                <dd class="text-gray-900 font-medium">{{ $log->user_name ?? $log->user?->name ?? 'N/A' }}</dd>
            </div>
            <div class="flex justify-between gap-4">
                <dt class="text-gray-500">Vai trò</dt>
                <dd class="text-gray-900 font-medium">{{ $log->user_role ?? ($log->user?->role?->label() ?? '') }}</dd>
            </div>
            <div class="flex justify-between gap-4">
                <dt class="text-gray-500">Action</dt>
                <dd class="text-gray-900 font-medium">{{ $log->action }}</dd>
            </div>
            <div class="flex justify-between gap-4">
                <dt class="text-gray-500">Route</dt>
                <dd class="text-gray-900 font-medium">{{ $log->route_name }}</dd>
            </div>
        </dl>
    </div>

    <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-5">
        <h3 class="text-sm font-bold text-gray-800 mb-4">Request</h3>
        <dl class="space-y-2 text-sm">
            <div class="flex justify-between gap-4">
                <dt class="text-gray-500">Method</dt>
                <dd class="text-gray-900 font-medium">{{ $log->method }}</dd>
            </div>
            <div class="flex justify-between gap-4">
                <dt class="text-gray-500">Status</dt>
                <dd class="text-gray-900 font-medium">{{ $log->response_status }}</dd>
            </div>
            <div class="flex justify-between gap-4">
                <dt class="text-gray-500">IP</dt>
                <dd class="text-gray-900 font-medium">{{ $log->ip_address }}</dd>
            </div>
            <div class="flex justify-between gap-4">
                <dt class="text-gray-500">Subject</dt>
                <dd class="text-gray-900 font-medium">
                    @if($log->subject_type || $log->subject_id)
                        {{ $log->subject_type }} {{ $log->subject_id ? "(#{$log->subject_id})" : '' }}
                    @else
                        -
                    @endif
                </dd>
            </div>
            <div class="space-y-1">
                <dt class="text-gray-500">URL</dt>
                <dd class="text-gray-900 break-all">{{ $log->url }}</dd>
            </div>
            <div class="space-y-1">
                <dt class="text-gray-500">User Agent</dt>
                <dd class="text-gray-900 break-all">{{ $log->user_agent }}</dd>
            </div>
        </dl>
    </div>
</div>

<div class="bg-white rounded-xl shadow-sm border border-gray-100 p-5 mt-5">
    <h3 class="text-sm font-bold text-gray-800 mb-3">Payload</h3>
    <pre class="bg-gray-50 border border-gray-100 rounded-lg p-4 text-xs overflow-auto">{{ $log->request_data ? json_encode($log->request_data, JSON_PRETTY_PRINT|JSON_UNESCAPED_UNICODE) : '-' }}</pre>
</div>
@endsection
