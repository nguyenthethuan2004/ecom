<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\MenuItemRequest;
use App\Models\MenuItem;
use Illuminate\Http\Request;

class MenuController extends Controller
{
    public function index()
    {
        $parents = MenuItem::whereNull('parent_id')
            ->with(['children'])
            ->orderBy('position')
            ->orderBy('sort_order')
            ->orderBy('title')
            ->get();

        $totalCount = MenuItem::count();

        return view('admin.menus.index', compact('parents', 'totalCount'));
    }

    public function create()
    {
        $parents = MenuItem::whereNull('parent_id')
            ->orderBy('position')
            ->orderBy('sort_order')
            ->orderBy('title')
            ->get();

        return view('admin.menus.create', compact('parents'));
    }

    public function store(MenuItemRequest $request)
    {
        $data = $request->validated();
        $data['is_active'] = $request->boolean('is_active');
        $data['open_in_new_tab'] = $request->boolean('open_in_new_tab');
        $data['sort_order'] = (int) ($data['sort_order'] ?? 0);

        if (! empty($data['parent_id'])) {
            $parent = MenuItem::findOrFail($data['parent_id']);
            if ($parent->position !== $data['position']) {
                return back()->withInput()->with('error', 'Menu con phải cùng vị trí (header/footer) với menu cha.');
            }
        }

        MenuItem::create($data);

        return redirect()->route('admin.menus.index')
            ->with('success', 'Mục menu đã được tạo thành công.');
    }

    public function edit(MenuItem $menu)
    {
        $parents = MenuItem::whereNull('parent_id')
            ->where('id', '!=', $menu->id)
            ->orderBy('position')
            ->orderBy('sort_order')
            ->orderBy('title')
            ->get();

        return view('admin.menus.edit', compact('menu', 'parents'));
    }

    public function update(MenuItemRequest $request, MenuItem $menu)
    {
        $data = $request->validated();
        $data['is_active'] = $request->boolean('is_active');
        $data['open_in_new_tab'] = $request->boolean('open_in_new_tab');
        $data['sort_order'] = (int) ($data['sort_order'] ?? 0);

        if (! empty($data['parent_id'])) {
            if ((int) $data['parent_id'] === (int) $menu->id) {
                return back()->withInput()->with('error', 'Không thể chọn chính nó làm menu cha.');
            }

            $parent = MenuItem::findOrFail($data['parent_id']);
            if ($parent->position !== $data['position']) {
                return back()->withInput()->with('error', 'Menu con phải cùng vị trí (header/footer) với menu cha.');
            }
        }

        $menu->update($data);

        return redirect()->route('admin.menus.index')
            ->with('success', 'Mục menu đã được cập nhật.');
    }

    public function destroy(Request $request, MenuItem $menu)
    {
        if ($menu->children()->exists()) {
            if ($request->expectsJson() || $request->ajax()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Không thể xóa menu cha đang có menu con.',
                ], 422);
            }

            return redirect()->route('admin.menus.index')
                ->with('error', 'Không thể xóa menu cha đang có menu con.');
        }

        $title = $menu->title;
        $menu->delete();

        if ($request->expectsJson() || $request->ajax()) {
            return response()->json([
                'success' => true,
                'message' => "Đã xóa menu \"{$title}\".",
            ]);
        }

        return redirect()->route('admin.menus.index')
            ->with('success', 'Mục menu đã được xóa.');
    }
}

