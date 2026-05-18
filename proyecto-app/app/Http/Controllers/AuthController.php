<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class AuthController extends Controller
{
    public function showLogin()
    {
        if (session()->has('usuario')) {
            return redirect()->route('dashboard');
        }
        return view('login');
    }

    public function login(Request $request)
    {
        $request->validate([
            'username' => 'required',
            'password' => 'required',
        ]);

        if ($request->username === 'admin' && $request->password === '1234') {

            session(['usuario' => $request->username]);

            return redirect()->route('dashboard');
        }

        return back()->with('error', 'Credenciales incorrectas');
    }

    public function showDashboard()
    {
        if (!session()->has('usuario')) {
            return redirect()->route('login')->with('error', 'Acceso denegado. Por favor inicia sesión.');
        }

        $usuarioActivo = session('usuario');

        return view('dashboard', compact('usuarioActivo'));
    }

    public function logout(Request $request)
    {
        session()->forget('usuario');

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login');
    }
}