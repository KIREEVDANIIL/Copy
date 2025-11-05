<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $title }}</title>
    <script src="{{ asset('public/tailwindcss.js') }}"></script>
</head>
<body class="flex flex-col h-screen">
    <header class="flex justify-between px-8 py-2 border-b border-b-gray-200">
        <div>
            <x-link href="{{ route('home') }}" class="flex items-center gap-x-2">
           <img src="{{ asset('public/logo.png')}}" alt="" class="h-6 w-6 object-cover"> 
                Copy Master</x-link>
        </div>
        <nav class="flex gap-x-4">
            <x-link href="{{ route('home') }}">о нас</x-link>
            <x-link href="{{ route('catalog') }}">Каталог</x-link>
            <x-link href="{{ route('where') }}">Где нас найти?</x-link>
        </nav>
        <ul class="flex gap-x-4">
            @guest
            <li><x-link href="{{ route('register') }}">Регистрация</x-link></li>
            <li><x-link href="{{ route('login') }}">Авторизация</x-link></li>
            @endguest

        @auth
            <li><x-link href="{{ route('cart') }}">Корзина</x-link></li>
            <li>
                <x-link href="{{ route('logout') }}" 
                        onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                    Выход
                </x-link>
                <form id="logout-form" action="{{ route('logout') }}" method="POST" class="hidden">
                    @csrf
                </form>
            </li>
            @endauth
        </ul>
    </header>
    <main class="flex-grow">
        {{ $slot }}
    </main>
    <footer>footer</footer>
</body>
</html>
