@extends('app')

@section('title', '出品商品詳細')

@section('content')
<div class="max-w-5xl mx-auto">
  <h2 class="text-3xl font-bold mb-8">出品商品詳細</h2>

  <div class="space-y-6">
    <div>
      <p class="text-lg mb-2">商品名：{{ $product->product_name }}</p>
      <p class="text-lg mb-2">説明：{{ $product->description }}</p>
    </div>

    <div>
      <p class="text-xl font-semibold mb-2">画像：</p>
      <div class="border rounded p-6 flex items-center justify-center min-h-[240px]">
        @if ($product->img_path)
          <img src="{{ asset('storage/'.$product->img_path) }}" alt="" class="max-h-80 object-contain">
        @else
          <span class="text-gray-400">画像なし</span>
        @endif
      </div>
    </div>

    <div class="text-2xl font-semibold">金額： ￥{{ number_format($product->price) }}</div>
  </div>

  <div class="mt-8 flex gap-4">
    <a href="{{ route('product_edit', $product) }}" class="px-5 py-2 rounded bg-blue-600 text-white">編集</a>

    <form method="POST" action="{{ route('product_delete', $product) }}"
          onsubmit="return confirm('本当に削除しますか？');">
      @csrf @method('DELETE')
      <button class="px-5 py-2 rounded bg-red-600 text-white">削除する</button>
    </form>

    <a href="{{ route('mypage') }}" class="px-5 py-2 rounded bg-gray-500 text-white">戻る</a>
  </div>
</div>
@endsection
