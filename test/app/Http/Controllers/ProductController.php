<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Http\Requests\ProductIndexRequest;

class ProductController extends Controller
{
    public function index(ProductIndexRequest $request)
    {
        $f = $request->filters();

        $products = Product::query()
            ->with('company', 'user')
            ->when(auth()->check(), fn($q) => $q->where('user_id', '!=', auth()->id()))
            ->when(!empty($f['q']),   fn($q) => $q->where('product_name', 'like', '%'.$f['q'].'%'))
            ->when(array_key_exists('min', $f) && $f['min'] !== null, fn($q) => $q->where('price', '>=', $f['min']))
            ->when(array_key_exists('max', $f) && $f['max'] !== null, fn($q) => $q->where('price', '<=', $f['max']))
            ->orderBy('id', 'asc')
            ->paginate(10)
            ->withQueryString();

        return view('product_index', compact('products'));
    }

    public function show(Product $product)
    {
        $product->load('company', 'user', 'likes', 'sales');
        return view('product_show', compact('product'));
    }
}
