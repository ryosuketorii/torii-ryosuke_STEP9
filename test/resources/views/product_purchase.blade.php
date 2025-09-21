@extends('app')

@section('title', '購入画面')

@section('content')
@php
    $soldOut = $product->stock <= 0;
@endphp

<div class="max-w-5xl mx-auto">
  <h2 class="text-2xl font-semibold mb-4">購入画面</h2>
    @if ($errors->any())
    <div class="mb-4 rounded border border-red-300 bg-red-50 p-3 text-red-700 text-sm">
      <ul class="list-disc ms-5">
            @foreach ($errors->all() as $e) <li>{{ $e }}</li> @endforeach
      </ul>
    </div>
    @endif
    <div class="grid md:grid-cols-[7rem_1fr] gap-x-6 gap-y-3">
        <div>商品名：</div>
        <div>{{ $product->product_name }}</div>

        <div>説明：</div>
        <div>{{ $product->description }}</div>

        <div class="self-center">画像：</div>
        <div class="border rounded p-4 flex items-center justify-center">
            @if ($product->img_path)
                <img src="{{ asset('storage/'.$product->img_path) }}"
                    alt="" class="max-h-80 object-contain">
            @else
                <div class="text-gray-400">画像なし</div>
            @endif
        </div>

        <form method="POST" action="{{ route('product_buy', $product) }}" class="md:col-span-2">
            @csrf

          <input type="number" name="quantity" min="1" max="{{ max(1, $product->stock) }}" value="{{ old('quantity', 1) }}" class="w-24 rounded border p-2" {{ $soldOut ? 'disabled' : '' }}>
            @error('quantity')
          <p class="text-sm text-red-600 -mt-3">{{ $message }}</p>
            @enderror

            <div class="grid md:grid-cols-[7rem_1fr] gap-x-6 gap-y-3">
                <div>金額：</div><div>￥{{ number_format($product->price) }}</div>
                <div>残り：</div><div>{{ $product->stock }}</div>
                <div>会社：</div><div>{{ optional($product->company)->company_name ?? '-' }}</div>
            </div>

            <div class="flex items-center gap-3">
              <button type="submit" class="rounded border bg-blue-600 text-white px-4 py-2" {{ $soldOut ? 'disabled' : '' }}>購入する</button>
              <a href="{{ route('product_show', $product) }}" class="rounded border bg-gray-500 text-white px-4 py-2">戻る</a>
            </div>

        @if ($soldOut)
          <p class="mt-2 text-red-600 text-sm">在庫がありません</p>
        @endif
      </form>
    </div>
</div>
@endsection 