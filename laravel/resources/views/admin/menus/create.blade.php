@extends('layouts.admin')
@section('title', 'Thêm Menu')

@section('content')
<div class="mb-6">
    <h2 class="text-xl font-bold text-gray-800">Thêm mục menu</h2>
    <p class="text-sm text-gray-500 mt-1">Tạo liên kết hiển thị ở header hoặc footer.</p>
</div>

@if(session('error'))
    <div class="js-auto-dismiss-alert mb-4 bg-red-50 border border-red-200 text-red-700 px-4 py-3 rounded-lg text-sm transition-opacity duration-500">{{ session('error') }}</div>
@endif

<form action="{{ route('admin.menus.store') }}" method="POST">
    @csrf
    @include('admin.menus._form')
</form>
@endsection

