<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    public function showLogin()
    {
        return view('auth.login');
    }

    public function login(Request $request)
    {
        $data = $request->validate([
            'email' => 'required|email'
        ]);

        $user = User::where('email', $data['email'])->first();

        if (!$user) {
            return back()->withErrors(['email' => 'Email no encontrado en la lista de usuarios.']);
        }

        // Iniciar sesión sin contraseña (solo porque la lista es fija)
        Auth::login($user);

        if ($user->role === 'administrador') {
            return redirect()->route('admin.home');
        } else {
            return redirect()->route('evaluador.home');
        }
    }

    public function logout()
    {
        Auth::logout();
        return redirect('/login');
    }
}

