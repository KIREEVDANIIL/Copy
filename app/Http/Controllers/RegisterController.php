<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;

class RegisterController extends Controller
{
    public function showRegistrationForm()
    {
        return view('register');
    }

    public function register(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'surname' => 'required|string|max:255',
            'patronymic' => 'required|string|max:255',
            'login' => 'required|string|max:255|unique:users',
            'email' => 'required|string|email|max:255|unique:users',
            'password' => 'required|string|min:8|confirmed',
            'agree_to_terms' => 'required|accepted',
        ], [
            'surname.required' => 'Поле фамилия обязательно для заполнения.',
            'patronymic.required' => 'Поле отчество обязательно для заполнения.',
            'login.required' => 'Поле логин обязательно для заполнения.',
            'login.unique' => 'Этот логин уже занят.',
            'email.required' => 'Поле email обязательно для заполнения.',
            'email.email' => 'Введите корректный email адрес.',
            'email.unique' => 'Этот email уже занят.',
            'password.required' => 'Поле пароль обязательно для заполнения.',
            'password.min' => 'Пароль должен содержать минимум 8 символов.',
            'password.confirmed' => 'Пароли не совпадают.',
            'agree_to_terms.required' => 'Вы должны согласиться с правилами регистрации.',
            'agree_to_terms.accepted' => 'Вы должны согласиться с правилами регистрации.',
        ]);

        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput();
        }

        $user = User::create([
            'surname' => $request->surname,
            'patronymic' => $request->patronymic,
            'login' => $request->login,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'agree_to_terms' => true,
        ]);

        // Автоматическая аутентификация после регистрации
        auth()->login($user);

        return redirect('/dashboard')->with('success', 'Регистрация прошла успешно!');
    }
}