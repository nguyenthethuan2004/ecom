@extends('layouts.admin')
@section('title', 'Sửa Menu')

@section('content')
<div class="mb-6">
    <h2 class="text-xl font-bold text-gray-800">Chỉnh sửa menu</h2>
    <p class="text-sm text-gray-500 mt-1">Cập nhật thông tin hiển thị của mục menu.</p>
</div>

@if(session('error'))
    <div class="js-auto-dismiss-alert mb-4 bg-red-50 border border-red-200 text-red-700 px-4 py-3 rounded-lg text-sm transition-opacity duration-500">{{ session('error') }}</div>
@endif

<form action="{{ route('admin.menus.update', $menu) }}" method="POST">
    @csrf
    @method('PUT')
    @include('admin.menus._form')
</form>
@endsection

