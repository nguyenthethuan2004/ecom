@extends('layouts.shop')
@section('title', 'Thanh toán')

@section('content')
<div class="max-w-7xl mx-auto px-4 py-8"
     x-data="checkoutPage()"
     x-init="init()">

    {{-- Breadcrumb --}}
    <nav class="flex items-center gap-2 text-sm text-gray-500 mb-6">
        <a href="{{ route('home') }}" class="hover:text-blue-600 transition">Trang chủ</a>
        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
        <span class="text-gray-800 font-medium">Thanh toán</span>
    </nav>

    <h1 class="text-2xl font-bold text-gray-900 mb-8">Thanh toán</h1>

    {{-- Validation errors --}}
    @if($errors->any())
        <div class="js-auto-dismiss-alert bg-red-50 border border-red-200 text-red-700 px-4 py-3 rounded-lg mb-6 transition-opacity duration-500">
            <ul class="list-disc list-inside space-y-1">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    @if(session('error'))
        <div class="js-auto-dismiss-alert bg-red-50 border border-red-200 text-red-700 px-4 py-3 rounded-lg mb-6 transition-opacity duration-500">
            {{ session('error') }}
        </div>
    @endif

    <form action="{{ route('checkout.place-order') }}" method="POST" @submit="submitting = true">
        @csrf
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">

            {{-- LEFT: Thông tin đặt hàng --}}
            <div class="lg:col-span-2 space-y-6">

                {{-- 1. Địa chỉ giao hàng --}}
                <div class="bg-white rounded-lg shadow-sm p-6">
                    <div class="flex items-center justify-between mb-4">
                        <h2 class="text-lg font-semibold text-gray-900 flex items-center gap-2">
                            <span class="w-7 h-7 bg-blue-600 text-white rounded-full flex items-center justify-center text-sm font-bold">1</span>
                            Địa chỉ giao hàng
                        </h2>
                        <button type="button" @click="showAddressForm = !showAddressForm"
                                class="text-sm text-blue-600 hover:text-blue-700 font-medium">
                            <span x-text="showAddressForm ? 'Hủy' : '+ Thêm địa chỉ mới'"></span>
                        </button>
                    </div>

                    @if($addresses->isEmpty() && !isset($showAddressForm))
                        <p class="text-gray-500 text-sm">Bạn chưa có địa chỉ nào. Vui lòng thêm địa chỉ giao hàng.</p>
                    @endif

                    {{-- Danh sách địa chỉ --}}
                    <div class="space-y-3" x-show="!showAddressForm || {{ $addresses->count() }} > 0">
                        @foreach($addresses as $address)
                            <label class="flex items-start gap-3 p-4 border-2 rounded-lg cursor-pointer transition"
                                   :class="selectedAddress == {{ $address->id }}
                                       ? 'border-blue-600 bg-blue-50'
                                       : 'border-gray-200 hover:border-gray-300'">
                                <input type="radio" name="address_id" value="{{ $address->id }}"
                                       x-model.number="selectedAddress"
                                       @change="recalculate()"
                                       class="mt-1 text-blue-600 focus:ring-blue-500"
                                       {{ $address->is_default ? 'checked' : '' }}>
                                <div class="flex-1 min-w-0">
                                    <div class="flex items-center gap-2 mb-1">
                                        <span class="font-medium text-gray-900">{{ $address->name }}</span>
                                        <span class="text-gray-500 text-sm">{{ $address->phone }}</span>
                                        @if($address->is_default)
                                            <span class="text-xs bg-blue-100 text-blue-700 px-2 py-0.5 rounded-full font-medium">Mặc định</span>
                                        @endif
                                    </div>
                                    <p class="text-sm text-gray-600">{{ $address->full_address }}</p>
                                </div>
                            </label>
                        @endforeach
                    </div>

                    {{-- Form thêm địa chỉ mới --}}
                    <div x-show="showAddressForm" x-transition class="mt-4 border border-gray-200 rounded-lg p-4 bg-gray-50">
                        <h3 class="font-medium text-gray-800 mb-3">Thêm địa chỉ mới</h3>
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">Họ tên</label>
                                <input type="text" x-model="newAddress.name"
                                       class="w-full border-gray-300 rounded-lg text-sm focus:ring-blue-500 focus:border-blue-500"
                                       placeholder="Nguyễn Văn A">
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">Số điện thoại</label>
                                <input type="text" x-model="newAddress.phone"
                                       class="w-full border-gray-300 rounded-lg text-sm focus:ring-blue-500 focus:border-blue-500"
                                       placeholder="0912 345 678">
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">Tỉnh/Thành phố</label>
                                <input type="text" x-model="newAddress.province"
                                       class="w-full border-gray-300 rounded-lg text-sm focus:ring-blue-500 focus:border-blue-500"
                                       placeholder="Hồ Chí Minh">
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">Quận/Huyện</label>
                                <input type="text" x-model="newAddress.district"
                                       class="w-full border-gray-300 rounded-lg text-sm focus:ring-blue-500 focus:border-blue-500"
                                       placeholder="Quận 1">
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">Phường/Xã</label>
                                <input type="text" x-model="newAddress.ward"
                                       class="w-full border-gray-300 rounded-lg text-sm focus:ring-blue-500 focus:border-blue-500"
                                       placeholder="Phường Bến Nghé">
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">Địa chỉ cụ thể</label>
                                <input type="text" x-model="newAddress.street"
                                       class="w-full border-gray-300 rounded-lg text-sm focus:ring-blue-500 focus:border-blue-500"
                                       placeholder="123 Nguyễn Huệ">
                            </div>
                        </div>
                        <div class="mt-4 flex items-center gap-3">
                            <button type="button" @click="saveAddress()"
                                    class="bg-blue-600 text-white px-4 py-2 rounded-lg text-sm font-medium hover:bg-blue-700 transition"
                                    :disabled="savingAddress">
                                <span x-show="!savingAddress">Lưu địa chỉ</span>
                                <span x-show="savingAddress">Đang lưu...</span>
                            </button>
                            <button type="button" @click="showAddressForm = false"
                                    class="text-gray-600 text-sm hover:text-gray-800">Hủy</button>
                        </div>
                        <p x-show="addressError" x-text="addressError" class="mt-2 text-sm text-red-600"></p>
                    </div>
                </div>

                {{-- 2. Phương thức vận chuyển --}}
                <div class="bg-white rounded-lg shadow-sm p-6">
                    <h2 class="text-lg font-semibold text-gray-900 mb-4 flex items-center gap-2">
                        <span class="w-7 h-7 bg-blue-600 text-white rounded-full flex items-center justify-center text-sm font-bold">2</span>
                        Phương thức vận chuyển
                    </h2>

                    <div class="space-y-3">
                        @foreach($shippingMethods as $method)
                            <label class="flex items-center justify-between p-4 border-2 rounded-lg cursor-pointer transition"
                                   :class="selectedShipping == {{ $method->id }}
                                       ? 'border-blue-600 bg-blue-50'
                                       : 'border-gray-200 hover:border-gray-300'">
                                <div class="flex items-center gap-3">
                                    <input type="radio" name="shipping_method_id" value="{{ $method->id }}"
                                           x-model.number="selectedShipping"
                                           @change="recalculate()"
                                           class="text-blue-600 focus:ring-blue-500"
                                           {{ $loop->first ? 'checked' : '' }}>
                                    <div>
                                        <span class="font-medium text-gray-900">{{ $method->name }}</span>
                                        @if($method->description)
                                            <p class="text-sm text-gray-500">{{ $method->description }}</p>
                                        @endif
                                    </div>
                                </div>
                                <span class="font-semibold text-gray-900">{{ number_format($method->base_fee, 0, ',', '.') }}₫</span>
                            </label>
                        @endforeach
                    </div>
                </div>

                {{-- 3. Phương thức thanh toán --}}
                <div class="bg-white rounded-lg shadow-sm p-6">
                    <h2 class="text-lg font-semibold text-gray-900 mb-4 flex items-center gap-2">
                        <span class="w-7 h-7 bg-blue-600 text-white rounded-full flex items-center justify-center text-sm font-bold">3</span>
                        Phương thức thanh toán
                    </h2>

                    <div class="space-y-3">
                        @foreach($paymentMethods as $pm)
                            @php $gatewayOn = $pm->isGatewayEnabled(); @endphp
                            <label class="flex items-center gap-3 p-4 border-2 rounded-lg cursor-pointer transition {{ ! $gatewayOn && $pm->isOnlineGateway() ? 'opacity-75' : '' }}"
                                   :class="selectedPayment === '{{ $pm->value }}'
                                       ? 'border-blue-600 bg-blue-50'
                                       : 'border-gray-200 hover:border-gray-300'">
                                <input type="radio" name="payment_method" value="{{ $pm->value }}"
                                       x-model="selectedPayment"
                                       class="text-blue-600 focus:ring-blue-500"
                                       {{ $pm === \App\Enums\PaymentMethod::COD ? 'checked' : '' }}>
                                <div class="flex items-center gap-3 flex-1 min-w-0">
                                    @if($pm === \App\Enums\PaymentMethod::COD)
                                        <div class="w-10 h-10 bg-green-100 rounded-lg flex items-center justify-center">
                                            <svg class="w-5 h-5 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 9V7a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2m2 4h10a2 2 0 002-2v-6a2 2 0 00-2-2H9a2 2 0 00-2 2v6a2 2 0 002 2zm7-5a2 2 0 11-4 0 2 2 0 014 0z"/>
                                            </svg>
                                        </div>
                                    @elseif($pm === \App\Enums\PaymentMethod::VNPAY)
                                        <div class="w-10 h-10 bg-blue-100 rounded-lg flex items-center justify-center">
                                            <span class="text-xs font-bold text-blue-700">VNPay</span>
                                        </div>
                                    @elseif($pm === \App\Enums\PaymentMethod::MOMO)
                                        <div class="w-10 h-10 bg-pink-100 rounded-lg flex items-center justify-center">
                                            <span class="text-xs font-bold text-pink-700">MoMo</span>
                                        </div>
                                    @elseif($pm === \App\Enums\PaymentMethod::SEPAY)
                                        <div class="w-10 h-10 bg-emerald-100 rounded-lg flex items-center justify-center">
                                            <span class="text-xs font-bold text-emerald-800">SePay</span>
                                        </div>
                                    @endif
                                    <div class="flex flex-col sm:flex-row sm:items-center sm:gap-2 min-w-0">
                                        <span class="font-medium text-gray-900">{{ $pm->label() }}</span>
                                        @if($pm->isOnlineGateway() && ! $gatewayOn)
                                            <span class="text-xs font-medium text-amber-700 bg-amber-50 border border-amber-200 rounded-full px-2 py-0.5 w-fit">Chưa kích hoạt</span>
                                        @endif
                                    </div>
                                </div>
                            </label>
                        @endforeach
                    </div>
                    @if ($errors->has('payment_method'))
                        <p class="mt-3 text-sm text-red-600">{{ $errors->first('payment_method') }}</p>
                    @endif
                </div>

                {{-- 4. Ghi chú --}}
                <div class="bg-white rounded-lg shadow-sm p-6">
                    <h2 class="text-lg font-semibold text-gray-900 mb-4 flex items-center gap-2">
                        <span class="w-7 h-7 bg-blue-600 text-white rounded-full flex items-center justify-center text-sm font-bold">4</span>
                        Ghi chú đơn hàng
                    </h2>
                    <textarea name="note" rows="3"
                              class="w-full border-gray-300 rounded-lg text-sm focus:ring-blue-500 focus:border-blue-500"
                              placeholder="Ghi chú cho đơn hàng (tùy chọn)..."></textarea>
                </div>
            </div>

            {{-- RIGHT: Tóm tắt đơn hàng --}}
            <div class="lg:col-span-1">
                <div class="bg-white rounded-lg shadow-sm p-6 sticky top-24">
                    <h2 class="text-lg font-semibold text-gray-900 mb-4">Đơn hàng của bạn</h2>

                    {{-- Danh sách sản phẩm --}}
                    <div class="divide-y divide-gray-100 max-h-80 overflow-y-auto mb-4">
                        @foreach($cart->items as $item)
                            @php
                                $product = $item->productVariant->product;
                                $image = $product->primaryImage ?? $product->coverImage;
                            @endphp
                            <div class="flex gap-3 py-3 first:pt-0 last:pb-0">
                                <div class="w-16 h-16 rounded-lg overflow-hidden bg-gray-100 flex-shrink-0">
                                    @if($image)
                                        <img src="{{ Storage::url($image->image_path) }}" alt="{{ $product->name }}"
                                             class="w-full h-full object-cover">
                                    @else
                                        <div class="w-full h-full flex items-center justify-center text-gray-400">
                                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                                            </svg>
                                        </div>
                                    @endif
                                </div>
                                <div class="flex-1 min-w-0">
                                    <p class="text-sm font-medium text-gray-900 line-clamp-1">{{ $product->name }}</p>
                                    @if($item->productVariant->name)
                                        <p class="text-xs text-gray-500">{{ $item->productVariant->name }}</p>
                                    @endif
                                    <div class="flex items-center justify-between mt-1">
                                        <span class="text-xs text-gray-500">x{{ $item->quantity }}</span>
                                        <span class="text-sm font-semibold text-red-600">{{ number_format($item->subtotal, 0, ',', '.') }}₫</span>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>

                    {{-- Mã giảm giá --}}
                    <div class="border-t border-gray-100 pt-4 mb-4">
                        <div class="flex gap-2">
                            <input type="text" name="coupon_code" x-model="couponCode"
                                   class="flex-1 border-gray-300 rounded-lg text-sm focus:ring-blue-500 focus:border-blue-500"
                                   placeholder="Nhập mã giảm giá">
                            <button type="button" @click="applyCoupon()"
                                    class="bg-gray-900 text-white px-4 py-2 rounded-lg text-sm font-medium hover:bg-gray-800 transition whitespace-nowrap"
                                    :disabled="applyingCoupon || !couponCode">
                                <span x-show="!applyingCoupon">Áp dụng</span>
                                <span x-show="applyingCoupon">...</span>
                            </button>
                        </div>
                        <p x-show="couponMessage" x-text="couponMessage" class="mt-2 text-sm"
                           :class="couponSuccess ? 'text-green-600' : 'text-red-600'"></p>
                    </div>

                    {{-- Chi tiết thanh toán --}}
                    <div class="border-t border-gray-100 pt-4 space-y-3">
                        <div class="flex justify-between text-sm">
                            <span class="text-gray-600">Tạm tính ({{ $cart->item_count }} sản phẩm)</span>
                            <span class="font-medium">{{ number_format($subtotal, 0, ',', '.') }}₫</span>
                        </div>
                        <div class="flex justify-between text-sm">
                            <span class="text-gray-600">Phí vận chuyển</span>
                            <span class="font-medium" x-text="formatMoney(shippingFee)">
                                {{ number_format($shippingMethods->first()?->base_fee ?? 0, 0, '.', ',') }}₫
                            </span>
                        </div>
                        <div class="flex justify-between text-sm" x-show="discount > 0">
                            <span class="text-gray-600">Giảm giá</span>
                            <span class="font-medium text-green-600" x-text="'-' + formatMoney(discount)">0₫</span>
                        </div>
                        <div class="border-t border-gray-200 pt-3 flex justify-between">
                            <span class="text-base font-semibold text-gray-900">Tổng cộng</span>
                            <span class="text-xl font-bold text-red-600" x-text="formatMoney(total)">
                                {{ number_format($subtotal + ($shippingMethods->first()?->base_fee ?? 0), 0, '.', ',') }}₫
                            </span>
                        </div>
                    </div>

                    {{-- Nút đặt hàng --}}
                    <button type="submit"
                            class="w-full mt-6 bg-red-600 text-white py-3 rounded-lg font-semibold text-base hover:bg-red-700 transition flex items-center justify-center gap-2 disabled:opacity-50 disabled:cursor-not-allowed"
                            :disabled="submitting || !selectedAddress || !selectedShipping">
                        <svg x-show="submitting" class="animate-spin w-5 h-5" fill="none" viewBox="0 0 24 24">
                            <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                            <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4z"></path>
                        </svg>
                        <span x-text="submitting ? 'Đang xử lý...' : 'Đặt hàng'"></span>
                    </button>

                    <p class="text-xs text-gray-500 text-center mt-3">
                        Bằng việc đặt hàng, bạn đồng ý với
                        <a href="#" class="text-blue-600 hover:underline">Điều khoản sử dụng</a> và
                        <a href="#" class="text-blue-600 hover:underline">Chính sách bảo mật</a>.
                    </p>
                </div>
            </div>
        </div>
    </form>
