<?php

namespace App\Http\Controllers;

use App\Http\Requests\UpdateAccountRequest;

class AccountController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    public function edit()
    {
        $user = auth()->user();
        return view('account_edit', compact('user'));
    }

    public function update(UpdateAccountRequest $request)
    {
        $user = $request->user();
        $user->update($request->validated());

        return redirect()->route('mypage')->with('status', '更新しました');
    }

    public function destroy()
    {
        $user = auth()->user();
        $user->delete();
        auth()->logout();

        return redirect('/')->with('status', 'アカウントを削除しました');
    }
}
