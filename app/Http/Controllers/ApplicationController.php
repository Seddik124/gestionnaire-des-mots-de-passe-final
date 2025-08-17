<?php

namespace App\Http\Controllers;

use App\Models\Application;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use App\Models\ActivityLog;

class ApplicationController extends Controller
{
    public function store(Request $request)
    {
        // Log des données reçues
        Log::info('Données reçues pour création d\'application:', $request->all());
        
        // Validation des données
        $validated = $request->validate([
            'type' => 'required|in:server,website,application',
            'nom' => 'required|string|max:255',
            'identifiant' => 'nullable|string|max:255',
            'mot_de_passe' => 'required|string',
            'ip' => 'nullable|string|max:255',
            'port' => 'nullable|string|max:255',
            'environnement' => 'nullable|in:prod,dev,test',
            'url' => 'nullable|url|max:255',
            'cms' => 'nullable|string|max:255',
            'hebergeur' => 'nullable|string|max:255',
            'type_detail' => 'nullable|string|max:255',
            'categorie' => 'required|string|max:255',
        ]);

        Log::info('Données validées:', $validated);
        Log::info('User ID:', ['user_id' => Auth::id()]);

        try {
            // Créer l'application avec les données de la requête
            $app = Application::create([
                'user_id' => Auth::id(),
                'type' => $request->input('type'),
                'nom' => $request->input('nom'),
                'identifiant' => $request->input('identifiant'),
                'mot_de_passe' => $request->input('mot_de_passe'),
                'ip' => $request->input('ip'),
                'port' => $request->input('port'),
                'environnement' => $request->input('environnement'),
                'url' => $request->input('url'),
                'cms' => $request->input('cms'),
                'hebergeur' => $request->input('hebergeur'),
                'type_detail' => $request->input('type_detail'),
                'categorie' => $request->input('categorie'),
            ]);

            Log::info("Application créée avec succès: {$app->nom} par l'utilisateur " . Auth::user()->login);

            // Log d'activité
            ActivityLog::log(Auth::id(), 'application_created', "Application '{$app->nom}' créée");

            return redirect()->route('dashboard')->with('success', 'Application ajoutée avec succès !');
        } catch (\Exception $e) {
            Log::error("Erreur lors de la création d'application: " . $e->getMessage());
            
            // Retourner les erreurs de validation
            return redirect()->back()
                ->withErrors(['error' => 'Erreur lors de la sauvegarde de l\'application: ' . $e->getMessage()])
                ->withInput();
        }
    }

    public function destroy($id)
    {
        $app = Application::where('id', $id)->where('user_id', Auth::id())->first();
        
        if (!$app) {
            return response()->json(['error' => 'Application non trouvée'], 404);
        }

        $app->delete();
        Log::info("Application supprimée: {$app->nom} par l'utilisateur " . Auth::user()->login);

        // Log d'activité
        ActivityLog::log(Auth::id(), 'application_deleted', "Application '{$app->nom}' supprimée");

        return response()->json(['success' => true]);
    }

    public function edit($id)
    {
        $app = Application::where('id', $id)->where('user_id', Auth::id())->firstOrFail();
        
        return view('applications.edit', compact('app'));
    }

    public function update(Request $request, $id)
    {
        $app = Application::where('id', $id)->where('user_id', Auth::id())->firstOrFail();

        // Validation des données
        $validated = $request->validate([
            'type' => 'required|in:server,website,application',
            'nom' => 'required|string|max:255',
            'identifiant' => 'nullable|string|max:255',
            'mot_de_passe' => 'required|string',
            'ip' => 'nullable|string|max:255',
            'port' => 'nullable|string|max:255',
            'environnement' => 'nullable|in:prod,dev,test',
            'url' => 'nullable|url|max:255',
            'cms' => 'nullable|string|max:255',
            'hebergeur' => 'nullable|string|max:255',
            'type_detail' => 'nullable|string|max:255',
            'categorie' => 'required|string|max:255',
        ]);

        try {
            $app->update([
                'type' => $request->input('type'),
                'nom' => $request->input('nom'),
                'identifiant' => $request->input('identifiant'),
                'mot_de_passe' => $request->input('mot_de_passe'),
                'ip' => $request->input('ip'),
                'port' => $request->input('port'),
                'environnement' => $request->input('environnement'),
                'url' => $request->input('url'),
                'cms' => $request->input('cms'),
                'hebergeur' => $request->input('hebergeur'),
                'type_detail' => $request->input('type_detail'),
                'categorie' => $request->input('categorie'),
            ]);

            Log::info("Application modifiée: {$app->nom} par l'utilisateur " . Auth::user()->login);

            // Log d'activité
            ActivityLog::log(Auth::id(), 'application_updated', "Application '{$app->nom}' modifiée");

            return redirect()->route('dashboard')->with('success', 'Application modifiée avec succès !');
        } catch (\Exception $e) {
            Log::error("Erreur lors de la modification d'application: " . $e->getMessage());
            
            return redirect()->back()
                ->withErrors(['error' => 'Erreur lors de la modification de l\'application: ' . $e->getMessage()])
                ->withInput();
        }
    }
} 