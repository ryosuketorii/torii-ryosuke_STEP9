<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class ContactSendRequest extends FormRequest
{
    public function authorize()
    {
        return true;
    }

    public function rules()
    {
        return [
            'name'    => ['required', 'string', 'max:255'],
            'email'   => ['required', 'email'],
            'message' => ['required', 'string', 'max:1000'],
        ];
    }

    public function attributes()
    {
        return [
            'name'    => '名前',
            'email'   => 'メールアドレス',
            'message' => '内容',
        ];
    }
}
