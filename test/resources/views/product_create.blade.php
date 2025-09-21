@extends('app')

@section('title', '商品登録')

@section('content')
<div class="max-w-5xl mx-auto">
  <h2 class="text-2xl font-semibold mb-6">商品登録</h2>

  @if ($errors->any())
    <div class="mb-4 rounded border border-red-300 bg-red-50 p-3 text-red-700 text-sm">
      <ul class="list-disc ms-5">
        @foreach ($errors->all() as $e) <li>{{ $e }}</li> @endforeach
      </ul>
    </div>
  @endif

  <form method="POST" action="{{ route('product_store') }}" enctype="multipart/form-data" class="space-y-4">
    @csrf

    <div>
      <label class="block text-sm">商品名</label>
      <input type="text" name="product_name" value="{{ old('product_name') }}"
             class="mt-1 w-full rounded border p-2" required>
      @error('product_name') <p class="text-sm text-red-600">{{ $message }}</p> @enderror
    </div>

    <div>
        <label class="block text-sm">価格(円)</label>
        <input type="number" name="price" value="{{ old('price') }}" min="0" step="1"
               class="mt-1 w-full rounded border p-2" required>
        @error('price') <p class="text-sm text-red-600">{{ $message }}</p> @enderror
    </div>

    <div>
      <label class="block text-sm">商品説明</label>
      <textarea name="description" rows="4"
                class="mt-1 w-full rounded border p-2">{{ old('description') }}</textarea>
      @error('description') <p class="text-sm text-red-600">{{ $message }}</p> @enderror
    </div>

    <div>
      <label class="block text-sm">在庫</label>
      <input type="number" name="stock" value="{{ old('stock') }}" min="0" step="1"
             class="mt-1 w-full rounded border p-2" required>
      @error('stock') <p class="text-sm text-red-600">{{ $message }}</p> @enderror
    </div>

    <div>
      <label class="block text-sm">商品画像</label>
      <input type="file" name="img_path" accept="image/*" class="mt-1 block">
      @error('img_path') <p class="text-sm text-red-600">{{ $message }}</p> @enderror
    </div>

    <div class="flex gap-3 pt-2">
      <a href="{{ route('mypage') }}" class="px-4 py-2 rounded border">戻る</a>
      <button class="px-4 py-2 rounded bg-blue-600 text-white">登録</button>
    </div>
  </form>
</div>
@endsection
