<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Support\Facades\Storage;
use App\Http\Requests\StoreProductRequest;
use App\Http\Requests\UpdateProductRequest;

class ListingController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    public function create()
    {
        return view('product_create');
    }

    public function store(StoreProductRequest $request)
    {
        $data = $request->validated();

        if ($request->hasFile('img_path')) {
            $data['img_path'] = $request->file('img_path')->store('products', 'public');
        }

        $data['user_id']    = auth()->id();
        $data['company_id'] = auth()->user()->company_id;

        $product = Product::create($data);

        return redirect()->route('listing_show', $product)->with('status', '登録しました。');
    }

    public function edit(Product $product)
    {
        $this->authorizeOwner($product);
        return view('product_edit', compact('product'));
    }

    public function update(UpdateProductRequest $request, Product $product)
    {
        $this->authorizeOwner($product);

        $data = $request->validated();

        if ($request->hasFile('img_path')) {
            if ($product->img_path) {
                Storage::disk('public')->delete($product->img_path);
            }
            $data['img_path'] = $request->file('img_path')->store('products', 'public');
        }

        $product->update($data);

        return redirect()->route('listing_show', $product)->with('status', '更新しました。');
    }

    public function destroy(Product $product)
    {
        $this->authorizeOwner($product);

        if ($product->img_path) {
            Storage::disk('public')->delete($product->img_path);
        }
        $product->delete();

        return redirect()->route('mypage')->with('status', '削除しました。');
    }

    public function show(Product $product)
    {
        $this->authorizeOwner($product);
        $product->load('company');

        return view('listing_show', compact('product'));
    }

    private function authorizeOwner(Product $product): void
    {
        abort_unless((int)$product->user_id === (int)auth()->id(), 403, '権限がありません');
    }
}
