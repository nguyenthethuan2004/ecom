<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('ai_chat_settings', function (Blueprint $table) {
            $table->id();
            $table->boolean('is_enabled')->default(true);
            $table->string('bot_name')->default('Trợ lý AI');
            $table->text('greeting')->nullable();
            $table->string('placeholder')->default('Nhập nội dung… (Enter gửi, Shift+Enter xuống dòng)');
            $table->unsignedSmallInteger('max_messages')->default(40);
            $table->boolean('enable_streaming')->default(true);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('ai_chat_settings');
    }
};
