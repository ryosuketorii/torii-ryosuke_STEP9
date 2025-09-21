@extends('app')

@section('title', '商品一覧')

@section('content')
<div class="max-w-6xl mx-auto">

  <h1 class="text-3xl md:text-4xl font-extraboldmt-8 mb-6">商品一覧</h1>

  <form method="GET" action="{{ route('product_index') }}"
        class="flex flex-wrap items-center justify-center gap-3 mb-6">
    <input type="text" name="q" value="{{ request('q') }}" placeholder="商品名を入力"
           class="w-56 rounded border p-2">
    <input type="number" name="min" value="{{ request('min') }}" placeholder="最低価格"
           class="w-40 rounded border p-2">
    <span class="text-gray-400">〜</span>
    <input type="number" name="max" value="{{ request('max') }}" placeholder="最高価格"
           class="w-40 rounded border p-2">
    <button class="px-3 py-2 rounded bg-blue-600 text-white">検索</button>
  </form>

  {{-- 一覧テーブル --}}
  <div class="overflow-x-auto bg-white rounded">
    <table class="w-full text-sm">
      <thead>
        <tr class="border-b text-gray-500">
          <th class="py-2 text-left w-28">商品番号</th>
          <th class="py-2 text-left">商品名</th>
          <th class="py-2 text-left">商品説明</th>
          <th class="py-2 text-left w-24">画像</th>
          <th class="py-2 text-right w-28">料金(¥)</th>
          <th class="py-2 text-center w-24">詳細</th>
        </tr>
      </thead>
      <tbody>
        @forelse ($products as $p)
          <tr class="border-b">
            <td class="py-2">{{ $p->id }}</td>
            <td class="py-2">{{ $p->product_name }}</td>
            <td class="py-2 text-gray-600">{{ $p->description }}</td>
            <td class="py-2">
              @if ($p->img_path)
                <img src="{{ asset('storage/'.$p->img_path) }}" alt=""
                     class="w-10 h-10 object-cover rounded">
              @else
                <span class="text-gray-400">—</span>
              @endif
            </td>
            <td class="py-2 text-right">{{ number_format($p->price) }}</td>
            <td class="py-2 text-center">
              <a href="{{ route('product_show', $p) }}"
                 class="px-2 py-1 rounded bg-green-600 text-white text-xs">詳細</a>
            </td>
          </tr>
        @empty
          <tr>
            <td colspan="6" class="py-10 text-center text-gray-500">
              該当する商品はありません。
            </td>
          </tr>
        @endforelse
      </tbody>
    </table>
  </div>
</div>
@endsection
