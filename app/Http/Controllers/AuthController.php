<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\User;
use PragmaRX\Google2FA\Google2FA;
use Illuminate\Support\Facades\Hash;
use App\Models\ActivityLog;

class AuthController extends Controller
{
    public function login(Request $request)
    {
        $credentials = $request->validate([
            'login' => 'required|string',
            'password' => 'required|string',
            'code_2fa' => 'nullable|string',
        ]);

        $user = User::where('login', $credentials['login'])->first();

        if (!$user || !Hash::check($credentials['password'], $user->password)) {
            return back()->withErrors(['login' => 'Identifiants invalides.']);
        }

        // Vérifier si l'utilisateur est actif
        if (isset($user->is_active) && !$user->is_active) {
            return back()->withErrors(['login' => 'Votre compte a été désactivé. Contactez l\'administrateur.']);
        }

        // Si 2FA est activée, vérifier le code
        if ($user->is_2fa_enabled) {
            if (empty($credentials['code_2fa'])) {
                return back()->withErrors(['code_2fa' => 'Code 2FA requis.']);
            }

            $google2fa = new Google2FA();
            $valid = $google2fa->verifyKey($user->two_factor_secret, $credentials['code_2fa']);

            if (!$valid) {
                return back()->withErrors(['code_2fa' => 'Code 2FA invalide.']);
            }
        }

        Auth::login($user);
        
        // Log de connexion
        ActivityLog::log($user->id, 'login', 'Connexion réussie');

        return redirect()->intended(route('dashboard'));
    }

    public function show2FA()
    {
        if (!session('2fa_user_id')) {
            return redirect()->route('login');
        }

        $user = User::find(session('2fa_user_id'));
        if (!$user) {
            return redirect()->route('login');
        }

        return view('auth.2fa', compact('user'));
    }

    public function verify2FA(Request $request)
    {
        $request->validate([
            'code' => 'required|string|size:6',
        ]);

        $user = User::find(session('2fa_user_id'));
        if (!$user) {
            return redirect()->route('login');
        }

        $google2fa = new Google2FA();
        
        if ($google2fa->verifyKey($user->two_factor_secret, $request->code)) {
            Auth::login($user);
            session()->forget('2fa_user_id');
            $request->session()->regenerate();
            
            return redirect()->intended('dashboard');
        }

        return back()->withErrors([
            'code' => 'Le code 2FA est incorrect.',
        ]);
    }

    public function setup2FA()
    {
        $user = Auth::user();
        
        if ($user->is_2fa_enabled) {
            return redirect()->route('dashboard')->with('error', 'La 2FA est déjà activée.');
        }

        $google2fa = new Google2FA();
        $secret = $google2fa->generateSecretKey();
        
        // Stocker temporairement le secret en session
        session(['temp_2fa_secret' => $secret]);
        
        $qrCodeUrl = $google2fa->getQRCodeUrl(
            config('app.name'),
            $user->email,
            $secret
        );

        return view('auth.setup-2fa', compact('secret', 'qrCodeUrl'));
    }

    public function enable2FA(Request $request)
    {
        $request->validate([
            'code' => 'required|string|size:6',
        ]);

        $user = Auth::user();
        $secret = session('temp_2fa_secret');
        
        if (!$secret) {
            return redirect()->route('dashboard')->with('error', 'Erreur lors de la configuration 2FA.');
        }

        $google2fa = new Google2FA();
        
        if ($google2fa->verifyKey($secret, $request->code)) {
            $user->two_factor_secret = $secret;
            $user->is_2fa_enabled = true;
            $user->save();
            
            session()->forget('temp_2fa_secret');
            
            return redirect()->route('dashboard')->with('success', 'Authentification 2FA activée avec succès !');
        }

        return back()->withErrors([
            'code' => 'Le code 2FA est incorrect.',
        ]);
    }

    public function disable2FA(Request $request)
    {
        $request->validate([
            'code' => 'required|string|size:6',
        ]);

        $user = Auth::user();
        
        if (!$user->is_2fa_enabled) {
            return redirect()->route('dashboard')->with('error', 'La 2FA n\'est pas activée.');
        }

        $google2fa = new Google2FA();
        
        if ($google2fa->verifyKey($user->two_factor_secret, $request->code)) {
            $user->two_factor_secret = null;
            $user->is_2fa_enabled = false;
            $user->save();
            
            return redirect()->route('dashboard')->with('success', 'Authentification 2FA désactivée avec succès !');
        }

        return back()->withErrors([
            'code' => 'Le code 2FA est incorrect.',
        ]);
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect('/');
    }
} 