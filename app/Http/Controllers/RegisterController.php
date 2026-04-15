<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules\Password;

class RegisterController extends Controller
{
    /**
     * Exibe a página de cadastro.
     */
    public function showForm()
    {
        return view('auth.register');
    }

    /**
     * Processa o cadastro.
     */
    public function register(Request $request)
    {
        $data = $request->validate([
            'username'  => ['required', 'string', 'min:3', 'max:30', 'unique:users,username', 'regex:/^[a-zA-Z0-9_]+$/'],
            'email'     => ['required', 'email', 'max:255', 'unique:users,email'],
            'password'  => ['required', 'string', Password::min(6)->mixedCase()->numbers(), 'confirmed'],
            'birthdate' => ['required', 'date', 'before:-13 years'],  // mínimo 13 anos
            'avatar'    => ['nullable', 'string', 'max:255'],
            'mood'      => ['nullable', 'string', 'in:sad,caótico,love,meties,indie,lore,overthinker,vazio'],
        ], [
            'username.required'        => 'O username é obrigatório.',
            'username.min'             => 'O username precisa ter pelo menos 3 caracteres.',
            'username.unique'          => 'Esse username já está em uso.',
            'username.regex'           => 'O username só pode ter letras, números e _.',
            'email.required'           => 'O e-mail é obrigatório.',
            'email.email'              => 'Informe um e-mail válido.',
            'email.unique'             => 'Esse e-mail já está cadastrado.',
            'password.required'        => 'A senha é obrigatória.',
            'password.min'             => 'A senha precisa ter pelo menos 6 caracteres.',
            'birthdate.required'       => 'A data de nascimento é obrigatória.',
            'birthdate.before'         => 'Você precisa ter pelo menos 13 anos para se cadastrar.',
            'mood.in'                  => 'Mood inválido.',
        ]);

        $user = User::create([
            'username'  => $data['username'],
            'email'     => $data['email'],
            'password'  => Hash::make($data['password']),
            'birthdate' => $data['birthdate'],
            'avatar'    => $data['avatar'] ?? null,
            'mood'      => $data['mood'] ?? 'indie',
        ]);

        Auth::login($user);

        return redirect()->route('profile')->with('success', 'Conta criada com sucesso! Bem-vindo(a) ao CHAOS4EVER ✦');
    }
}