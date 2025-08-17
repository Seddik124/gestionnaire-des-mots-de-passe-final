<?php

namespace App\Http\Controllers;

use App\Models\PasswordShare;
use App\Models\Application;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Carbon\Carbon;
use App\Models\ActivityLog;

class PasswordShareController extends Controller
{
    public function showShareForm($applicationId)
    {
        $application = Application::where('id', $applicationId)
            ->where('user_id', Auth::id())
            ->firstOrFail();

        $users = User::where('id', '!=', Auth::id())->get();

        return view('password_shares.share_form', compact('application', 'users'));
    }

    public function share(Request $request, $applicationId)
{
    $request->validate([
        'shared_with_user_id' => 'required|exists:users,id',
        'has_expiration' => 'boolean',
        'expires_at' => 'nullable|date|after:now',
        'message' => 'nullable|string|max:500',
    ]);

        // Vérifier que l'application appartient à l'utilisateur connecté
        $application = Application::where('id', $applicationId)
            ->where('user_id', Auth::id())
            ->firstOrFail();

        // Vérifier qu'on ne partage pas avec soi-même
        if ($request->shared_with_user_id == Auth::id()) {
            return back()->withErrors(['error' => 'Vous ne pouvez pas partager avec vous-même.']);
        }

        // Vérifier qu'il n'y a pas déjà un partage actif
        $existingShare = PasswordShare::where('application_id', $applicationId)
            ->where('shared_with_user_id', $request->shared_with_user_id)
            ->active()
            ->first();

        if ($existingShare) {
            return back()->withErrors(['error' => 'Un partage actif existe déjà avec cet utilisateur.']);
        }

         try {
    $expiresAt = null;

    if ($request->has_expiration) {
        // Validation supplémentaire pour s'assurer que expires_at est présent quand has_expiration est true
        $request->validate([
            'expires_at' => 'required|date|after:now',
        ]);

        // Essayez plusieurs formats de date courants
        try {
            $expiresAt = Carbon::createFromFormat('Y-m-d\TH:i', $request->expires_at);
        } catch (\Exception $e) {
            try {
                $expiresAt = Carbon::createFromFormat('d/m/Y H:i', $request->expires_at);
            } catch (\Exception $e) {
                return back()->withErrors(['expires_at' => 'Format de date invalide. Utilisez JJ/MM/AAAA HH:MM ou AAAA-MM-JJTHH:MM']);
            }
        }

        $expiresAt = $expiresAt->toDateTimeString();
    }

    $share = PasswordShare::create([
        'shared_by_user_id' => Auth::id(),
        'shared_with_user_id' => $request->shared_with_user_id,
        'application_id' => $applicationId,
        'has_expiration' => $request->has_expiration ?? false,
        'expires_at' => $expiresAt,
        'message' => $request->message,
    ]);

    Log::info("Mot de passe partagé: {$application->nom} par " . Auth::user()->login . " avec l'utilisateur ID: {$request->shared_with_user_id}");

    ActivityLog::log(Auth::id(), 'password_shared', "Mot de passe de '{$application->nom}' partagé avec l'utilisateur ID: {$request->shared_with_user_id}");

    return redirect()->route('dashboard')->with('success', 'Mot de passe partagé avec succès !');

} catch (\Illuminate\Validation\ValidationException $e) {
    // Erreurs de validation spécifiques
    return back()->withErrors($e->validator);
} catch (\Exception $e) {
    Log::error("Erreur lors du partage: " . $e->getMessage() . "\n" . $e->getTraceAsString());
    return back()->withErrors(['error' => 'Une erreur technique est survenue. Code: ' . $e->getCode()]);
}
}

    public function sharedWithMe()
{
    $shares = PasswordShare::with(['application' => function($query) {
            $query->whereNull('deleted_at');
        }, 'sharedByUser'])
        ->where('shared_with_user_id', Auth::id())
        ->where(function($query) {
            $query->where('has_expiration', false)
                  ->orWhere(function($q) {
                      $q->where('has_expiration', true)
                        ->where('expires_at', '>', now());
                  });
        })
        ->get()
        ->filter(function($share) {
            return $share->application !== null;
        });

    return view('password_shares.shared_with_me', ['sharedApps' => $shares]);
}

    public function myShares()
    {
        $partages = PasswordShare::where('shared_with_user_id', auth()->id())
                  ->where('expires_at', '>', now()) // ne prendre que les partages valides
                  ->get();

        return view('password_shares.my_shares', compact('shares'));
    }

    public function revoke($shareId)
    {
        $share = PasswordShare::where('id', $shareId)
            ->where('shared_by_user_id', Auth::id())
            ->firstOrFail();

        $share->delete();

        Log::info("Partage révoqué: {$share->application->nom} par " . Auth::user()->login);

        return redirect()->back()->with('success', 'Partage révoqué avec succès !');
    }
}
