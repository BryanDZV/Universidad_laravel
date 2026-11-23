<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class LoginController extends Controller
{
    //show login
    public function showLogin()
    {
        return view('login.vistaLogin');
    }

    //login
    public function login(Request $request)
    {
        //validamos
        $credentials = $request->validate([
            'login' => ['required', 'string'],
            'password' => ['required']
        ]);

        //auticat
        if (Auth::attempt($credentials)) {
            $request->session()->regenerate();
            $user = Auth::user();
            if ($user->role === 'administrador') {
                return redirect()->route('administradors.panel');
            } elseif ($user->role === 'bibliotecario') {
                return redirect()->route('bibliotecarios.panel');
            } elseif ($user->role === 'estudiante') {
                return redirect()->route('estudiantes.panel');
            } else {
                return back()->withErrors(['errors' => 'no existe usuario'])->withInput();
            }
        } else {
            return back()->withErrors(['errors' => 'error en las credenciales'])->withInput();
        }
    }
    //cerrar
    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect('/');
    }
}
