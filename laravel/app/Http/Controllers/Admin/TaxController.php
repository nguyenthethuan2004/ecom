<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\TaxConfig;
use App\Models\Category;
use Illuminate\Http\Request;

class TaxController extends Controller
{
    public function index()
    {
        $taxes = TaxConfig::with('category')->latest()->paginate(15);
        return view('admin.taxes.index', compact('taxes'));
    }

    public function create()
    {
        $categories = Category::where('is_active', true)->orderBy('name')->get();
        return view('admin.taxes.create', compact('categories'));
    }

    public function store()
    {
        $data = request()->validate([
            'name'        => 'required|string|max:255',
            'rate'        => 'required|numeric|min:0|max:1',
            'category_id' => 'nullable|exists:categories,id',
        ]);
        $data['is_active'] = request()->boolean('is_active');

        TaxConfig::create($data);

        return redirect()->route('admin.taxes.index')
            ->with('success', 'Cấu hình thuế đã được tạo.');
    }

    public function edit(TaxConfig $tax)
    {
        $categories = Category::where('is_active', true)->orderBy('name')->get();
        return view('admin.taxes.edit', compact('tax', 'categories'));
    }

    public function update(TaxConfig $tax)
    {
        $data = request()->validate([
            'name'        => 'required|string|max:255',
            'rate'        => 'required|numeric|min:0|max:1',
            'category_id' => 'nullable|exists:categories,id',
        ]);
        $data['is_active'] = request()->boolean('is_active');

        $tax->update($data);

        return redirect()->route('admin.taxes.index')
            ->with('success', 'Cấu hình thuế đã được cập nhật.');
    }

    public function destroy(Request $request, TaxConfig $tax)
    {
        $name = $tax->name;
        $tax->delete();

        if ($request->expectsJson() || $request->ajax()) {
            return response()->json([
                'success' => true,
                'message' => "Đã xóa cấu hình thuế \"{$name}\".",
            ]);
        }

        return redirect()->route('admin.taxes.index')
            ->with('success', 'Cấu hình thuế đã được xóa.');
    }
}
