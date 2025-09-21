<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Http\Requests\LikeActionRequest;

class LikeController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    public function store(Product $product, LikeActionRequest $request)
    {
        $request->user()->likedProducts()->syncWithoutDetaching($product->id);
        return $this->backOrSafeRedirect($request->validated()['redirect_to'] ?? null);
    }

    public function destroy(Product $product, LikeActionRequest $request)
    {
        $request->user()->likedProducts()->detach($product->id);
        return $this->backOrSafeRedirect($request->validated()['redirect_to'] ?? null);
    }
}
