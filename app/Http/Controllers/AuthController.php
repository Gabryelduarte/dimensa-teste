<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use App\Models\User;

class AuthController extends Controller
{
    public function showLogin()
    {
        return view('login');
    }

    public function login(Request $request)
    {
        $data = $request->validate([
            'login' => 'required|string',
            'password' => 'required|string',
        ]);

        $login = trim($data['login']);
        $password = $data['password'];

        $user = User::where('email', $login)->orWhere('name', $login)->first();

        if ($user && Hash::check($password, $user->password)) {
            Auth::login($user);
            $request->session()->regenerate();

            return redirect()->route('operacoes.index');
        }

        return back()->withErrors(['login' => 'Credenciais inválidas.'])->withInput($request->only('login'));
    }

    public function logout()
    {
        Auth::logout();
        return redirect()->route('login');
    }
}
