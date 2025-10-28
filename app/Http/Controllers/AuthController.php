<?php

namespace App\Http\Controllers;

use App\Http\Requests\LoginRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    public function login(LoginRequest $request)
    {
        $request->validate([
            'email' => 'required|email',
            'password' => 'required|string|min:8',
        ]);

    if (Auth::attempt([
        'email' => $request->email,
        'password' => $request->password,
    ])) {
        return redirect()->intended('equipes.index')->with('success', 'Connexion réussie !');
    }

    return back()->withErrors(['email' => 'E-mail ou mot de passe invalide.'])->withInput();

    }
}
