<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'Laravel') }}</title>

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />
    @stack('CSS')
    <!-- Scripts -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="font-sans antialiased">
    <h1 class="text-5xl font-extrabold text-center text-grey-600 py-2 mt-8">E-commerce Test</h1>
    <div class="flex h-screen">
        <!-- Sidebar -->
        <div class="w-64 bg-gray-800 text-white flex flex-col p-4">
            <div class="text-2xl font-bold mb-8"><a href="{{ url('/') }}">My Dashboard</a></div>
            <div class="flex flex-col space-y-4">
                <a href="{{ route('categories.index') }}"
                    class="bg-grey-600 hover:bg-blue-700 text-white font-semibold py-2 px-4 rounded">
                    Category
                </a>
                <a href="{{ route('products.index') }}"
                    class="bg-grey-600 hover:bg-blue-700 text-white font-semibold py-2 px-4 rounded">
                    Product
                </a>
            </div>
        </div>

        @yield('content')
        @if (session('success'))
            <div x-data="{ show: true }" x-show="show" x-transition:enter="transform transition duration-500"
                x-transition:enter-start="translate-x-full opacity-0" x-transition:enter-end="translate-x-0 opacity-100"
                x-transition:leave="transform transition duration-500"
                x-transition:leave-start="translate-x-0 opacity-100" x-transition:leave-end="translate-x-full opacity-0"
                x-init="setTimeout(() => show = false, 3000)"
                class="fixed top-6 right-6 bg-green-100 border border-green-400 text-green-700 px-6 py-4 rounded shadow-lg z-50">
                {{ session('success') }}
            </div>
        @endif
        @stack('JS')
</body>

</html>
