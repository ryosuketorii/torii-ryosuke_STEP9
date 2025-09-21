<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreProductRequest extends FormRequest
{
    public function authorize(): bool
    {
        return auth()->check();
    }

    public function rules(): array
    {
        return [
            'product_name' => 'required|string|max:255',
            'price'        => 'required|integer|min:0',
            'stock'        => 'required|integer|min:0',
            'description'  => 'nullable|string|max:255',
            'img_path'     => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ];
    }

    public function messages(): array
    {
        return [
            'product_name.required' => '商品名は必須です。',
        ];
    }
    public function attributes(): array
    {
        return ['img_path' => '商品画像'];
    }

    protected function prepareForValidation(): void
    {
        $this->merge([
            'price' => (int)$this->price,
            'stock' => (int)$this->stock,
        ]);
    }
}
