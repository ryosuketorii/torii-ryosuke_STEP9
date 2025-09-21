<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreSaleRequest extends FormRequest
{
    public function authorize()
    {
        return auth()->check();
    }

    public function rules()
    {
        return [
            'quantity' => ['required', 'integer', 'min:1'],
        ];
    }

    protected function prepareForValidation()
    {
        if ($this->has('quantity')) {
            $this->merge(['quantity' => (int) $this->quantity]);
        }
    }

    public function attributes()
    {
        return ['quantity' => '数量'];
    }
}
