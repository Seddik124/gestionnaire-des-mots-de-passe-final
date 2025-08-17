<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use App\Models\PasswordShare;
use Illuminate\Support\Facades\Log;

class CleanExpiredSharesMiddleware
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        // Nettoyer les partages expirés seulement si l'utilisateur est connecté
        // et seulement sur certaines routes pour éviter de ralentir l'application
        if (auth()->check() && $this->shouldCleanShares($request)) {
            $this->cleanExpiredShares();
        }

        return $next($request);
    }

    /**
     * Détermine si le nettoyage doit être effectué sur cette requête
     */
    private function shouldCleanShares(Request $request): bool
    {
        // Nettoyer seulement sur les URLs principales du dashboard
        $allowedPaths = [
            'dashboard',
            'applications',
            'shared-with-me',
            'my-shares'
        ];
        
        return in_array($request->path(), $allowedPaths);
    }

    /**
     * Nettoie les partages expirés
     */
    private function cleanExpiredShares(): void
    {
        try {
            // Récupérer les partages expirés
            $expiredShares = PasswordShare::expired()->get();

            if ($expiredShares->isEmpty()) {
                return;
            }

            $deletedCount = 0;

            foreach ($expiredShares as $share) {
                try {
                    $share->delete();
                    $deletedCount++;

                    Log::info("Partage expiré supprimé automatiquement par middleware", [
                        'share_id' => $share->id,
                        'user_id' => auth()->id()
                    ]);

                } catch (\Exception $e) {
                    Log::error("Erreur lors de la suppression automatique du partage expiré", [
                        'share_id' => $share->id,
                        'error' => $e->getMessage()
                    ]);
                }
            }

            if ($deletedCount > 0) {
                Log::info("Nettoyage automatique des partages expirés terminé", [
                    'deleted_count' => $deletedCount,
                    'user_id' => auth()->id()
                ]);
            }

        } catch (\Exception $e) {
            Log::error("Erreur lors du nettoyage automatique des partages expirés", [
                'error' => $e->getMessage(),
                'user_id' => auth()->id()
            ]);
        }
    }
}
