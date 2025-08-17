<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\Application;
use App\Models\PasswordShare;
use Illuminate\Support\Facades\Hash;
use Carbon\Carbon;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Mettre à jour les utilisateurs existants pour qu'ils soient actifs
        \App\Models\User::query()->update(['is_active' => true]);
        
        // Créer des utilisateurs de test seulement s'ils n'existent pas déjà
        $users = [
            [
                'email' => 'admin@example.com',
                'password' => Hash::make('password123'),
                'login' => 'admin',
                'first_name' => 'Admin',
                'last_name' => 'User',
                'role' => 'admin',
                'is_active' => true,
            ],
            [
                'email' => 'john@example.com',
                'password' => Hash::make('password123'),
                'login' => 'john',
                'first_name' => 'John',
                'last_name' => 'Doe',
                'role' => 'user',
                'is_active' => true,
            ],
            [
                'email' => 'jane@example.com',
                'password' => Hash::make('password123'),
                'login' => 'jane',
                'first_name' => 'Jane',
                'last_name' => 'Smith',
                'role' => 'user',
                'is_active' => true,
            ],
        ];

        foreach ($users as $userData) {
            User::firstOrCreate(
                ['login' => $userData['login']],
                $userData
            );
        }

        // Créer quelques applications de test
        $john = User::where('login', 'john')->first();
        $jane = User::where('login', 'jane')->first();

        if ($john) {
            Application::create([
                'user_id' => $john->id,
                'categorie' => 'serveur',
                'type' => 'server',
                'nom' => 'Serveur Production',
                'identifiant' => 'admin',
                'mot_de_passe' => 'SecurePass123!',
                'ip' => '192.168.1.100',
                'port' => '22',
                'environnement' => 'prod',
            ]);

            Application::create([
                'user_id' => $john->id,
                'categorie' => 'site_web',
                'type' => 'website',
                'nom' => 'Site Web Client',
                'identifiant' => 'webadmin',
                'mot_de_passe' => 'WebPass456!',
                'url' => 'https://client-website.com',
                'cms' => 'WordPress',
                'hebergeur' => 'OVH',
            ]);
        }

        if ($jane) {
            Application::create([
                'user_id' => $jane->id,
                'categorie' => 'application',
                'type' => 'application',
                'nom' => 'Base de Données',
                'identifiant' => 'dbuser',
                'mot_de_passe' => 'DbPass789!',
                'type_detail' => 'MySQL',
            ]);
        }

        // Créer des partages de test avec différentes dates d'expiration
        if ($john && $jane) {
            $johnApp = Application::where('user_id', $john->id)->first();
            $janeApp = Application::where('user_id', $jane->id)->first();

            if ($johnApp) {
                // Partage permanent (sans expiration)
                PasswordShare::firstOrCreate(
                    [
                        'shared_by_user_id' => $john->id,
                        'shared_with_user_id' => $jane->id,
                        'application_id' => $johnApp->id,
                    ],
                    [
                        'has_expiration' => false,
                        'expires_at' => null,
                        'message' => 'Partage permanent pour tests',
                    ]
                );

                // Partage expiré (pour tester le nettoyage)
                PasswordShare::firstOrCreate(
                    [
                        'shared_by_user_id' => $john->id,
                        'shared_with_user_id' => $jane->id,
                        'application_id' => $johnApp->id,
                        'has_expiration' => true,
                    ],
                    [
                        'expires_at' => Carbon::now()->subDay(), // Expiré hier
                        'message' => 'Partage expiré pour tests de nettoyage',
                    ]
                );

                // Partage qui expire bientôt
                PasswordShare::firstOrCreate(
                    [
                        'shared_by_user_id' => $john->id,
                        'shared_with_user_id' => $jane->id,
                        'application_id' => $johnApp->id,
                        'has_expiration' => true,
                        'expires_at' => Carbon::now()->addHour(), // Expire dans 1 heure
                    ],
                    [
                        'message' => 'Partage qui expire bientôt',
                    ]
                );
            }

            if ($janeApp) {
                // Partage de Jane vers John
                PasswordShare::firstOrCreate(
                    [
                        'shared_by_user_id' => $jane->id,
                        'shared_with_user_id' => $john->id,
                        'application_id' => $janeApp->id,
                    ],
                    [
                        'has_expiration' => true,
                        'expires_at' => Carbon::now()->addDay(), // Expire demain
                        'message' => 'Partage de Jane vers John',
                    ]
                );
            }
        }
    }
}
