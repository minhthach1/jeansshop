<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ config('app.name') }}</title>
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="font-sans antialiased bg-gray-50 text-gray-900">
    <header class="bg-blue-700 text-white">
        <div class="max-w-6xl mx-auto px-4 py-4 flex items-center justify-between">
            <a href="{{ route('home') }}" class="text-xl font-bold">{{ config('app.name') }}</a>
            <nav class="flex items-center gap-6 text-sm">
                <a href="{{ route('home') }}" class="hover:underline">Sản phẩm</a>
                <a href="{{ route('cart.index') }}" class="hover:underline">
                    Giỏ hàng ({{ app(\App\Support\Cart::class)->count() }})
                </a>
                @auth
                    <a href="{{ route('dashboard') }}" class="hover:underline">Quản lý</a>
                @else
                    <a href="{{ route('login') }}" class="hover:underline">Đăng nhập nhân viên</a>
                @endauth
            </nav>
        </div>
    </header>

    <main class="max-w-6xl mx-auto px-4 py-8">
        @if (session('status'))
            <div class="mb-4 rounded-md bg-green-100 text-green-800 px-4 py-3 text-sm">{{ session('status') }}</div>
        @endif
        @if (session('error'))
            <div class="mb-4 rounded-md bg-red-100 text-red-800 px-4 py-3 text-sm">{{ session('error') }}</div>
        @endif

        {{ $slot }}
    </main>

    <footer class="mt-16 border-t border-gray-200 py-6 text-center text-sm text-gray-500">
        &copy; {{ date('Y') }} {{ config('app.name') }}
    </footer>
</body>
</html>
