@extends('app')

@section('title', 'マイページ')

@section('content')
  <div class="max-w-5xl mx-auto space-y-10">

    {{-- ユーザー情報 --}}
    <section class="p-6">
      <div class="flex items-start justify-between gap-4">
        <div>
          <h1 class="text-xl font-bold mb-4">マイページ</h1>
          <div><a href="{{ route('account_edit') }}" class="px-3 py-1 rounded bg-blue-600 text-white">アカウント編集</a></div>
          <div class="grid md:grid-cols-2 items-start gap-8 mt-3">
            <dl class="space-y-1 text-sm w-72">
              <div class="grid grid-cols-[90px_1fr] gap-x-2">
                <dt class="text-gray-500">ユーザ名：</dt>
                <dd>{{ $user->name }}</dd>
              </div>
              <div class="grid grid-cols-[90px_1fr] gap-x-2">
                <dt class="text-gray-500">Eメール：</dt>
                <dd>{{ $user->email }}</dd>
              </div>
            </dl>
            <dl class="space-y-1 text-sm w-72 justify-self-end">
              <div class="grid grid-cols-[60px_1fr] gap-x-2">
                <dt class="text-gray-500">名前：</dt>
                <dd>{{ $user->name_kanji ?? $user->name }}</dd>
              </div>
              <div class="grid grid-cols-[60px_1fr] gap-x-2">
                <dt class="text-gray-500">カナ：</dt>
                <dd>{{ $user->name_kana ?? '' }}</dd>
              </div>
            </dl>
          </div>
      </div>
    </section>

    {{-- 出品商品一覧 --}}
    <section class="p-6">
      <div class="flex items-center justify-between mb-4">
        <h2 class="font-semibold">＜ 出品商品 ＞</h2>
      </div>
      <div class="text-right">
        <a href="{{ route('product_new') }}" class="px-3 py-1 rounded bg-blue-600 text-white">新規登録</a>
      </div>

      @if($myProducts->isEmpty())
        <p class="text-sm text-gray-500">出品中の商品はありません。</p>
      @else
        <div class="overflow-x-auto">
          <table class="w-full text-sm">
            <thead>
              <tr class="border-b text-gray-500">
                <th class="py-2 text-left w-28">商品番号</th>
                <th class="py-2 text-left">商品名</th>
                <th class="py-2 text-left">商品説明</th>
                <th class="py-2 text-right w-28">料金(¥)</th>
                <th class="py-2 text-center w-24">詳細</th>
              </tr>
            </thead>
            <tbody>
              @foreach($myProducts as $p)
                <tr class="border-b">
                  <td class="py-2">{{ $p->id }}</td>
                  <td class="py-2">{{ $p->product_name }}</td>
                  <td class="py-2">{{ $p->description }}</td>
                  <td class="py-2 text-right">{{ number_format($p->price) }}</td>
                  <td class="py-2 text-center">
                    <a href="{{ route('listing_show', $p) }}" class="px-2 py-1 rounded bg-green-600 text-white text-xs">詳細</a>
                  </td>
                </tr>
              @endforeach
            </tbody>
          </table>
        </div>
      @endif
    </section>

    {{-- 購入した商品（購入履歴） --}}
    <section class="p-6">
      <h2 class="font-semibold mb-4">＜ 購入した商品 ＞</h2>

      @if($purchases->isEmpty())
        <p class="text-sm text-gray-500">購入履歴はありません。</p>
      @else
        <div class="overflow-x-auto">
          <table class="w-full text-sm">
            <thead>
              <tr class="border-b text-gray-500">
                <th class="py-2 text-left">商品名</th>
                <th class="py-2 text-left">商品説明</th>
                <th class="py-2 text-right w-28">料金(¥)</th>
                <th class="py-2 text-right w-20">個数</th>
                <th class="py-2 text-right w-40">購入日時</th>
              </tr>
            </thead>
            <tbody>
              @foreach($purchases as $s)
                <tr class="border-b">
                  <td class="py-2">{{ $s->product->product_name ?? '—' }}</td>
                  <td class="py-2">{{ $s->product->description ?? '—' }}</td>
                  <td class="py-2 text-right">{{ isset($s->product) ? number_format($s->product->price) : '—' }}</td>
                  <td class="py-2 text-right">{{ $s->quantity }}</td>
                  <td class="py-2 text-right">{{ $s->created_at->format('Y/m/d H:i') }}</td>
                </tr>
              @endforeach
            </tbody>
          </table>
        </div>
      @endif
    </section>

  </div>
@endsection
