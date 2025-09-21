<!DOCTYPE html>
<html lang="ja">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Cytech EC')</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css" rel="stylesheet">
</head>

<body>
    <header class="border-b">
    <div class="max-w-7xl mx-auto flex items-center justify-between py-4 px-4">
        <a href="{{ route('product_index') }}" class="text-xl font-semibold">Cytech EC</a>
        <nav class="flex items-center gap-6">
        <a href="{{ route('product_index') }}" class="hover:underline text-blue-600">Home</a>
        @auth
            <a href="{{ route('mypage') }}" class="hover:underline text-blue-600">マイページ</a>
            <span>ログインユーザー: {{ auth()->user()->name }}</span>
            <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button class="px-3 py-1 border rounded bg-red-600 text-white">ログアウト</button>
            </form>
        @else
            <a href="{{ route('login') }}" class="hover:underline">Log in</a>
            <a href="{{ route('register') }}" class="hover:underline">Register</a>
        @endauth
        </nav>
    </div>
    </header>

    <div class="container">
        <div class="row justify-content-center">
            @if(session('success'))
            <div class="alert alert-success">
                {{ session('success') }}
            </div>
            @endif

            <div class="col-8">
                @yield('content')
            </div>
        </div>
    </div>

    <footer class="border-t py-6 text-center text-sm text-gray-500">
        <div class="max-w-7xl mx-auto">
            <div class="mb-2">
            <a href="{{ route('contact_form') }}" class="px-3 py-1 border rounded bg-blue-600 text-white">お問い合わせ</a>
            </div>
            <nav class="space-x-4">
                <a href="{{ route('product_index') }}" class="hover:underline text-blue-600">Home</a>
                @auth 
                <a href="{{ route('mypage') }}" class="hover:underline text-blue-600">マイページ</a> @endauth
            </nav>
                <p class="mt-4">&copy; 2024 Company, Inc</p>
        </div>
    </footer>

    <script src="https://cdn.jsdellivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>