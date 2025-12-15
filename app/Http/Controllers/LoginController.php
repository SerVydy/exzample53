<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class LoginController extends Controller
{
    public function index()
    {
        return view('login');
    }

    public function login(Request $request)
    {
        $validator = $request->validate(
            [
                'email' => 'required|email',
                'password' => 'required',
            ]
        );

        if(Auth::attempt($validator)) {

            $request->session()->regenerate();

            session()->flash('ok', 'Вы успешно авторизовались');

            return redirect()->route('home');

        }

        session()->flash('error', 'Неверный логин или пароль');
        return back();
    }

    public function logout()
    {
        Auth::logout();
        return redirect()->route('login');
    }
}
