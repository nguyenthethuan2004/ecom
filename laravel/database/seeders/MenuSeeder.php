<?php

namespace Database\Seeders;

use App\Models\MenuItem;
use Illuminate\Database\Seeder;

class MenuSeeder extends Seeder
{
    public function run(): void
    {
        $headerItems = [
            ['title' => 'Trang chủ', 'url' => '/', 'sort_order' => 1],
            ['title' => 'Sản phẩm', 'url' => '/san-pham', 'sort_order' => 2],
            ['title' => 'Thời trang Nam', 'url' => '/danh-muc/ao-nam', 'sort_order' => 3],
            ['title' => 'Thời trang Nữ', 'url' => '/danh-muc/ao-nu', 'sort_order' => 4],
            ['title' => 'Trẻ em', 'url' => '/danh-muc/be-trai', 'sort_order' => 5],
            ['title' => 'Giày dép', 'url' => '/danh-muc/giay-dep', 'sort_order' => 6],
            ['title' => 'Phụ kiện', 'url' => '/danh-muc/phu-kien', 'sort_order' => 7],
        ];

        foreach ($headerItems as $item) {
            MenuItem::updateOrCreate(
                ['position' => 'header', 'title' => $item['title']],
                array_merge($item, [
                    'position' => 'header',
                    'is_active' => true,
                    'open_in_new_tab' => false,
                    'parent_id' => null,
                ])
            );
        }

        $footerItems = [
            ['title' => 'Hướng dẫn mua hàng', 'url' => '/san-pham', 'sort_order' => 1],
            ['title' => 'Chính sách đổi trả', 'url' => '/san-pham', 'sort_order' => 2],
            ['title' => 'Liên hệ', 'url' => '/', 'sort_order' => 3],
        ];

        foreach ($footerItems as $item) {
            MenuItem::updateOrCreate(
                ['position' => 'footer', 'title' => $item['title']],
                array_merge($item, [
                    'position' => 'footer',
                    'is_active' => true,
                    'open_in_new_tab' => false,
                    'parent_id' => null,
                ])
            );
        }
    }
}

