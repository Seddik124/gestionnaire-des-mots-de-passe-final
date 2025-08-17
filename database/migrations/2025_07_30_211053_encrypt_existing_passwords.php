<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Crypt;
use App\Models\Application;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // Chiffrer les mots de passe existants
        $applications = Application::all();
        
        foreach ($applications as $app) {
            // Vérifier si le mot de passe n'est pas déjà chiffré
            try {
                // Essayer de décrypter pour voir si c'est déjà chiffré
                Crypt::decryptString($app->getRawOriginal('mot_de_passe'));
                // Si on arrive ici, c'est déjà chiffré, on passe
                continue;
            } catch (\Exception $e) {
                // Le mot de passe n'est pas chiffré, on le chiffre
                $rawPassword = $app->getRawOriginal('mot_de_passe');
                $app->update(['mot_de_passe' => $rawPassword]);
            }
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Note: On ne peut pas déchiffrer de manière sécurisée
        // Cette migration est irréversible
    }
};
