<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;
use App\Http\Requests\StoreSaleRequest;

class SaleController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    public function create(Product $product)
    {
        $product->load('company');
        return view('product_purchase', compact('product'));
    }

    public function store(StoreSaleRequest $request, Product $product)
    {
        $qty = $request->validated()['quantity'];

        try {
            DB::transaction(function () use ($product, $qty) {
                $p = Product::query()->lockForUpdate()->find($product->id);

                if (!$p) {
                    throw ValidationException::withMessages(['quantity' => '商品が見つかりません。']);
                }
                if ($p->stock < $qty) {
                    throw ValidationException::withMessages(['quantity' => '在庫がありません。']);
                }

                $p->decrement('stock', $qty);

                $p->sales()->create([
                    'user_id'  => auth()->id(),
                    'quantity' => $qty,
                ]);
            });
        } catch (ValidationException $e) {
            return back()->withErrors($e->errors())->withInput();
        }

        return redirect()->route('mypage_purchases')->with('status', '購入が完了しました。');
    }
}
