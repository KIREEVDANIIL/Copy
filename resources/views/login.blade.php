<x-layout title="Аутентификация">
    <x-section title="Аутентификация">
        <form action="{{ route('login') }}" method="POST" class="shadow-lg grid gap-y-6 p-8 w-full lg:w-2/3 justify-self-center">
            @csrf
            

            <x-form.div title="Email">
                <input type="email" name="email" value="{{ old('email') }}" class="border border-gray-200 p-2 w-full rounded @error('email') border-red-500 @enderror" required autofocus>
                <x-form.error name="email" />
            </x-form.div>

            <x-form.div title="Пароль">
                <input type="password" name="password" class="border border-gray-200 p-2 w-full rounded @error('password') border-red-500 @enderror" required>
                <x-form.error name="password" />
            </x-form.div>

            <div class="flex items-center">
                <input type="checkbox" name="remember" id="remember" class="border border-gray-200 rounded">
                <label for="remember" class="ml-2 text-sm text-gray-700">Запомнить меня</label>
            </div>
 
            @if($errors->has('login'))
                <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded">
                    <x-form.error name="login" />
                </div>
            @endif

            
            <div class="flex flex-col space-y-4">
                <x-form.button type="submit">
                    Войти
                </x-form.button>
                
                <div class="text-center">
                    <a class="text-sm">Нет аккаунта?</a> 
                    <a href="{{ route('register') }}" class="text-blue-600 hover:underline text-sm">
                        Зарегистрируйтесь
                    </a>
                </div>
            </div>
        </form>
    </x-section>
</x-layout>