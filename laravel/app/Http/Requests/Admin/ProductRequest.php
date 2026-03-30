<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;

class ProductRequest extends FormRequest
{
    public function authorize(): bool { return true; }

    protected function prepareForValidation(): void
    {
        $urls = $this->input('image_urls', []);
        if (is_array($urls)) {
            $clean = array_values(array_filter($urls, fn ($u) => is_string($u) && trim($u) !== ''));
            $this->merge(['image_urls' => $clean]);
        }

        $variants = $this->input('variants', []);
        if (is_array($variants)) {
            foreach ($variants as $k => $row) {
                if (is_array($variants[$k] ?? null) && empty($variants[$k]['id'])) {
                    unset($variants[$k]['id']);
                }
            }
            $this->merge(['variants' => $variants]);
        }
    }

    public function rules(): array
    {
        return [
            'name'              => 'required|string|max:255',
            'description'       => 'nullable|string',
            'short_description' => 'nullable|string|max:500',
            'category_id'       => 'nullable|exists:categories,id',
            'brand_id'          => 'nullable|exists:brands,id',
            'base_price'        => 'required|numeric|min:0',
            'cost_price'        => 'nullable|numeric|min:0',
            'is_active'         => 'boolean',
            'is_featured'       => 'boolean',
            'images'            => 'nullable|array',
            'images.*'          => 'image|max:4096',
            'attributes'        => 'nullable|array',
            'attributes.*.name' => 'required_with:attributes|string|max:100',
            'attributes.*.value'=> 'required_with:attributes|string|max:255',
            'variants'            => 'nullable|array',
            'variants.*.id'     => 'nullable|integer|exists:product_variants,id',
            'variants.*.name'   => 'required_with:variants|string|max:255',
            'variants.*.sku'    => 'nullable|string|max:100',
            'variants.*.price'  => 'required_with:variants|numeric|min:0',
            'variants.*.cost_price' => 'nullable|numeric|min:0',
            'variants.*.quantity' => 'nullable|integer|min:0',
            'variants.*.image'  => 'nullable|image|max:4096',
            'image_urls'        => 'nullable|array',
            'image_urls.*'      => 'nullable|url|max:2000',
            'download_remote_images' => 'sometimes|boolean',
        ];
    }

    public function withValidator($validator): void
    {
        $validator->after(function (\Illuminate\Validation\Validator $v): void {
            if ($this->boolean('download_remote_images')) {
                return;
            }
            foreach ($this->input('image_urls', []) as $i => $url) {
                if (! is_string($url) || $url === '') {
                    continue;
                }
                if (strlen($url) > 255) {
                    $v->errors()->add(
                        "image_urls.{$i}",
                        'URL dài hơn 255 ký tự: bật "Tải ảnh về máy chủ" hoặc dùng link ngắn hơn.'
                    );
                }
            }
        });
    }
}