</div>
@endsection

@push('scripts')
<script>
function checkoutPage() {
    return {
        selectedAddress: {{ $addresses->firstWhere('is_default', true)?->id ?? ($addresses->first()?->id ?? 'null') }},
        selectedShipping: {{ $shippingMethods->first()?->id ?? 'null' }},
        selectedPayment: '{{ \App\Enums\PaymentMethod::COD->value }}',
        subtotal: {{ $subtotal }},
        shippingFee: {{ $shippingMethods->first()?->base_fee ?? 0 }},
        discount: 0,
        couponCode: '',
        couponMessage: '',
        couponSuccess: false,
        applyingCoupon: false,
        submitting: false,
        showAddressForm: {{ $addresses->isEmpty() ? 'true' : 'false' }},
        savingAddress: false,
        addressError: '',
        newAddress: { name: '', phone: '', province: '', district: '', ward: '', street: '' },

        get total() {
            return Math.max(0, this.subtotal + this.shippingFee - this.discount);
        },

        init() {
            this.recalculate();
        },

        formatMoney(amount) {
            return new Intl.NumberFormat('vi-VN').format(Math.round(amount)) + '₫';
        },

        async recalculate() {
            if (!this.selectedShipping) return;

            try {
                const res = await fetch('{{ route("checkout.calculate-shipping") }}', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                    },
                    body: JSON.stringify({
                        shipping_method_id: this.selectedShipping,
                        address_id: this.selectedAddress,
                    }),
                });
                const data = await res.json();
                if (data.success) {
                    this.shippingFee = data.shipping_fee;
                }
            } catch (e) {
                // keep current fee
            }
        },

        async applyCoupon() {
            if (!this.couponCode) return;
            this.applyingCoupon = true;
            this.couponMessage = '';

            try {
                const res = await fetch('{{ route("checkout.apply-coupon") }}', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                    },
                    body: JSON.stringify({ coupon_code: this.couponCode }),
                });
                const data = await res.json();
                this.couponMessage = data.message;
                this.couponSuccess = data.success;
                if (data.success) {
                    this.discount = data.discount;
                } else {
                    this.discount = 0;
                }
            } catch (e) {
                this.couponMessage = 'Có lỗi xảy ra. Vui lòng thử lại.';
                this.couponSuccess = false;
            }

            this.applyingCoupon = false;
        },

        async saveAddress() {
            const a = this.newAddress;
            if (!a.name || !a.phone || !a.province || !a.district || !a.ward || !a.street) {
                this.addressError = 'Vui lòng điền đầy đủ thông tin địa chỉ.';
                return;
            }

            this.savingAddress = true;
            this.addressError = '';

            try {
                const res = await fetch('{{ route("profile.address.store") }}', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                        'Accept': 'application/json',
                    },
                    body: JSON.stringify(a),
                });

                if (res.ok) {
                    window.location.reload();
                } else {
                    const data = await res.json();
                    this.addressError = data.message || 'Không thể lưu địa chỉ. Vui lòng thử lại.';
                }
            } catch (e) {
                this.addressError = 'Có lỗi xảy ra. Vui lòng thử lại.';
            }

            this.savingAddress = false;
        },
    };
}
</script>
@endpush
