@extends('layouts.admin')
@section('title', 'Quản lý AI Chatbox')

@section('content')
<div class="max-w-4xl mx-auto">
    <div class="mb-6">
        <h2 class="text-xl font-bold text-gray-800">Quản lý AI Chatbox</h2>
        <p class="text-sm text-gray-500 mt-1">Cấu hình giao diện và hành vi của chatbox ở trang shop.</p>
    </div>

    <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6">
        <form action="{{ route('admin.ai-chat.update') }}" method="POST" class="space-y-5">
            @csrf
            @method('PUT')

            <div class="flex items-center justify-between p-4 rounded-lg border border-gray-200 bg-gray-50">
                <div>
                    <p class="font-medium text-gray-900">Bật AI Chatbox</p>
                    <p class="text-sm text-gray-500">Ẩn/hiện widget ở toàn bộ giao diện shop.</p>
                </div>
                <label class="inline-flex items-center cursor-pointer">
                    <input type="checkbox" name="is_enabled" value="1" class="sr-only peer" {{ old('is_enabled', $setting->is_enabled) ? 'checked' : '' }}>
                    <span class="w-11 h-6 bg-gray-300 rounded-full peer peer-checked:bg-blue-600 relative after:content-[''] after:absolute after:top-0.5 after:left-0.5 after:w-5 after:h-5 after:bg-white after:rounded-full after:transition-all peer-checked:after:translate-x-5"></span>
                </label>
            </div>

            <div>
                <label for="bot_name" class="block text-sm font-medium text-gray-700 mb-1">Tên bot</label>
                <input id="bot_name" name="bot_name" type="text" value="{{ old('bot_name', $setting->bot_name) }}"
                       class="w-full rounded-lg border-gray-300 focus:border-blue-500 focus:ring-blue-500" required>
                @error('bot_name') <p class="text-sm text-red-600 mt-1">{{ $message }}</p> @enderror
            </div>

            <div>
                <label for="greeting" class="block text-sm font-medium text-gray-700 mb-1">Lời chào mặc định</label>
                <textarea id="greeting" name="greeting" rows="3"
                          class="w-full rounded-lg border-gray-300 focus:border-blue-500 focus:ring-blue-500">{{ old('greeting', $setting->greeting) }}</textarea>
                @error('greeting') <p class="text-sm text-red-600 mt-1">{{ $message }}</p> @enderror
            </div>

            <div>
                <label for="placeholder" class="block text-sm font-medium text-gray-700 mb-1">Placeholder ô nhập</label>
                <input id="placeholder" name="placeholder" type="text" value="{{ old('placeholder', $setting->placeholder) }}"
                       class="w-full rounded-lg border-gray-300 focus:border-blue-500 focus:ring-blue-500" required>
                @error('placeholder') <p class="text-sm text-red-600 mt-1">{{ $message }}</p> @enderror
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div>
                    <label for="max_messages" class="block text-sm font-medium text-gray-700 mb-1">Số tin nhắn lưu local</label>
                    <input id="max_messages" name="max_messages" type="number" min="10" max="200"
                           value="{{ old('max_messages', $setting->max_messages) }}"
                           class="w-full rounded-lg border-gray-300 focus:border-blue-500 focus:ring-blue-500" required>
                    @error('max_messages') <p class="text-sm text-red-600 mt-1">{{ $message }}</p> @enderror
                </div>

                <div class="flex items-center justify-between p-4 rounded-lg border border-gray-200 bg-gray-50 mt-6 md:mt-0">
                    <div>
                        <p class="font-medium text-gray-900">Bật streaming</p>
                        <p class="text-sm text-gray-500">Hiển thị trả lời theo luồng nếu API hỗ trợ.</p>
                    </div>
                    <label class="inline-flex items-center cursor-pointer">
                        <input type="checkbox" name="enable_streaming" value="1" class="sr-only peer" {{ old('enable_streaming', $setting->enable_streaming) ? 'checked' : '' }}>
                        <span class="w-11 h-6 bg-gray-300 rounded-full peer peer-checked:bg-blue-600 relative after:content-[''] after:absolute after:top-0.5 after:left-0.5 after:w-5 after:h-5 after:bg-white after:rounded-full after:transition-all peer-checked:after:translate-x-5"></span>
                    </label>
                </div>
            </div>

            <div class="flex items-center justify-between p-4 rounded-lg border border-gray-200 bg-gray-50">
                <div>
                    <p class="font-medium text-gray-900">Đưa danh sách sản phẩm vào AI</p>
                    <p class="text-sm text-gray-500">Bot tư vấn theo sản phẩm đang bán (có cache, giới hạn số lượng trong cấu hình .env). Tắt nếu chỉ muốn trả lời chung.</p>
                </div>
                <label class="inline-flex items-center cursor-pointer">
                    <input type="checkbox" name="use_product_catalog" value="1" class="sr-only peer" {{ old('use_product_catalog', $setting->use_product_catalog ?? true) ? 'checked' : '' }}>
                    <span class="w-11 h-6 bg-gray-300 rounded-full peer peer-checked:bg-blue-600 relative after:content-[''] after:absolute after:top-0.5 after:left-0.5 after:w-5 after:h-5 after:bg-white after:rounded-full after:transition-all peer-checked:after:translate-x-5"></span>
                </label>
            </div>

            <div class="flex items-center justify-between p-4 rounded-lg border border-gray-200 bg-gray-50">
                <div>
                    <p class="font-medium text-gray-900">Truy xuất sản phẩm theo câu hỏi</p>
                    <p class="text-sm text-gray-500">Bổ sung sản phẩm khớp từ khóa trong tin nhắn gần nhất (catalog lớn). Cần bật “Đưa danh sách sản phẩm vào AI”. Cache ngắn hơn tổng quan; tắt nếu muốn chỉ dùng bảng tổng quan.</p>
                </div>
                <label class="inline-flex items-center cursor-pointer">
                    <input type="checkbox" name="use_product_retrieval" value="1" class="sr-only peer" {{ old('use_product_retrieval', $setting->use_product_retrieval ?? true) ? 'checked' : '' }}>
                    <span class="w-11 h-6 bg-gray-300 rounded-full peer peer-checked:bg-blue-600 relative after:content-[''] after:absolute after:top-0.5 after:left-0.5 after:w-5 after:h-5 after:bg-white after:rounded-full after:transition-all peer-checked:after:translate-x-5"></span>
                </label>
            </div>

            <div class="pt-2">
                <button type="submit"
                        class="inline-flex items-center px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 font-medium">
                    Lưu cấu hình
                </button>
            </div>
        </form>
    </div>
</div>
@endsection
