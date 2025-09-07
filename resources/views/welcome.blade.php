<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Toko Sepatu</title>
    <link href="https://fonts.bunny.net/css?family=figtree:400,600&display=swap" rel="stylesheet" />
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="antialiased bg-gray-50">

    <div class="flex justify-between items-center px-6 py-4 bg-white shadow">
        <div class="flex items-center space-x-3">
            <img src="{{ asset('images/brave.png') }}" alt="Logo Toko Sepatu" class="w-12 h-12">
            <span class="text-xl font-semibold text-gray-800">BRAVE</span>
        </div>

        <div class="space-x-4">
            @if (Route::has('login'))
                @auth
                    <a href="{{ url('/dashboard') }}" class="text-sm font-medium text-gray-600 hover:text-gray-900">Dashboard</a>
                @else
                    <a href="{{ route('login') }}" class="text-sm font-medium text-gray-600 hover:text-gray-900">Log in</a>

                    @if (Route::has('register'))
                        <a href="{{ route('register') }}" class="ml-4 text-sm font-medium text-gray-600 hover:text-gray-900">Register</a>
                    @endif
                @endauth
            @endif
        </div>
    </div>

    <div class="flex flex-col items-center justify-center min-h-screen bg-gradient-to-r from-red-100 to-pink-200">
        <div class="text-center px-6">
            <h1 class="text-4xl font-bold text-gray-800 mb-4">Selamat Datang di Web Toko Sepatu</h1>
            <p class="text-lg text-gray-700">Cari sepatu terbaik dengan harga terjangkau</p>
        </div>
    </div>

</body>
</html>
