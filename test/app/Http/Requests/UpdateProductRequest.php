<?php

namespace App\Http\Requests;

class UpdateProductRequest extends StoreProductRequest
{
    public function rules() {
        return [
            'product_name' => ['required','string','max:255'],
            'price'        => ['required','integer','min:0'],
            'stock'        => ['required','integer','min:0'],
            'description'  => ['nullable','string','max:255'],
            'img_path'     => ['sometimes','nullable','image','mimes:jpg,jpeg,png,webp','max:2048'],
        ];
    }
}
