<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateAccountRequest extends FormRequest
{
    public function authorize()
    {
        return auth()->check();
    }

    public function rules()
    {
        return [
            'name'       => ['required', 'string', 'max:255'],
            'name_kanji' => ['required', 'string', 'max:255'],
            'name_kana'  => ['nullable', 'string', 'max:255'],
        ];
    }

    public function attributes()
    {
        return [
            'name'       => 'ユーザ名',
            'name_kanji' => '名前（漢字）',
            'name_kana'  => '名前（カナ）',
        ];
    }
}
