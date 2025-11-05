<x-layout title="Dashboard">
    <x-section title="Добро пожаловать!">
<div class="max-w-4xl mx-auto py-8">
    <div class="bg-white rounded-lg shadow-lg p-8">
        <h1 class="text-3xl font-bold text-gray-800 mb-6">Личный кабинет</h1>
        
        @if (session('success'))
            <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-6">
                {{ session('success') }}
            </div>
        @endif

        <div class="grid md:grid-cols-2 gap-8">
            <div>
                <h2 class="text-xl font-semibold mb-4">Информация о пользователе</h2>
                <p><strong>Имя:</strong> {{ Auth::user()->name ?? Auth::user()->login }}</p>
                <p><strong>Email:</strong> {{ Auth::user()->email }}</p>
            </div>
            
            <div>
                <h2 class="text-xl font-semibold mb-4">Действия</h2>
                <div class="space-y-2">
                    <x-link href="{{ route('catalog') }}" class="block">Каталог</x-link>
                    <x-link href="{{ route('cart') }}" class="block">Корзина</x-link>
                </div>
            </div>
        </div>
    </div>
</div>
    </x-section>
</x-layout>