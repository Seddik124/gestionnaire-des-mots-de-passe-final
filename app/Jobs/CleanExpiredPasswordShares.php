<?php

namespace App\Jobs;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use App\Models\PasswordShare;
use Illuminate\Support\Facades\Log;

class CleanExpiredPasswordShares implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    /**
     * Create a new job instance.
     */
    public function __construct()
    {
        //
    }

    /**
     * Execute the job.
     */
    public function handle(): void
    {
        Log::info('Début du nettoyage automatique des partages expirés');

        // Récupérer tous les partages expirés
        $expiredShares = PasswordShare::expired()->get();

        if ($expiredShares->isEmpty()) {
            Log::info('Aucun partage expiré trouvé');
            return;
        }

        $deletedCount = 0;
        $errors = [];

        foreach ($expiredShares as $share) {
            try {
                $applicationName = $share->application->nom ?? 'Inconnue';
                $sharedByUser = $share->sharedByUser->login ?? 'Inconnu';
                $sharedWithUser = $share->sharedWithUser->login ?? 'Inconnu';

                $share->delete();
                $deletedCount++;

                Log::info("Partage expiré supprimé automatiquement", [
                    'share_id' => $share->id,
                    'application' => $applicationName,
                    'shared_by' => $sharedByUser,
                    'shared_with' => $sharedWithUser,
                    'expired_at' => $share->expires_at
                ]);

            } catch (\Exception $e) {
                $errors[] = "Erreur lors de la suppression du partage ID {$share->id}: " . $e->getMessage();
                Log::error("Erreur lors de la suppression du partage expiré", [
                    'share_id' => $share->id,
                    'error' => $e->getMessage()
                ]);
            }
        }

        Log::info("Nettoyage automatique terminé", [
            'total_expired' => $expiredShares->count(),
            'deleted_count' => $deletedCount,
            'errors_count' => count($errors)
        ]);

        if (!empty($errors)) {
            Log::warning("Erreurs lors du nettoyage", ['errors' => $errors]);
        }
    }
}
