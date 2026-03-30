<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Inventory;
use App\Models\StockMovement;
use App\Models\Supplier;
use App\Models\ProductVariant;
use App\Enums\StockMovementType;
use App\Http\Requests\Admin\StockAdjustmentRequest;
use Illuminate\Http\Request;

class InventoryController extends Controller
{
    public function index()
    {
        $inventories = Inventory::with(['productVariant.product'])
            ->when(request('low_stock'), fn($q) => $q->whereColumn('quantity', '<=', 'low_stock_threshold'))
            ->when(request('search'), function ($q) {
                $q->whereHas('productVariant.product', fn($p) => $p->where('name', 'like', '%' . request('search') . '%'));
            })
            ->paginate(20);

        return view('admin.inventory.index', compact('inventories'));
    }

    public function show(Inventory $inventory)
    {
        $inventory->load('productVariant.product');
        $movements = $inventory->stockMovements()->with(['user', 'supplier'])->latest()->paginate(15);
        $suppliers = Supplier::where('is_active', true)->orderBy('name')->get();

        return view('admin.inventory.show', compact('inventory', 'movements', 'suppliers'));
    }

    public function addStock(StockAdjustmentRequest $request, Inventory $inventory)
    {
        $data = $request->validated();

        $data['inventory_id'] = $inventory->id;
        $data['user_id'] = auth()->id();

        $type = $data['type'];
        $qty = (int) $data['quantity'];

        // Business rules:
        // - import/return: increase stock
        // - export: decrease stock (only if enough stock)
        // - adjustment: align actual count (increase only in this UI; use Inventory module for full adjustment)
        if ($type === 'export') {
            if ($inventory->quantity < $qty) {
                return redirect()->back()->with('error', 'Không thể xuất kho vượt quá tồn hiện tại.');
            }
            $inventory->decrement('quantity', $qty);
        } else {
            $inventory->increment('quantity', $qty);
        }

        StockMovement::create($data);

        return redirect()->route('admin.inventory.show', $inventory)
            ->with('success', 'Cập nhật kho thành công.');
    }

    public function suppliers()
    {
        $suppliers = Supplier::withCount('stockMovements')->latest()->paginate(15);
        return view('admin.inventory.suppliers', compact('suppliers'));
    }

    public function storeSupplier()
    {
        $data = request()->validate([
            'name'    => 'required|string|max:255',
            'email'   => 'nullable|email|max:255',
            'phone'   => 'nullable|string|max:20',
            'address' => 'nullable|string|max:500',
            'note'    => 'nullable|string',
        ]);
        $data['is_active'] = request()->boolean('is_active');

        Supplier::create($data);

        return redirect()->route('admin.inventory.suppliers')
            ->with('success', 'Nhà cung cấp đã được thêm.');
    }

    public function editSupplier(Supplier $supplier)
    {
        $suppliers = Supplier::withCount('stockMovements')->latest()->paginate(15);
        return view('admin.inventory.suppliers', compact('suppliers', 'supplier'));
    }

    public function updateSupplier(Supplier $supplier)
    {
        $data = request()->validate([
            'name'    => 'required|string|max:255',
            'email'   => 'nullable|email|max:255',
            'phone'   => 'nullable|string|max:20',
            'address' => 'nullable|string|max:500',
            'note'    => 'nullable|string',
        ]);
        $data['is_active'] = request()->boolean('is_active');

        $supplier->update($data);

        return redirect()->route('admin.inventory.suppliers')
            ->with('success', 'Cập nhật nhà cung cấp thành công.');
    }

    public function destroySupplier(Request $request, Supplier $supplier)
    {
        if ($supplier->stockMovements()->exists()) {
            if ($request->expectsJson() || $request->ajax()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Không thể xóa nhà cung cấp đã có lịch sử nhập kho.',
                ], 422);
            }
            return redirect()->route('admin.inventory.suppliers')
                ->with('error', 'Không thể xóa nhà cung cấp đã có lịch sử nhập kho.');
        }

        $name = $supplier->name;
        $supplier->delete();

        if ($request->expectsJson() || $request->ajax()) {
            return response()->json([
                'success' => true,
                'message' => "Đã xóa nhà cung cấp \"{$name}\".",
            ]);
        }

        return redirect()->route('admin.inventory.suppliers')
            ->with('success', 'Đã xóa nhà cung cấp.');
    }
}
