@extends('app')

@section('title', '商品詳細')

@section('content')
<div class="max-w-5xl mx-auto">
  <h2 class="text-2xl font-semibold mb-4">商品詳細</h2>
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

        <div>金額：</div>
        <div>￥{{ number_format($product->price) }}</div>

        <div>会社：</div>
        <div>{{ optional($product->company)->company_name ?? '-' }}</div>
    </div>

    <div>
        @auth
        @php
           $liked = auth()->user()->likedProducts->contains($product->id);
         @endphp

         <form method="POST"
            action="{{ $liked ? route('product_unlike',$product) : route('product_like',$product) }}"
            class="inline">
          @csrf
          @if($liked) @method('DELETE') @endif

          <input type="hidden" name="redirect_to" value="{{ url()->current() }}">

          <button type="submit" class="text-3xl leading-none">
            <i class="{{ $liked ? 'fa-solid text-red-500' : 'fa-regular text-gray-400 hover:text-red-500' }} fa-heart"></i>
          </button>
         </form>
             @else
             <i class="fa-regular fa-heart text-3xl text-gray-300" aria-hidden="true"></i>
             @endauth

      {{-- 購入フォーム --}}
      <div class="flex items-center gap-3">
        @csrf
        <a href="{{ route('product_purchase', $product) }}" class="rounded border bg-blue-600 text-white px-4 py-2">カートに追加する</a>
        <a href="{{ route('product_index') }}" class="rounded border bg-gray-500 text-white px-4 py-2">戻る</a>
      </div>

      @if ($product->stock <= 0)
        <p class="mt-2 text-red-600 text-sm">在庫がありません</p>
      @endif
    </div>
</div>
@endsection
