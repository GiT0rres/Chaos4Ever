<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\ValidationException;

class LoginController extends Controller
{
    /**
     * Exibe a página de login.
     */
    public function showForm()
    {
        return view('auth.login');
    }

    /**
     * Processa o login.
     * Aceita username OU e-mail no campo "username".
     */
    public function login(Request $request)
    {
        $request->validate([
            'username' => ['required', 'string'],
            'password' => ['required', 'string'],
        ], [
            'username.required' => 'Informe seu username ou e-mail.',
            'password.required' => 'A senha é obrigatória.',
        ]);

        $field      = filter_var($request->username, FILTER_VALIDATE_EMAIL) ? 'email' : 'username';
        $credentials = [
            $field     => $request->username,
            'password' => $request->password,
        ];

        if (Auth::attempt($credentials, $request->boolean('remember'))) {
            $request->session()->regenerate();
            return redirect()->intended(route('profile'))
                             ->with('success', 'Bem-vindo(a) de volta! ✦');
        }

        throw ValidationException::withMessages([
            'username' => 'Usuário ou senha incorretos.',
        ]);
    }

    /**
     * Logout.
     */
    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect()->route('login');
    }
}