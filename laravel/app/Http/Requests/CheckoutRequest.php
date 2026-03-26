<?php

namespace App\Http\Requests;

use App\Enums\PaymentMethod;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class CheckoutRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'address_id'         => ['required', 'exists:addresses,id'],
            'shipping_method_id' => ['required', 'exists:shipping_methods,id'],
            'payment_method'     => ['required', Rule::enum(PaymentMethod::class)],
            'coupon_code'        => ['nullable', 'string', 'max:50'],
            'note'               => ['nullable', 'string', 'max:500'],
        ];
    }

    public function messages(): array
    {
        return [
            'address_id.required'         => 'Vui lòng chọn địa chỉ giao hàng.',
            'address_id.exists'           => 'Địa chỉ không hợp lệ.',
            'shipping_method_id.required' => 'Vui lòng chọn phương thức vận chuyển.',
            'shipping_method_id.exists'   => 'Phương thức vận chuyển không hợp lệ.',
            'payment_method.required'     => 'Vui lòng chọn phương thức thanh toán.',
            'payment_method.enum'         => 'Phương thức thanh toán không hợp lệ.',
        ];
    }
}
