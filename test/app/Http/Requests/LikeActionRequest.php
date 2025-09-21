<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class LikeActionRequest extends FormRequest
{
    public function authorize()
    {
        return auth()->check();
    }

    public function rules()
    {
        return [
            'redirect_to' => ['sometimes', 'nullable', 'string', 'max:2000'],
        ];
    }
}
