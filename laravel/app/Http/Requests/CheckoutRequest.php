<?php

namespace App\Http\Requests;

use App\Enums\PaymentMethod;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Validator;

class CheckoutRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'address_id' => ['required', 'exists:addresses,id'],
            'shipping_method_id' => ['required', 'exists:shipping_methods,id'],
            'payment_method' => ['required', Rule::enum(PaymentMethod::class)],
            'coupon_code' => ['nullable', 'string', 'max:50'],
            'note' => ['nullable', 'string', 'max:500'],
        ];
    }

    public function withValidator(Validator $validator): void
    {
        $validator->after(function (Validator $validator): void {
            $raw = $this->input('payment_method');
            if (! is_string($raw)) {
                return;
            }
            $method = PaymentMethod::tryFrom($raw);
            if ($method === null) {
                return;
            }
            if ($method->isOnlineGateway() && ! $method->isGatewayEnabled()) {
                $validator->errors()->add(
                    'payment_method',
                    'Phương thức thanh toán này chưa được kích hoạt trên hệ thống. Vui lòng chọn COD hoặc liên hệ cửa hàng.',
                );
            }
        });
    }

    public function messages(): array
    {
        return [
            'address_id.required' => 'Vui lòng chọn địa chỉ giao hàng.',
            'address_id.exists' => 'Địa chỉ không hợp lệ.',
            'shipping_method_id.required' => 'Vui lòng chọn phương thức vận chuyển.',
            'shipping_method_id.exists' => 'Phương thức vận chuyển không hợp lệ.',
            'payment_method.required' => 'Vui lòng chọn phương thức thanh toán.',
            'payment_method.enum' => 'Phương thức thanh toán không hợp lệ.',
        ];
    }
}
