<?php

namespace App\Http\Controllers;

use App\Models\Application;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use App\Models\PasswordShare; // Added this import

class DashboardController extends Controller
{
    public function show()
    {
        $user = Auth::user();
        Log::info('Dashboard - User ID:', ['user_id' => $user->id]);
        
        $apps = Application::where('user_id', $user->id)->get();
        Log::info('Dashboard - Applications trouvées:', ['count' => $apps->count()]);
        Log::info('Dashboard - Applications:', $apps->toArray());

        // Récupérer les mots de passe partagés avec l'utilisateur connecté
        $sharedApps = PasswordShare::with(['application', 'sharedByUser'])
                    ->where('shared_with_user_id', $user->id)
                    ->where(function($query) {
                        $query->whereNull('expires_at')
                           ->orWhere('expires_at', '>', now());
                        })
                    ->get();

        $passwordStats = [
            'fort' => 0,
            'moyen' => 0,
            'faible' => 0,
        ];

        foreach ($apps as $app) {
            // Le mot de passe est automatiquement décrypté par l'accesseur
            $score = $this->calculatePasswordStrength($app->mot_de_passe);

            if ($score >= 80) {
                $passwordStats['fort']++;
            } elseif ($score >= 40) {
                $passwordStats['moyen']++;
            } else {
                $passwordStats['faible']++;
            }
        }

        $totalPasswords = array_sum($passwordStats);
        if ($totalPasswords > 0) {
            $passwordStats['fort'] = round(($passwordStats['fort'] / $totalPasswords) * 100, 2);
            $passwordStats['moyen'] = round(($passwordStats['moyen'] / $totalPasswords) * 100, 2);
            $passwordStats['faible'] = round(($passwordStats['faible'] / $totalPasswords) * 100, 2);
        }

        $typeStats = $apps->groupBy('type')->map->count()->toArray();
        Log::info('Dashboard - Statistiques:', ['passwordStats' => $passwordStats, 'typeStats' => $typeStats]);

        return view('dashboard', compact('apps', 'sharedApps', 'passwordStats', 'typeStats'));
    }

    private function calculatePasswordStrength($password)
    {
        $score = 0;

        if (strlen($password) >= 8) $score += 20;
        if (preg_match('/[A-Z]/', $password)) $score += 20;
        if (preg_match('/[a-z]/', $password)) $score += 20;
        if (preg_match('/[0-9]/', $password)) $score += 20;
        if (preg_match('/[^A-Za-z0-9]/', $password)) $score += 20;

        return $score;
    }
}
