<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ShippingMethod;
use App\Models\ShippingFee;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class ShippingController extends Controller
{
    public function index()
    {
        $methods = ShippingMethod::query()
            ->with(['fees' => fn ($q) => $q->orderBy('province')])
            ->withCount('fees')
            ->get();

        return view('admin.shipping.index', compact('methods'));
    }

    public function store()
    {
        $data = request()->validate([
            'name'        => 'required|string|max:255',
            'code'        => 'required|string|max:50|unique:shipping_methods',
            'description' => 'nullable|string',
            'base_fee'    => 'required|numeric|min:0',
        ]);
        $data['is_active'] = request()->boolean('is_active');

        ShippingMethod::create($data);

        return redirect()->route('admin.shipping.index')
            ->with('success', 'Phương thức vận chuyển đã được tạo.');
    }

    public function update(ShippingMethod $shipping)
    {
        $data = request()->validate([
            'name'        => 'required|string|max:255',
            'description' => 'nullable|string',
            'base_fee'    => 'required|numeric|min:0',
        ]);
        $data['is_active'] = request()->boolean('is_active');

        $shipping->update($data);

        return redirect()->route('admin.shipping.index')
            ->with('success', 'Phương thức vận chuyển đã được cập nhật.');
    }

    public function destroy(Request $request, ShippingMethod $shipping)
    {
        $name = $shipping->name;
        $shipping->delete();

        if ($request->expectsJson() || $request->ajax()) {
            return response()->json([
                'success' => true,
                'message' => "Đã xóa phương thức vận chuyển \"{$name}\".",
            ]);
        }

        return redirect()->route('admin.shipping.index')
            ->with('success', 'Phương thức vận chuyển đã được xóa.');
    }

    public function storeFee(ShippingMethod $shipping)
    {
        $data = request()->validate([
            'province' => [
                'required',
                'string',
                'max:100',
                Rule::unique('shipping_fees', 'province')->where(fn ($q) => $q->where('shipping_method_id', $shipping->id)),
            ],
            'fee' => 'required|numeric|min:0',
        ]);
        $data['shipping_method_id'] = $shipping->id;

        ShippingFee::create($data);

        return redirect()->route('admin.shipping.index')
            ->with('success', 'Phí vận chuyển đã được thêm.');
    }

    public function updateFee(Request $request, ShippingMethod $shipping, ShippingFee $fee)
    {
        if ((int) $fee->shipping_method_id !== (int) $shipping->id) {
            abort(404);
        }

        $data = $request->validate([
            'province' => [
                'required',
                'string',
                'max:100',
                Rule::unique('shipping_fees', 'province')
                    ->where(fn ($q) => $q->where('shipping_method_id', $shipping->id))
                    ->ignore($fee->id),
            ],
            'fee' => 'required|numeric|min:0',
        ]);

        $fee->update($data);

        return redirect()->route('admin.shipping.index')
            ->with('success', 'Phí vận chuyển đã được cập nhật.');
    }

    public function destroyFee(Request $request, ShippingMethod $shipping, ShippingFee $fee)
    {
        if ((int) $fee->shipping_method_id !== (int) $shipping->id) {
            abort(404);
        }

        $province = $fee->province;
        $fee->delete();

        if ($request->expectsJson() || $request->ajax()) {
            return response()->json([
                'success' => true,
                'message' => "Đã xóa phí vận chuyển cho \"{$province}\".",
            ]);
        }

        return redirect()->route('admin.shipping.index')
            ->with('success', 'Phí vận chuyển đã được xóa.');
    }
}
