<x-layout title="Регистрация">
    <x-section title="Регистрация">
        <form action="{{ route('register') }}" method="POST" class="shadow-lg grid gap-y-6 p-8 w-full lg:w-2/3 justify-self-center">
            @csrf
            
            <x-form.div title="surname">
                <input type="text" name="surname" id="surname" value="{{ old('surname') }}" class="border border-gray-200 p-2 w-full rounded @error('surname') border-red-500 @enderror" required>
                <x-form.error name="surname" />
            </x-form.div>

            <x-form.div title="patronymic">
                <input type="text" name="patronymic" id="patronymic" value="{{ old('patronymic') }}" class="border border-gray-200 p-2 w-full rounded @error('patronymic') border-red-500 @enderror"required>
                <x-form.error name="patronymic" />
            </x-form.div>

            <x-form.div title="login">
                <input type="text" name="login" id="login" value="{{ old('login') }}" class="border border-gray-200 p-2 w-full rounded @error('login') border-red-500 @enderror" required>
                <x-form.error name="login" />
            </x-form.div>

            
            <x-form.div title="email">
                <input type="email" name="email" id="email" value="{{ old('email') }}" class="border border-gray-200 p-2 w-full rounded @error('email') border-red-500 @enderror" required>
                <x-form.error name="email" />
            </x-form.div>

            <x-form.div title="password">
                <input type="password" name="password" id="password" class="border border-gray-200 p-2 w-full rounded @error('password') border-red-500 @enderror" required>
            <x-form.error name="password" />
            </x-form.div>

            <x-form.div title="password_confirmation">
                <input type="password" name="password_confirmation" id="password_confirmation" class="border border-gray-200 p-2 w-full rounded" required>
                <x-form.error name="password_confirmation" />
            </x-form.div>
            
            <x-form.div title="cогласие с правилами регистрации">
                <label class="flex items-center space-x-2">
                    <input type="checkbox" name="agree_to_terms" value="1" class="border border-gray-200 rounded @error('agree_to_terms') border-red-500 @enderror">
                    <span class="text-sm text-gray-700">Я согласен с правилами регистрации</span>
                </label>
                <x-form.error name="agree_to_terms" />
            </x-form.div>

            <div class="flex flex-col space-y-4">
                <div class="flex flex-col space-y-4">
                <x-form.button type="submit">
                    Зарегистрироваться
                </x-form.button>
                <div class="text-center">
                    <a href="{{ route('login') }}" class="text-blue-600 hover:underline text-sm">
                        Уже есть аккаунт? Войдите
                    </a>
                </div>
            </div>
        </form>
    </x-section>
</x-layout>