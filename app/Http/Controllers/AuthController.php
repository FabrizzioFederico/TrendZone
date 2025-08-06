<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    public function login()
    {
        return view('auth.login');
    }

    public function authenticate(Request $request)
    {
        //TODO: Validar

        $credentials = $request->only(['email', 'password']);

        $request->validate([
            'email'           => 'required|min:2',
            'password'           => 'required'
        ], [
            'email.required'        => 'Rellene este campo.',
            'password.required'        => 'Rellene este campo.',
        ]);

        if (Auth::attempt($credentials)) {
            $user = Auth::user();
            if (Auth::user($credentials)->role === 'admin') {
            return redirect()->intended(route('products.admin'))
                ->with('feedback.message', '¡Bienvenido, Administrador '.$user->name.'!');
        } else {
            return redirect()->intended(route('home'))
                ->with('feedback.message', '¡Bienvenido, '.$user->name.'!');
        }
        }

        return redirect()
            ->back()
            ->withInput()
            ->with('feedback', [
                'type' => 'danger',
                'message' => 'Las credenciales son incorrectas'
            ]);
    }

    public function logout(Request $request)
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()
            ->route('auth.login')
            ->with('feedback.message', 'Sesion Cerrada Correctamente');
    }
}
