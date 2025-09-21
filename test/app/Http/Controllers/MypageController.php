<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class MypageController extends Controller
{
    public function index()
    {
        $user = auth()->user();

        $myProducts = $user->products()
            ->with('company')
            ->orderBy('products.id', 'asc')
            ->get();

        $purchases = $user->sales()
            ->with('product.company')
            ->orderBy('sales.created_at', 'desc')
            ->get();

        return view('mypage', compact('user', 'myProducts', 'purchases'));
    }

    public function likes()
    {
        $products = auth()->user()
        ->likedProducts()
        ->with('company', 'user')
        ->orderBy('products.id', 'asc')
        ->paginate(20);

        return view('mypage_likes', compact('products'));
    }
}
