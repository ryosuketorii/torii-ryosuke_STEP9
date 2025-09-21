@extends('app')

@section('title', 'お問い合わせ')

@section('content')
<div class="max-w-5xl mx-auto space-y-10">

<h1 class="text-3xl md:text-4xl font-extrabold text-center my-8">お問い合わせ</h1>
    <div class="p-6">
        <form method="POST" action="{{ route('contact_send') }}">
            @csrf
            <div class="mb-3">
                <label>名前</label>
                <input type="text" name="name" class="rounded border p-2 w-full" required>
            </div>
            <div class="mb-3">
                <label>メール</label>
                <input type="email" name="email" class="rounded border p-2 w-full" required>
            </div>
            <div class="mb-3">
                <label>内容</label>
                <textarea name="message" class="rounded border p-2 w-full" rows="5" required></textarea>
            </div>
            <div class="flex items-start m-2 gap-2">
                <button type="submit" class="px-3 py-1 rounded bg-blue-600 text-white">送信</button>
                <a href="{{ route('product_index') }}" class="px-3 py-1 rounded bg-gray-500 text-white">戻る</a>
            </div>
        </form>
    </div>
</div>
@endsection