<?php

namespace App\Http\Controllers;

use App\Http\Requests\ContactSendRequest;

class ContactController extends Controller
{
    public function create()
    {
        return view('contact_form');
    }

    public function store(ContactSendRequest $request)
    {
        $data = $request->validated();

        return back()->with('status', 'お問い合わせを受け付けました。');
    }
}
