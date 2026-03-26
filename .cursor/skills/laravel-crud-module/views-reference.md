# Admin Blade View Templates

## Index View (admin/{names}/index.blade.php)

```blade
@extends('layouts.admin')

@section('title', '{Name} Management')

@section('content')
<div class="max-w-7xl mx-auto">
    <div class="flex justify-between items-center mb-6">
        <h1 class="text-2xl font-bold text-gray-800">Quản lý {Name}</h1>
        <a href="{{ route('admin.{names}.create') }}"
           class="bg-blue-600 text-white px-4 py-2 rounded-lg hover:bg-blue-700 transition">
            + Thêm mới
        </a>
    </div>

    @if(session('success'))
        <div class="bg-green-100 border border-green-300 text-green-700 px-4 py-3 rounded mb-4">
            {{ session('success') }}
        </div>
    @endif

    <div class="bg-white rounded-lg shadow overflow-hidden">
        <table class="min-w-full divide-y divide-gray-200">
            <thead class="bg-gray-50">
                <tr>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">ID</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Tên</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Trạng thái</th>
                    <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase">Thao tác</th>
                </tr>
            </thead>
            <tbody class="bg-white divide-y divide-gray-200">
                @forelse(${names} as ${name})
                    <tr>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">{{ ${name}->id }}</td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">{{ ${name}->name }}</td>
                        <td class="px-6 py-4 whitespace-nowrap">
                            <span class="px-2 py-1 text-xs rounded-full {{ ${name}->is_active ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800' }}">
                                {{ ${name}->is_active ? 'Active' : 'Inactive' }}
                            </span>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-right text-sm">
                            <a href="{{ route('admin.{names}.edit', ${name}) }}" class="text-blue-600 hover:text-blue-900 mr-3">Sửa</a>
                            <form action="{{ route('admin.{names}.destroy', ${name}) }}" method="POST" class="inline"
                                  onsubmit="return confirm('Bạn có chắc muốn xóa?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="text-red-600 hover:text-red-900">Xóa</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="4" class="px-6 py-4 text-center text-gray-500">Không có dữ liệu</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="mt-4">
        {{ ${names}->links() }}
    </div>
</div>
@endsection
```

## Create View (admin/{names}/create.blade.php)

```blade
@extends('layouts.admin')

@section('title', 'Thêm {Name}')

@section('content')
<div class="max-w-3xl mx-auto">
    <div class="flex items-center mb-6">
        <a href="{{ route('admin.{names}.index') }}" class="text-gray-500 hover:text-gray-700 mr-3">
            &larr; Quay lại
        </a>
        <h1 class="text-2xl font-bold text-gray-800">Thêm {Name} mới</h1>
    </div>

    <form action="{{ route('admin.{names}.store') }}" method="POST" enctype="multipart/form-data"
          class="bg-white rounded-lg shadow p-6 space-y-6">
        @csrf

        <div>
            <label for="name" class="block text-sm font-medium text-gray-700 mb-1">Tên</label>
            <input type="text" name="name" id="name" value="{{ old('name') }}"
                   class="w-full border-gray-300 rounded-lg shadow-sm focus:ring-blue-500 focus:border-blue-500 @error('name') border-red-500 @enderror">
            @error('name')
                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
            @enderror
        </div>

        <!-- Add more fields here -->

        <div class="flex items-center">
            <input type="checkbox" name="is_active" id="is_active" value="1" {{ old('is_active', true) ? 'checked' : '' }}
                   class="rounded border-gray-300 text-blue-600 shadow-sm focus:ring-blue-500">
            <label for="is_active" class="ml-2 text-sm text-gray-700">Kích hoạt</label>
        </div>

        <div class="flex justify-end">
            <button type="submit" class="bg-blue-600 text-white px-6 py-2 rounded-lg hover:bg-blue-700 transition">
                Lưu
            </button>
        </div>
    </form>
</div>
@endsection
```

## Edit View (admin/{names}/edit.blade.php)

```blade
@extends('layouts.admin')

@section('title', 'Sửa {Name}')

@section('content')
<div class="max-w-3xl mx-auto">
    <div class="flex items-center mb-6">
        <a href="{{ route('admin.{names}.index') }}" class="text-gray-500 hover:text-gray-700 mr-3">
            &larr; Quay lại
        </a>
        <h1 class="text-2xl font-bold text-gray-800">Sửa {Name}: {{ ${name}->name }}</h1>
    </div>

    <form action="{{ route('admin.{names}.update', ${name}) }}" method="POST" enctype="multipart/form-data"
          class="bg-white rounded-lg shadow p-6 space-y-6">
        @csrf
        @method('PUT')

        <div>
            <label for="name" class="block text-sm font-medium text-gray-700 mb-1">Tên</label>
            <input type="text" name="name" id="name" value="{{ old('name', ${name}->name) }}"
                   class="w-full border-gray-300 rounded-lg shadow-sm focus:ring-blue-500 focus:border-blue-500 @error('name') border-red-500 @enderror">
            @error('name')
                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
            @enderror
        </div>

        <!-- Add more fields here, pre-filled with ${name}->field -->

        <div class="flex items-center">
            <input type="checkbox" name="is_active" id="is_active" value="1" {{ old('is_active', ${name}->is_active) ? 'checked' : '' }}
                   class="rounded border-gray-300 text-blue-600 shadow-sm focus:ring-blue-500">
            <label for="is_active" class="ml-2 text-sm text-gray-700">Kích hoạt</label>
        </div>

        <div class="flex justify-end">
            <button type="submit" class="bg-blue-600 text-white px-6 py-2 rounded-lg hover:bg-blue-700 transition">
                Cập nhật
            </button>
        </div>
    </form>
</div>
@endsection
```

## Shop Show View (shop/{names}/show.blade.php)

```blade
@extends('layouts.app')

@section('title', ${name}->name)

@section('content')
<div class="max-w-7xl mx-auto px-4 py-8">
    <nav class="text-sm text-gray-500 mb-6">
        <a href="/" class="hover:text-gray-700">Trang chủ</a>
        <span class="mx-2">/</span>
        <span class="text-gray-900">{{ ${name}->name }}</span>
    </nav>

    <div class="bg-white rounded-lg shadow p-6">
        <h1 class="text-3xl font-bold text-gray-900 mb-4">{{ ${name}->name }}</h1>
        <div class="prose max-w-none">
            {!! ${name}->description !!}
        </div>
    </div>
</div>
@endsection
```

## Image Upload Field

When module needs image upload, add to form:

```blade
<div>
    <label for="image" class="block text-sm font-medium text-gray-700 mb-1">Hình ảnh</label>
    @if(isset(${name}) && ${name}->image)
        <div class="mb-2">
            <img src="{{ Storage::url(${name}->image) }}" alt="" class="h-32 w-32 object-cover rounded">
        </div>
    @endif
    <input type="file" name="image" id="image" accept="image/*"
           class="block w-full text-sm text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded file:border-0 file:text-sm file:font-semibold file:bg-blue-50 file:text-blue-700 hover:file:bg-blue-100">
    @error('image')
        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
    @enderror
</div>
```

Handle in controller:
```php
if ($request->hasFile('image')) {
    $path = $request->file('image')->store('images/{names}', 'public');
    $data['image'] = $path;
}
```
