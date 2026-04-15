<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AiChatSetting;
use Illuminate\Http\Request;

class AiChatSettingController extends Controller
{
    public function index()
    {
        $setting = AiChatSetting::current();

        return view('admin.ai-chat.index', compact('setting'));
    }

    public function update(Request $request)
    {
        $setting = AiChatSetting::current();

        $data = $request->validate([
            'bot_name' => ['required', 'string', 'max:120'],
            'greeting' => ['nullable', 'string', 'max:1000'],
            'placeholder' => ['required', 'string', 'max:180'],
            'max_messages' => ['required', 'integer', 'min:10', 'max:200'],
        ]);

        $setting->update([
            ...$data,
            'is_enabled' => $request->boolean('is_enabled'),
            'enable_streaming' => $request->boolean('enable_streaming'),
            'use_product_catalog' => $request->boolean('use_product_catalog'),
            'use_product_retrieval' => $request->boolean('use_product_retrieval'),
        ]);

        return redirect()->route('admin.ai-chat.index')->with('success', 'Đã cập nhật cấu hình AI Chatbox.');
    }
}
