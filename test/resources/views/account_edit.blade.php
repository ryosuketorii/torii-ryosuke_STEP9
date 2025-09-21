@extends('app')

@section('title', 'アカウント編集')

@section('content')
<div class="max-w-3xl mx-auto space-y-10">
  <h1 class="text-3xl md:text-4xl font-extrabold text-center my-8">
    アカウント情報編集
  </h1>

  @if(session('status'))
    <div class="mb-4 rounded border border-green-300 bg-green-50 p-3 text-green-700">
      {{ session('status') }}
    </div>
  @endif
  @if ($errors->any())
    <div class="mb-4 rounded border border-red-300 bg-red-50 p-3 text-red-700 text-sm">
      <ul class="list-disc ms-5">
        @foreach ($errors->all() as $e) <li>{{ $e }}</li> @endforeach
      </ul>
    </div>
  @endif

  <form method="POST" action="{{ route('account_update') }}" class="space-y-4">
    @csrf 
    @method('PUT')

    <div>
      <label class="block text-sm text-gray-600">ユーザ名</label>
      <input name="name" value="{{ old('name', $user->name) }}"
             class="mt-1 w-full rounded border p-2" required>
      @error('name') <p class="text-sm text-red-600">{{ $message }}</p> @enderror
    </div>

    <div>
      <label class="block text-sm text-gray-600">Eメール</label>
      <input type="email" name="email" value="{{ old('email', $user->email) }}"
             class="mt-1 w-full rounded border p-2" required>
      @error('email') <p class="text-sm text-red-600">{{ $message }}</p> @enderror
    </div>

    <div>
      <label class="block text-sm text-gray-600">名前</label>
      <input name="name_kanji" value="{{ old('name_kanji', $user->name_kanji) }}"
             class="mt-1 w-full rounded border p-2">
      @error('name_kanji') <p class="text-sm text-red-600">{{ $message }}</p> @enderror
    </div>

    <div>
      <label class="block text-sm text-gray-600">カナ</label>
      <input name="name_kana" value="{{ old('name_kana', $user->name_kana) }}"
             class="mt-1 w-full rounded border p-2">
      @error('name_kana') <p class="text-sm text-red-600">{{ $message }}</p> @enderror
    </div>

    <div class="flex gap-3 pt-2">
      <a href="{{ route('mypage') }}"class="px-4 py-2 rounded bg-gray-500 text-white">戻る</a>
      <button type="submit"class="px-4 py-2 rounded bg-blue-600 text-white">更新</button>
    </div>
  </form>
</div>
@endsection
