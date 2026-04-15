<?php

namespace App\Http\Controllers;

use App\Models\Address;
use App\Models\Order;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Redirect;
use Illuminate\Validation\Rules\Password;
use Illuminate\View\View;

class ProfileController extends Controller
{
    public function edit(Request $request): View
    {
        $user = $request->user();
        $addresses = $user->addresses()->orderByDesc('is_default')->get();
        $ordersPreview = $user->orders()->with('items.productVariant.product')->latest()->limit(5)->get();
        $ordersPaginated = $user->orders()
            ->with(['items.productVariant.product', 'payment'])
            ->latest()
            ->paginate(12)
            ->withQueryString();
        $orderStats = [
            'total' => $user->orders()->count(),
            'pending' => $user->orders()->whereIn('status', ['pending', 'awaiting_payment'])->count(),
            'shipping' => $user->orders()->where('status', 'shipping')->count(),
            'completed' => $user->orders()->where('status', 'completed')->count(),
        ];

        return view('profile.edit', compact('user', 'addresses', 'ordersPreview', 'ordersPaginated', 'orderStats'));
    }

    public function showOrder(Request $request, Order $order): View
    {
        abort_unless($order->user_id === $request->user()->id, 403);

        $order->load(['items.productVariant.product', 'address', 'shippingMethod', 'payment']);

        return view('profile.order-show', compact('order'));
    }

    public function update(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:users,email,'.$request->user()->id],
            'phone' => ['nullable', 'string', 'max:20'],
        ]);

        $user = $request->user();
        $user->fill($data);

        if ($user->isDirty('email')) {
            $user->email_verified_at = null;
        }

        $user->save();

        return Redirect::route('profile.edit')->with('success', 'Cập nhật thông tin thành công.');
    }

    public function updatePassword(Request $request): RedirectResponse
    {
        $request->validate([
            'current_password' => ['required', 'current_password'],
            'password' => ['required', Password::defaults(), 'confirmed'],
        ]);

        $request->user()->update([
            'password' => Hash::make($request->password),
        ]);

        return Redirect::route('profile.edit')->with('success', 'Đổi mật khẩu thành công.');
    }

    public function storeAddress(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'phone' => ['required', 'string', 'max:20'],
            'province' => ['required', 'string', 'max:255'],
            'district' => ['required', 'string', 'max:255'],
            'ward' => ['required', 'string', 'max:255'],
            'street' => ['required', 'string', 'max:500'],
        ]);

        $data['user_id'] = $request->user()->id;
        $data['is_default'] = ! $request->user()->addresses()->exists();

        $request->user()->addresses()->create($data);

        return Redirect::route('profile.edit')->with('success', 'Thêm địa chỉ thành công.');
    }

    public function setDefaultAddress(Request $request, Address $address): RedirectResponse
    {
        if ($address->user_id !== $request->user()->id) {
            abort(403);
        }

        $request->user()->addresses()->update(['is_default' => false]);
        $address->update(['is_default' => true]);

        return Redirect::route('profile.edit')->with('success', 'Đã đặt địa chỉ mặc định.');
    }

    public function destroyAddress(Request $request, Address $address): RedirectResponse
    {
        if ($address->user_id !== $request->user()->id) {
            abort(403);
        }

        $address->delete();

        return Redirect::route('profile.edit')->with('success', 'Đã xóa địa chỉ.');
    }

    public function destroy(Request $request): RedirectResponse
    {
        $request->validateWithBag('userDeletion', [
            'password' => ['required', 'current_password'],
        ]);

        $user = $request->user();
        Auth::logout();
        $user->delete();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return Redirect::to('/');
    }
}
