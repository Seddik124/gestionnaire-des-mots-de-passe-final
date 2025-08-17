<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use App\Models\User;
use PragmaRX\Google2FA\Google2FA;

class LoginController extends Controller
{
    // Affiche le formulaire de login
    public function showLoginForm()
    {
        return view('auth.login');
    }

    // Traite la soumission du login avec 2FA
    public function login(Request $request)
    {
        $request->validate([
            'login' => 'required|string',
            'password' => 'required|string',
            'two_factor_code' => 'required|string',
        ]);

        $user = User::where('login', $request->login)->first();

        if (!$user || !Hash::check($request->password, $user->password)) {
            return back()->withErrors(['login' => 'Identifiants invalides.'])->withInput();
        }

        if ($user->is_2fa_enabled) {
            $google2fa = new Google2FA();

            $valid = $google2fa->verifyKey($user->two_factor_secret, $request->two_factor_code);

            if (!$valid) {
                return back()->withErrors(['two_factor_code' => 'Code 2FA invalide.'])->withInput();
            }
        }

        Auth::login($user);
        return redirect()->route('dashboard');
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login');
    }
}
