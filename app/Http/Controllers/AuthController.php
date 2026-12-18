<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class AuthController extends Controller
{
    public function showLogin()
    {
        if (session('dakki_auth')) {
            return redirect()->route('pos.index');
        }
        return view('auth.login');
    }

    public function login(Request $request)
    {
        $request->validate([
            'username' => 'required|string',
            'password' => 'required|string',
        ]);

        if (trim($request->username) === '1200' && $request->password === 'dakki') {
            $request->session()->regenerate();
            session([
                'dakki_auth' => true,
                'dakki_user' => '1200',
            ]);
            return redirect()->intended(route('pos.index'));
        }

        return back()
            ->withErrors(['username' => 'Invalid username or password.'])
            ->withInput(['username' => $request->username]);
    }

    public function logout(Request $request)
    {
        session()->forget(['dakki_auth', 'dakki_user']);
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect()->route('login');
    }
}